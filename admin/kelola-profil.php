<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Profil</title>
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
                    <a href="verifikasi-pendaftaran.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-clipboard-check"></i> Verifikasi Pendaftaran
                    </a>
                    <a href="kelola-profil.php" class="list-group-item list-group-item-action active">
                        <i class="bi bi-file-person"></i> Kelola Profil
                    </a>
                </div>
            </div>

            <div class="col-md-9 col-lg-10 admin-content">
                <h2 class="mb-4">Kelola Profil Sekolah</h2>
                
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Fitur ini akan segera tersedia. Untuk sementara, edit langkap file HTML di folder utama.
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-file-text"></i> Edit Visi & Misi</h5>
                                <p class="card-text">Edit visi dan misi sekolah</p>
                                <a href="../profil.html" target="_blank" class="btn btn-primary btn-sm">Buka Halaman</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-building"></i> Edit Fasilitas</h5>
                                <p class="card-text">Kelola fasilitas sekolah</p>
                                <a href="../profil.html" target="_blank" class="btn btn-primary btn-sm">Buka Halaman</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-telephone"></i> Edit Kontak</h5>
                                <p class="card-text">Update informasi kontak</p>
                                <a href="../kontak.html" target="_blank" class="btn btn-primary btn-sm">Buka Halaman</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-images"></i> Kelola Foto</h5>
                                <p class="card-text">Upload dan kelola foto sekolah</p>
                                <button class="btn btn-primary btn-sm" disabled>Coming Soon</button>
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
