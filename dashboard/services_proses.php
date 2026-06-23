<?php
session_start(); if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include '../config/koneksi.php';

if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_layanan']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    mysqli_query($koneksi, "INSERT INTO services (nama_layanan, deskripsi) VALUES ('$nama', '$deskripsi')");
    header("Location: services_proses.php"); exit;
}
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id']; mysqli_query($koneksi, "DELETE FROM services WHERE id='$id'");
    header("Location: services_proses.php"); exit;
}
$data_all = mysqli_query($koneksi, "SELECT * FROM services ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container-fluid"><div class="row">
    <main class="p-5 bg-light min-vh-100 col-md-10 ms-auto">
        <h2 class="fw-bold">Kelola Layanan Jasa (Anggota 3)</h2><hr>
        <a href="index.php" class="btn btn-secondary mb-3">&larr; Kembali</a>
        <div class="card p-4 mb-4"><form action="" method="POST">
            <div class="mb-3"><label class="form-label fw-semibold">Nama Layanan</label><input type="text" name="nama_layanan" class="form-control" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Deskripsi Jasa</label><textarea name="deskripsi" class="form-control" rows="3" required></textarea></div>
            <button type="submit" name="tambah" class="btn btn-primary">Tambah Layanan</button>
        </form></div>
        <table class="table table-striped bg-white border">
            <thead class="table-dark"><tr><th>No</th><th>Layanan</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $no=1; while($r=mysqli_fetch_assoc($data_all)): ?>
                <tr><td><?= $no++; ?></td><td><?= $r['nama_layanan']; ?></td><td><?= $r['deskripsi']; ?></td><td><a href="services_proses.php?aksi=hapus&id=<?= $r['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a></td></tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div></div>
</body></html>