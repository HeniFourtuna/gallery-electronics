<?php
session_start();
include '../koneksi.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE email='$email'");
    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['pelanggan'] = $data;
        header("Location: ../index.php");
        exit;
    } else {
        echo "<script>alert('Email atau password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pelanggan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex justify-center items-center h-screen bg-gray-50">
    <form method="POST" class="bg-white p-6 rounded-2xl shadow-lg w-96">
        <h2 class="text-2xl font-bold text-center mb-4 text-blue-600">Login Pelanggan</h2>

        <input type="email" name="email" placeholder="Email" required class="border w-full p-2 rounded mb-3">
        <input type="password" name="password" placeholder="Password" required class="border w-full p-2 rounded mb-3">

        <button type="submit" name="login" class="bg-blue-600 hover:bg-blue-700 text-white py-2 rounded w-full">Login</button>
        <p class="text-center text-sm mt-3 text-gray-600">Belum punya akun? <a href="register.php" class="text-blue-600 hover:underline">Daftar sekarang</a></p>
    </form>
</body>
</html>
