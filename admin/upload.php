<?php
include '../koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Ambil file
    $nama_file = $_FILES['gambar']['name'];
    $tmp_file = $_FILES['gambar']['tmp_name'];

    // Folder tujuan
    $folder = "upload/";

    // Pindahkan file ke folder upload
    if (move_uploaded_file($tmp_file, $folder . $nama_file)) {
        // Simpan ke database
        $sql = "INSERT INTO produk (nama, harga, stok, gambar) 
                VALUES ('$nama', '$harga', '$stok', '$nama_file')";
        mysqli_query($koneksi, $sql);

        echo "Upload sukses!";
    } else {
        echo "Upload gagal! Periksa folder upload.";
    }
}
?>
