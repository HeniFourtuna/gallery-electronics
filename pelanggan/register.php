<?php
include '../koneksi.php';

if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    $query = "INSERT INTO pelanggan (nama, email, password, alamat, no_hp) VALUES ('$nama', '$email', '$password', '$alamat', '$no_hp')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='loginpelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal mendaftar!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Pelanggan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex justify-center items-center h-screen bg-gray-50">
    <form method="POST" class="bg-white p-6 rounded-2xl shadow-lg w-96">
        <h2 class="text-2xl font-bold text-center mb-4 text-blue-600">Daftar Akun Pelanggan</h2>

        <input type="text" name="nama" placeholder="Nama Lengkap" required class="border w-full p-2 rounded mb-3">
        <input type="email" name="email" placeholder="Email" required class="border w-full p-2 rounded mb-3">
        <input type="password" name="password" placeholder="Password" required class="border w-full p-2 rounded mb-3">
        <textarea name="alamat" placeholder="Alamat Lengkap" class="border w-full p-2 rounded mb-3"></textarea>
        <input type="text" name="no_hp" placeholder="Nomor HP" class="border w-full p-2 rounded mb-3">

        <button type="submit" name="register" class="bg-blue-600 hover:bg-blue-700 text-white py-2 rounded w-full">Daftar</button>
        <p class="text-center text-sm mt-3 text-gray-600">Sudah punya akun? <a href="loginpelanggan.php" class="text-blue-600 hover:underline">Login di sini</a></p>
    </form>
</body>
</html>
