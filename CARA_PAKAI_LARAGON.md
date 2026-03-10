# Cara Menggunakan Laragon untuk Website SMP

## 🎯 Kenapa Laragon?

Laragon lebih bagus dari XAMPP karena:
- ✅ Lebih ringan dan cepat
- ✅ Lebih modern dan mudah digunakan
- ✅ Auto virtual host (bisa pakai domain lokal)
- ✅ Support banyak versi PHP
- ✅ Built-in terminal yang powerful

## 📥 Install Laragon

1. Download Laragon: https://laragon.org/download/
2. Pilih versi "Laragon Full" (sudah include PHP, MySQL, Apache)
3. Install seperti biasa (Next, Next, Finish)
4. Jalankan Laragon

## 🚀 Setup Website

### Langkah 1: Start Laragon
1. Buka aplikasi Laragon
2. Klik tombol "Start All" (atau tekan Ctrl+Alt+S)
3. Tunggu sampai Apache & MySQL jalan (lampu hijau)

### Langkah 2: Copy Website ke Folder Laragon
1. Klik kanan icon Laragon di system tray
2. Pilih "Quick app" → "Open www folder"
3. Copy folder website kamu ke dalam folder `www`
4. Misal: `C:\laragon\www\smp-website\`

### Langkah 3: Buat Database
1. Klik kanan icon Laragon → Database → Open phpMyAdmin
2. Atau buka browser: `http://localhost/phpmyadmin`
3. Klik "New" untuk buat database baru
4. Nama database: `smp_hidayatullah`
5. Klik "Create"

### Langkah 4: Import Database
1. Klik database `smp_hidayatullah` yang baru dibuat
2. Klik tab "Import"
3. Klik "Choose File"
4. Pilih file `backend/database/schema.sql`
5. Scroll ke bawah, klik "Go"
6. Tunggu sampai selesai (muncul pesan sukses)

### Langkah 5: Buka Website
1. Buka browser (Chrome/Firefox/Edge)
2. Ketik: `http://localhost/smp-website/`
3. Website sudah jalan! 🎉

## 🔧 Konfigurasi Database

Edit file `backend/config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Kosong untuk Laragon default
define('DB_NAME', 'smp_hidayatullah');
```

## 🎨 Cara Ganti Foto

### 1. Simpan foto di folder yang benar:
```
assets/images/
├── hero/         ← hero-1.jpg, hero-2.jpg, hero-3.jpg
├── profil/       ← sejarah.jpg, lab-komputer.jpg
├── informasi/    ← berita-1.jpg, berita-2.jpg
├── logo/         ← logo.png
└── uploads/      ← (untuk admin upload)
```

### 2. Edit HTML untuk ganti placeholder:

**Contoh di index.html:**
Cari kode ini:
```html
<div class="placeholder-image">
    <i class="bi bi-image"></i>
    <p>Foto Sekolah</p>
</div>
```

Ganti dengan:
```html
<img src="assets/images/profil/gedung-sekolah.jpg" 
     alt="Gedung Sekolah" 
     class="img-fluid rounded">
```

**Contoh di profil.html untuk fasilitas:**
```html
<div class="card">
    <img src="assets/images/profil/lab-komputer.jpg" 
         alt="Lab Komputer" 
         class="card-img-top">
    <div class="card-body">
        <h5>Laboratorium Komputer</h5>
        <p>Dilengkapi dengan komputer modern</p>
    </div>
</div>
```

## 📱 Fitur Floating WhatsApp

Sudah otomatis ada di semua halaman! Tombol hijau di pojok kanan bawah.

Fitur:
- ✅ Animasi pulse yang menarik
- ✅ Klik langsung chat ke WA: 081291359126
- ✅ Responsive di mobile & desktop
- ✅ Pesan otomatis sudah diset

## 🔐 Login Admin

Akses: `http://localhost/smp-website/admin/login.html`

- Username: `admin`
- Password: `admin123`

## 🐛 Troubleshooting

### Error "Connection failed"
- Pastikan MySQL sudah jalan di Laragon (lampu hijau)
- Cek file `backend/config/database.php`

### Foto tidak muncul
- Cek path foto: `assets/images/folder/nama-file.jpg`
- Pastikan file foto ada di folder yang benar
- Cek huruf besar/kecil (case sensitive)

### Website tidak bisa dibuka
- Pastikan Apache sudah jalan di Laragon
- Cek URL: `http://localhost/nama-folder/`
- Restart Laragon (Stop All → Start All)

### Database error
- Pastikan database `smp_hidayatullah` sudah dibuat
- Pastikan file `schema.sql` sudah diimport
- Cek username & password di `database.php`

## 💡 Tips & Trik

### 1. Buat Virtual Host (Domain Lokal)
Klik kanan Laragon → Quick app → Configuration → Auto Virtual Hosts
Website bisa diakses: `http://smp-website.test`

### 2. Buka Terminal
Klik kanan Laragon → Terminal
Bisa jalankan command PHP, MySQL, dll

### 3. Ganti Versi PHP
Klik kanan Laragon → PHP → Version → Pilih versi

### 4. Backup Database
phpMyAdmin → Export → Go
Simpan file .sql untuk backup

## 📚 Next Steps

1. ✅ Ganti semua placeholder foto dengan foto asli
2. ✅ Test semua halaman
3. ✅ Test form pendaftaran
4. ✅ Test login admin
5. ✅ Tambah konten di halaman informasi
6. ✅ Customize sesuai kebutuhan

---

Semangat bro! Kalau ada yang bingung, tanya aja! 🚀
