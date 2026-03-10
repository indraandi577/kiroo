<?php
require_once '../config/database.php';

class PendaftaranModel {
    private $conn;
    
    public function __construct() {
        $this->conn = getConnection();
    }
    
    // Daftar akun baru (Tahap 1)
    public function register($data) {
        $sql = "INSERT INTO pendaftaran (nama_lengkap, email, no_whatsapp, password) 
                VALUES (:nama, :email, :wa, :password)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nama', $data['nama_lengkap']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':wa', $data['no_whatsapp']);
        
        // Hash password
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->bindParam(':password', $hashedPassword);
        
        return $stmt->execute();
    }
    
    // Login
    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM pendaftaran WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    
    // Upload bukti bayar (Tahap 3)
    public function uploadBuktiBayar($id, $filename) {
        $stmt = $this->conn->prepare("UPDATE pendaftaran SET bukti_bayar = :file WHERE id = :id");
        $stmt->bindParam(':file', $filename);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Verifikasi pembayaran oleh admin (Tahap 5)
    public function verifikasiPembayaran($id, $status) {
        $stmt = $this->conn->prepare("UPDATE pendaftaran SET status_verifikasi = :status, status_tahap = 6 WHERE id = :id");
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Ambil semua pendaftar
    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM pendaftaran ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Ambil pendaftar berdasarkan ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM pendaftaran WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Update status tahap
    public function updateTahap($id, $tahap) {
        $stmt = $this->conn->prepare("UPDATE pendaftaran SET status_tahap = :tahap WHERE id = :id");
        $stmt->bindParam(':tahap', $tahap);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
