<?php 
session_start(); 
include "koneksi.php"; 

if (!isset($_GET['idb'])) {
    header("Location: index.php");
    exit;
}
$idb = mysqli_real_escape_string($conn, $_GET['idb']);

$sql = mysqli_query($conn, "SELECT * FROM barang_80 WHERE idbrg='$idb'");
$r   = mysqli_fetch_array($sql);

if (!$r) {
    echo "<script>alert('Barang tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

if (isset($_POST['button'])) {
    $idbrg = mysqli_real_escape_string($conn, $_POST['idbrg']);
    $qty_input = (int)$_POST['qty']; 
    $stok_tersedia = (int)$r['stokbrg'];

    if ($qty_input > $stok_tersedia) {
        echo "<script>alert('Maaf, stok tidak mencukupi!');</script>";
    } elseif ($qty_input <= 0) {
        echo "<script>alert('Jumlah minimal adalah 1');</script>";
    } else {
        $cek_keranjang = mysqli_query($conn, "SELECT * FROM keranjang_80 WHERE idbrg='$idbrg'");
        if (mysqli_num_rows($cek_keranjang) > 0) {
            $query_aksi = "UPDATE keranjang_80 SET qty = qty + $qty_input WHERE idbrg='$idbrg'";
        } else {
            $query_aksi = "INSERT INTO keranjang_80 (idbrg, qty) VALUES ('$idbrg', '$qty_input')";
        }
        $eksekusi = mysqli_query($conn, $query_aksi);
        if ($eksekusi) {
            echo "<script>alert('Barang berhasil ditambahkan ke keranjang'); window.location='data_keranjang.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Menu - Dapoer Negara</title>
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
            padding: 60px 40px; 
        }
        .detail-container { 
            display: flex; 
            gap: 60px; 
            max-width: 900px; 
            margin: auto; 
            align-items: flex-start; 
        }
        .image-section { 
            flex: 1.2; 
        }
        .image-section img { 
            width: 100%; 
            height: 500px; 
            object-fit: cover; 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        }
        
        .info-section { 
            flex: 1; 
        }
        .product-title { 
            font-family: var(--font-title); 
            font-size: 36px; 
            text-transform: uppercase; 
            margin-bottom: 15px; 
            letter-spacing: 2px; 
        }
        .product-price { 
            font-size: 24px; 
            font-weight: 600; 
            color: #444; 
            margin-bottom: 25px; 
        }
        .divider { 
            height: 1px; 
            background: #eee; 
            margin: 25px 0; 
        }
        .description { 
            line-height: 1.8; 
            color: #666; 
            font-size: 15px; 
            margin-bottom: 30px; 
        }

        .quantity-control { 
            display: flex; 
            align-items: center; 
            gap: 20px; 
            margin-bottom: 40px; 
        }
        .qty-group { 
            display: flex; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            overflow: hidden; 
        }
        .btn-qty { 
            background: #f9f9f9; 
            border: none; 
            width: 45px; 
            height: 45px; 
            cursor: pointer; 
            font-size: 18px; 
        }
        .qty-input { 
            width: 60px; 
            text-align: center; 
            border: none; 
            border-left: 1px solid #ddd; 
            border-right: 1px solid #ddd; 
            font-weight: 700; 
        }

        .btn-add-cart {
            background: var(--primary-black); 
            color: #fff; 
            border: none; 
            padding: 15px 35px;
            border-radius: 50px; 
            font-weight: 700; 
            text-transform: uppercase;
            letter-spacing: 2px; 
            font-size: 12px; 
            cursor: pointer; 
            transition: 0.4s;
            display: flex; 
            align-items: center; 
            gap: 10px;
        }
        .btn-add-cart:hover { 
            background: #333; 
            transform: translateY(-2px); 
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

        @media (max-width: 900px) { 
            .detail-container { 
                flex-direction: column; 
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
        <li><a href="http://localhost/hilya_80/beranda.php"><i class="fas fa-home"></i> Beranda</a></li>
        <li><a href="index.php" class="active"><i class="fas fa-utensils"></i> Menu & Barang</a></li>
        <li><a href="http://localhost/hilya_80/transaksi/tentang.php"><i class="fas fa-info-circle"></i> Tentang</a></li>
        <li><a href="http://localhost/hilya_80/"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="action-bar">
    <div class="action-left">
        <button class="btn-hamburger" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <h2 class="page-title">MENU</h2>
    </div>
    <div class="action-right">
        <a href="index.php" style="color:black; font-size:24px;"><i class="fas fa-long-arrow-alt-left"></i></a>
        <a href="data_keranjang.php" class="btn-cart-icon"><i class="fas fa-shopping-bag"></i></a>
    </div>
</div>

<div class="main-content">
    <div class="detail-container">
        <div class="image-section">
            <img src="/hilya_80/ADMIN/gambar/<?= $r['gambar']; ?>" alt="<?= $r['nmbrg']; ?>">
        </div>

        <div class="info-section">
            <h1 class="product-title"><?= $r['nmbrg']; ?></h1>
            <p class="product-price">Rp. <?= number_format($r['hrgbrg'],0,',','.'); ?></p>
            <div class="divider"></div>
            <p class="description"><?= $r['deskripsi']; ?></p>
            <div class="divider"></div>

            <form method="post">
                <input type="hidden" name="idbrg" value="<?= $r['idbrg']; ?>">
                <div class="quantity-control">
                    <div class="qty-group">
                        <button type="button" class="btn-qty" onclick="changeQty(-1)"><i class="fas fa-minus"></i></button>
                        <input type="number" name="qty" id="qtyInput" class="qty-input" value="1" readonly>
                        <button type="button" class="btn-qty" onclick="changeQty(1)"><i class="fas fa-plus"></i></button>
                    </div>
                    <span style="color: #888; font-size: 13px;">Stok Tersedia: <strong><?= $r['stokbrg']; ?></strong></span>
                </div>

                <button type="submit" name="button" class="btn-add-cart" <?= $r['stokbrg'] <= 0 ? 'disabled style="background:#ccc;"' : '' ?>>
                    <i class="fas fa-shopping-bag"></i>
                    <?= $r['stokbrg'] <= 0 ? 'Stok Habis' : 'Tambah ke Keranjang' ?>
                </button>
            </form>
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

    function changeQty(amt) {
        let input = document.getElementById('qtyInput');
        let val = parseInt(input.value) + amt;
        let stok = <?= (int)$r['stokbrg']; ?>;
        if (val < 1) val = 1;
        if (val > stok) val = stok;
        input.value = val;
    }
</script>
</body>
</html>