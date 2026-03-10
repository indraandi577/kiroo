<?php
session_start();
require_once '../backend/config/database.php';

// Cek login
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.html');
    exit();
}

$conn = getConnection();

// Hitung statistik
$totalPendaftar = $conn->query("SELECT COUNT(*) as total FROM pendaftaran")->fetch()['total'];
$terverifikasi = $conn->query("SELECT COUNT(*) as total FROM pendaftaran WHERE status_verifikasi = 'verified'")->fetch()['total'];
$menunggu = $conn->query("SELECT COUNT(*) as total FROM pendaftaran WHERE status_verifikasi = 'pending'")->fetch()['total'];
$totalInformasi = $conn->query("SELECT COUNT(*) as total FROM informasi")->fetch()['total'];

// Ambil pendaftar terbaru
$stmt = $conn->query("SELECT * FROM pendaftaran ORDER BY created_at DESC LIMIT 10");
$pendaftarTerbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
                    <a href="dashboard.php" class="list-group-item list-group-item-action active">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="kelola-informasi.php" class="list-group-item list-group-item-action">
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
                <h2 class="mb-4">Dashboard</h2>
                
                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h6>Total Pendaftar</h6>
                                <h2><?php echo $totalPendaftar; ?></h2>
                                <small><i class="bi bi-people"></i> Semua pendaftar</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h6>Terverifikasi</h6>
                                <h2><?php echo $terverifikasi; ?></h2>
                                <small><i class="bi bi-check-circle"></i> <?php echo $totalPendaftar > 0 ? round(($terverifikasi/$totalPendaftar)*100) : 0; ?>%</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h6>Menunggu Verifikasi</h6>
                                <h2><?php echo $menunggu; ?></h2>
                                <small><i class="bi bi-clock"></i> Perlu tindakan</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h6>Total Informasi</h6>
                                <h2><?php echo $totalInformasi; ?></h2>
                                <small><i class="bi bi-newspaper"></i> Artikel</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Pendaftar Terbaru</h5>
                                <a href="verifikasi-pendaftaran.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                            </div>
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
                                            <?php if (count($pendaftarTerbaru) > 0): ?>
                                                <?php foreach ($pendaftarTerbaru as $index => $pendaftar): ?>
                                                <tr>
                                                    <td><?php echo $index + 1; ?></td>
                                                    <td><?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></td>
                                                    <td><?php echo htmlspecialchars($pendaftar['email']); ?></td>
                                                    <td><?php echo htmlspecialchars($pendaftar['no_whatsapp']); ?></td>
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
                                                        <a href="verifikasi-pendaftaran.php?id=<?php echo $pendaftar['id']; ?>" class="btn btn-sm btn-info">
                                                            <i class="bi bi-eye"></i> Detail
                                                        </a>
                                                    </td>
                                                </tr>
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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
