<?php
require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    if (empty($nama) || empty($nim) || empty($alamat) ||
        empty($telepon) || empty($username) || empty($password) || empty($email)) {

        echo "<script>
                alert('Semua kolom harus diisi!');
                window.location='register.php';
              </script>";  
        exit;
    }

    $check = $conn->prepare("SELECT * FROM login_80 WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
                alert('Username atau Email sudah terdaftar!');
                window.location='register.php';
              </script>";
        exit;
    }

    $insert = $conn->prepare("
    INSERT INTO login_80 (nama, nim, alamat, no_telepon, username, password, `email`) 
    VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $insert->bind_param("sssssss",
    $nama,
    $nim,
    $alamat,
    $telepon,
    $username,
    $password,
    $email 
    );

    if ($insert->execute()) {
        echo "<script>
                alert('Registrasi berhasil!');
                window.location='index.php';
              </script>";
    } else {
        echo "Gagal menyimpan data: " . $conn->error;
    }

    $insert->close();
    $check->close();
    $conn->close();
}
?>
