<?php
include "koneksi.php";

function sanitize($conn, $input) {
    return mysqli_real_escape_string($conn, trim($input));
}

$idbrg       = sanitize($conn, $_POST['idbrg'] ?? '');
$kdbrg       = sanitize($conn, $_POST['kdbrg'] ?? '');
$nmbrg       = sanitize($conn, $_POST['nmbrg'] ?? '');
$hrgbrg      = sanitize($conn, $_POST['hrgbrg'] ?? '');
$stokbrg     = sanitize($conn, $_POST['stokbrg'] ?? '');
$kategori    = sanitize($conn, $_POST['kategori'] ?? '');
$ukuran      = sanitize($conn, $_POST['ukuran'] ?? '');
$deskripsi   = sanitize($conn, $_POST['deskripsi'] ?? '');
$gambar_lama = sanitize($conn, $_POST['gambar_lama'] ?? '');

if (empty($idbrg) || empty($kdbrg) || empty($nmbrg)) {
    die("Data tidak lengkap. Pastikan semua field diisi.");
}

$nm_gambar = $gambar_lama; 
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == UPLOAD_ERR_OK) {
    $target_dir = "gambar/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true); 
    }
    $imageFileType = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
    
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($imageFileType, $allowed_types)) {
        die("Hanya file gambar yang diperbolehkan (JPG, JPEG, PNG, GIF).");
    }
    
    if ($_FILES["gambar"]["size"] > 2 * 1024 * 1024) {
        die("Ukuran file terlalu besar (maksimal 2MB).");
    }
    
    $nm_gambar = uniqid() . "." . $imageFileType;
    $target_file = $target_dir . $nm_gambar;
    
    if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
        die("Error saat mengupload file. Pastikan folder 'gambar/' writable.");
    }
    
    if ($gambar_lama && $gambar_lama != $nm_gambar && file_exists($target_dir . $gambar_lama)) {
        unlink($target_dir . $gambar_lama);
    }
}

$sql = "UPDATE barang_80 SET 
        kdbrg = ?, 
        nmbrg = ?, 
        hrgbrg = ?, 
        stokbrg = ?, 
        kategori = ?, 
        ukuran = ?, 
        deskripsi = ?, 
        gambar = ? 
        WHERE idbrg = ?";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die("Prepared statement gagal: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "sssssssss", $kdbrg, $nmbrg, $hrgbrg, $stokbrg, $kategori, $ukuran, $deskripsi, $nm_gambar, $idbrg);

if (!mysqli_stmt_execute($stmt)) {
    die("Query gagal: " . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);

header('Location: index.php');
exit(); 
?>
