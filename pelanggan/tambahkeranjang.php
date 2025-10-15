<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['pelanggan'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

$id_pelanggan = $_SESSION['pelanggan']['id'];
$id_produk = $_POST['id_produk'];

// cek apakah produk sudah ada di keranjang
$cek = mysqli_query($koneksi, "SELECT * FROM keranjang WHERE id_pelanggan='$id_pelanggan' AND id_produk='$id_produk'");
if (mysqli_num_rows($cek) > 0) {
    mysqli_query($koneksi, "UPDATE keranjang SET jumlah = jumlah + 1 WHERE id_pelanggan='$id_pelanggan' AND id_produk='$id_produk'");
} else {
    mysqli_query($koneksi, "INSERT INTO keranjang (id_pelanggan, id_produk, jumlah) VALUES ('$id_pelanggan', '$id_produk', 1)");
}

header("Location: keranjang.php");
exit;
?>
