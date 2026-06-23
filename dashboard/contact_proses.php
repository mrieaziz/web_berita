<?php
session_start(); if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include '../config/koneksi.php';

if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id']; mysqli_query($koneksi, "DELETE FROM contact WHERE id='$id'");
    header("Location: contact_proses.php"); exit;
}
$data_all = mysqli_query($koneksi, "SELECT * FROM contact ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container-fluid"><div class="row">
    <main class="p-5 bg-light min-vh-100 col-md-10 ms-auto">
        <h2 class="fw-bold">Pesan Masuk Klien (Anggota 5)</h2><hr>
        <a href="index.php" class="btn btn-secondary mb-3">&larr; Kembali</a>
        <table class="table table-striped bg-white border">
            <thead class="table-dark"><tr><th>No</th><th>Nama</th><th>Email</th><th>Pesan</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php if(mysqli_num_rows($data_all) == 0): ?><tr><td colspan="5" class="text-center text-muted">Belum ada pesan.</td></tr><?php endif; ?>
                <?php $no=1; while($r=mysqli_fetch_assoc($data_all)): ?>
                <tr><td><?= $no++; ?></td><td><?= $r['nama']; ?></td><td><?= $r['email']; ?></td><td><?= $r['pesan']; ?></td><td><a href="contact_proses.php?aksi=hapus&id=<?= $r['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pesan?')">Hapus</a></td></tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div></div>
</body></html>