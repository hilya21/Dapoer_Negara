<?php
include "koneksi.php";
session_start();

// --- LOGIKA PENGAMBILAN DATA ---
$items = [];
$ids_to_process = [];

if (isset($_POST['idkjg_pilihan'])) {
    $ids_to_process = $_POST['idkjg_pilihan'];
} elseif (isset($_GET['idkjg'])) {
    $ids_to_process[] = $_GET['idkjg'];
}

if (!empty($ids_to_process)) {
    $clean_ids = array_map(function($id) use ($conn) {
        return mysqli_real_escape_string($conn, $id);
    }, $ids_to_process);
    
    $ids_string = "'" . implode("','", $clean_ids) . "'";
    
    $sqln = mysqli_query($conn, "SELECT keranjang_80.idkjg, keranjang_80.qty, barang_80.* FROM keranjang_80 
                                INNER JOIN barang_80 ON keranjang_80.idbrg = barang_80.idbrg 
                                WHERE idkjg IN ($ids_string)");
    
    while ($row = mysqli_fetch_array($sqln)) {
        $row['qty_display'] = $row['qty']; 
        $items[] = $row;
    }
}

// --- LOGIKA SIMPAN TRANSAKSI ---
if (isset($_POST['button'])) {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
    $nohp    = mysqli_real_escape_string($conn, $_POST['nohp']);
    $tgl     = date('Y-m-d');
    $waktu_sekarang = date('Y-m-d H:i:s'); 

    $idbrgs         = $_POST['idbrg_arr'];
    $idkjgs         = $_POST['idkjg_arr']; 
    $jml_per_baris = $_POST['jml_per_baris_arr']; 
    $hargas         = $_POST['harga_arr'];

    $total_awal = 0;
    foreach ($hargas as $k => $v) { $total_awal += ($v * $jml_per_baris[$k]); }
    $p_diskon = 0;
    if ($total_awal >= 3000000) $p_diskon = 0.20;
    else if ($total_awal >= 2000000) $p_diskon = 0.15;
    else if ($total_awal >= 1000000) $p_diskon = 0.10;

    foreach ($idbrgs as $key => $idbrg) {
        $jml = $jml_per_baris[$key];
        $sub = $hargas[$key] * $jml;
        $bayar_item = $sub - ($sub * $p_diskon);
        $kjg_id = $idkjgs[$key];

        $query = "INSERT INTO transaksi_80 (idkjg, nama, alamat, nohp, tgltrans, bayar, jmlbeli, waktu_checkout) 
                  VALUES ('$idbrg', '$nama', '$alamat', '$nohp', '$tgl', '$bayar_item', '$jml', '$waktu_sekarang')";
        
        if (mysqli_query($conn, $query)) {
            $idt_baru = mysqli_insert_id($conn);
            mysqli_query($conn, "UPDATE barang_80 SET stokbrg = stokbrg - $jml WHERE idbrg = '$idbrg'");
            mysqli_query($conn, "DELETE FROM keranjang_80 WHERE idkjg = '$kjg_id'");
        }
    }
    echo "<script>alert('Berhasil!'); window.location='hasil_transaksi.php?idt=$idt_baru';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Dapoer Negara</title>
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
        }

        .main-content { 
            padding: 60px 40px;
            min-height: 50vh; 
            }
        .checkout-container { 
            max-width: 1400px; 
            margin: 0 auto; 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 50px; 
        }
        
        .section-title { 
            font-family: var(--font-title); 
            font-size: 18px; 
            margin-bottom: 25px; 
            border-bottom: 1px solid #1a1a1a; 
            padding-bottom: 10px; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            font-weight: 800; 
        }

        .product-list-item { 
            display: flex; 
            gap: 25px; 
            background: #fff; 
            padding: 20px; 
            border-radius: 4px; 
            margin-bottom: 15px; 
            border: 1px solid #f2f2f2; 
            align-items: center; 
        }
        
        .product-list-item img { 
            width: 100px; 
            height: 130px; 
            object-fit: cover; 
            border-radius: 4px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
        }
        .item-info p { 
            margin-bottom: 5px; 
            font-size: 14px; 
        }
        .item-name { 
            font-weight: 800; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            color: #1a1a1a; 
            font-size: 16px; 
        }
        
        .price-text-sm { 
            color: #888; 
            font-size: 15px;
        }
        .subtotal-text-lg { 
            font-weight: 800; 
            color: #1a1a1a; 
            font-size: 17px;
            margin-top: 5px; 
        }

        .form-card { 
            background: #fff; 
            padding: 0px; 
        }
        .form-group { 
            margin-bottom: 20px; 
        }
        .form-group label { 
            display: block; 
            font-size: 15px; 
            font-weight: 700; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            margin-bottom: 8px; 
            color: #1a1a1a; 
        }
        .form-group input { 
            width: 100%; 
            padding: 14px; 
            border: 1px solid #dddcd8; 
            font-size: 14px; 
            outline: none; 
        }
        .form-group input[readonly] { 
            background: #f9f9f9; 
            border-style: dashed; 
            font-weight: 700; 
            color: #1a1a1a; 
        }

        .btn-submit { 
            width: 35%; 
            background: #1a1a1a; 
            color: #fff; 
            padding: 18px; 
            border: none; 
            font-weight: 700; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            cursor: pointer; 
            transition: 0.4s; 
            margin-top: 20px; 
            border-radius: 50px; 
        }
        .btn-submit:hover { 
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
        <h2 class="page-title">CHECKOUT</h2>
    </div>
    <div class="action-right">
        <a href="data_keranjang.php" style="color:black; font-size:24px;"><i class="fas fa-long-arrow-alt-left"></i></a>
        <a href="data_keranjang.php" class="btn-cart-icon"><i class="fas fa-shopping-bag"></i></a>
    </div>
</div>

<div class="main-content">
    <form method="POST">
        <div class="checkout-container">
            <div class="summary-section">
                <h3 class="section-title">Pesanan Anda</h3>
                <?php 
                $total_harga_dasar = 0;
                foreach ($items as $item): 
                    $sub_harga_per_item = $item['hrgbrg'] * $item['qty_display'];
                    $total_harga_dasar += $sub_harga_per_item;
                ?>
                <div class="product-list-item">
                    <img src="/hilya_80/ADMIN/gambar/<?php echo $item['gambar']; ?>" alt="Produk">
                    <div class="item-info">
                        <p class="item-name"><?php echo $item['nmbrg']; ?></p>
                        <p class="price-text-sm">Rp. <?php echo number_format($item['hrgbrg'], 0, ',', '.'); ?> x <?php echo $item['qty_display']; ?></p>
                        <p class="subtotal-text-lg">Subtotal: Rp. <?php echo number_format($sub_harga_per_item, 0, ',', '.'); ?></p>
                    </div>
                    
                    <input type="hidden" name="idkjg_arr[]" value="<?php echo $item['idkjg']; ?>">
                    <input type="hidden" name="idbrg_arr[]" value="<?php echo $item['idbrg']; ?>">
                    <input type="hidden" name="harga_arr[]" value="<?php echo $item['hrgbrg']; ?>">
                    <input type="hidden" name="jml_per_baris_arr[]" value="<?php echo $item['qty_display']; ?>">
                </div>
                <?php endforeach; ?>
                <input type="hidden" id="hrg_dasar_all" value="<?php echo $total_harga_dasar; ?>">
            </div>

            <div class="form-section">
                <div class="form-card">
                    <h3 class="section-title">Data Pengiriman</h3>
                    <div class="form-group">
                        <label>Nama Penerima</label>
                        <input type="text" name="nama" placeholder="NAMA LENGKAP" required>
                    </div>
                    <div class="form-group">
                        <label>No. Handphone</label>
                        <input type="text" name="nohp" placeholder="08XXXXXXXXXX" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat Pengiriman</label>
                        <input type="text" name="alamat" placeholder="ALAMAT LENGKAP" required>
                    </div>

                    <div style="background: #fdfdfd; padding: 25px; border: 1px solid #f2f2f2; margin-top: 30px;">
                        <div class="form-group">
                            <label>Total Belanja</label>
                            <input type="text" id="total" readonly style="font-size: 16px;">
                        </div>
                        <div class="form-group">
                            <label>Diskon%</label>
                            <input type="text" id="potongan" style="color: #e74c3c; font-size: 16px;" readonly>
                        </div>
                        <div class="form-group">
                            <label>Total Bayar</label>
                            <input type="text" id="bayar" readonly style="font-size: 17px; border: 1px solid #1a1a1a; font-weight: 800;">
                        </div>
                    </div>

                    <button type="submit" name="button" class="btn-submit">Beli Sekarang</button>
                </div>
            </div>
        </div>
    </form>
</div>

<footer class="footer">
    <div class="footer-grid">
        <div class="footer-column">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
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

    function proses() {
        let total = parseFloat(document.getElementById('hrg_dasar_all').value) || 0;
        let diskon = 0;
        if (total >= 3000000) diskon = 0.20 * total;
        else if (total >= 2000000) diskon = 0.15 * total;
        else if (total >= 1000000) diskon = 0.10 * total;
        
        document.getElementById('total').value = "Rp. " + total.toLocaleString('id-ID');
        document.getElementById('potongan').value = "Rp. " + diskon.toLocaleString('id-ID');
        document.getElementById('bayar').value = "Rp. " + (total - diskon).toLocaleString('id-ID');
    }
    window.onload = proses;
</script>

</body>
</html>