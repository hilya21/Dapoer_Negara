<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User - Dapoer Negara</title>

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

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: var(--font-main); }

        body {
            background-color: #f8f9fa;
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url("bck.png");
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            padding: 40px; /* Memberikan ruang napas di pinggir layar */
        }

        .container {
            width: 100%;
            max-width: 1200px; /* Full layar dengan batas maksimal agar input tetap nyaman dilihat */
            margin: 0 auto;
            /* Box-shadow, background, dan border-radius dihapus agar efek kotak hilang */
        }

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
            color: #ffffff; /* Label diubah jadi putih agar terlihat di background gelap */
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-input {
            width: 100%;
            padding: 15px 20px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
            background: rgba(255, 255, 255, 0.95); /* Sedikit transparansi */
            color: var(--dark-text); 
        }

        .form-input:focus {
            outline: none;
            border-color: var(--gold-accent);
            box-shadow: 0 0 0 3px rgba(166, 124, 82, 0.3);
        }

        .button-section {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.2);
            display: flex;
            justify-content: center; /* Tombol diletakkan di tengah */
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
        <i class="fas fa-user-shield"></i>
        <h2>Entry Data User</h2>
    </div>

    <form name="form1" method="post" action="user_aksi.php">
        <div class="form-grid">
            <div class="form-group">
                <label><i class="fas fa-id-badge"></i> Username</label>
                <input type="text" name="username" class="form-input" placeholder="Masukkan username unik" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-key"></i> Password</label>
                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope-open-text"></i> Email</label>
                <input type="email" name="email" class="form-input" placeholder="email@dapoernegara.com" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-user-tag"></i> Nama Lengkap</label>
                <input type="text" name="nama" class="form-input" placeholder="Nama Lengkap User" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-fingerprint"></i> NIM</label>
                <input type="text" name="nim" class="form-input" placeholder="Contoh: 20230001" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-mobile-alt"></i> Nomor Telepon</label>
                <input type="text" name="no_telepon" class="form-input" placeholder="08XXXXXXXXXX" required>
            </div>

            <div class="form-group full-width">
                <label><i class="fas fa-map-marked-alt"></i> Alamat</label>
                <input type="text" name="alamat" class="form-input" placeholder="Alamat lengkap saat ini" required>
            </div>
        </div>

        <div class="button-section">
            <a href="data_user.php" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-save">
                <i class="fas fa-check-circle"></i> Simpan Data User
            </button>
        </div>
    </form>
</div>

</body>
</html>