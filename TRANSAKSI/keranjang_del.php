<?php
session_start();
include "koneksi.php";

if (isset($_GET['idkjg']) && !empty($_GET['idkjg'])) {
    $id_hapus = mysqli_real_escape_string($conn, $_GET['idkjg']);
} else {

    echo '<script>alert("ID transaksi tidak ditemukan!"); document.location="data_keranjang.php";</script>';
    exit;
}

if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {

    $sqln = mysqli_query($conn, "DELETE FROM keranjang_80 WHERE idkjg='$id_hapus'");

    if ($sqln) {
        echo '<script language="javascript">
            alert("Pesanan berhasil dihapus dari keranjang.");
            document.location="data_keranjang.php";
            </script>';
    } else {
        echo '<script language="javascript">
            alert("Gagal menghapus data: ' . mysqli_error($conn) . '");
            document.location="data_keranjang.php";
            </script>';
    }
} else {
    echo '<script language="javascript">
        var confirmDelete = confirm("Anda yakin ingin menghapus Pesanan ini dari keranjang?");
        if (confirmDelete) {
            // Jika OK, panggil file ini lagi dengan tambahan parameter confirm=yes
            window.location.href = "keranjang_del.php?idkjg=' . $id_hapus . '&confirm=yes";
        } else {
            // Jika Batal, kembali ke halaman keranjang
            window.location.href = "data_keranjang.php";
        }
    </script>';
}
?>