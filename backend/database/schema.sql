-- Database untuk SMP Integral Hidayatullah Kebumen

CREATE DATABASE IF NOT EXISTS smp_hidayatullah;
USE smp_hidayatullah;

-- Tabel Admin
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Informasi/Berita
CREATE TABLE informasi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    kategori ENUM('pengumuman', 'prestasi', 'kegiatan') NOT NULL,
    konten TEXT NOT NULL,
    foto VARCHAR(255),
    status ENUM('draft', 'published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Pendaftaran
CREATE TABLE pendaftaran (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    no_whatsapp VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    status_tahap INT DEFAULT 1,
    bukti_bayar VARCHAR(255),
    status_verifikasi ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Data Diri Siswa (Tahap 6)
CREATE TABLE data_siswa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pendaftaran_id INT NOT NULL,
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L', 'P'),
    alamat TEXT,
    nama_ayah VARCHAR(100),
    nama_ibu VARCHAR(100),
    pekerjaan_ayah VARCHAR(100),
    pekerjaan_ibu VARCHAR(100),
    no_telp_ortu VARCHAR(20),
    asal_sekolah VARCHAR(100),
    FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran(id)
);

-- Tabel Jadwal Observasi
CREATE TABLE jadwal_observasi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tanggal DATE NOT NULL,
    waktu TIME NOT NULL,
    kuota INT DEFAULT 10,
    terisi INT DEFAULT 0
);

-- Tabel Booking Observasi
CREATE TABLE booking_observasi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pendaftaran_id INT NOT NULL,
    jadwal_id INT NOT NULL,
    status ENUM('pending', 'confirmed', 'completed') DEFAULT 'pending',
    FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran(id),
    FOREIGN KEY (jadwal_id) REFERENCES jadwal_observasi(id)
);

-- Tabel Hasil Seleksi
CREATE TABLE hasil_seleksi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pendaftaran_id INT NOT NULL,
    status ENUM('diterima', 'ditolak', 'cadangan') NOT NULL,
    catatan TEXT,
    tanggal_pengumuman DATE,
    FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran(id)
);

-- Tabel Konten Profil (untuk edit visi, misi, dll)
CREATE TABLE konten_profil (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section VARCHAR(50) NOT NULL,
    konten TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Kontak
CREATE TABLE kontak (
    id INT PRIMARY KEY AUTO_INCREMENT,
    alamat TEXT,
    no_whatsapp VARCHAR(20),
    instagram VARCHAR(100),
    email VARCHAR(100),
    maps_embed TEXT
);

-- Insert data admin default (password: admin123)
-- Password sudah di-hash dengan bcrypt
INSERT INTO admin (username, password, nama) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- Insert data kontak default
INSERT INTO kontak (alamat, no_whatsapp, instagram, email) VALUES 
('Jl. Contoh No. 123, Kebumen, Jawa Tengah', '081391359126', '@smpintegralhidayatullahkebumen', 'info@smpih-kebumen.sch.id');
