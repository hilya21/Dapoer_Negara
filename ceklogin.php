<?php
require 'koneksi.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($username == 'admin' && $password == 'admin') {
        $_SESSION['username'] = 'admin';
        $_SESSION['role'] = 'admin';

        echo "<script>alert('Login sebagai admin berhasil!'); 
        window.location='admin/index.php';</script>";
        exit();
    }

    $check_query = $conn->prepare("SELECT * FROM login_80 WHERE username = ?");
    if ($check_query === false) {
        echo "<script>alert('Terjadi kesalahan pada query database.'); 
        window.location='index.php';</script>";
        exit();
    }

    $check_query->bind_param("s", $username);
    $check_query->execute();
	$result =$check_query->get_result();
	
	if ($result->num_rows > 0) {
        $user_data = $result->fetch_assoc();

        if ($password == $user_data['password']) {
            $_SESSION['username'] = $user_data['username'];
            $_SESSION['role'] = 'user';

            echo "<script>alert('Login berhasil!'); 
            window.location='transaksi/index.php';</script>";
            exit();
	    } else {
			echo "<script>alert('password salah!');
			window.location='index.php';</script>";
			exit();
		}
	} else {
        echo"<script>alert('username tidak ditemukan!');
        window.location='index.php';</script>";
        exit();
    }

    $check_query->close();
}	
$conn->close();

?>