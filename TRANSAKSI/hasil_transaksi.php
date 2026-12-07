<?php
include "koneksi.php";
session_start();

if (!isset($_GET['idt']) || empty($_GET['idt'])) {
    die("ID Transaksi tidak ditemukan");
}

$idt = mysqli_real_escape_string($conn, $_GET['idt']);

$sql_ref = mysqli_query($conn, "SELECT * FROM transaksi_80 WHERE idtrans = '$idt'");
$ref = mysqli_fetch_array($sql_ref);

if (!$ref) { die("Data tidak ditemukan"); }

$w_ref = $ref['waktu_checkout']; 
$n_ref = $ref['nama'];

$sql_items = mysqli_query($conn, "
    SELECT b.nmbrg, b.hrgbrg, t.jmlbeli, t.bayar
    FROM transaksi_80 t
    INNER JOIN barang_80 b ON t.idkjg = b.idbrg
    WHERE t.nama = '$n_ref' AND t.waktu_checkout = '$w_ref'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Transaksi - Dapoer Negara</title>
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
            width: 100%;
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
            max-width: 1200px;
            margin: auto;
            min-height: 400px;
        }
        .success-status {
            text-align: center;
            color: #27ae60;
            margin-bottom: 35px;
        }
        .success-status i {
            font-size: 55px;
            margin-bottom: 10px;
        }
        .success-status h3 {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 800;
        }

        .nota-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .nota-header h2 {
            font-family: var(--font-title);
            font-size: 34px;
            letter-spacing: 8px;
            text-transform: uppercase;
            font-weight: 800;
            color: #000;
        }
        .nota-header p {
            font-size: 11px;
            letter-spacing: 4px;
            color: #000;
            text-transform: uppercase;
            font-weight: 700;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
            padding: 30px 0;
        }
        .info-item label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #000;
            margin-bottom: 8px;
            font-weight: 800;
        }
        .info-item p {
            font-size: 15px;
            font-weight: 700;
            color: #000;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            padding: 20px 0;
            border-bottom: 1px solid #f2f2f2;
            color: #000;
        }
        .item-name {
            font-size: 15px;
            font-weight: 600;
        }
        .item-price {
            font-size: 15px;
            font-weight: 800;
        }

        .total-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
        }
        .total-box {
            width: 100%;
            max-width: 400px;
            color: #000;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 15px;
            font-weight: 700;
        }
        .grand-total {
            font-size: 16px;
            font-weight: 800;
            border-top: 2px solid #000;
            padding-top: 15px;
            margin-top: 10px;
        }

        .action-buttons {
            display: flex;
            gap: 20px;
            margin-top: 60px;
            justify-content: center;
        }
        .btn-print {
            background: #000;
            color: #fff;
            border: none;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-back {
            background: #fff;
            color: #000;
            border: 2px solid #000;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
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

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="mySidebar">
    <div class="sidebar-header"><a href="#" class="sidebar-logo">Dapoer Negara</a></div>
    <ul class="sidebar-menu">
        <li><a href="http://localhost/hilya_80/beranda.php"><i class="fas fa-home"></i> Beranda</a></li>
        <li><a href="index.php"><i class="fas fa-utensils"></i> Menu & Barang</a></li>
        <li><a href="http://localhost/hilya_80/transaksi/tentang.php"><i class="fas fa-info-circle"></i> Tentang</a></li>
        <li><a href="http://localhost/hilya_80/"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="action-bar">
    <div class="action-left">
        <button class="btn-hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h2 class="page-title">NOTA PESANAN</h2>
    </div>
    <div class="action-right">
        <a href="index.php" style="color:black; font-size:24px;"><i class="fas fa-long-arrow-alt-left"></i></a>
        <a href="data_keranjang.php" class="btn-cart-icon"><i class="fas fa-shopping-bag"></i></a>
    </div>
</div>

<div class="main-content">
    <div class="success-status">
        <i class="fas fa-check-circle"></i>
        <h3>Transaksi Berhasil</h3>
    </div>

    <div class="nota-header">
        <h2>Dapoer Negara</h2>
        <p>Bukti Pembayaran Resmi</p>
    </div>

    <div class="info-grid">
        <div class="info-item"><label>No. Invoice</label><p>#TRX-<?php echo $idt; ?></p></div>
        <div class="info-item"><label>Tanggal & Waktu</label><p><?php echo date('d M Y, H:i', strtotime($w_ref)); ?></p></div>
        <div class="info-item"><label>Nama Pelanggan</label><p><?php echo $ref['nama']; ?></p></div>
        <div class="info-item"><label>Alamat Pengiriman</label><p><?php echo $ref['alamat']; ?></p></div>
    </div>

    <?php 
    $g_sub = 0; $g_bayar = 0;
    while ($item = mysqli_fetch_array($sql_items)) { 
        $sub = $item['hrgbrg'] * $item['jmlbeli'];
        $g_sub += $sub; $g_bayar += $item['bayar'];
    ?>
    <div class="item-row">
        <div class="item-name"><?php echo $item['nmbrg']; ?> <span style="font-weight: 800;">(x<?php echo $item['jmlbeli']; ?>)</span></div>
        <div class="item-price">Rp. <?php echo number_format($sub, 0, ',', '.'); ?></div>
    </div>
    <?php } ?>

    <div class="total-container">
        <div class="total-box">
            <div class="total-row"><span>Subtotal</span><span>Rp. <?php echo number_format($g_sub, 0, ',', '.'); ?></span></div>
            <div class="total-row"><span>Potongan Harga</span><span style="color: #e74c3c;">- Rp. <?php echo number_format($g_sub - $g_bayar, 0, ',', '.'); ?></span></div>
            <div class="total-row grand-total"><span>TOTAL BAYAR</span><span>Rp. <?php echo number_format($g_bayar, 0, ',', '.'); ?></span></div>
        </div>
    </div>

    <div class="action-buttons">
        <a href="cetak.php?idt=<?php echo $idt; ?>" class="btn-print"><i class="fas fa-print"></i> CETAK NOTA</a>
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