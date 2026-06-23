<?php 
include 'config/koneksi.php';
include 'includes/header.php'; 

if (isset($_POST['kirim_pesan'])) {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);
    $tgl   = date('Y-m-d H:i:s');

    mysqli_query($koneksi, "INSERT INTO contact (nama, email, pesan, tanggal) VALUES ('$nama', '$email', '$pesan', '$tgl')");
    header("Location: contact.php?status=terkirim");
    exit;
}
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-bold py-3 text-center">Hubungi MindVibe.co.id</div>
            <div class="card-body bg-white p-4 border rounded-bottom">
                <?php if(isset($_GET['status']) && $_GET['status'] == 'terkirim'): ?>
                    <div class="alert alert-success">Pesan Anda berhasil dikirim ke admin! Terima kasih.</div>
                <?php endif; ?>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama Anda">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Isi Pesan / Pertanyaan</label>
                        <textarea name="pesan" class="form-control" rows="5" required placeholder="Tuliskan pesan Anda di sini..."></textarea>
                    </div>
                    <button type="submit" name="kirim_pesan" class="btn btn-warning w-100 fw-bold text-dark shadow-sm">Kirim Pesan Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>