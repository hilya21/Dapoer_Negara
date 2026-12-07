<?php 
session_start(); 
include "koneksi.php"; 

$isLoggedIn = isset($_SESSION['username']) ? 'true' : 'false';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu - Dapoer Negara</title>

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

        .modal-overlay {
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%;
            background: rgba(0,0,0,0.6); 
            display: none; 
            z-index: 9999;
            align-items: center; 
            justify-content: center;
        }
        .modal-box {
            background: #fff; 
            padding: 45px 30px; 
            border-radius: 0px;
            max-width: 400px; 
            width: 85%; 
            text-align: center;
            position: relative; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .modal-close-x {
            position: absolute; 
            top: 15px; 
            right: 15px;
            background: none; 
            border: none; 
            font-size: 16px;
            color: #ccc; 
            cursor: pointer; 
            transition: 0.3s;
        }
        .modal-box h2 {
            font-family: var(--font-title); 
            font-size: 22px;
            text-transform: uppercase; 
            letter-spacing: 6px;
            font-weight: 800; 
            color: #1a1a1a; 
            margin-bottom: 12px;
        }
        .modal-box p {
            font-size: 13px; 
            color: #888; 
            margin-bottom: 30px;
        }
        .modal-btn-container {
            display: flex; 
            flex-direction: column; 
            gap: 12px;
            width: 100%; 
            max-width: 280px; 
            margin: 0 auto;
        }
        .btn-modal-action {
            display: block; 
            padding: 15px; 
            text-decoration: none;
            font-size: 11px; 
            font-weight: 700; 
            text-transform: uppercase;
            letter-spacing: 2px; 
            transition: 0.3s; 
            text-align: center;
        }
        .btn-modal-login { 
            background: #1a1a1a; 
            color: #fff; 
            border: 1px solid #1a1a1a; 
        }
        .btn-modal-register { 
            background: #fff; 
            color: #1a1a1a; 
            border: 1px solid #1a1a1a; 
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
            font-size: 22px; letter-spacing: 4px;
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

        .main-content { 
            width: 100%; 
            padding: 20px 40px; 
            transition: 0.4s; 
        }
        
        .action-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 25px; 
            border-bottom: 1px solid #eee; 
            padding-bottom: 15px; 
        }
        
        h2.page-title { 
            font-family: var(--font-title); 
            font-size: 24px; 
            text-transform: uppercase; 
            letter-spacing: 4px; 
            font-weight: 800; 
        }
        .btn-hamburger { 
            background: none; 
            border: none; 
            font-size: 22px; 
            cursor: pointer; 
            color: var(--primary-black); 
        }

        .hero-slider {
            width: 100%;
            height: 400px;
            overflow: hidden;
            position: relative;
            margin-bottom: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .slides-container {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform 0.8s var(--transition);
        }
        .slide {
            min-width: 100%;
            height: 100%;
            position: relative;
        }
        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.7);
        }
        .slide-content {
            position: absolute;
            bottom: 50px;
            left: 40px;
            color: #fff;
            z-index: 2;
        }
        .slide-content h3 {
            font-family: var(--font-title);
            font-size: 36px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .slider-dots {
            position: absolute;
            bottom: 20px;
            width: 100%;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .dot {
            width: 8px; height: 8px;
            background: rgba(255,255,255,0.4);
            border-radius: 50%;
            cursor: pointer;
            transition: 0.3s;
        }
        .dot.active { 
            background: #fff; 
            transform: scale(1.5); 
        }

        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); 
            gap: 30px; 
        }
        .product-card { 
            background: #fff; 
            transition: 0.3s; 
            border-radius: 8px; 
            overflow: hidden; 
        }
        .product-card:hover { 
            transform: translateY(-5px); 
        }
        .image-container { 
            width: 100%; 
            aspect-ratio: 1 / 1; 
            overflow: hidden; 
            background: #f9f9f9; 
            position: relative; 
            border-radius: 8px; 
        }
        .product-img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: 0.5s ease; 
        }
        .product-card:hover .product-img { 
            transform: scale(1.1); 
        }
        
        .product-info { 
            padding: 15px 0; 
        }
        .product-name { 
            font-size: 16px; 
            color: #000; 
            font-weight: 800; 
            margin-bottom: 5px; 
            text-transform: uppercase; 
        }
        .product-price { 
            font-size: 14px; 
            font-weight: 500; 
            color: #666; 
            margin-bottom: 15px; 
        }

        .btn-pilih {
            display: block; 
            text-align: center; 
            padding: 12px; 
            background: var(--primary-black);
            color: #fff; 
            text-decoration: none; 
            font-size: 10px; 
            text-transform: uppercase;
            letter-spacing: 2px; 
            cursor: pointer; 
            border: none; 
            width: 100%; 
            transition: 0.3s;
            font-weight: 700; 
            border-radius: 4px;
        }
        .btn-pilih:hover { 
            background: #333; 
            letter-spacing: 3px; 
        }

        .btn-cart-icon { 
            font-size: 22px; 
            color: var(--primary-black); 
            text-decoration: none; 
            transition: 0.3s; 
            display: flex;
            align-items: center;
        }
        .btn-cart-icon:hover { 
            color: #666; 
            transform: scale(1.1); 
        }

        @media (max-width: 768px) {
            .main-content { 
                padding: 20px; 
            }
            .hero-slider { 
                height: 250px; 
            }
            .slide-content h3 { 
                font-size: 20px; 
            }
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
    </style>
</head>

<body>

<div class="modal-overlay" id="loginModal">
    <div class="modal-box">
        <button class="modal-close-x" onclick="closeModal()"><i class="fas fa-times"></i></button>
        <h2>DAPOER NEGARA</h2>
        <p>Silakan login untuk melakukan pemesanan.</p>
        <div class="modal-btn-container">
            <a href="index.php" class="btn-modal-action btn-modal-login">LOGIN</a>
            <a href="register.php" class="btn-modal-action btn-modal-register">REGISTER</a>
        </div>
    </div>
</div>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="mySidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-logo">Dapoer Negara</a>
    </div>
    <ul class="sidebar-menu">
        <li><a href="http://localhost/hilya_80/beranda.php"><i class="fas fa-home"></i> Beranda</a></li>
        <li><a href="index.php" class="active"><i class="fas fa-utensils"></i> Menu & Barang</a></li>
        <li><a href="http://localhost/hilya_80/transaksi/tentang.php"><i class="fas fa-info-circle"></i> Tentang</a></li>
        <li><a href="http://localhost/hilya_80/"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    
    <div class="action-bar">
        <div style="display: flex; align-items: center; gap: 20px;">
            <button class="btn-hamburger" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <h2 class="page-title">Menu</h2>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="javascript:void(0)" onclick="checkCartAccess()" class="btn-cart-icon" title="Keranjang">
                <i class="fas fa-shopping-bag"></i>
            </a>
        </div>
    </div>

    <div class="hero-slider">
        <div class="slides-container" id="slidesContainer">
            <div class="slide">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80">
                <div class="slide-content">
                    <h3>Signature Dish</h3>
                    <p>Kelezatan otentik di setiap suapan.</p>
                </div>
            </div>
            <div class="slide">
                <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1200&q=80">
                <div class="slide-content">
                    <h3>Fresh Ingredients</h3>
                    <p>Hanya menggunakan bahan baku premium pilihan.</p>
                </div>
            </div>
            <div class="slide">
                <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1200&q=80">
                <div class="slide-content">
                    <h3>Luxury Dining</h3>
                    <p>Rasakan pengalaman makan malam berbintang.</p>
                </div>
            </div>
        </div>
        <div class="slider-dots">
            <span class="dot active" onclick="currentSlide(0)"></span>
            <span class="dot" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
        </div>
    </div>

    <div class="product-grid">
        <?php
        $sql = mysqli_query($conn,"SELECT * FROM barang_80 ORDER BY kdbrg");
        while($r=mysqli_fetch_array($sql)){
        ?>
        <div class="product-card">
            <div class="image-container">
                <?php if(!empty($r['gambar'])){ ?>
                    <img src="/hilya_80/ADMIN/gambar/<?= $r['gambar']; ?>" class="product-img">
                <?php } else { ?>
                    <div style="display:flex; height:100%; align-items:center; justify-content:center; color:#ccc; font-size:10px;">NO IMAGE</div>
                <?php } ?>
            </div>
            
            <div class="product-info">
                <div class="product-name"><?= htmlspecialchars($r['nmbrg']); ?></div>
                <div class="product-price">Rp. <?= number_format($r['hrgbrg'],0,',','.'); ?></div>
                
                <button type="button" onclick="goToDetail('<?= $r['idbrg']; ?>')" class="btn-pilih">
                    Pilih Menu
                </button>
            </div>
        </div>
        <?php } ?>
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
                <li><a href="http://localhost/hilya_80/transaksi/menu.php">Daftar Menu</a></li>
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
    const isLoggedIn = <?= $isLoggedIn ?>;

    function toggleSidebar() {
        document.getElementById('mySidebar').classList.toggle('active');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    function openModal() { document.getElementById('loginModal').style.display = 'flex'; }
    function closeModal() { document.getElementById('loginModal').style.display = 'none'; }

    function checkCartAccess() {
        if (isLoggedIn) { window.location.href = "data_keranjang.php"; } 
        else { openModal(); }
    }

    function goToDetail(idBrg) {
        if (isLoggedIn) { window.location.href = "pilih_barang.php?idb=" + idBrg; } 
        else { openModal(); }
    }

    let currentIdx = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    const container = document.getElementById('slidesContainer');
    const totalSlides = slides.length;

    function showSlide(index) {
        if (index >= totalSlides) currentIdx = 0;
        else if (index < 0) currentIdx = totalSlides - 1;
        else currentIdx = index;
        container.style.transform = `translateX(-${currentIdx * 100}%)`;
        dots.forEach(dot => dot.classList.remove('active'));
        dots[currentIdx].classList.add('active');
    }

    function currentSlide(index) { showSlide(index); }
    setInterval(() => { showSlide(currentIdx + 1); }, 5000);
</script>

</body>
</html>