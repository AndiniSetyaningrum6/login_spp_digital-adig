<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $judul; ?> - SPP Digital</title>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        nav { background: #1f6feb; padding: 12px 20px; }
        nav a { color: #fff; text-decoration: none; margin-right: 18px; }
        nav a.keluar { float: right; margin-right: 0; }
        .isi { padding: 20px; max-width: 900px; margin: auto; }
        table.data { border-collapse: collapse; width: 100%; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid #bbb; padding: 8px; text-align: left; }
        table.data th { background: #eef2f7; }
        .form-tambah { background: #f5f7fa; padding: 14px; border-radius: 8px; }
        .form-tambah input, .form-tambah select { padding: 6px; margin: 4px 8px 4px 0; }
        .ok { background: #e0f5e0; color: #1b6e1b; padding: 8px; border-radius: 6px; }
        .error { background: #ffe0e0; color: #b00020; padding: 8px; border-radius: 6px; }
        td form { display: inline; }
        .btn-edit { background: #f0a500; color: #fff; text-decoration: none; padding: 5px 10px; border-radius: 5px; font-size: 13px; }
        .btn-hapus { background: #d62828; color: #fff; border: 0; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
<nav>
    <a href="index.php">Beranda</a>
    <a href="kelas.php">Data Kelas</a>
    <a href="siswa.php">Data Siswa</a>
    <a href="tagihan.php">Data Tagihan</a>
    <a class="keluar" href="logout.php">Logout</a>
</nav>
<div class="isi">
<h2><?php echo $judul; ?></h2>
<?php if ($pesan != "") { ?>
    <p class="<?php echo $tipe; ?>"><?php echo htmlspecialchars($pesan); ?></p>
<?php } ?>
