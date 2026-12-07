<?php
include "koneksi.php";

if (!isset($_GET['idt']) || empty($_GET['idt'])) {
    die("ID Transaksi tidak ditemukan atau kosong di URL");
}

$idt = mysqli_real_escape_string($conn, $_GET['idt']);

$sql_ref = mysqli_query($conn, "SELECT * FROM transaksi_80 WHERE idtrans = '$idt'");
$ref = mysqli_fetch_array($sql_ref);

if (!$ref) {
    die("Data transaksi tidak ditemukan");
}

$waktu_cek = $ref['waktu_checkout'];
$nama_cek = $ref['nama'];

$sql_items = mysqli_query($conn, "
    SELECT t.*, b.nmbrg, b.hrgbrg, 
           SUM(t.jmlbeli) as total_qty, 
           SUM(t.bayar) as total_bayar_item
    FROM transaksi_80 t
    INNER JOIN barang_80 b ON t.idkjg = b.idbrg
    WHERE t.nama = '$nama_cek' 
    AND t.waktu_checkout = '$waktu_cek'
    GROUP BY b.idbrg");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak-Dapoer Negara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .invoice-card {
            background-color: #fff;
            width: 800px;
            padding: 60px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            position: relative;
        }
        .header {
            border-bottom: 2px solid #333;
            padding-bottom: 30px;
            margin-bottom: 40px;
            position: relative;
            min-height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-box {
            position: absolute;
            left: 0;
            top: 0;
        }
        .logo-box img {
            width: 120px;
            height: auto;
        }
        .header-text {
            text-align: center;
            width: 100%;
        }
        .header-text h1 {
            margin: 0;
            font-size: 40px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #000;
        }
        .header-detail {
            margin: 5px 0 0 0;
            font-size: 14px;
            color: #333;
            font-weight: 500;
        }
        .info-top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            font-size: 15px;
            line-height: 1.6;
        }
        .info-left b, .info-right b {
            display: block;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            text-transform: uppercase;
            font-size: 14px;
            padding: 15px 5px;
            border-bottom: 2px solid #333;
            text-align: right;
        }
        th:first-child {
            text-align: left;
        }
        td {
            padding: 15px 5px;
            border-bottom: 1px solid #ddd;
            font-size: 16px;
            text-align: right;
        }
        td:first-child {
            text-align: left;
            text-transform: uppercase;
        }
        .bg-grey {
            background-color: #f9f9f9;
        }
        .total-section {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            margin-top: 20px;
        }
        .total-row {
            display: flex;
            width: 320px;
            justify-content: space-between;
            padding: 5px 0;
            font-size: 16px;
        }
        .discount-text {
            color: #e74c3c;
        }
        .grand-total {
            font-weight: bold;
            font-size: 20px;
            border-top: 2px solid #333;
            margin-top: 10px;
            padding-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 80px;
            font-size: 28px;
            font-weight: bold;
            text-transform: uppercase;
            border-top: 1px solid #eee;
            padding-top: 40px;
        }

        .no-print-area { 
            position: fixed; 
            top: 20px; 
            left: 20px; 
            display: flex; 
            gap: 20px; 
            z-index: 999;
        }
        .clean-icon { 
            color: #333; 
            font-size: 24px; 
            text-decoration: none; 
            background: none; 
            border: none; 
            cursor: pointer; 
            padding: 0;
            opacity: 0.5;
            transition: opacity 0.3s;
        }
        .clean-icon:hover {
            opacity: 1;
            color: #000;
        }

        @media print { 
            body {
                background: none;
                padding: 0;
            } 
            .invoice-card {
                box-shadow: none;
                width: 100%;
                border: none;
            } 
            .no-print-area {
                display: none !important;
            } 
        }
    </style>
</head>
<body>

<div class="no-print-area">
    <a href="index.php" class="clean-icon" title="Kembali ke Menu Utama">
        <i class="fas fa-house"></i>
    </a>
    <button onclick="window.print()" class="clean-icon" title="Cetak Ulang">
        <i class="fas fa-print"></i>
    </button>
</div>

<div class="invoice-card">
    <div class="header">
        <div class="logo-box">
            <img src="lg.png" alt="Logo">
        </div>
        <div class="header-text">
            <h1>Dapoer Negara</h1>
            <p class="header-detail">Alamat: Jl. Kuliner No. 123, Indonesia</p>
            <p class="header-detail">Telp: (021) 123-4567 | Email: info@dapoernegara.com</p>
        </div>
    </div>

    <div class="info-top">
        <div class="info-left">
            <b>Kepada :</b>
            <?php echo $ref['nama']; ?><br>
            <?php echo $ref['alamat']; ?><br>
            <?php echo $ref['nohp']; ?>
        </div>
        <div style="text-align: right;">
            <b>Tanggal Checkout :</b>
            <?php echo date('d-m-Y H:i', strtotime($ref['waktu_checkout'])); ?>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 45%;">Barang</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_subtotal = 0;
            $total_bayar_akhir = 0;
            
            while ($item = mysqli_fetch_array($sql_items)) { 
                $sub = $item['hrgbrg'] * $item['total_qty'];
                $total_subtotal += $sub;
                $total_bayar_akhir += $item['total_bayar_item'];
            ?>
            <tr class="bg-grey">
                <td><?php echo $item['nmbrg']; ?></td>
                <td>RP. <?php echo number_format($item['hrgbrg'], 0, ',', '.'); ?></td>
                <td><?php echo $item['total_qty']; ?></td>
                <td>RP. <?php echo number_format($sub, 0, ',', '.'); ?></td>
            </tr>
            <?php } 
            $nilai_diskon = $total_subtotal - $total_bayar_akhir;
            ?>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span>SUB TOTAL :</span>
            <span>RP. <?php echo number_format($total_subtotal, 0, ',', '.'); ?></span>
        </div>
        <div class="total-row discount-text">
            <span>DISKON% :</span>
            <span>RP. <?php echo number_format($nilai_diskon, 0, ',', '.'); ?></span>
        </div>
        <div class="total-row grand-total">
            <span>TOTAL BAYAR :</span>
            <span>RP. <?php echo number_format($total_bayar_akhir, 0, ',', '.'); ?></span>
        </div>
    </div>

    <div class="footer">
       <div style="text-align: center; margin-top: 20px; color: #555; font-size: 0.9rem;">
            <p style="margin: 0; font-weight: 600; text-transform: none;">Terima kasih telah berbelanja!</p>
            <p style="margin: 5px 0 0 0; font-style: italic; text-transform: none;">Sampai jumpa kembali di Dapoer Negara</p>
        </div>
    </div>
</div>

<script>
    window.onload = function() {
        window.print();
    };
</script>

</body>
</html>