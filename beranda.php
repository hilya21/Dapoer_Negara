<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapoer Negara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Montserrat:wght@300;400;500;600;700;800&family=Dancing+Script:wght@700&display=swap');

        :root {
            --primary-black: #1a1a1a;
            --bg-footer: #eeede9;
            --font-nav: 'Montserrat', sans-serif;
            --transition: 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        body { 
            font-family: var(--font-nav);
            background-color: #ffffff;
            overflow-x: hidden;
        }

        /* --- HEADER --- */
        .header {
            width: 100%;
            background: #fff;
            border-bottom: 1px solid #f2f2f2;
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 20px 6%;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
        }

        .nav-left { 
            display: flex; 
            gap: 30px; 
        }
        .nav-left a {
            text-decoration: none;
            color: var(--primary-black);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.3s;
            font-weight: 600;
        }
        .nav-left a:hover { 
            color: #a3a3a3; 
        }

        .logo-center { 
            text-align: center; 
        }
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            letter-spacing: 8px;
            text-transform: uppercase;
            text-decoration: none;
            color: var(--primary-black);
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
        }

        .nav-right { 
            display: flex; 
            justify-content: flex-end; 
            gap: 25px; 
            align-items: center; 
        }
        .nav-right a { 
            color: var(--primary-black); 
            font-size: 16px; 
            transition: 0.3s; 
        }
        .nav-right a:hover { 
            transform: scale(1.1); 
        }

        .hero-slider {
            width: 100%;
            height: 85vh;
            overflow: hidden;
            position: relative;
        }
        .slides-container {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform var(--transition);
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
            filter: brightness(0.6);
        }
        .hero-content {
            position: absolute;
            top: 50%;
            left: 8%;
            transform: translateY(-50%);
            color: #fff;
            z-index: 10;
        }
        .hero-content h4 {
            font-family: 'Dancing Script', cursive;
            font-size: 3rem;
            margin-bottom: 10px;
        }
        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            line-height: 1.1;
            font-weight: 700;
            letter-spacing: 2px;
        }

        /* --- PRODUCT GRID --- */
        .container { 
            max-width: 1400px; 
            margin: 80px auto; 
            padding: 0 40px; 
        }
        .section-title { 
            font-family: 'Playfair Display', serif; 
            font-size: 24px; 
            margin-bottom: 40px; 
            text-transform: uppercase; 
            letter-spacing: 5px; 
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 40px 25px; 
        }
        .card { 
            text-decoration: none; 
            color: inherit; 
            display: block; 
        }
        .image-wrapper { 
            aspect-ratio: 3 / 4; 
            overflow: hidden; 
            background: #fcfcfc; 
            position: relative; 
            border-radius: 4px; 
        }
        .badge {
            position: absolute; 
            top: 15px; 
            left: 15px; 
            background: #fff;
            padding: 5px 12px; 
            font-size: 9px; 
            text-transform: uppercase;
            letter-spacing: 1px; 
            font-weight: 600; 
            z-index: 2;
        }
        .card-image { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: transform 1.2s ease; 
        }
        .card:hover .card-image { 
            transform: scale(1.1); 
        }
        .title { 
            font-size: 11px; 
            text-transform: uppercase; 
            margin-top: 15px; 
            letter-spacing: 1px; 
            font-weight: 700; 
        }
        .price { 
            font-size: 11px; 
            font-weight: 600; 
            color: #666; 
            margin-top: 5px; 
        }

        /* --- IMPROVED FOOTER --- */
        .footer {
            background-color: var(--bg-footer);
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
        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            letter-spacing: 4px;
            text-transform: uppercase;
            font-weight: 800;
            margin-bottom: 20px;
        }
        .footer-column h3 {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 25px;
            color: #1a1a1a;
            font-weight: 700;
        }
        .footer-text { font-size: 12px; color: #666; line-height: 1.8; margin-bottom: 20px; }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 12px; }
        .footer-links a { text-decoration: none; color: #666; font-size: 11px; transition: 0.3s; }
        .footer-links a:hover { color: #000; padding-left: 5px; }
        
        .footer-bottom {
            max-width: 1400px;
            margin: 60px auto 0;
            padding-top: 30px;
            border-top: 1px solid #dcdad5;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .copyright { font-size: 10px; color: #888; text-transform: uppercase; letter-spacing: 1px; }

        /* --- MODAL --- */
        .modal-overlay {
            display: none; position: fixed; z-index: 3000; left: 0; top: 0;
            width: 100%; height: 100%; background-color: rgba(0,0,0,0.7);
            backdrop-filter: blur(5px); align-items: center; justify-content: center;
        }
        .modal-content {
            background-color: #f2ede4; padding: 50px 40px; width: 90%;
            max-width: 400px; text-align: center; position: relative;
        }
        .modal-btn {
            display: block; text-decoration: none; padding: 15px; font-size: 11px;
            text-transform: uppercase; letter-spacing: 2px; font-weight: 600;
            margin-bottom: 10px; transition: 0.3s;
        }
        .btn-login { background: #1a1a1a; color: #fff; }
        .btn-regis { border: 1px solid #1a1a1a; color: #1a1a1a; }

        @media (max-width: 1024px) {
            .product-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr; gap: 40px; }
            .hero-content h1 { font-size: 2.5rem; }
        }
    </style>
</head>
<body>

    <header class="header">
        <nav class="nav-left">
            <a href="beranda.php">Beranda</a>
            <a href="http://localhost/hilya_80/transaksi/menu.php">Menu</a>
            <a href="tentang.php">Tentang</a>
        </nav>
        <div class="logo-center">
            <a href="beranda.php" class="logo">Dapoer Negara</a>
        </div>
        <nav class="nav-right">
            <a href="#" onclick="toggleModal()"><i class="fa-regular fa-user"></i></a>
            <a href="#" onclick="toggleModal()"><i class="fa-solid fa-bag-shopping"></i></a>
        </nav>
    </header>

    <section class="hero-slider">
        <div class="slides-container" id="slidesContainer">
            <div class="slide">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80">
                <div class="hero-content">
                    <h4>Best Dish</h4>
                    <h1>Hidangan Spesial<br>Untuk Hari Anda</h1>
                </div>
            </div>
            <div class="slide">
                <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1200&q=80">
                <div class="hero-content">
                    <h4>Premium Taste</h4>
                    <h1>Bahan Baku Segar<br>Pilihan Chef</h1>
                </div>
            </div>
            <div class="slide">
                <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1200&q=80">
                <div class="hero-content">
                    <h4>Authentic</h4>
                    <h1>Pengalaman Kuliner<br>Tak Terlupakan</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <h2 class="section-title">Our Best Seller</h2>
        <div class="product-grid">
            <a href="javascript:void(0)" class="card" onclick="toggleModal()">
                <div class="image-wrapper">
                    <span class="badge">Best Seller</span>
                    <img src="Lasagna.jpg" class="card-image">
                </div>
                <h3 class="title">Lasagna</h3>
                <p class="price">Rp. 70.000</p>
            </a>
            <a href="javascript:void(0)" class="card" onclick="toggleModal()">
                <div class="image-wrapper">
                    <img src="Sate.jpg" class="card-image">
                </div>
                <h3 class="title">Sate</h3>
                <p class="price">Rp. 20.000</p>
            </a>
            <a href="javascript:void(0)" class="card" onclick="toggleModal()">
                <div class="image-wrapper">
                    <span class="badge">New</span>
                    <img src="Tteokbokki.jpg" class="card-image">
                </div>
                <h3 class="title">Tteokbokki</h3>
                <p class="price">Rp. 40.000</p>
            </a>
            <a href="javascript:void(0)" class="card" onclick="toggleModal()">
                <div class="image-wrapper">
                    <img src="Kebab.jpg" class="card-image">
                </div>
                <h3 class="title">Kebab</h3>
                <p class="price">Rp. 30.000</p>
            </a>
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
                    <a href="#" style="color:inherit;"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" style="color:inherit;"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" style="color:inherit;"><i class="fa-brands fa-whatsapp"></i></a>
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

    <div class="modal-overlay" id="loginModal">
        <div class="modal-content">
            <span style="position:absolute; right:20px; top:15px; cursor:pointer; font-size:24px;" onclick="toggleModal()">&times;</span>
            <h3 style="font-family:'Playfair Display'; letter-spacing:4px; margin-bottom:15px;">Dapoer Negara</h3>
            <p style="font-size:12px; color:#666; margin-bottom:30px;">Silakan login untuk menikmati layanan penuh kami.</p>
            <div class="btn-group">
                <a href="http://localhost/hilya_80/" class="modal-btn btn-login">Login Sekarang</a>
                <a href="http://localhost/hilya_80/register.php" class="modal-btn btn-regis">Registrasi</a>
            </div>
        </div>
    </div>

    <script>
        function toggleModal() {
            const modal = document.getElementById('loginModal');
            modal.style.display = (modal.style.display === 'flex') ? 'none' : 'flex';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('loginModal');
            if (event.target == modal) modal.style.display = 'none';
        }

        let currentIdx = 0;
        const slides = document.querySelectorAll('.slide');
        const container = document.getElementById('slidesContainer');
        const totalSlides = slides.length;

        function showSlide(index) {
            if (index >= totalSlides) currentIdx = 0;
            else if (index < 0) currentIdx = totalSlides - 1;
            else currentIdx = index;

            container.style.transform = `translateX(-${currentIdx * 100}%)`;
        }

        setInterval(() => {
            showSlide(currentIdx + 1);
        }, 5000);
    </script>
</body>
</html>