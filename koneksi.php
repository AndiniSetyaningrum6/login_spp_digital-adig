<?php
$koneksi = mysqli_connect("localhost", "root", "", "spp_digital");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
