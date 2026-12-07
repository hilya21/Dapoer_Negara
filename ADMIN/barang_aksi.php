<?php
session_start();
include "koneksi.php";

if (!$conn) {
    die("<script>alert('Koneksi database gagal!'); window.history.back();</script>");
}

$kdbrg     = mysqli_real_escape_string($conn, $_POST['kdbrg']);
$nmbrg     = mysqli_real_escape_string($conn, $_POST['nmbrg']);
$hrgbrg    = mysqli_real_escape_string($conn, $_POST['hrgbrg']);
$stokbrg   = mysqli_real_escape_string($conn, $_POST['stokbrg']);
$kategori  = mysqli_real_escape_string($conn, $_POST['kategori']); 
$ukuran    = mysqli_real_escape_string($conn, $_POST['ukuran']);
$deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

$nama_gambar = '-';

if (!empty($_FILES['gambar']['name'])) {
    $target_dir = "gambar/";
    
    $file_extension = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
    $unique_name    = time() . '_' . uniqid() . '.' . $file_extension;
    $target_file    = $target_dir . $unique_name;

    $uploadOk = 1;

    $check = getimagesize($_FILES["gambar"]["tmp_name"]);
    if($check === false) {
        echo "<script>alert('File bukan gambar.'); window.history.back();</script>";
        $uploadOk = 0;
    }

    if ($_FILES["gambar"]["size"] > 5000000) {
        echo "<script>alert('Maaf, ukuran file terlalu besar (Max 5MB).'); window.history.back();</script>";
        $uploadOk = 0;
    }

    if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg") {
        echo "<script>alert('Maaf, hanya format JPG, JPEG, & PNG yang diperbolehkan.'); window.history.back();</script>";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $nama_gambar = $unique_name; 
        } else {
            echo "<script>alert('Gagal mengupload file.'); window.history.back();</script>";
            exit;
        }
    } else {
        exit; 
    }
}

$sql_insert = "INSERT INTO barang_80 
               (kdbrg, nmbrg, hrgbrg, stokbrg, kategori, ukuran, deskripsi, gambar) 
               VALUES 
               ('$kdbrg', '$nmbrg', '$hrgbrg', '$stokbrg', '$kategori', '$ukuran', '$deskripsi', '$nama_gambar')";

$result_insert = mysqli_query($conn, $sql_insert);

if ($result_insert) {
    echo "<script>alert('Data barang berhasil ditambahkan.'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
}
?>