# Panduan Admin Panel - SMP Integral Hidayatullah Kebumen

## 🔐 Login Admin

### URL Login:
```
http://localhost/nama-folder/admin/login.html
```

### Kredensial Default:
- **Username**: admin
- **Password**: admin123

⚠️ **PENTING**: Ganti password setelah login pertama!

## 📊 Dashboard

Setelah login, kamu akan masuk ke dashboard yang menampilkan:

### Statistik Real-time:
- ✅ **Total Pendaftar** - Jumlah semua pendaftar
- ✅ **Terverifikasi** - Pendaftar yang sudah diverifikasi
- ✅ **Menunggu Verifikasi** - Pendaftar yang perlu ditindaklanjuti
- ✅ **Total Informasi** - Jumlah berita/artikel

### Tabel Pendaftar Terbaru:
- Menampilkan 10 pendaftar terbaru
- Status verifikasi (Menunggu/Terverifikasi/Ditolak)
- Tombol aksi untuk detail dan verifikasi

## 📰 Kelola Informasi (CRUD Lengkap)

### Fitur:
- ✅ **Tambah** informasi/berita baru
- ✅ **Edit** informasi yang sudah ada
- ✅ **Hapus** informasi
- ✅ **Upload foto** untuk setiap informasi
- ✅ **Status** (Draft/Published)

### Cara Tambah Informasi:

1. Klik menu "Kelola Informasi"
2. Klik tombol "Tambah Informasi"
3. Isi form:
   - **Judul**: Judul berita/informasi
   - **Kategori**: Pilih (Pengumuman/Prestasi/Kegiatan)
   - **Upload Foto**: Pilih foto (JPG/PNG, max 2MB)
   - **Konten**: Isi berita lengkap
   - **Status**: Draft (belum tampil) atau Published (tampil di website)
4. Klik "Simpan"

### Cara Edit Informasi:

1. Di halaman "Kelola Informasi"
2. Klik tombol **Edit** (icon pensil) pada informasi yang ingin diedit
3. Ubah data yang diperlukan
4. Klik "Update"

### Cara Hapus Informasi:

1. Di halaman "Kelola Informasi"
2. Klik tombol **Hapus** (icon tempat sampah)
3. Konfirmasi penghapusan
4. Informasi akan terhapus permanen

## ✅ Verifikasi Pendaftaran

### Fitur:
- ✅ Lihat semua pendaftar
- ✅ Filter berdasarkan status (Semua/Menunggu/Terverifikasi/Ditolak)
- ✅ Lihat detail pendaftar
- ✅ Verifikasi (Terima/Tolak) pendaftaran
- ✅ Hapus pendaftar
- ✅ Link WhatsApp langsung ke nomor pendaftar

### Cara Verifikasi Pendaftar:

1. Klik menu "Verifikasi Pendaftaran"
2. Klik filter "Menunggu" untuk lihat yang perlu diverifikasi
3. Klik tombol **Detail** (icon mata) untuk lihat info lengkap
4. Klik tombol **Verifikasi** (icon centang hijau)
5. Pilih status:
   - **Terima** - Pendaftar diterima
   - **Tolak** - Pendaftar ditolak
6. Klik "Simpan"

### Filter Pendaftar:

- **Semua** - Tampilkan semua pendaftar
- **Menunggu** - Hanya yang belum diverifikasi
- **Terverifikasi** - Hanya yang sudah diterima
- **Ditolak** - Hanya yang ditolak

### Kontak Pendaftar:

Klik nomor WhatsApp di tabel untuk langsung chat ke pendaftar.

## 📝 Kelola Profil Sekolah

Menu ini untuk edit:
- Visi & Misi
- Fasilitas sekolah
- Kontak sekolah
- Foto-foto

*Catatan: Untuk sementara edit langsung di file HTML. Fitur CRUD profil akan ditambahkan nanti.*

## 🚪 Logout

Klik tombol "Logout" di pojok kanan atas untuk keluar dari admin panel.

## 📱 Responsive

Admin panel bisa diakses dari:
- ✅ Desktop/Laptop
- ✅ Tablet
- ✅ Mobile (dengan menu sidebar yang bisa di-collapse)

## 🔒 Keamanan

### Session Management:
- Login menggunakan session PHP
- Auto logout jika tidak ada aktivitas
- Password di-hash dengan bcrypt

### Proteksi Halaman:
- Semua halaman admin dilindungi
- Jika belum login, akan redirect ke halaman login

### Upload File:
- Validasi tipe file (hanya JPG, PNG)
- Validasi ukuran file (max 2MB)
- Nama file di-random untuk keamanan

## 💡 Tips & Trik

### 1. Kelola Informasi Efektif:
- Gunakan status "Draft" untuk informasi yang belum siap dipublikasi
- Gunakan kategori yang tepat untuk memudahkan filter
- Upload foto dengan resolusi bagus tapi ukuran kecil (compress dulu)

### 2. Verifikasi Pendaftar:
- Cek detail pendaftar sebelum verifikasi
- Gunakan filter untuk fokus pada yang perlu ditindaklanjuti
- Hubungi via WhatsApp jika ada yang perlu dikonfirmasi

### 3. Upload Foto:
- Compress foto dulu di https://tinypng.com
- Gunakan nama file yang deskriptif
- Foto landscape lebih bagus untuk berita

## ⚠️ Troubleshooting

### Tidak bisa login?
- Cek username & password (case sensitive)
- Pastikan database sudah diimport
- Cek tabel `admin` ada data

### Foto tidak terupload?
- Cek ukuran file (max 2MB)
- Cek format file (hanya JPG, PNG)
- Cek folder `assets/images/uploads/` ada dan writable

### Error "Session expired"?
- Login ulang
- Cek setting PHP session

### Data tidak muncul?
- Refresh browser (Ctrl + F5)
- Cek koneksi database
- Cek data di phpMyAdmin

## 📊 Statistik Dashboard

Dashboard menampilkan data real-time dari database:
- Otomatis update setiap kali halaman di-refresh
- Persentase terverifikasi dihitung otomatis
- Pendaftar terbaru diurutkan berdasarkan tanggal

## 🎯 Workflow Admin

### Workflow Harian:
1. Login ke admin panel
2. Cek dashboard untuk overview
3. Verifikasi pendaftar baru (jika ada)
4. Tambah/update informasi sekolah
5. Logout

### Workflow Verifikasi Pendaftaran:
1. Pendaftar daftar via website
2. Admin dapat notifikasi (cek dashboard)
3. Admin cek detail pendaftar
4. Admin verifikasi (Terima/Tolak)
5. Pendaftar dapat notifikasi via WhatsApp (otomatis)

## 📞 Bantuan

Jika ada masalah atau pertanyaan:
1. Baca panduan ini dulu
2. Cek file `PANDUAN_LENGKAP.md`
3. Tanya ke developer

---

Semoga membantu! Admin panel sudah siap digunakan! 🚀
