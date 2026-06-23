<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

// Menghitung jumlah data tiruan atau dinamis untuk indikator statistik dashboard
$count_berita    = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM berita"));
$count_services  = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM services"));
$count_portfolio = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM portfolio"));
$count_contact   = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM contact"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Premium Admin Panel - MindVibe.co.id</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Hubungkan ke CSS Terpisah (Mundur 1 Folder) -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        
        <!-- SIDEBAR NAVIGASI PREMIUM (KIRI) -->
        <nav class="col-md-3 col-lg-2 d-md-block admin-sidebar min-vh-100 p-3 text-white sticky-top">
            <div class="text-center my-3">
                <h4 class="text-warning fw-black mb-1">MindVibe</h4>
                <span class="badge bg-secondary opacity-75" style="font-size: 0.7rem; letter-spacing: 1px;">ADMIN PANEL</span>
            </div>
            <hr class="border-secondary opacity-25">
            
            <ul class="nav flex-column gap-2 mt-4">
                <li><a class="nav-link admin-nav-link active" href="index.php">📊 Dashboard Status</a></li>
                <li><a class="nav-link admin-nav-link" href="profile_proses.php">🏛️ Kelola Profile (A1)</a></li>
                <li><a class="nav-link admin-nav-link" href="berita_proses.php">📰 Kelola Berita (A2)</a></li>
                <li><a class="nav-link admin-nav-link" href="services_proses.php">⚙️ Kelola Services (A3)</a></li>
                <li><a class="nav-link admin-nav-link" href="portfolio_proses.php">💼 Kelola Portfolio (A4)</a></li>
                <li><a class="nav-link admin-nav-link" href="contact_proses.php">📥 Pesan Masuk (A5)</a></li>
                <li><hr class="border-secondary opacity-25"></li>
                <li><a class="nav-link text-danger fw-bold" href="logout.php" onclick="return confirm('Apakah Anda ingin keluar sistem?')">🚪 Sign Out</a></li>
            </ul>
        </nav>

        <!-- AREA KONTEN UTAMA (KANAN) -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            
            <!-- TOP HEADER GREETING -->
            <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
                <div>
                    <h1 class="h2 fw-bold text-dark mb-0">Dashboard Ringkasan Konten</h1>
                    <p class="text-muted small mb-0">Selamat datang kembali, <strong><?= $_SESSION['username']; ?></strong>. Berikut adalah ringkasan performa web Anda.</p>
                </div>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="../index.php" target="_blank" class="btn btn-sm btn-outline-primary fw-semibold px-3 py-2">👁️ Lihat Website Publik</a>
                </div>
            </div>

            <!-- ROW 1: METRICS ANALYTICS CARDS (Indikator Jumlah Data 5 Anggota) -->
            <div class="row g-3 mb-4">
                <!-- Status Berita (Anggota 2) -->
                <div class="col-6 col-lg-3">
                    <div class="metric-card shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted small fw-bold uppercase">Total Berita</span>
                            <span class="fs-4">📰</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-2"><?= $count_berita; ?></h2>
                        <div class="progress-bar-custom"><div class="progress-fill-primary"></div></div>
                    </div>
                </div>
                <!-- Status Services (Anggota 3) -->
                <div class="col-6 col-lg-3">
                    <div class="metric-card shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted small fw-bold uppercase">Total Layanan</span>
                            <span class="fs-4">⚙️</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-2"><?= $count_services; ?></h2>
                        <div class="progress-bar-custom"><div class="progress-fill-warning"></div></div>
                    </div>
                </div>
                <!-- Status Portfolio (Anggota 4) -->
                <div class="col-6 col-lg-3">
                    <div class="metric-card shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted small fw-bold uppercase">Total Portfolio</span>
                            <span class="fs-4">💼</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-2"><?= $count_portfolio; ?></h2>
                        <div class="progress-bar-custom"><div class="progress-fill-success"></div></div>
                    </div>
                </div>
                <!-- Status Contact Masuk (Anggota 5) -->
                <div class="col-6 col-lg-3">
                    <div class="metric-card shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted small fw-bold uppercase">Pesan Masuk</span>
                            <span class="fs-4">📥</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-2"><?= $count_contact; ?></h2>
                        <div class="progress-bar-custom"><div class="progress-fill-primary"></div></div>
                    </div>
                </div>
            </div>

            <!-- ROW 2: DETAIL DATA STRUKTUR & INFORMASI KELOMPOK -->
            <div class="row g-4">
                <!-- Sisi Kiri: Log Status Penilaian Pembagian Tugas -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <h5 class="fw-bold text-dark mb-3">📋 Matriks Pembagian Tugas Kelompok</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th>Modul Kerja</th>
                                        <th>Pelaksana</th>
                                        <th>Status Database</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>01. Profil Perusahaan</strong></td>
                                        <td><span class="text-secondary fw-medium">Anggota 1</span></td>
                                        <td><span class="badge bg-success-subtle text-success">Connected (Tabel: profile)</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>02. Pusat Berita & Informasi</strong></td>
                                        <td><span class="text-secondary fw-medium">Anggota 2</span></td>
                                        <td><span class="badge bg-success-subtle text-success">Connected (Tabel: berita)</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>03. Katalog Services/Jasa</strong></td>
                                        <td><span class="text-secondary fw-medium">Anggota 3</span></td>
                                        <td><span class="badge bg-success-subtle text-success">Connected (Tabel: services)</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>04. Dokumentasi Portfolio</strong></td>
                                        <td><span class="text-secondary fw-medium">Anggota 4</span></td>
                                        <td><span class="badge bg-success-subtle text-success">Connected (Tabel: portfolio)</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>05. Inbox Integrasi Kontak</strong></td>
                                        <td><span class="text-secondary fw-medium">Anggota 5</span></td>
                                        <td><span class="badge bg-success-subtle text-success">Connected (Tabel: contact)</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Sisi Kanan: Spesifikasi Server & Keamanan -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                        <h5 class="fw-bold text-dark mb-3">🖥️ Spesifikasi Sistem & Server</h5>
                        <ul class="list-group list-group-flush" style="font-size: 0.85rem;">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                <span class="text-muted">Environment Server</span>
                                <span class="fw-bold text-dark">Localhost (XAMPP Engine)</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                <span class="text-muted">Database Engine</span>
                                <span class="fw-bold text-dark">MySQL / MariaDB</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                <span class="text-muted">Session Authentication</span>
                                <span class="badge bg-dark">Enabled (Secure)</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                <span class="text-muted">Tahun Anggaran Proyek</span>
                                <span class="fw-bold text-primary">2026</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>