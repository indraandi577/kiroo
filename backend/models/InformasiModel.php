<?php
require_once '../config/database.php';

class InformasiModel {
    private $conn;
    
    public function __construct() {
        $this->conn = getConnection();
    }
    
    // Ambil semua informasi
    public function getAll($limit = null) {
        $sql = "SELECT * FROM informasi WHERE status = 'published' ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT :limit";
        }
        
        $stmt = $this->conn->prepare($sql);
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Ambil informasi berdasarkan ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM informasi WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Tambah informasi baru
    public function create($data) {
        $sql = "INSERT INTO informasi (judul, kategori, konten, foto, status) 
                VALUES (:judul, :kategori, :konten, :foto, :status)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':judul', $data['judul']);
        $stmt->bindParam(':kategori', $data['kategori']);
        $stmt->bindParam(':konten', $data['konten']);
        $stmt->bindParam(':foto', $data['foto']);
        $stmt->bindParam(':status', $data['status']);
        
        return $stmt->execute();
    }
    
    // Update informasi
    public function update($id, $data) {
        $sql = "UPDATE informasi SET 
                judul = :judul, 
                kategori = :kategori, 
                konten = :konten, 
                foto = :foto, 
                status = :status 
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':judul', $data['judul']);
        $stmt->bindParam(':kategori', $data['kategori']);
        $stmt->bindParam(':konten', $data['konten']);
        $stmt->bindParam(':foto', $data['foto']);
        $stmt->bindParam(':status', $data['status']);
        
        return $stmt->execute();
    }
    
    // Hapus informasi
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM informasi WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Ambil berdasarkan kategori
    public function getByKategori($kategori) {
        $stmt = $this->conn->prepare("SELECT * FROM informasi WHERE kategori = :kategori AND status = 'published' ORDER BY created_at DESC");
        $stmt->bindParam(':kategori', $kategori);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
