<?php
include 'config/koneksi.php';
include 'includes/header.php';

# Fetch the latest profile data from the database
$query = mysqli_query($koneksi, "SELECT * FROM profile ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($query);

$sejarah = $data['sejarah'] ?? "Sejarah perusahaan belum dikonfigurasi di dashboard.";
$visi = $data['visi'] ?? "Visi belum diisi.";
$misi = $data['misi'] ?? "Misi belum diisi.";
?>

<div class="row">
    <div class="col-md-12 text-center mb-4">
        <h2 class="fw-bold">Profil Perusahaan</h2>
        <hr class="w-25 mx-auto">
    </div>

    <div class="col-md-12 mb-5 profile-history-box p-4 rounded shadow-sm">
        <h3 class="text-primary fw-semibold">Sejarah Kami</h3>
        <p class="text-secondary" style="text-align: justify;"><?= nl2br($sejarah); ?></p>
    </div>

    <div class="col-md-6 mb-4">
        <div class="p-4 visi-box rounded shadow-sm h-100">
            <h3 class="text-success fw-semibold">Visi</h3>
            <p class="text-secondary"><?= nl2br($visi); ?></p>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="p-4 misi-box rounded shadow-sm h-100">
            <h3 class="text-warning fw-semibold">Misi</h3>
            <p class="text-light"><?= nl2br($misi); ?></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>