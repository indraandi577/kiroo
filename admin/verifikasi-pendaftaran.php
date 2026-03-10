<?php
session_start();
require_once '../backend/config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.html');
    exit();
}

$conn = getConnection();

// Handle verifikasi
if (isset($_POST['verifikasi'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE pendaftaran SET status_verifikasi = :status WHERE id = :id");
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    header('Location: verifikasi-pendaftaran.php?success=verify');
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM pendaftaran WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    header('Location: verifikasi-pendaftaran.php?success=delete');
    exit();
}

// Filter
$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT * FROM pendaftaran";
if ($filter == 'pending') {
    $sql .= " WHERE status_verifikasi = 'pending'";
} elseif ($filter == 'verified') {
    $sql .= " WHERE status_verifikasi = 'verified'";
} elseif ($filter == 'rejected') {
    $sql .= " WHERE status_verifikasi = 'rejected'";
}
$sql .= " ORDER BY created_at DESC";

$stmt = $conn->query($sql);
$pendaftarList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pendaftaran</title>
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
                    <a href="kelola-informasi.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-newspaper"></i> Kelola Informasi
                    </a>
                    <a href="verifikasi-pendaftaran.php" class="list-group-item list-group-item-action active">
                        <i class="bi bi-clipboard-check"></i> Verifikasi Pendaftaran
                    </a>
                    <a href="kelola-profil.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-file-person"></i> Kelola Profil
                    </a>
                </div>
            </div>

            <div class="col-md-9 col-lg-10 admin-content">
                <h2 class="mb-4">Verifikasi Pendaftaran</h2>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php 
                        if ($_GET['success'] == 'verify') echo 'Status pendaftaran berhasil diupdate!';
                        if ($_GET['success'] == 'delete') echo 'Pendaftar berhasil dihapus!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Filter -->
                <div class="mb-3">
                    <div class="btn-group" role="group">
                        <a href="verifikasi-pendaftaran.php?filter=all" class="btn btn-outline-primary <?php echo $filter == 'all' ? 'active' : ''; ?>">
                            Semua
                        </a>
                        <a href="verifikasi-pendaftaran.php?filter=pending" class="btn btn-outline-warning <?php echo $filter == 'pending' ? 'active' : ''; ?>">
                            Menunggu
                        </a>
                        <a href="verifikasi-pendaftaran.php?filter=verified" class="btn btn-outline-success <?php echo $filter == 'verified' ? 'active' : ''; ?>">
                            Terverifikasi
                        </a>
                        <a href="verifikasi-pendaftaran.php?filter=rejected" class="btn btn-outline-danger <?php echo $filter == 'rejected' ? 'active' : ''; ?>">
                            Ditolak
                        </a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>WhatsApp</th>
                                        <th>Status</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($pendaftarList) > 0): ?>
                                        <?php foreach ($pendaftarList as $index => $pendaftar): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td><?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></td>
                                            <td><?php echo htmlspecialchars($pendaftar['email']); ?></td>
                                            <td>
                                                <a href="https://wa.me/62<?php echo ltrim($pendaftar['no_whatsapp'], '0'); ?>" target="_blank">
                                                    <?php echo htmlspecialchars($pendaftar['no_whatsapp']); ?>
                                                </a>
                                            </td>
                                            <td>
                                                <?php if ($pendaftar['status_verifikasi'] == 'verified'): ?>
                                                    <span class="badge bg-success">Terverifikasi</span>
                                                <?php elseif ($pendaftar['status_verifikasi'] == 'rejected'): ?>
                                                    <span class="badge bg-danger">Ditolak</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Menunggu</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($pendaftar['created_at'])); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $pendaftar['id']; ?>">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <?php if ($pendaftar['status_verifikasi'] == 'pending'): ?>
                                                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#verifyModal<?php echo $pendaftar['id']; ?>">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                                <?php endif; ?>
                                                <a href="verifikasi-pendaftaran.php?delete=<?php echo $pendaftar['id']; ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Yakin ingin menghapus?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>

                                        <!-- Detail Modal -->
                                        <div class="modal fade" id="detailModal<?php echo $pendaftar['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Detail Pendaftar</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <table class="table">
                                                            <tr>
                                                                <th>Nama</th>
                                                                <td><?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Email</th>
                                                                <td><?php echo htmlspecialchars($pendaftar['email']); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>WhatsApp</th>
                                                                <td><?php echo htmlspecialchars($pendaftar['no_whatsapp']); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Status</th>
                                                                <td>
                                                                    <?php if ($pendaftar['status_verifikasi'] == 'verified'): ?>
                                                                        <span class="badge bg-success">Terverifikasi</span>
                                                                    <?php elseif ($pendaftar['status_verifikasi'] == 'rejected'): ?>
                                                                        <span class="badge bg-danger">Ditolak</span>
                                                                    <?php else: ?>
                                                                        <span class="badge bg-warning">Menunggu</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Tanggal Daftar</th>
                                                                <td><?php echo date('d/m/Y H:i', strtotime($pendaftar['created_at'])); ?></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Verify Modal -->
                                        <div class="modal fade" id="verifyModal<?php echo $pendaftar['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Verifikasi Pendaftaran</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id" value="<?php echo $pendaftar['id']; ?>">
                                                            <p>Verifikasi pendaftaran <strong><?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></strong>?</p>
                                                            <div class="mb-3">
                                                                <label class="form-label">Status</label>
                                                                <select name="status" class="form-select" required>
                                                                    <option value="verified">Terima</option>
                                                                    <option value="rejected">Tolak</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" name="verifikasi" class="btn btn-primary">Simpan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Belum ada pendaftar</td>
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
