<?php
// File untuk test koneksi database
// Jalankan untuk cek apakah database sudah benar

echo "<h2>Test Koneksi Database</h2>";

try {
    require_once '../backend/config/database.php';
    $conn = getConnection();
    
    echo "✅ <strong>Koneksi database berhasil!</strong><br><br>";
    
    // Cek tabel admin
    echo "<h3>Cek Tabel Admin:</h3>";
    $stmt = $conn->query("SELECT * FROM admin");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($admins) > 0) {
        echo "✅ Tabel admin ada. Jumlah admin: " . count($admins) . "<br>";
        foreach ($admins as $admin) {
            echo "- Username: <strong>" . $admin['username'] . "</strong>, Nama: " . $admin['nama'] . "<br>";
        }
    } else {
        echo "⚠️ Tabel admin kosong. Jalankan <a href='create-admin.php'>create-admin.php</a> untuk membuat admin.<br>";
    }
    
    echo "<br><h3>Cek Tabel Lainnya:</h3>";
    
    // Cek tabel informasi
    $stmt = $conn->query("SELECT COUNT(*) as total FROM informasi");
    $total = $stmt->fetch()['total'];
    echo "✅ Tabel informasi: " . $total . " data<br>";
    
    // Cek tabel pendaftaran
    $stmt = $conn->query("SELECT COUNT(*) as total FROM pendaftaran");
    $total = $stmt->fetch()['total'];
    echo "✅ Tabel pendaftaran: " . $total . " data<br>";
    
    echo "<br><hr>";
    echo "<a href='create-admin.php'>Buat/Reset Admin</a> | ";
    echo "<a href='login.html'>Login</a>";
    
} catch (Exception $e) {
    echo "❌ <strong>Error:</strong> " . $e->getMessage() . "<br><br>";
    
    echo "<h3>Kemungkinan Masalah:</h3>";
    echo "<ol>";
    echo "<li>Database <strong>smp_hidayatullah</strong> belum dibuat</li>";
    echo "<li>File <strong>backend/database/schema.sql</strong> belum diimport</li>";
    echo "<li>Username/password database salah di <strong>backend/config/database.php</strong></li>";
    echo "<li>MySQL belum jalan di Laragon</li>";
    echo "</ol>";
    
    echo "<h3>Solusi:</h3>";
    echo "<ol>";
    echo "<li>Buka Laragon, pastikan MySQL jalan (lampu hijau)</li>";
    echo "<li>Buka phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>";
    echo "<li>Buat database baru: <strong>smp_hidayatullah</strong></li>";
    echo "<li>Import file: <strong>backend/database/schema.sql</strong></li>";
    echo "<li>Refresh halaman ini</li>";
    echo "</ol>";
}
?>
