<?php
session_start();
include "koneksi.php";

if (isset($_GET['id'])) {
    $idbrg = $_GET['id'];
} else {
    echo '<script>document.location="index.php";</script>';
    exit;
}

$confirmMessage = "Anda yakin ingin menghapus data ini?";

if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    $sqln = mysqli_query($conn, "DELETE FROM barang_80 WHERE idbrg='$idbrg'");
    
    if ($sqln) {
        echo '<script language="javascript">
            alert("Data berhasil dihapus.");
            document.location="index.php";
            </script>';
    } else {
        echo '<script language="javascript">
            alert("Data gagal dihapus.");
            document.location="index.php";
            </script>';
    }
} else {
    echo '<script language="javascript">
        var confirmDelete = confirm("' . $confirmMessage . '");
        if (confirmDelete) {
            document.location = "barang_del.php?id=' . $idbrg . '&confirm=yes";
        } else {
            document.location = "index.php";
        }
    </script>';
}
?>