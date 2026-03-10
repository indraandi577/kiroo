# Cara Login Admin - Troubleshooting

## ❌ Tidak Bisa Login?

Ikuti langkah-langkah ini:

## 🔧 Langkah 1: Test Koneksi Database

Buka di browser:
```
http://localhost/nama-folder/admin/test-db.php
```

File ini akan mengecek:
- ✅ Koneksi database berhasil atau tidak
- ✅ Tabel admin ada atau tidak
- ✅ Data admin ada atau tidak

### Jika Muncul Error:

#### Error: "Connection failed"
**Penyebab**: Database belum dibuat atau MySQL belum jalan

**Solusi**:
1. Buka Laragon
2. Klik "Start All" (pastikan MySQL jalan - lampu hijau)
3. Buka phpMyAdmin: http://localhost/phpmyadmin
4. Buat database baru: `smp_hidayatullah`
5. Klik tab "Import"
6. Pilih file: `backend/database/schema.sql`
7. Klik "Go"
8. Refresh test-db.php

#### Error: "Table 'admin' doesn't exist"
**Penyebab**: Schema.sql belum diimport

**Solusi**:
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Pilih database `smp_hidayatullah`
3. Klik tab "Import"
4. Pilih file: `backend/database/schema.sql`
5. Klik "Go"
6. Refresh test-db.php

## 🔧 Langkah 2: Buat/Reset Admin

Jika test-db.php berhasil tapi tetap tidak bisa login, jalankan:

```
http://localhost/nama-folder/admin/create-admin.php
```

File ini akan:
- ✅ Membuat akun admin baru (jika belum ada)
- ✅ Reset password admin (jika sudah ada)

Setelah berhasil, akan muncul:
```
✅ Admin baru berhasil dibuat!

Kredensial Login:
Username: admin
Password: admin123
```

⚠️ **PENTING**: Hapus file `create-admin.php` setelah selesai untuk keamanan!

## 🔧 Langkah 3: Login

Sekarang coba login lagi:

```
http://localhost/nama-folder/admin/login.html
```

**Kredensial**:
- Username: `admin`
- Password: `admin123`

## 🐛 Masih Tidak Bisa?

### Cek 1: Pastikan URL Benar
```
✅ BENAR: http://localhost/nama-folder/admin/login.html
❌ SALAH: http://localhost/admin/login.html
```

### Cek 2: Pastikan File database.php Benar
Buka file: `backend/config/database.php`

Pastikan isinya:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Kosong untuk Laragon default
define('DB_NAME', 'smp_hidayatullah');
```

### Cek 3: Pastikan PHP Session Aktif
Buka file: `C:\laragon\bin\php\php-8.x.x\php.ini`

Cari baris:
```
session.save_path = "C:/laragon/tmp"
```

Pastikan folder `C:\laragon\tmp` ada.

### Cek 4: Clear Browser Cache
Tekan `Ctrl + Shift + Delete` dan hapus cache browser.

## 📝 Checklist Lengkap

Sebelum login, pastikan:

- [ ] Laragon sudah jalan (Apache & MySQL hijau)
- [ ] Database `smp_hidayatullah` sudah dibuat
- [ ] File `schema.sql` sudah diimport
- [ ] Test-db.php menunjukkan "✅ Koneksi database berhasil"
- [ ] Test-db.php menunjukkan ada data admin
- [ ] URL login benar: `http://localhost/nama-folder/admin/login.html`
- [ ] Username: `admin` (huruf kecil semua)
- [ ] Password: `admin123` (huruf kecil semua)

## 🎯 Quick Fix

Jika masih bingung, jalankan urutan ini:

1. **Buka Laragon** → Start All
2. **Buka phpMyAdmin** → http://localhost/phpmyadmin
3. **Buat database** → `smp_hidayatullah`
4. **Import schema** → `backend/database/schema.sql`
5. **Jalankan** → http://localhost/nama-folder/admin/create-admin.php
6. **Login** → http://localhost/nama-folder/admin/login.html
   - Username: `admin`
   - Password: `admin123`

## 💡 Tips

- Gunakan browser Incognito/Private untuk test login
- Jangan gunakan huruf besar di username/password
- Pastikan tidak ada spasi di awal/akhir username/password

## 📞 Masih Error?

Cek error message:
- "Username atau password salah" → Password tidak match, jalankan create-admin.php
- "Connection failed" → Database belum dibuat atau MySQL mati
- "Table doesn't exist" → Schema belum diimport
- Redirect ke login.html terus → Session PHP bermasalah

---

Semoga berhasil bro! 🚀
