<?php
require_once '../models/InformasiModel.php';

class InformasiController {
    private $model;
    
    public function __construct() {
        $this->model = new InformasiModel();
    }
    
    // Tampilkan semua informasi
    public function index() {
        return $this->model->getAll();
    }
    
    // Tampilkan detail informasi
    public function show($id) {
        return $this->model->getById($id);
    }
    
    // Tambah informasi baru
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle upload foto
            $foto = null;
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
                $foto = $this->uploadFoto($_FILES['foto']);
            }
            
            $data = [
                'judul' => $_POST['judul'],
                'kategori' => $_POST['kategori'],
                'konten' => $_POST['konten'],
                'foto' => $foto,
                'status' => $_POST['status'] ?? 'draft'
            ];
            
            if ($this->model->create($data)) {
                return ['success' => true, 'message' => 'Informasi berhasil ditambahkan'];
            }
            return ['success' => false, 'message' => 'Gagal menambahkan informasi'];
        }
    }
    
    // Update informasi
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $existing = $this->model->getById($id);
            
            // Handle upload foto baru
            $foto = $existing['foto'];
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
                $foto = $this->uploadFoto($_FILES['foto']);
                // Hapus foto lama jika ada
                if ($existing['foto'] && file_exists('../../assets/images/uploads/' . $existing['foto'])) {
                    unlink('../../assets/images/uploads/' . $existing['foto']);
                }
            }
            
            $data = [
                'judul' => $_POST['judul'],
                'kategori' => $_POST['kategori'],
                'konten' => $_POST['konten'],
                'foto' => $foto,
                'status' => $_POST['status'] ?? 'draft'
            ];
            
            if ($this->model->update($id, $data)) {
                return ['success' => true, 'message' => 'Informasi berhasil diupdate'];
            }
            return ['success' => false, 'message' => 'Gagal mengupdate informasi'];
        }
    }
    
    // Hapus informasi
    public function delete($id) {
        $existing = $this->model->getById($id);
        
        // Hapus foto jika ada
        if ($existing['foto'] && file_exists('../../assets/images/uploads/' . $existing['foto'])) {
            unlink('../../assets/images/uploads/' . $existing['foto']);
        }
        
        if ($this->model->delete($id)) {
            return ['success' => true, 'message' => 'Informasi berhasil dihapus'];
        }
        return ['success' => false, 'message' => 'Gagal menghapus informasi'];
    }
    
    // Helper function untuk upload foto
    private function uploadFoto($file) {
        $targetDir = "../../assets/images/uploads/";
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $newFileName = uniqid() . '.' . $fileExtension;
        $targetFile = $targetDir . $newFileName;
        
        // Validasi tipe file
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($fileExtension, $allowedTypes)) {
            return null;
        }
        
        // Validasi ukuran file (max 5MB)
        if ($file['size'] > 5000000) {
            return null;
        }
        
        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return $newFileName;
        }
        
        return null;
    }
}
?>
