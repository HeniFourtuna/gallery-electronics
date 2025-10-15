<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8 text-gray-800">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-blue-600">Dashboard Admin</h1>
        <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</a>
    </div>

    <a href="tambah.php" class="bg-blue-600 text-white px-4 py-2 rounded mb-6 inline-block hover:bg-blue-700 transition">+ Tambah Produk</a>

    <div class="overflow-x-auto bg-white shadow-md rounded-xl">
        <table class="w-full border-collapse">
            <thead class="bg-blue-50">
                <tr>
                    <th class="p-3 text-left">Gambar</th>
                    <th class="p-3 text-left">Nama Produk</th>
                    <th class="p-3 text-left">Harga</th>
                    <th class="p-3 text-left">Stok</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3"><img src="upload/<?= htmlspecialchars($row['gambar']); ?>" width="60" class="rounded-md"></td>
                        <td class="p-3"><?= htmlspecialchars($row['nama']); ?></td>
                        <td class="p-3 font-medium text-blue-600">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['stok']); ?></td>
                        <td class="p-3">
                            <a href="edit.php?id=<?= $row['id'] ?>" class="text-blue-600 hover:underline">Edit</a>
                            <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin hapus produk ini?')" class="text-red-500 hover:underline ml-4">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
