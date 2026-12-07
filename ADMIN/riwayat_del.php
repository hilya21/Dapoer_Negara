<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['idt'])) {
    $idtrans = mysqli_real_escape_string($conn, $_GET['idt']);

    $sql_delete = "DELETE FROM transaksi_80 WHERE idtrans = '$idtrans'";

    if (mysqli_query($conn, $sql_delete)) {

        echo "<script>
                alert('Data transaksi berhasil dihapus!');
                window.location.href='riwayat.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_error($conn) . "');
                window.location.href='riwayat.php';
              </script>";
    }
} else {
    header("Location: riwayat.php");
    exit();
}
?>