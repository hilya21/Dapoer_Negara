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
            --transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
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
            width: 260px; 
            height: 100vh; 
            background: var(--accent-taupe);
            position: fixed; 
            left: -260px; 
            top: 0; 
            border-right: 1px solid #dddcd8; 
            z-index: 2001;
            transition: var(--transition);
        }
        .sidebar.active { l
            eft: 0; 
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

        .action-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 20px 40px; 
            border-bottom: 1px solid #eee; 
            background: #fff;
        }
        .action-left { 
            display: flex; 
            align-items: center; 
            gap: 20px; 
        }
        .btn-hamburger { 
            background: none; 
            border: none; 
            font-size: 22px; 
            cursor: pointer; 
            color: var(--primary-black); 
        }
        .page-title { 
            font-family: var(--font-title); 
            font-size: 24px; 
            text-transform: uppercase; 
            letter-spacing: 4px; 
            font-weight: 800; 
        }

        .action-right { 
            display: flex; 
            align-items: center; 
            gap: 20px; 
        }
        .btn-cart-icon { 
            font-size: 22px; 
            color: var(--primary-black); 
            text-decoration: none; 
            cursor: pointer; 
        }

        .main-content { 
            width: 100%; 
            padding: 60px 40px; 
        }
        .about-wrapper { 
            max-width: 1000px; 
            margin: 0 auto; 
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
            font-size: 24px; line-height: 1.6;
            font-style: italic; 
            color: var(--primary-black); 
            position: relative; z-index: 2;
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

        .footer {
            background-color: #fff; 
            padding: 80px 6% 40px;
            margin-top: 80px; 
            border-top: 1px solid #dddcd8;
        }
        .footer-grid {
            display: grid; 
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 60px; 
            max-width: 1400px; 
            margin: 0 auto;
        }
        .footer-column h3 {
            font-size: 11px; 
            text-transform: uppercase; 
            letter-spacing: 2px;
            margin-bottom: 25px; 
            color: #1a1a1a; 
            font-weight: 700;
        }
        .footer-text { 
            font-size: 12px; 
            color: #666; 
            line-height: 1.8; 
            margin-bottom: 20px; 
        }
        .footer-links { 
            list-style: none; 
        }
        .footer-links li { 
            margin-bottom: 12px; 
        }
        .footer-links a { 
            text-decoration: none; 
            color: #666; 
            font-size: 11px; 
            transition: 0.3s; 
        }
        .footer-links a:hover { 
            color: #000; 
            padding-left: 5px; 
        }
        
        .footer-bottom {
            max-width: 1400px; 
            margin: 60px auto 0; 
            padding-top: 30px;
            border-top: 1px solid #dcdad5; 
            display: flex;
            justify-content: space-between; 
            align-items: center;
        }
        .copyright { 
            font-size: 10px; 
            color: #888; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
        }

        @media (max-width: 850px) {
            .description-content { 
                grid-template-columns: 1fr; 
            }
            .quote-container { 
                padding: 40px 20px; 
            }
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
        <li><a href="index.php"><i class="fas fa-utensils"></i> Menu & Barang</a></li>
        <li><a href="tentang.php" class="active"><i class="fas fa-info-circle"></i> Tentang</a></li>
        <li><a href="http://localhost/hilya_80/"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="action-bar">
    <div class="action-left">
        <button class="btn-hamburger" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <h2 class="page-title">Tentang Kami</h2>
    </div>
    <div class="action-right">
        <a href="index.php" style="color:black; font-size:24px;"><i class="fas fa-long-arrow-alt-left"></i></a>
        <a href="data_keranjang.php" class="btn-cart-icon"><i class="fas fa-shopping-bag"></i></a>
    </div>
</div>

<div class="main-content">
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
                <div class="feature-item"><i class="fas fa-check-circle"></i> Bahan Lokal Segar</div>
                <div class="feature-item"><i class="fas fa-check-circle"></i> Bumbu Autentik Global</div>
                <div class="feature-item"><i class="fas fa-check-circle"></i> Kualitas Premium Luxury</div>
                <div class="feature-item"><i class="fas fa-check-circle"></i> Pelayanan Eksklusif</div>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="footer-grid">
        <div class="footer-column">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                <img src="lg.png" alt="Logo" style="height: 50px; width: auto; filter: drop-shadow(1px 1px 2px rgba(0,0,0,0.1));">
                <div style="font-family: 'Playfair Display', serif; font-size: 20px; letter-spacing: 4px; text-transform: uppercase; font-weight: 800; color: #1a1a1a;">
                    Dapoer Negara
                </div>
            </div>
            <p class="footer-text">
                Menyajikan pengalaman kuliner eksklusif dengan bahan pilihan terbaik. Kami berkomitmen menjaga cita rasa otentik dalam setiap hidangan yang kami sajikan.
            </p>
            <div style="display:flex; gap:20px; font-size:18px; color: #1a1a1a;">
                <a readonly style="color:inherit;"><i class="fa-brands fa-instagram"></i></a>
                <a readonly style="color:inherit;"><i class="fa-brands fa-facebook-f"></i></a>
                <a readonly style="color:inherit;"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
        </div>

        <div class="footer-column" style="padding-left: 40px;">
            <h3>Hubungi Kami</h3>
            <p class="footer-text">
                <strong>Alamat:</strong><br>
                Jl. Kuliner No. 123, Indonesia<br><br>
                <strong>Reservasi:</strong><br>
                Telepon: (021) 123-4567<br>
                Email: info@dapoernegara.com
            </p>
        </div>

        <div class="footer-column" style="padding-left: 40px;">
            <h3>Navigasi</h3>
            <ul class="footer-links">
                <li><a href="beranda.php">Beranda</a></li>
                <li><a href="index.php">Daftar Menu</a></li>
                <li><a href="tentang.php">Tentang Kami</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p class="copyright">&copy; 2025 Dapoer Negara Luxury Dining. All Rights Reserved.</p>
        <p class="copyright" style="font-size: 8px;">Managed by Hilya_80</p>
    </div>
</footer>

<script>
    function toggleSidebar() {
        document.getElementById('mySidebar').classList.toggle('active');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }
</script>

</body>
</html>