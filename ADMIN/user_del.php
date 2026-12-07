<?php
session_start();
include "koneksi.php";

$id_user = $_GET['ids'];
$confirmMessage = "Anda yakin ingin menghapus data ini?";
if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    $sqln = mysqli_query($conn, "DELETE FROM login_80 WHERE id_user='$id_user'");

    if ($sqln) {
        echo '<script language="javascript">
        alert("Data berhasil dihapus.");
        document.location="data_user.php";
        </script>';
    } else {
        echo '<script language="javascript">
        alert("Data gagal dihapus.");
        document.location="data_user.php";
        </script>';
    }
} else {
    echo '<script language="javascript">
    var confirmDelete = confirm("' . $confirmMessage . '");
    if (confirmDelete) {
        document.location = "user_del.php?ids=' . $id_user . '&confirm=yes";
} else {
        document.location = "data_user.php";
}
    </script>';
}
?>