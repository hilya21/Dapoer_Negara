<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $nim      = mysqli_real_escape_string($conn, $_POST['nim']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon  = mysqli_real_escape_string($conn, $_POST['no_telepon']); 
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "INSERT INTO login_80 (nama, nim, alamat, no_telepon, username, password, email) 
            VALUES ('$nama', '$nim', '$alamat', '$telepon', '$username', '$password', '$email')";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>
            alert('Data berhasil disimpan.');
            window.location.href='data_user.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Data gagal disimpan: " . mysqli_error($conn) . "');
            window.history.back();
        </script>";
        exit;
    }

} else {
    header("Location: data_user.php");
    exit;
}
?>