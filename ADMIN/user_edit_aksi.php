<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $id_user = $_POST['id_user'];
    $password = $_POST['password']; 
    $email = $_POST['email']; 
    $nama = $_POST['nama']; 
    $nim = $_POST['nim']; 
    $alamat = $_POST['alamat']; 
    
    $no_telepon = isset($_POST['no_telepon']) ? $_POST['no_telepon'] : (isset($_POST['telepon']) ? $_POST['telepon'] : ''); 

    $id_user = mysqli_real_escape_string($conn, $id_user);
    $password = mysqli_real_escape_string($conn, $password);
    $email = mysqli_real_escape_string($conn, $email);
    $nama = mysqli_real_escape_string($conn, $nama);
    $nim = mysqli_real_escape_string($conn, $nim);
    $alamat = mysqli_real_escape_string($conn, $alamat);
    $no_telepon = mysqli_real_escape_string($conn, $no_telepon);

    $sql = "UPDATE login_80 SET 
            password='$password', 
            email='$email', 
            nama='$nama', 
            nim='$nim', 
            alamat='$alamat', 
            no_telepon='$no_telepon' 
            WHERE id_user='$id_user'";

    $qry = mysqli_query($conn, $sql);

    if ($qry) {
        echo "<script>alert('Data berhasil diupdate!'); window.location.href='data_user.php';</script>";
    } else {
        $error_msg = "Gagal mengupdate data. Error: " . mysqli_error($conn);
        echo "<script>alert('" . addslashes($error_msg) . "'); window.history.back();</script>";
    }
} else {
    header("Location: data_user.php");
}
?>