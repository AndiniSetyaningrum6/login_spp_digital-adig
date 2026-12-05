<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Halaman Utama - Sistem Pembayaran SPP Digital</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css">
</head>
<body style="text-align:center; font-family:Arial;">
    <a href="logout.php">Logout</a>
    <hr>

    <h3>Selamat datang, <?php echo htmlspecialchars($user['nama']); ?></h3>
    <p>Role: <?php echo htmlspecialchars($user['role']); ?></p>

    <?php if ($user['role'] === 'bendahara') { ?>
        <h4>Menu Bendahara</h4>
        <p>
            <a href="kelas.php">Data Kelas</a> |
            <a href="siswa.php">Data Siswa</a> |
            <a href="tagihan.php">Data Tagihan</a>
        </p>
    <?php } else { ?>
        <p>Halaman ini hanya dapat diakses setelah login.</p>
    <?php } ?>
</body>
</html>
