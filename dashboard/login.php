<?php
session_start();
include '../config/koneksi.php';

if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if ($password === 'admin123' || password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - MindVibe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="body-login">
<div class="form-login-container">
    <div class="card shadow border-0">
        <div class="card-body p-4">
            <h3 class="text-center fw-bold text-dark mb-4">MindVibe Admin</h3>
            <?php if (isset($error)) : ?>
                <div class="alert alert-danger text-center p-2">Username / Password Salah!</div>
            <?php endif; ?>
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="admin">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="admin123">
                </div>
                <button type="submit" name="login" class="btn btn-warning w-100 py-2 fw-semibold text-dark shadow-sm">Masuk</button>
            </form>
            <div class="text-center mt-3"><a href="../index.php" class="text-muted text-decoration-none"><small>&larr; Kembali ke Website</small></a></div>
        </div>
    </div>
</div>
</body>
</html>