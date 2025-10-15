<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Electronics</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <nav class="bg-white shadow-md py-4">
        <div class="container mx-auto flex justify-between items-center px-4">
            <h1 class="text-2xl font-bold text-blue-600">GE</h1>
            <a href="admin/login.php" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                Login Admin
            </a>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <h2 class="text-3xl font-semibold mb-8 text-center text-gray-700">Daftar Produk</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php
            $query = "SELECT * FROM produk";
            $result = mysqli_query($koneksi, $query);

            while ($row = mysqli_fetch_assoc($result)) {
                $gambarPath = !empty($row['gambar']) ? "admin/upload/" . $row['gambar'] : "img/default.jpg";
            ?>
                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
                    <img src="<?= $gambarPath; ?>" alt="<?= htmlspecialchars($row['nama']); ?>" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($row['nama']); ?></h3>
                        <p class="text-blue-600 font-bold mt-1 mb-2">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                        <p class="text-sm text-gray-600 h-16 overflow-hidden"><?= htmlspecialchars($row['deskripsi']); ?></p>
                        <p class="mt-2 text-xs text-gray-500">Stok: <?= $row['stok']; ?></p>
                        <form method="POST" action="pelanggan/tambahkeranjang.php">
                            <input type="hidden" name="id_produk" value="<?= $row['id'] ?>">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg mt-3 hover:bg-blue-700 w-full">
                            Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="mt-8 text-center">
        <a href="pelanggan/loginpelanggan.php" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Login Pelanggan</a>
        <a href="pelanggan/register.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 ml-2">Daftar</a>
    </div>


    <footer class="bg-white mt-10 py-4 shadow-inner text-center text-gray-500 text-sm">
        &copy; <?= date('Y'); ?> Gallery Electronics. All rights reserved.
    </footer>
</body>
</html>
