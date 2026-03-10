<?php
session_start();
require_once '../backend/config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.html');
    exit();
}

$conn = getConnection();
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: kelola-informasi.php');
    exit();
}

// Ambil data informasi
$stmt = $conn->prepare("SELECT * FROM informasi WHERE id = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();
$info = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$info) {
    header('Location: kelola-informasi.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $konten = $_POST['konten'];
    $status = $_POST['status'];
    $foto = $info['foto'];
    
    // Handle upload foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $targetDir = "../assets/images/uploads/";
        $fileExtension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $newFileName = uniqid() . '.' . $fileExtension;
        $targetFile = $targetDir . $newFileName;
        
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile)) {
            // Hapus foto lama
            if ($info['foto'] && file_exists($targetDir . $info['foto'])) {
                unlink($targetDir . $info['foto']);
            }
            $foto = $newFileName;
        }
    }
    
    $stmt = $conn->prepare("UPDATE informasi SET judul = :judul, kategori = :kategori, konten = :konten, foto = :foto, status = :status WHERE id = :id");
    $stmt->bindParam(':judul', $judul);
    $stmt->bindParam(':kategori', $kategori);
    $stmt->bindParam(':konten', $konten);
    $stmt->bindParam(':foto', $foto);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        header('Location: kelola-informasi.php?success=edit');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Informasi</title>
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
                    <h2>Edit Informasi</h2>
                    <a href="kelola-informasi.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Judul</label>
                                <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($info['judul']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select" required>
                                    <option value="pengumuman" <?php echo $info['kategori'] == 'pengumuman' ? 'selected' : ''; ?>>Pengumuman</option>
                                    <option value="prestasi" <?php echo $info['kategori'] == 'prestasi' ? 'selected' : ''; ?>>Prestasi</option>
                                    <option value="kegiatan" <?php echo $info['kategori'] == 'kegiatan' ? 'selected' : ''; ?>>Kegiatan</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Foto Saat Ini</label>
                                <?php if ($info['foto']): ?>
                                    <div class="mb-2">
                                        <img src="../assets/images/uploads/<?php echo $info['foto']; ?>" alt="Foto" style="max-width: 200px;" class="img-thumbnail">
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted">Belum ada foto</p>
                                <?php endif; ?>
                                <label class="form-label">Upload Foto Baru (opsional)</label>
                                <input type="file" name="foto" class="form-control" accept="image/*">
                                <small class="text-muted">Format: JPG, PNG. Max 2MB. Kosongkan jika tidak ingin mengganti foto.</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Konten</label>
                                <textarea name="konten" class="form-control" rows="8" required><?php echo htmlspecialchars($info['konten']); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="draft" <?php echo $info['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                                    <option value="published" <?php echo $info['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update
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
