# Panduan Lengkap Website SMP Integral Hidayatullah Kebumen

## 📁 Struktur Folder

```
website-smp/
├── index.html              # Halaman utama
├── profil.html            # Halaman profil sekolah
├── informasi.html         # Halaman berita/informasi
├── kontak.html            # Halaman kontak
├── pendaftaran.html       # Halaman pendaftaran siswa
│
├── admin/                 # Folder halaman admin
│   ├── login.html        # Login admin
│   ├── dashboard.html    # Dashboard admin
│   └── manage.html       # Kelola konten
│
├── css/
│   └── style.css         # File CSS utama
│
├── js/
│   └── script.js         # File JavaScript
│
├── assets/
│   └── images/           # SIMPAN SEMUA FOTO DI SINI
│       ├── hero/         # Foto untuk carousel home
│       ├── profil/       # Foto profil sekolah
│       ├── informasi/    # Foto berita
│       ├── logo/         # Logo sekolah
│       └── uploads/      # Foto yang diupload admin
│
└── backend/              # Folder backend PHP
    ├── config/
    │   └── database.php  # Konfigurasi database
    ├── models/           # Model untuk database
    │   ├── InformasiModel.php
    │   └── PendaftaranModel.php
    ├── controllers/      # Controller untuk logika
    │   ├── AdminController.php
    │   └── InformasiController.php
    ├── api/              # API endpoint
    │   ├── informasi.php
    │   └── auth.php
    └── database/
        └── schema.sql    # Script database
```

## 🎨 Warna Website

Warna utama: **#007c92** (Biru Tosca/Cyan)
- Primary: #007c92
- Secondary: #009bb3
- Accent: #ffc107 (Kuning)

## 📸 Cara Menambahkan Foto

### 1. Simpan foto di folder yang sesuai:
- **Foto carousel home** → `assets/images/hero/`
  - Contoh: hero-1.jpg, hero-2.jpg, hero-3.jpg
  
- **Foto profil sekolah** → `assets/images/profil/`
  - Contoh: sejarah.jpg, lab-komputer.jpg, perpustakaan.jpg
  
- **Foto berita** → `assets/images/informasi/`
  - Contoh: berita-1.jpg, berita-2.jpg
  
- **Logo sekolah** → `assets/images/logo/`
  - Contoh: logo.png

### 2. Ganti placeholder di HTML:
Cari kode seperti ini:
```html
<div class="placeholder-image">
    <i class="bi bi-image"></i>
    <p>Foto</p>
</div>
```

Ganti dengan:
```html
<img src="assets/images/profil/lab-komputer.jpg" alt="Lab Komputer" class="img-fluid">
```

## 🗄️ Setup Database

### 1. Install XAMPP atau WAMP
- Download XAMPP: https://www.apachefriends.org/
- Install dan jalankan Apache + MySQL

### 2. Buat Database
- Buka phpMyAdmin (http://localhost/phpmyadmin)
- Klik "New" untuk buat database baru
- Nama database: `smp_hidayatullah`
- Import file `backend/database/schema.sql`

### 3. Konfigurasi Database
Edit file `backend/config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Username MySQL
define('DB_PASS', '');              // Password MySQL (kosong untuk XAMPP)
define('DB_NAME', 'smp_hidayatullah');
```

## 🔐 Login Admin Default

- **Username**: admin
- **Password**: admin123

⚠️ **PENTING**: Ganti password setelah login pertama!

## 📋 Fitur Halaman Admin

### Dashboard
- Statistik pendaftar
- Daftar pendaftar terbaru
- Quick actions

### Kelola Konten
Admin bisa:
- ✅ Tambah informasi/berita baru
- ✅ Edit informasi yang sudah ada
- ✅ Hapus informasi
- ✅ Upload foto untuk setiap informasi
- ✅ Ubah status (draft/published)

### Kelola Profil Sekolah
- Edit visi & misi
- Edit program unggulan
- Tambah/edit fasilitas
- Tambah/edit data guru

### Verifikasi Pendaftaran
- Lihat daftar pendaftar
- Verifikasi bukti pembayaran
- Approve/reject pendaftaran

## 🔄 Alur Pendaftaran Siswa (7 Tahap)

1. **Daftar Akun** - User buat akun dengan email & password
2. **Notifikasi WA** - Sistem kirim notifikasi otomatis ke WhatsApp
3. **Upload Bukti Bayar** - User upload bukti transfer
4. **Menunggu Verifikasi** - Admin cek bukti bayar
5. **Admin Verifikasi** - Admin approve/reject
6. **Isi Formulir** - User isi data diri lengkap
7. **Jadwal Observasi** - User pilih jadwal observasi
8. **Pengumuman** - Admin umumkan hasil seleksi

## 🚀 Cara Menjalankan Website

### Development dengan Laragon (Recommended! ✅)
1. Download & Install Laragon: https://laragon.org/download/
2. Jalankan Laragon, klik "Start All"
3. Klik kanan icon Laragon → Quick app → Open www folder
4. Copy folder website ke dalam folder `www`
5. Buka browser: `http://localhost/nama-folder/`

### Development dengan XAMPP (Alternatif)
1. Install XAMPP: https://www.apachefriends.org/
2. Copy folder website ke `C:\xampp\htdocs\smp-website\`
3. Jalankan Apache & MySQL di XAMPP
4. Buka browser: `http://localhost/smp-website/`

### Setup Database
1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Klik "New" untuk buat database baru
3. Nama database: `smp_hidayatullah`
4. Klik tab "Import"
5. Pilih file `backend/database/schema.sql`
6. Klik "Go"

### Production (Online)
1. Beli hosting & domain
2. Upload semua file via FTP/cPanel
3. Import database via phpMyAdmin hosting
4. Update `backend/config/database.php` dengan data hosting

## 📱 Integrasi WhatsApp

Untuk notifikasi WhatsApp otomatis, kamu perlu:
1. Daftar WhatsApp Business API
2. Atau gunakan layanan seperti:
   - Fonnte (https://fonnte.com)
   - Wablas (https://wablas.com)
   - Twilio (https://www.twilio.com)

## 🔧 Teknologi yang Digunakan

- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Icons**: Bootstrap Icons

## 📞 Update Kontak

Kontak sudah diupdate:
- **WhatsApp**: 0813-9135-9126
- **Instagram**: @smpintegralhidayatullahkebumen
- **Alamat**: https://maps.app.goo.gl/qS4oiAkwiqF4B3kXA

### Floating WhatsApp Button ✅
Sudah ada tombol WhatsApp mengapung di pojok kanan bawah setiap halaman!
- Warna hijau WhatsApp (#25d366)
- Animasi pulse yang menarik perhatian
- Klik langsung chat ke nomor WA sekolah
- Responsive di mobile & desktop

## ❓ Troubleshooting

### Error "Connection failed"
- Pastikan MySQL sudah jalan di XAMPP
- Cek username & password di `database.php`

### Foto tidak muncul
- Cek path foto sudah benar
- Pastikan file foto ada di folder `assets/images/`

### Admin tidak bisa login
- Pastikan database sudah diimport
- Cek tabel `admin` ada data

## 📚 Belajar Lebih Lanjut

- **PHP**: https://www.php.net/manual/en/
- **MySQL**: https://dev.mysql.com/doc/
- **Bootstrap**: https://getbootstrap.com/docs/
- **JavaScript**: https://developer.mozilla.org/en-US/docs/Web/JavaScript

---

Semoga membantu! Kalau ada yang bingung, tanya aja bro! 🚀
