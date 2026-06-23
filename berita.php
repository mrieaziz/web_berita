<?php 
include 'config/koneksi.php';
include 'includes/header.php'; 

$query = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC");
?>

<div class="row">
    <div class="col-md-12 text-center mb-4">
        <h2 class="fw-bold">Berita & Artikel Terbaru</h2>
        <hr class="w-25 mx-auto">
    </div>

    <?php if (mysqli_num_rows($query) == 0) : ?>
        <div class="col-12 text-center">
            <p class="text-muted bg-white py-4 rounded border shadow-sm">Belum ada berita yang diterbitkan.</p>
        </div>
    <?php endif; ?>

    <?php while($row = mysqli_fetch_assoc($query)) : ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-dark"><?= $row['judul']; ?></h5>
                    <h6 class="card-subtitle mb-3 text-muted"><small>📅 <?= date('d M Y', strtotime($row['tanggal'])); ?></small></h6>
                    <p class="card-text text-secondary"><?= substr($row['isi_berita'], 0, 120); ?>...</p>
                </div>
                <div class="card-footer bg-transparent border-top-0 pb-3">
                    <button class="btn btn-outline-primary btn-sm w-100">Baca Selengkapnya</button>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>