<?php
// File ini untuk membuat akun admin baru
// Jalankan sekali saja, lalu hapus file ini untuk keamanan

require_once '../backend/config/database.php';

try {
    $conn = getConnection();
    
    // Data admin
    $username = 'admin';
    $password = 'admin123';
    $nama = 'Administrator';
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Cek apakah admin sudah ada
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        // Update password yang sudah ada
        $stmt = $conn->prepare("UPDATE admin SET password = :password WHERE username = :username");
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        echo "✅ Password admin berhasil diupdate!<br>";
    } else {
        // Insert admin baru
        $stmt = $conn->prepare("INSERT INTO admin (username, password, nama) VALUES (:username, :password, :nama)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':nama', $nama);
        $stmt->execute();
        echo "✅ Admin baru berhasil dibuat!<br>";
    }
    
    echo "<br><strong>Kredensial Login:</strong><br>";
    echo "Username: <strong>admin</strong><br>";
    echo "Password: <strong>admin123</strong><br>";
    echo "<br><a href='login.html'>Login Sekarang</a><br>";
    echo "<br><hr>";
    echo "⚠️ <strong>PENTING:</strong> Hapus file ini (create-admin.php) setelah selesai untuk keamanan!";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
    echo "<br><br>Pastikan database sudah dibuat dan schema.sql sudah diimport!";
}
?>
