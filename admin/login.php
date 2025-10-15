<?php
session_start();
include "../koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $_SESSION['admin'] = $data['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex justify-center items-center min-h-screen bg-gray-50">

    <form method="POST" class="bg-white shadow-lg rounded-xl p-8 w-80">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-700">Login Admin</h2>

        <?php if (isset($error)): ?>
            <p class="text-red-500 text-center mb-3"><?= $error; ?></p>
        <?php endif; ?>

        <input type="text" name="username" placeholder="Username" required class="border p-2 w-full rounded mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <input type="password" name="password" placeholder="Password" required class="border p-2 w-full rounded mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">

        <button type="submit" name="login" class="bg-blue-600 text-white w-full py-2 rounded-lg hover:bg-blue-700 transition">Login</button>
        <p class="text-center text-sm text-gray-500 mt-3">&larr; <a href="../index.php" class="text-blue-500 hover:underline">Kembali ke beranda</a></p>
    </form>
</body>
</html>
