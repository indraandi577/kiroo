<?php
session_start();
require_once '../config/database.php';

class AdminController {
    private $conn;
    
    public function __construct() {
        $this->conn = getConnection();
    }
    
    // Login admin
    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM admin WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            return ['success' => true, 'message' => 'Login berhasil'];
        }
        
        return ['success' => false, 'message' => 'Username atau password salah'];
    }
    
    // Logout admin
    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Logout berhasil'];
    }
    
    // Cek apakah admin sudah login
    public function isLoggedIn() {
        return isset($_SESSION['admin_id']);
    }
    
    // Middleware untuk proteksi halaman admin
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.html');
            exit();
        }
    }
}
?>
