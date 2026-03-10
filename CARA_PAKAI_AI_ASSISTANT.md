# Cara Pakai AI Assistant (Chatbot)

## 🤖 Fitur AI Assistant

Website SMP Integral Hidayatullah Kebumen sekarang dilengkapi dengan AI Assistant yang menggunakan Groq API (LLaMA 3.1 70B model).

## ✨ Apa yang Bisa Dilakukan?

AI Assistant bisa membantu pengunjung website untuk:
- Bertanya tentang pendaftaran siswa baru
- Informasi program unggulan sekolah
- Fasilitas yang tersedia
- Biaya pendidikan
- Jadwal kegiatan
- Dan pertanyaan umum lainnya

## 🎯 Cara Menggunakan

### Di Website:

1. **Buka website** di browser: `http://localhost/kiro/index.html`

2. **Lihat tombol chat** di pojok kanan bawah (icon chat berwarna ungu)

3. **Klik tombol chat** untuk membuka jendela chatbot

4. **Ketik pertanyaan** Anda, contoh:
   - "Bagaimana cara mendaftar?"
   - "Apa saja program unggulan sekolah?"
   - "Berapa biaya pendidikan?"
   - "Fasilitas apa saja yang tersedia?"

5. **Tekan Enter** atau klik tombol kirim

6. **AI akan menjawab** dalam beberapa detik

## 🔧 Konfigurasi

### API Key Groq

API key sudah dikonfigurasi di file:
```
.env (file ini tidak di-commit ke GitHub untuk keamanan)
```

Untuk setup:
1. Copy file `.env.example` menjadi `.env`
2. Isi `GROQ_API_KEY` dengan API key kamu
3. File `.env` sudah otomatis di-ignore oleh Git

API Key yang digunakan:
```
Disimpan di file .env (tidak di-commit ke GitHub)
```

### Model AI

Menggunakan model: **LLaMA 3.1 70B Versatile**
- Model paling canggih dari Groq
- Cepat dan akurat
- Mendukung Bahasa Indonesia

### System Prompt

AI sudah diprogram untuk:
- Menjawab dalam Bahasa Indonesia
- Fokus pada informasi sekolah
- Ramah dan profesional
- Menyarankan kontak sekolah jika tidak tahu jawaban

## 📁 File yang Dibuat

```
backend/
├── config/
│   └── groq.php          # Konfigurasi API Groq
└── api/
    └── chat.php          # Endpoint API untuk chatbot

css/
└── chatbot.css           # Style untuk chatbot UI

js/
└── chatbot.js            # Logic chatbot (frontend)
```

## 🎨 Tampilan Chatbot

- **Posisi**: Floating button di pojok kanan bawah
- **Warna**: Gradient ungu (sesuai tema modern)
- **Ukuran**: Responsive (mobile & desktop)
- **Animasi**: Smooth slide up/down

## 🔒 Keamanan

- API key disimpan di server-side (PHP)
- Tidak terekspos ke client-side
- Request melalui backend API
- CORS protection

## 🚀 Testing

### Test Chatbot:

1. Buka website: `http://localhost/kiro/index.html`
2. Klik tombol chat di pojok kanan bawah
3. Coba tanya: "Halo, apa itu SMP Integral Hidayatullah?"
4. Tunggu response dari AI

### Test API Langsung:

Buka Postman atau curl:

```bash
curl -X POST http://localhost/kiro/backend/api/chat.php \
  -H "Content-Type: application/json" \
  -d '{"message":"Bagaimana cara mendaftar?"}'
```

Response:
```json
{
  "success": true,
  "message": "Untuk mendaftar di SMP Integral Hidayatullah Kebumen..."
}
```

## 🐛 Troubleshooting

### Chatbot tidak muncul?

1. Cek browser console (F12) untuk error
2. Pastikan file `js/chatbot.js` dan `css/chatbot.css` ter-load
3. Clear cache browser (Ctrl + Shift + Delete)

### AI tidak merespon?

1. Cek koneksi internet (Groq API butuh internet)
2. Cek API key masih valid
3. Buka `backend/api/chat.php` di browser untuk cek error
4. Pastikan PHP curl extension aktif

### Error "Failed to get response from AI"?

1. API key mungkin expired atau invalid
2. Groq API sedang down
3. Rate limit exceeded (terlalu banyak request)

### Cara cek PHP curl extension:

Buat file `test-curl.php`:
```php
<?php
if (function_exists('curl_version')) {
    echo "✅ cURL is enabled";
    print_r(curl_version());
} else {
    echo "❌ cURL is NOT enabled";
}
?>
```

Buka: `http://localhost/kiro/test-curl.php`

## 💡 Tips

1. **Pertanyaan spesifik** akan mendapat jawaban lebih baik
2. **Gunakan Bahasa Indonesia** untuk hasil optimal
3. **Chatbot tersedia 24/7** tanpa perlu operator manusia
4. **History chat** tidak disimpan (privacy)

## 🔄 Update System Prompt

Jika ingin mengubah cara AI menjawab, edit file:
```
backend/config/groq.php
```

Ubah bagian `SYSTEM_PROMPT`:
```php
define('SYSTEM_PROMPT', 'Kamu adalah asisten virtual...');
```

Contoh custom prompt:
```php
define('SYSTEM_PROMPT', 'Kamu adalah asisten virtual SMP Integral Hidayatullah Kebumen. 
Informasi penting:
- Biaya pendaftaran: Rp 500.000
- Biaya SPP: Rp 1.500.000/bulan
- Program unggulan: Tahfidz, Bahasa Arab & Inggris
- Kontak: 081391359126
Jawab dengan ramah dan informatif.');
```

## 📊 Monitoring Usage

Groq API memiliki dashboard untuk monitoring:
- Jumlah request
- Token usage
- Response time

Login ke: https://console.groq.com

## 🎓 Integrasi dengan Database

Untuk jawaban yang lebih akurat, bisa integrasikan dengan database:

1. Ambil data dari database (informasi, kontak, dll)
2. Tambahkan ke system prompt
3. AI akan jawab berdasarkan data real

Contoh di `backend/api/chat.php`:
```php
// Ambil data dari database
require_once '../config/database.php';
$conn = getConnection();
$stmt = $conn->query("SELECT * FROM kontak LIMIT 1");
$kontak = $stmt->fetch(PDO::FETCH_ASSOC);

// Tambahkan ke context
$contextInfo = "Informasi Kontak: 
- WhatsApp: {$kontak['no_whatsapp']}
- Email: {$kontak['email']}
- Instagram: {$kontak['instagram']}";

// Gabungkan dengan system prompt
$systemPrompt = SYSTEM_PROMPT . "\n\n" . $contextInfo;
```

## 🌟 Fitur Lanjutan (Opsional)

Bisa ditambahkan:
- Chat history (simpan percakapan)
- Multi-language support
- Voice input/output
- Sentiment analysis
- Admin dashboard untuk monitoring chat
- Integration dengan WhatsApp Business API

---

Selamat menggunakan AI Assistant! 🚀

Jika ada pertanyaan, hubungi developer atau baca dokumentasi Groq API:
https://console.groq.com/docs

