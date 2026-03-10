<?php
session_start();
require_once '../backend/config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.html');
    exit();
}

$conn = getConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $konten = $_POST['konten'];
    $status = $_POST['status'];
    $foto = null;
    
    // Handle upload foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $targetDir = "../assets/images/uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        
        $fileExtension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $newFileName = uniqid() . '.' . $fileExtension;
        $targetFile = $targetDir . $newFileName;
        
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile)) {
            $foto = $newFileName;
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO informasi (judul, kategori, konten, foto, status) VALUES (:judul, :kategori, :konten, :foto, :status)");
    $stmt->bindParam(':judul', $judul);
    $stmt->bindParam(':kategori', $kategori);
    $stmt->bindParam(':konten', $konten);
    $stmt->bindParam(':foto', $foto);
    $stmt->bindParam(':status', $status);
    
    if ($stmt->execute()) {
        header('Location: kelola-informasi.php?success=add');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Informasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Admin Panel - SMP Integral Hidayatullah</a>
            <div>
                <span class="text-white me-3"><i class="bi bi-person-circle"></i> <?php echo $_SESSION['admin_nama']; ?></span>
                <a href="logout.php" class="btn btn-sm btn-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 admin-sidebar p-0">
                <div class="list-group list-group-flush">
                    <a href="dashboard.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="kelola-informasi.php" class="list-group-item list-group-item-action active">
                        <i class="bi bi-newspaper"></i> Kelola Informasi
                    </a>
                    <a href="verifikasi-pendaftaran.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-clipboard-check"></i> Verifikasi Pendaftaran
                    </a>
                    <a href="kelola-profil.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-file-person"></i> Kelola Profil
                    </a>
                </div>
            </div>

            <div class="col-md-9 col-lg-10 admin-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Tambah Informasi Baru</h2>
                    <a href="kelola-informasi.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Judul</label>
                                <input type="text" name="judul" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select" required>
                                    <option value="pengumuman">Pengumuman</option>
                                    <option value="prestasi">Prestasi</option>
                                    <option value="kegiatan">Kegiatan</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Upload Foto</label>
                                <input type="file" name="foto" class="form-control" accept="image/*">
                                <small class="text-muted">Format: JPG, PNG. Max 2MB</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Konten</label>
                                <textarea name="konten" class="form-control" rows="8" required></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
