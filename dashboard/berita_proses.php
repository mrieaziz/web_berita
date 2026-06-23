<?php
session_start(); if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include '../config/koneksi.php';

if (isset($_POST['update_profile'])) {
    $sejarah = mysqli_real_escape_string($koneksi, $_POST['sejarah']);
    $visi    = mysqli_real_escape_string($koneksi, $_POST['visi']);
    $misi    = mysqli_real_escape_string($koneksi, $_POST['misi']);

    mysqli_query($koneksi, "DELETE FROM profile");
    mysqli_query($koneksi, "INSERT INTO profile (sejarah, visi, misi) VALUES ('$sejarah', '$visi', '$misi')");
    header("Location: profile_proses.php?status=sukses"); exit;
}
$query = mysqli_query($koneksi, "SELECT * FROM profile ORDER BY id DESC LIMIT 1");
$data  = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container-fluid"><div class="row">
    <main class="p-5 bg-light min-vh-100 col-md-10 ms-auto">
        <h2 class="fw-bold">Kelola Profile Perusahaan (Anggota 1)</h2><hr>
        <a href="index.php" class="btn btn-secondary mb-3">&larr; Kembali</a>
        <?php if(isset($_GET['status'])): ?><div class="alert alert-success">Profil Berhasil Diperbarui!</div><?php endif; ?>
        <form action="" method="POST" class="card p-4">
            <div class="mb-3"><label class="form-label fw-semibold">Sejarah</label><textarea class="form-control" name="sejarah" rows="4" required><?= $data['sejarah'] ?? ''; ?></textarea></div>
            <div class="mb-3"><label class="form-label fw-semibold">Visi</label><textarea class="form-control" name="visi" rows="2" required><?= $data['visi'] ?? ''; ?></textarea></div>
            <div class="mb-3"><label class="form-label fw-semibold">Misi</label><textarea class="form-control" name="misi" rows="3" required><?= $data['misi'] ?? ''; ?></textarea></div>
            <button type="submit" name="update_profile" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </main>
</div></div>
</body></html>