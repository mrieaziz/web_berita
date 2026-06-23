<?php
session_start();
$_SESSION = [];
session_unset();
session_destroy();

// Mundur 1 folder untuk kembali ke halaman utama publik
header("Location: ../index.php");
exit;