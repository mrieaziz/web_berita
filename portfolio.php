<?php 
include 'config/koneksi.php';
include 'includes/header.php'; 

$query = mysqli_query($koneksi, "SELECT * FROM portfolio ORDER BY id DESC");
?>
<div class="row">
    <div class="col-md-12 text-center mb-4">
        <h2 class="fw-bold">Portfolio Proyek</h2>
        <hr class="w-25 mx-auto">
    </div>
    <?php if (mysqli_num_rows($query) == 0) : ?>
        <div class="col-12 text-center"><p class="text-muted bg-white py-4 rounded border shadow-sm">Belum ada karya portfolio.</p></div>
    <?php endif; ?>
    <?php while($row = mysqli_fetch_assoc($query)) : ?>
        <div class="col-md-6 mb-4">
            <div class="p-4 bg-white rounded shadow-sm border h-100">
                <span class="badge bg-primary mb-2"><?= $row['kategori']; ?></span>
                <h4 class="fw-bold text-dark"><?= $row['nama_proyek']; ?></h4>
                <p class="text-secondary"><?= nl2br($row['deskripsi']); ?></p>
            </div>
        </div>
    <?php endwhile; ?>
</div>
<?php include 'includes/footer.php'; ?>