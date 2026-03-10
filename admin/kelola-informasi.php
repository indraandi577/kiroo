<?php
session_start();
require_once '../backend/config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.html');
    exit();
}

$conn = getConnection();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM informasi WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    header('Location: kelola-informasi.php?success=delete');
    exit();
}

// Ambil semua informasi
$stmt = $conn->query("SELECT * FROM informasi ORDER BY created_at DESC");
$informasiList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Informasi</title>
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
                    <h2>Kelola Informasi</h2>
                    <a href="tambah-informasi.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Informasi
                    </a>
                </div>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php 
                        if ($_GET['success'] == 'add') echo 'Informasi berhasil ditambahkan!';
                        if ($_GET['success'] == 'edit') echo 'Informasi berhasil diupdate!';
                        if ($_GET['success'] == 'delete') echo 'Informasi berhasil dihapus!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($informasiList) > 0): ?>
                                        <?php foreach ($informasiList as $index => $info): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td><?php echo htmlspecialchars($info['judul']); ?></td>
                                            <td>
                                                <?php 
                                                $badgeClass = 'bg-primary';
                                                if ($info['kategori'] == 'prestasi') $badgeClass = 'bg-success';
                                                if ($info['kategori'] == 'kegiatan') $badgeClass = 'bg-info';
                                                ?>
                                                <span class="badge <?php echo $badgeClass; ?>">
                                                    <?php echo ucfirst($info['kategori']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($info['status'] == 'published'): ?>
                                                    <span class="badge bg-success">Published</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Draft</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($info['created_at'])); ?></td>
                                            <td>
                                                <a href="edit-informasi.php?id=<?php echo $info['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="kelola-informasi.php?delete=<?php echo $info['id']; ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Yakin ingin menghapus?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">Belum ada informasi</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
