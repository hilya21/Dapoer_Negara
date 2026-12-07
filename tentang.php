<?php 
session_start(); 
include "koneksi.php"; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Dapoer Negara</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Montserrat:wght@200;300;400;500;600;700;800&display=swap');

        :root {
            --primary-black: #1a1a1a;
            --accent-taupe: #eeede9;
            --font-main: 'Montserrat', sans-serif;
            --font-title: 'Playfair Display', serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: var(--font-main);
        }

        body {
            background: #ffffff;
            color: var(--primary-black);
            overflow-x: hidden;
        }

        .sidebar {
            width: 260px; height: 100vh; background: var(--accent-taupe);
            position: fixed; left: -260px; top: 0; 
            border-right: 1px solid #dddcd8; z-index: 2001;
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar.active {
            left: 0;
        }
        .sidebar-header {
            padding: 40px 20px;
            text-align: center;
            border-bottom: 1px solid #dcdad5;
        }
        .sidebar-logo {
            font-family: var(--font-title);
            font-size: 22px;
            letter-spacing: 4px;
            text-transform: uppercase;
            font-weight: 800;
            color: var(--primary-black);
            text-decoration: none;
        }
        .sidebar-menu {
            list-style: none;
            padding-top: 30px;
        }
        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 30px;
            color: #1a1a1a;
            text-decoration: none;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
        }
        .sidebar-menu li a i {
            font-size: 14px;
            width: 20px;
            text-align: center;
            color: #1a1a1a;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: #fff;
            color: #000;
            font-weight: 800;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            display: none;
            z-index: 2000;
        }
        .sidebar-overlay.active {
            display: block;
        }

        .main-content {
            width: 100%;
            padding: 40px;
            transition: 0.4s;
        }
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
        }
        .btn-hamburger {
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: var(--primary-black);
            display: flex;
            align-items: center;
        }
        h2.page-title {
            font-family: var(--font-title);
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 4px;
            font-weight: 800;
        }

        .about-wrapper {
            max-width: 1000px;
            margin: 0 auto;
            padding-top: 20px;
        }

        .quote-container {
            background: var(--accent-taupe);
            padding: 60px;
            margin-bottom: 50px;
            position: relative;
            text-align: center;
        }

        .quote-text {
            font-family: var(--font-title);
            font-size: 24px;
            line-height: 1.6;
            font-style: italic;
            color: var(--primary-black);
            position: relative;
            z-index: 2;
        }

        .quote-container::before {
            content: "“";
            font-family: var(--font-title);
            font-size: 120px;
            color: #d1d0cb;
            position: absolute;
            top: 10px;
            left: 20px;
            line-height: 1;
        }

        .description-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: start;
        }

        .desc-text {
            font-size: 15px;
            line-height: 1.8;
            color: #333;
            font-weight: 400;
        }

        .desc-text p {
            margin-bottom: 20px;
        }

        .section-subtitle {
            font-family: var(--font-title);
            font-size: 32px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .feature-box {
            border: 1px solid #eee;
            padding: 30px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .feature-item i {
            color: #888;
        }

        @media (max-width: 850px) {
            .description-content { grid-template-columns: 1fr; }
            .quote-container { padding: 40px 20px; }
        }
    </style>
</head>

<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="mySidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-logo">Dapoer Negara</a>
    </div>
    <ul class="sidebar-menu">
        <li><a href="beranda.php"><i class="fas fa-home"></i> Beranda</a></li>
        <li><a href="http://localhost/hilya_80/transaksi/menu.php"><i class="fas fa-utensils"></i> Menu & Barang</a></li>
        <li><a href="tentang.php" class="active"><i class="fas fa-info-circle"></i> Tentang</a></li>
        <li><a href="riwayat.php"><i class="fas fa-history"></i> Riwayat</a></li>
        <li><a href="http://localhost/hilya_80/"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="action-bar">
        <div style="display: flex; align-items: center; gap: 20px;">
            <button class="btn-hamburger" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <h2 class="page-title">Tentang Kami</h2>
        </div>
    </div>

    <div class="about-wrapper">
        <div class="quote-container">
            <p class="quote-text">
                “Di Dapoer Negara, impian kami adalah menyajikan Makanan berkualitas tinggi, yang dibuat dengan bahan-bahan lokal segar, kepada pelanggan di seluruh Indonesia – dan seluruh dunia.”
            </p>
        </div>

        <div class="description-content">
            <div class="desc-text">
                <h3 class="section-subtitle">Kelezatan Dunia</h3>
                <p>
                    Dapoer Negara adalah destinasi kuliner yang menghadirkan beragam hidangan khas dari berbagai negara dalam satu tempat. 
                    Mulai dari cita rasa Asia, Timur Tengah, hingga Western food, setiap menu diolah dengan bahan berkualitas dan bumbu autentik 
                    untuk menghadirkan pengalaman rasa yang unik dan menggugah selera.
                </p>
                <p>
                    Cocok untuk pecinta kuliner yang ingin menjelajahi kelezatan dunia tanpa harus bepergian ke luar negeri. 🍽️🌍
                </p>
            </div>

            <div class="feature-box">
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i> Bahan Lokal Segar
                </div>
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i> Bumbu Autentik Global
                </div>
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i> Kualitas Premium Luxury
                </div>
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i> Pelayanan Eksklusif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('mySidebar').classList.toggle('active');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }
</script>

</body>
</html>