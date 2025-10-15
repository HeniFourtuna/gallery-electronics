<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "upload/" . basename($gambar);

    if (move_uploaded_file($tmp, $folder)) {
        mysqli_query($koneksi, "INSERT INTO produk (nama, harga, stok, deskripsi, gambar)
                                VALUES ('$nama', '$harga', '$stok', '$deskripsi', '$gambar')");
        echo "<script>alert('Produk berhasil ditambahkan!'); window.location='dashboard.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal upload gambar!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-4 text-center text-gray-700">Tambah Produk</h2>

        <form action="" method="POST" enctype="multipart/form-data">
            <label class="block mb-2 font-medium">Nama Produk</label>
            <input type="text" name="nama" required class="w-full border px-3 py-2 rounded mb-4 focus:ring-2 focus:ring-blue-400">

            <label class="block mb-2 font-medium">Harga</label>
            <input type="number" name="harga" required class="w-full border px-3 py-2 rounded mb-4 focus:ring-2 focus:ring-blue-400">

            <label class="block mb-2 font-medium">Deskripsi</label>
            <textarea name="deskripsi" required class="w-full border px-3 py-2 rounded mb-4 focus:ring-2 focus:ring-blue-400"></textarea>

            <label class="block mb-2 font-medium">Stok</label>
            <input type="number" name="stok" required class="w-full border px-3 py-2 rounded mb-4 focus:ring-2 focus:ring-blue-400">

            <label class="block mb-2 font-medium">Gambar</label>
            <input type="file" name="gambar" required class="border p-2 w-full rounded mb-4">

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg w-full hover:bg-blue-700 transition">Simpan</button>
            <a href="dashboard.php" class="block text-center mt-3 text-gray-600 hover:text-gray-900">Batal</a>
        </form>
    </div>
</body>
</html>
