<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['pelanggan'])) {
    header("Location: login.php");
    exit;
}

$id_pelanggan = $_SESSION['pelanggan']['id'];

$query = mysqli_query($koneksi, "SELECT * FROM keranjang WHERE id_pelanggan='$id_pelanggan'");
if (mysqli_num_rows($query) == 0) {
    echo "<script>alert('Keranjang kosong!'); window.location='keranjang.php';</script>";
    exit;
}

mysqli_query($koneksi, "INSERT INTO transaksi (id_pelanggan, total, status) VALUES ('$id_pelanggan', 0, 'Pending')");
$id_transaksi = mysqli_insert_id($koneksi);

$total = 0;
while ($item = mysqli_fetch_assoc($query)) {
    $produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id='{$item['id_produk']}'"));
    $subtotal = $produk['harga'] * $item['jumlah'];
    $total += $subtotal;

    mysqli_query($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, subtotal)
                            VALUES ('$id_transaksi', '{$item['id_produk']}', '{$item['jumlah']}', '$subtotal')");
}

mysqli_query($koneksi, "UPDATE transaksi SET total='$total' WHERE id='$id_transaksi'");

mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_pelanggan='$id_pelanggan'");

echo "<script>alert('Transaksi berhasil! Terima kasih sudah berbelanja ❤️'); window.location='../index.php';</script>";
?>
