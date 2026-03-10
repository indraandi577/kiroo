<?php
// Load environment variables from .env file
function loadEnv($path) {
    if (!file_exists($path)) {
        die('Error: .env file not found. Copy .env.example to .env and fill in your API key.');
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        
        if (!array_key_exists($name, $_ENV)) {
            putenv("$name=$value");
            $_ENV[$name] = $value;
        }
    }
}

// Load .env file
loadEnv(__DIR__ . '/../../.env');

// Konfigurasi Groq API
define('GROQ_API_KEY', getenv('GROQ_API_KEY'));
define('GROQ_API_URL', 'https://api.groq.com/openai/v1/chat/completions');
define('GROQ_MODEL', getenv('GROQ_MODEL') ?: 'llama-3.3-70b-versatile');

// System prompt untuk AI Assistant
define('SYSTEM_PROMPT', 'Kamu adalah asisten virtual untuk SMP Integral Hidayatullah Kebumen. Tugasmu adalah membantu calon siswa dan orang tua mendapatkan informasi tentang sekolah. Jawab dengan ramah, informatif, dan profesional dalam Bahasa Indonesia. Jika ditanya tentang hal yang tidak kamu ketahui tentang sekolah, sarankan untuk menghubungi kontak sekolah.');
?>
