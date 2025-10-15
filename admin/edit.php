<?php
session_start();
include "../koneksi.php";
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "upload/" . $gambar);
        $sql = "UPDATE produk SET nama='$nama', harga='$harga', stok='$stok', deskripsi='$deskripsi', gambar='$gambar' WHERE id=$id";
    } else {
        $sql = "UPDATE produk SET nama='$nama', harga='$harga', stok='$stok', deskripsi='$deskripsi' WHERE id=$id";
    }

    mysqli_query($koneksi, $sql);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-4 text-center text-gray-700">Edit Produk</h2>

        <form action="" method="POST" enctype="multipart/form-data">
            <label class="block mb-2 font-medium">Nama Produk</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required class="w-full border px-3 py-2 rounded mb-4 focus:ring-2 focus:ring-blue-400">

            <label class="block mb-2 font-medium">Harga</label>
            <input type="number" name="harga" value="<?= $row['harga']; ?>" required class="w-full border px-3 py-2 rounded mb-4 focus:ring-2 focus:ring-blue-400">

            <label class="block mb-2 font-medium">Deskripsi</label>
            <textarea name="deskripsi" required class="w-full border px-3 py-2 rounded mb-4 focus:ring-2 focus:ring-blue-400"><?= htmlspecialchars($row['deskripsi']); ?></textarea>

            <label class="block mb-2 font-medium">Stok</label>
            <input type="number" name="stok" value="<?= $row['stok']; ?>" required class="w-full border px-3 py-2 rounded mb-4 focus:ring-2 focus:ring-blue-400">

            <p class="font-medium mb-1">Gambar Saat Ini:</p>
            <img src="upload/<?= $row['gambar']; ?>" width="100" class="rounded mb-3 border">
            <input type="file" name="gambar" class="border p-2 w-full rounded mb-4">

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg w-full hover:bg-blue-700 transition">Update</button>
            <a href="dashboard.php" class="block text-center mt-3 text-gray-600 hover:text-gray-900">Batal</a>
        </form>
    </div>
</body>
</html>
