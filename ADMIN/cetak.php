<?php
include "koneksi.php";

$id_transaksi = $_GET['idt'];

$query_nota = mysqli_query($conn, "SELECT * FROM transaksi_80 WHERE idtrans = '$id_transaksi' LIMIT 1");
$data_nota = mysqli_fetch_array($query_nota);

if (!$data_nota) {
    echo "Data transaksi tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $id_transaksi; ?> - Dapoer Negara</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --font-main: 'Montserrat', sans-serif;
            --font-title: 'Playfair Display', serif;
            --dark: #1a1a1a;
            --gold: #a67c52;
        }

        body {
            font-family: var(--font-main);
            color: var(--dark);
            margin: 0;
            padding: 60px 20px; 
            background-color: #f9f9f9;
            position: relative;
        }

        .nav-print { 
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 1000;
        }
        
        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gold);
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .btn-back { background: var(--dark); }
        .btn-icon:hover { transform: scale(1.1); }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 40px;
            background-color: #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
        }

        .header {
            text-align: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 30px;
            margin-bottom: 30px;
        }

        .header h1 { 
            font-family: var(--font-title);
            margin: 0; 
            font-size: 32px; 
            color: var(--gold);
            letter-spacing: 2px;
        }
        
        .header p { font-size: 13px; color: #777; margin-top: 5px; }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            font-size: 14px;
        }

        .info-box h4 {
            font-family: var(--font-title);
            margin-bottom: 10px;
            color: var(--gold);
            text-transform: uppercase;
            border-bottom: 2px solid #f4f4f4;
            display: inline-block;
        }

        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        table th { 
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            color: #888;
            padding: 12px; 
            text-align: left;
            border-bottom: 2px solid #eee;
        }

        table td { padding: 15px 12px; border-bottom: 1px solid #f9f9f9; font-size: 14px; }

        .total-row td {
            font-size: 18px;
            font-weight: 700;
            color: var(--gold);
            padding-top: 20px;
            border-bottom: none;
        }

        @media print {
            .nav-print { display: none; }
            body { background-color: #fff; padding: 0; }
            .invoice-box { border: none; box-shadow: none; max-width: 100%; padding: 20px; }
        }
    </style>
</head>
<body>

    <div class="nav-print">
        <a href="riwayat.php" class="btn-icon btn-back" title="Kembali">
            <i class="fas fa-arrow-left"></i>
        </a>
        <button onclick="window.print()" class="btn-icon" title="Cetak">
            <i class="fas fa-print"></i>
        </button>
    </div>

    <div class="invoice-box">
        <div class="header">
            <h1>DAPOER NEGARA</h1>
            <p>Jl. Raya Utama No. 80, Kota Negara | WhatsApp: 0812-3456-7890</p>
        </div>

        <div class="info-section">
            <div class="info-box">
                <h4>Informasi Pembeli</h4>
                <p><strong><?= htmlspecialchars($data_nota['nama']); ?></strong></p>
                <p><?= htmlspecialchars($data_nota['alamat']); ?></p>
                <p><?= htmlspecialchars($data_nota['nohp']); ?></p>
            </div>
            <div class="info-box" style="text-align: right;">
                <h4>Detail Nota</h4>
                <p>ID Transaksi: <strong>#<?= $id_transaksi; ?></strong></p>
                <p>Tanggal: <?= date('d M Y', strtotime($data_nota['waktu_checkout'])); ?></p>
                <p>Waktu: <?= date('H:i', strtotime($data_nota['waktu_checkout'])); ?> WIB</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql_item = mysqli_query($conn, "SELECT t.*, b.nmbrg, b.hrgbrg 
                                               FROM transaksi_80 t 
                                               INNER JOIN barang_80 b ON t.idkjg = b.idbrg 
                                               WHERE t.idtrans = '$id_transaksi'");
                $no = 1;
                $grand_total = 0;
                while ($item = mysqli_fetch_array($sql_item)) {
                    $grand_total += $item['bayar'];
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td style="font-weight: 500;"><?= htmlspecialchars($item['nmbrg']); ?></td>
                    <td>Rp <?= number_format($item['hrgbrg'], 0, ',', '.'); ?></td>
                    <td style="text-align: center;"><?= $item['jmlbeli']; ?></td>
                    <td style="text-align: right; font-weight: 600;">Rp <?= number_format($item['bayar'], 0, ',', '.'); ?></td>
                </tr>
                <?php } ?>
                <tr class="total-row">
                    <td colspan="4" style="text-align: right;">Total Pembayaran</td>
                    <td style="text-align: right;">Rp <?= number_format($grand_total, 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top: 60px; text-align: center; border-top: 1px dashed #eee; padding-top: 20px;">
            <p style="font-family: var(--font-title); font-size: 18px; color: var(--gold);">Terima Kasih</p>
            <p style="font-size: 11px; color: #000; text-transform: uppercase; letter-spacing: 1px;">Silahkan berkunjung kembali ke Dapoer Negara</p>
        </div>
    </div>

</body>
</html>