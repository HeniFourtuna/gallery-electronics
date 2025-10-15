<?php
session_start();
include "../koneksi.php";
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM produk WHERE id=$id");
header("Location: dashboard.php");
exit;
?>
