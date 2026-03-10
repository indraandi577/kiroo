<?php
echo "<h2>Test Koneksi Database</h2>";

require_once 'backend/config/database.php';

try {
    $conn = getConnection();
    echo "<p style='color: green;'>✅ Koneksi database berhasil!</p>";
    
    // Cek tabel admin
    $stmt = $conn->query("SELECT COUNT(*) as total FROM admin");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>Jumlah admin: " . $result['total'] . "</p>";
    
    // Tampilkan data admin
    $stmt = $conn->query("SELECT id, username, nama FROM admin");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Data Admin:</h3>";
    foreach($admins as $admin) {
        echo "<p>ID: {$admin['id']}, Username: {$admin['username']}, Nama: {$admin['nama']}</p>";
    }
    
} catch(Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
