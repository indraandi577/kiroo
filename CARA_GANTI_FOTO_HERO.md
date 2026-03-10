# Cara Ganti Foto Hero di Halaman Home

## 🎯 Apa itu Foto Hero?

Foto hero adalah foto besar yang tampil di carousel (slideshow) halaman home. Ada 3 foto yang bergantian otomatis.

## 📸 Langkah-Langkah

### 1. Siapkan 3 Foto

Foto yang bagus untuk hero:
- Gedung sekolah
- Siswa belajar di kelas
- Kegiatan ekstrakurikuler
- Lab komputer/perpustakaan
- Siswa berprestasi

**Spesifikasi:**
- Ukuran: 1920x1080 px (landscape)
- Format: JPG
- Ukuran file: Max 500KB

### 2. Rename Foto

Ganti nama foto jadi:
- `hero-1.jpg`
- `hero-2.jpg`
- `hero-3.jpg`

### 3. Copy ke Folder

Copy 3 foto ke folder:
```
C:\laragon\www\nama-folder\assets\images\hero\
```

### 4. Refresh Browser

Buka website di browser, tekan `Ctrl + F5` untuk refresh paksa.

## 🎨 Tampilan Foto

Foto akan ditampilkan dengan:
- ✅ Overlay biru tosca (#007c92) transparan
- ✅ Foto tetap terlihat di balik overlay
- ✅ Text putih di tengah foto
- ✅ Efek zoom in smooth
- ✅ Auto slide setiap 5 detik

## 💡 Tips Foto yang Bagus

### DO ✅
- Foto landscape (horizontal)
- Resolusi tinggi
- Objek fokus di tengah
- Pencahayaan bagus
- Menggambarkan aktivitas sekolah

### DON'T ❌
- Foto portrait (vertikal)
- Resolusi rendah/blur
- Terlalu gelap
- Terlalu ramai (susah baca text)

## 🔧 Compress Foto (Jika Terlalu Besar)

Kalau foto lebih dari 500KB:

1. Buka https://tinypng.com
2. Upload foto
3. Download hasil compress
4. Rename sesuai kebutuhan

## 📝 Contoh Struktur Folder

```
assets/images/hero/
├── hero-1.jpg  ← Foto gedung sekolah
├── hero-2.jpg  ← Foto lab komputer
└── hero-3.jpg  ← Foto siswa berprestasi
```

## 🎬 Cara Kerja Carousel

1. Foto 1 tampil 5 detik → slide ke foto 2
2. Foto 2 tampil 5 detik → slide ke foto 3
3. Foto 3 tampil 5 detik → kembali ke foto 1
4. Loop terus

User juga bisa:
- Klik panah kiri/kanan untuk ganti foto
- Klik dot di bawah untuk pilih foto tertentu

## ⚠️ Troubleshooting

### Foto tidak muncul?
1. Cek nama file: harus `hero-1.jpg`, `hero-2.jpg`, `hero-3.jpg`
2. Cek lokasi: harus di `assets/images/hero/`
3. Cek huruf besar/kecil (case sensitive)
4. Refresh browser dengan `Ctrl + F5`

### Foto terlalu gelap?
Edit file `css/style.css`, cari `.hero-overlay` dan ubah opacity:
```css
background: linear-gradient(135deg, rgba(0, 124, 146, 0.6) 0%, rgba(0, 155, 179, 0.5) 100%);
```
Angka 0.6 dan 0.5 bisa dikurangi (misal 0.4 dan 0.3) untuk lebih terang.

### Foto terlalu terang?
Naikkan opacity jadi 0.9 dan 0.8.

### Text tidak terbaca?
Tambahkan text shadow di `css/style.css`:
```css
.hero-content h1,
.hero-content p {
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
}
```

## 🚀 Selesai!

Setelah foto diganti, carousel home akan tampil dengan foto asli sekolah yang keren! 🎉

---

Butuh bantuan? Tanya aja bro! 📸
