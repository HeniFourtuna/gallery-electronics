<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['pelanggan'])) {
    header("Location: login.php");
    exit;
}

$id_pelanggan = $_SESSION['pelanggan']['id'];

// Hapus item dari keranjang
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM keranjang WHERE id='$id'");
}

// Ambil data keranjang
$query = "SELECT k.id, p.nama, p.harga, p.gambar, k.jumlah 
          FROM keranjang k 
          JOIN produk p ON k.id_produk = p.id 
          WHERE k.id_pelanggan = '$id_pelanggan'";
$result = mysqli_query($koneksi, $query);
$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen p-8">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-3xl font-bold text-center text-blue-600 mb-6">🛒 Keranjang Belanja</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">Produk</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Jumlah</th>
                        <th class="p-3">Subtotal</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): 
                        $subtotal = $row['harga'] * $row['jumlah'];
                        $total += $subtotal;
                    ?>
                    <tr class="border-b">
                        <td class="p-3 flex items-center gap-3">
                            <img src="../admin/upload/<?= $row['gambar'] ?>" width="60" class="rounded">
                            <?= htmlspecialchars($row['nama']) ?>
                        </td>
                        <td class="p-3">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td class="p-3"><?= $row['jumlah'] ?></td>
                        <td class="p-3">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                        <td class="p-3 text-center">
                            <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus produk ini?')" class="text-red-500 hover:underline">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div class="text-right mt-6">
                <p class="text-lg font-semibold">Total: <span class="text-blue-600">Rp <?= number_format($total, 0, ',', '.') ?></span></p>
                <a href="checkout.php" class="inline-block bg-green-600 text-white px-6 py-2 mt-3 rounded-lg hover:bg-green-700">Checkout</a>
            </div>
        <?php else: ?>
            <p class="text-center text-gray-500">Keranjang kamu masih kosong 😅</p>
        <?php endif; ?>

        <div class="text-center mt-8">
            <a href="../index.php" class="text-blue-600 hover:underline">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
