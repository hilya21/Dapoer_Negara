<?php
session_start();
include "koneksi.php";

if (!isset($_GET['ids']) || empty($_GET['ids'])) {
    die("ID user tidak valid.");
}

$id_user = mysqli_real_escape_string($conn, $_GET['ids']);

$qry = mysqli_query($conn, "SELECT * FROM login_80 WHERE id_user='$id_user'");
$data = mysqli_fetch_array($qry);

if (!$data) {
    echo "<script>alert('Data user tidak ditemukan.'); window.location.href='data_user.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Dapoer Negara</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark-text: #000000; 
            --gold-accent: #a67c52;
            --soft-black: #252525; 
            --font-main: 'Montserrat', sans-serif;
            --font-title: 'Playfair Display', serif;
            --bg-form: #ffffff;
        }

        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
            font-family: var(--font-main); 
        }

        body {
            background-color: #f8f9fa;
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5));
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            padding: 40px;
        }

        .container {
            width: 100%;
            max-width: 1200px; 
            margin: 0 auto;
        }
        /*form*/
        .form-header {
            padding: 20px 0 40px 0;
            text-align: center;
            color: #fff;
        }

        .form-header i {
            font-size: 40px;
            color: var(--gold-accent);
            margin-bottom: 15px;
        }

        h2 {
            font-family: var(--font-title);
            text-transform: uppercase;
            letter-spacing: 5px;
            font-size: 28px;
            color: #ffffff;
        }

        form {
            padding: 20px 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .full-width {
            grid-column: span 2;
        }

        .form-group {
            margin-bottom: 10px;
        }

        label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            font-weight: 700;
            font-size: 12px;
            color: #ffffff; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-input {
            width: 100%;
            padding: 15px 20px;
            border: 1px solid rgba(233, 21, 21, 0.2);
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
            background: rgba(255, 255, 255, 0.95);
            color: var(--dark-text);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--gold-accent);
            box-shadow: 0 0 0 3px rgba(166, 124, 82, 0.3);
        }

        /* BUTTON */
        .button-section {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.2);
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .btn {
            padding: 16px 45px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .btn-save {
            background: var(--gold-accent);
            color: #ffffff;
        }

        .btn-save:hover {
            background: #ffffff;
            color: var(--gold-accent);
            transform: translateY(-3px);
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border: 1px solid #ffffff;
        }

        .btn-back:hover {
            background: #ffffff;
            color: var(--dark-text);
        }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .button-section { flex-direction: column; }
            .btn { width: 100%; justify-content: center; }
            body { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-header">
        <i class="fas fa-user-edit"></i>
        <h2>Edit Data User</h2>
    </div>

    <form method="post" action="user_edit_aksi.php">
        <input type="hidden" name="id_user" value="<?= htmlspecialchars($data['id_user']); ?>">

        <div class="form-grid">
            <div class="form-group">
                <label><i class="fas fa-id-badge"></i> Username</label>
                <input type="text" name="username" class="form-input" value="<?= htmlspecialchars($data['username']); ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-key"></i> Password</label>
                <input type="text" name="password" class="form-input" value="<?= htmlspecialchars($data['password']); ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope-open-text"></i> Email</label>
                <input type="email" name="email" class="form-input" value="<?= htmlspecialchars($data['email']); ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-user-tag"></i> Nama Lengkap</label>
                <input type="text" name="nama" class="form-input" value="<?= htmlspecialchars($data['nama']); ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-fingerprint"></i> NIM</label>
                <input type="text" name="nim" class="form-input" value="<?= htmlspecialchars($data['nim']); ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-mobile-alt"></i> Nomor Telepon</label>
                <input type="text" name="no_telepon" class="form-input" 
                       value="<?= isset($data['no_telepon']) ? htmlspecialchars($data['no_telepon']) : ''; ?>" required>
            </div>

            <div class="form-group full-width">
                <label><i class="fas fa-map-marked-alt"></i> Alamat</label>
                <input type="text" name="alamat" class="form-input" value="<?= htmlspecialchars($data['alamat']); ?>" required>
            </div>
        </div>

        <div class="button-section">
            <a href="data_user.php" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-save">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

</body>
</html>