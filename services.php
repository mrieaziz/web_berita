<?php 
include 'config/koneksi.php';
include 'includes/header.php'; 

$query = mysqli_query($koneksi, "SELECT * FROM services ORDER BY id DESC");
?>
<div class="row">
    <div class="col-md-12 text-center mb-4">
        <h2 class="fw-bold">Layanan / Jasa Kami</h2>
        <hr class="w-25 mx-auto">
    </div>
    <?php if (mysqli_num_rows($query) == 0) : ?>
        <div class="col-12 text-center"><p class="text-muted bg-white py-4 rounded border shadow-sm">Belum ada data layanan.</p></div>
    <?php endif; ?>
    <?php while($row = mysqli_fetch_assoc($query)) : ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 card-service">
                <div class="card-body bg-white rounded-top">
                    <h5 class="card-title fw-bold text-dark"><?= $row['nama_layanan']; ?></h5>
                    <p class="card-text text-secondary"><?= nl2br($row['deskripsi']); ?></p>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>
<?php include 'includes/footer.php'; ?>