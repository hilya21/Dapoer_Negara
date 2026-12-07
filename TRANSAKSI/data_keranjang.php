<?php 
session_start(); 
include "koneksi.php"; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Dapoer Negara</title>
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
            min-height: 50vh;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            max-width: 1400px;
            margin: 0 auto;
        }
        th {
            text-align: left;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 20px 10px;
            color: #1a1a1a;
            border-bottom: 1px solid #eee;
            font-weight: 800;
        }
        td {
            padding: 25px 10px;
            border-bottom: 1px solid #f9f9f9;
            color: #1a1a1a;
            font-size: 15px;
        }

        .product-cell {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .product-img {
            width: 75px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .product-name {
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #1a1a1a;
            display: block;
            margin-bottom: 5px;
            font-size: 16px;
        }
        .product-desc {
            font-size: 13px;
            color: #666;
            max-width: 350px;
            line-height: 1.6;
            font-weight: 400;
        }
        .price-text {
            font-weight: 700;
            color: #1a1a1a;
            font-size: 16px;
        }

        .btn-checkout-bulk {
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
            margin-top: 40px;
            float: right;
        }
        .btn-checkout-bulk:hover {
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

        input[type="checkbox"] {
            accent-color: #1a1a1a;
            width: 18px;
            height: 18px;
            cursor: pointer;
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
        <li><a href="index.php" class="active"><i class="fas fa-utensils"></i> Menu & Barang</a></li>
        <li><a href="tentang.php"><i class="fas fa-info-circle"></i> Tentang</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="action-bar">
    <div class="action-left">
        <button class="btn-hamburger" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <h2 class="page-title">KERANJANG</h2>
    </div>
    <div class="action-right">
        <a href="index.php" style="color:black; font-size:24px;"><i class="fas fa-long-arrow-alt-left"></i></a>
        <a href="data_keranjang.php" class="btn-cart-icon"><i class="fas fa-shopping-bag"></i></a>
    </div>
</div>

<div class="main-content">
    <form action="transaksi.php" method="POST" onsubmit="return validasiPilihan()">
        <table>
            <thead>
                <tr>
                    <th width="40"><input type="checkbox" id="selectAll"></th>
                    <th width="50">NO</th>
                    <th>PRODUK</th>
                    <th>HARGA</th>
                    <th style="text-align: center;">QTY</th>
                    <th>SUBTOTAL</th>
                    <th width="150">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = mysqli_query($conn,"
                    SELECT keranjang_80.*, barang_80.nmbrg, barang_80.hrgbrg, barang_80.gambar, barang_80.deskripsi 
                    FROM keranjang_80
                    INNER JOIN barang_80 ON keranjang_80.idbrg = barang_80.idbrg
                ");
                $no = 1;
                if(mysqli_num_rows($sql) > 0){
                    while ($r = mysqli_fetch_array($sql)) {
                        $subtotal = $r['hrgbrg'] * $r['qty']; 
                ?>
                <tr>
                    <td><input type="checkbox" name="idkjg_pilihan[]" value="<?= $r['idkjg']; ?>" class="item-checkbox"></td>
                    <td style="font-weight: 700;"><?= str_pad($no++, 2, "0", STR_PAD_LEFT); ?></td>
                    <td>
                        <div class="product-cell">
                            <img src="/hilya_80/ADMIN/gambar/<?= $r['gambar']; ?>" class="product-img">
                            <div>
                                <span class="product-name"><?= htmlspecialchars($r['nmbrg']); ?></span>
                                <p class="product-desc"><?= substr(strip_tags($r['deskripsi']), 0, 80); ?>...</p>
                            </div>
                        </div>
                    </td>
                    <td class="price-text">Rp. <?= number_format($r['hrgbrg'],0,',','.'); ?></td>
                    <td style="text-align: center; font-weight: 700;"><?= $r['qty']; ?></td>
                    <td class="price-text">Rp. <?= number_format($subtotal,0,',','.'); ?></td>
                    <td>
                        <div style="display:flex; gap:15px;">
                            <a href="keranjang_del.php?idkjg=<?= $r['idkjg']; ?>" style="color:#1a1a1a; 
                            text-decoration:none; font-size:22px;" onclick="return confirm('Hapus?')">
                            <i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='7' style='text-align:center; padding: 100px 0; letter-spacing: 2px; 
                    color: #888; font-size: 18px;'>TAS BELANJA KOSONG</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <?php if(mysqli_num_rows($sql) > 0): ?>
            <button type="submit" name="checkout_pilihan" class="btn-checkout-bulk">Proses Checkout</button>
        <?php endif; ?>
    </form>
    <div style="clear: both;"></div>
</div>

<footer class="footer">
    <div class="footer-grid">
        <div class="footer-column">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                <img src="lg.png" alt="Logo" style="height: 50px; width: auto;">
                <div style="font-family: 'Playfair Display', serif; font-size: 20px; letter-spacing: 4px; 
                text-transform: uppercase; font-weight: 800; color: #1a1a1a;">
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

    document.getElementById('selectAll').onclick = function() {
        var checkboxes = document.getElementsByClassName('item-checkbox');
        for (var checkbox of checkboxes) {
            checkbox.checked = this.checked;
        }
    }

    function validasiPilihan() {
        var checkboxes = document.getElementsByClassName('item-checkbox');
        var terpilih = false;
        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].checked) { terpilih = true; break; }
        }
        if (!terpilih) {
            alert("Pilih produk terlebih dahulu sebelum melakukan checkout!");
            return false;
        }
        return true;
    }
</script>
</body>
</html>