<?php
echo "<h2>Test AI Assistant</h2>";

// Test 1: Cek file konfigurasi
echo "<h3>1. Cek Konfigurasi</h3>";
if (file_exists('backend/config/groq.php')) {
    require_once 'backend/config/groq.php';
    echo "<p>✅ File groq.php ada</p>";
    echo "<p>API Key: " . substr(GROQ_API_KEY, 0, 20) . "...</p>";
    echo "<p>Model: " . GROQ_MODEL . "</p>";
} else {
    echo "<p>❌ File groq.php tidak ditemukan</p>";
}

// Test 2: Cek cURL
echo "<h3>2. Cek cURL Extension</h3>";
if (function_exists('curl_version')) {
    echo "<p>✅ cURL enabled</p>";
} else {
    echo "<p>❌ cURL NOT enabled - Install PHP cURL extension!</p>";
}

// Test 3: Test API Call
echo "<h3>3. Test API Call ke Groq</h3>";
if (function_exists('curl_version')) {
    $data = [
        'model' => GROQ_MODEL,
        'messages' => [
            [
                'role' => 'system',
                'content' => 'Kamu adalah asisten yang ramah.'
            ],
            [
                'role' => 'user',
                'content' => 'Halo, siapa kamu?'
            ]
        ],
        'temperature' => 0.7,
        'max_tokens' => 100
    ];

    $ch = curl_init(GROQ_API_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . GROQ_API_KEY
    ]);
    // Fix SSL untuk Laragon/XAMPP
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "<p>HTTP Code: $httpCode</p>";
    
    if ($httpCode === 200) {
        echo "<p>✅ API Call berhasil!</p>";
        $result = json_decode($response, true);
        $aiMessage = $result['choices'][0]['message']['content'] ?? 'No response';
        echo "<div style='background: #f0f0f0; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
        echo "<strong>AI Response:</strong><br>";
        echo nl2br(htmlspecialchars($aiMessage));
        echo "</div>";
    } else {
        echo "<p>❌ API Call gagal</p>";
        echo "<pre>" . htmlspecialchars($response) . "</pre>";
    }
}

// Test 4: Cek file frontend
echo "<h3>4. Cek File Frontend</h3>";
$files = [
    'css/chatbot.css' => 'CSS Chatbot',
    'js/chatbot.js' => 'JavaScript Chatbot',
    'backend/api/chat.php' => 'API Endpoint'
];

foreach ($files as $file => $name) {
    if (file_exists($file)) {
        echo "<p>✅ $name ada</p>";
    } else {
        echo "<p>❌ $name tidak ditemukan</p>";
    }
}

echo "<hr>";
echo "<h3>Kesimpulan</h3>";
echo "<p>Jika semua test ✅, chatbot siap digunakan!</p>";
echo "<p><a href='index.html'>Buka Website</a> dan klik tombol chat di pojok kanan bawah.</p>";
?>
