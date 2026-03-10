# Website SMP Integral Hidayatullah Kebumen

Website sekolah dengan warna **#007c92** (biru tosca/cyan)

## ✅ Fitur Terbaru

- 🎨 Warna #007c92 (biru tosca)
- 📱 Floating WhatsApp button di semua halaman
- 📍 Google Maps terintegrasi
- 📞 Kontak lengkap (WA, IG, Alamat)
- 💬 Klik WA langsung chat ke 081291359126

## 🚀 Cara Pakai dengan Laragon

### Quick Start:
1. Install Laragon: https://laragon.org/download/
2. Start Laragon (klik "Start All")
3. Copy folder ini ke `C:\laragon\www\`
4. Buka phpMyAdmin, buat database `smp_hidayatullah`
5. Import file `backend/database/schema.sql`
6. Buka browser: `http://localhost/nama-folder/`

📖 **Baca panduan lengkap**: `CARA_PAKAI_LARAGON.md`

## 📸 Cara Simpan Foto

### Foto Hero (Carousel Home) - PENTING! 🎯
Simpan 3 foto di `assets/images/hero/`:
- `hero-1.jpg` - Foto utama (1920x1080 px)
- `hero-2.jpg` - Foto kedua (1920x1080 px)
- `hero-3.jpg` - Foto ketiga (1920x1080 px)

**Efek yang diterapkan:**
- ✅ Foto tampil full screen
- ✅ Overlay gradasi biru tosca (#007c92) transparan
- ✅ Foto tetap terlihat di balik overlay
- ✅ Animasi zoom in smooth

📖 **Tutorial lengkap**: `CARA_GANTI_FOTO_HERO.md`

### Foto Lainnya
Simpan foto di folder `assets/images/`:
```
assets/images/
├── hero/         → hero-1.jpg, hero-2.jpg, hero-3.jpg (WAJIB!)
├── profil/       → gedung.jpg, lab-komputer.jpg, perpustakaan.jpg
├── informasi/    → berita-1.jpg, berita-2.jpg
├── logo/         → logo.png
└── uploads/      → (untuk admin)
```

Ganti placeholder di HTML:
```html
<!-- Dari ini -->
<div class="placeholder-image">...</div>

<!-- Jadi ini -->
<img src="assets/images/profil/gedung.jpg" alt="Gedung" class="img-fluid">
```

## 📞 Kontak

- **WhatsApp**: 0813-9135-9126
- **Instagram**: @smpintegralhidayatullahkebumen
- **Maps**: https://maps.app.goo.gl/qS4oiAkwiqF4B3kXA

## 🔐 Login Admin

URL: `http://localhost/nama-folder/admin/login.html`
- Username: `admin`
- Password: `admin123`

## 📁 Struktur Backend

```
backend/
├── database/schema.sql          ← Import ini ke database
├── config/database.php          ← Setting koneksi
├── models/                      ← Model (CRUD database)
├── controllers/                 ← Logic bisnis
└── api/                         ← API endpoint
```

## 🎨 Warna Tema

- Primary: #007c92 (Biru Tosca)
- Secondary: #009bb3
- Accent: #ffc107 (Kuning)

## 📖 Dokumentasi Lengkap

- `CARA_PAKAI_LARAGON.md` - Tutorial Laragon step-by-step
- `PANDUAN_LENGKAP.md` - Panduan lengkap semua fitur

---

Butuh bantuan? Tanya aja bro! 🚀
