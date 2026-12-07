<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang - Dapoer Negara</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark-text: #1a1a1a;
            --gold-accent: #a67c52;
            --soft-black: #252525; 
            --font-main: 'Montserrat', sans-serif;
            --font-title: 'Playfair Display', serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: var(--font-main); }

        body {
            background-color: #f0f0f0;
            background-image: linear-gradient(rgba(240, 240, 240, 0.85), rgba(240, 240, 240, 0.85)), url("bck.png");
            background-size: cover;
            background-attachment: fixed;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background-color: var(--soft-black);
            height: 100vh;
            position: fixed;
            left: -260px;
            top: 0;
            box-shadow: 4px 0 15px rgba(0,0,0,0.2);
            transition: all 0.4s ease;
            z-index: 1000;
        }

        .sidebar.active { left: 0; }

        .sidebar-header {
            padding: 40px 25px;
            color: #fff;
            text-align: center;
            font-family: var(--font-title);
            font-size: 20px;
            letter-spacing: 2px;
            border-bottom: 1px solid #3d3d3d;
        }

        .sidebar-menu { list-style: none; padding-top: 20px; }
        .sidebar-menu li a {
            display: flex; align-items: center; padding: 16px 25px;
            color: #d1d1d1; text-decoration: none; transition: 0.3s;
            font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: #111; color: var(--gold-accent); border-left: 5px solid var(--gold-accent);
        }
        .sidebar-menu li a i { margin-right: 15px; width: 20px; }

        /* MAIN CONTENT AREA */
        .main-content {
            width: 100%;
            padding: 40px;
            transition: all 0.4s ease;
        }

        @media (min-width: 992px) {
            .sidebar.active ~ .main-content { padding-left: 300px; }
        }

        .container {
            background: #ffffff;
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }

        /* HEADER & MENU TOGGLE */
        .header-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #f4f4f4;
            padding-bottom: 15px;
        }

        .title-section { display: flex; align-items: center; gap: 20px; }

        .menu-toggle {
            font-size: 24px;
            cursor: pointer;
            color: var(--dark-text);
            transition: 0.3s;
        }
        .menu-toggle:hover { color: var(--gold-accent); }

        h2 {
            font-family: var(--font-title);
            color: var(--dark-text);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 24px;
        }

        .nav-icons { display: flex; gap: 25px; }
        .nav-icon-link {
            color: var(--soft-black);
            text-decoration: none;
            font-size: 22px;
            transition: 0.3s;
        }
        .nav-icon-link:hover { color: var(--gold-accent); transform: translateY(-3px); }

        /* TABLE STYLES */
        .table-responsive { overflow-x: auto; }
        .data-table { width: 100%; min-width: 1200px; border-collapse: collapse; }
        
        .data-table th {
            background: #f8f8f8;
            color: var(--dark-text);
            padding: 18px 15px;
            font-size: 12px;
            text-transform: uppercase;
            text-align: left;
            border-bottom: 3px solid var(--gold-accent);
            font-weight: 700;
        }

        .data-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            color: var(--dark-text);
            font-weight: 500;
        }

        /* REVISI DESKRIPSI */
        .col-deskripsi {
            font-size: 14px; 
            color: #444; 
            max-width: 250px; 
            line-height: 1.5; 
        }

        .col-harga { font-weight: 800; color: #8a5a2e; white-space: nowrap; }
        .data-table tr:hover { background: #fdfdfd; }
        .kode-text { color: var(--gold-accent); font-weight: 700; }

        .product-img {
            width: 80px; height: 80px; object-fit: cover;
            border-radius: 10px; border: 1px solid #ddd;
        }

        .action-wrapper { display: flex; gap: 20px; font-size: 18px; }
        .icon-link { text-decoration: none; transition: 0.2s; }
        .icon-edit { color: #0056b3; }
        .icon-hapus { color: #b02a37; }
        .icon-link:hover { transform: scale(1.2); }

        .sidebar-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.5);
            display: none;
            z-index: 999;
        }
        .sidebar-overlay.active { display: block; }

    </style>
</head>

<body>

<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-leaf"></i> Hilya_80
    </div>
    <ul class="sidebar-menu">
        <li><a href="index.php" class="active"><i class="fas fa-home"></i> Daftar Barang</a></li>
        <li><a href="barang_add.php"><i class="fas fa-box"></i> Tambah Barang</a></li>
        <li><a href="data_user.php"><i class="fas fa-users"></i> Data User</a></li>
        <li><a href="riwayat.php"><i class="fas fa-history"></i> Riwayat</a></li>
        <li><a href="http://localhost/hilya_80/"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="container">
        
        <div class="header-wrapper">
            <div class="title-section">
                <i class="fas fa-bars menu-toggle" onclick="toggleSidebar()"></i>
                <h2>Daftar Barang</h2>
            </div>
            
            <div class="nav-icons">
                <a href="barang_add.php" class="nav-icon-link" title="Tambah Barang">
                    <i class="fas fa-plus-circle"></i>
                </a>
                <a href="data_user.php" class="nav-icon-link" title="Data User">
                    <i class="fas fa-user-shield"></i>
                </a>
                <a href="riwayat.php" class="nav-icon-link" title="Riwayat Aktivitas">
                    <i class="fas fa-clock-rotate-left"></i>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Kategori</th>
                        <th>Ukuran</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                include "koneksi.php";
                $sql = mysqli_query($conn, "SELECT * FROM barang_80 ORDER BY kdbrg");
                $no = 1;
                while ($r = mysqli_fetch_array($sql)) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><span class="kode-text"><?= htmlspecialchars($r['kdbrg']); ?></span></td>
                        <td style="font-weight: 700;"><?= htmlspecialchars($r['nmbrg']); ?></td>
                        <td class="col-harga">Rp <?= number_format($r['hrgbrg'], 0, ',', '.'); ?></td>
                        <td><?= htmlspecialchars($r['stokbrg']); ?></td>
                        <td><?= htmlspecialchars($r['kategori'] ?? '-'); ?></td>
                        <td><?= htmlspecialchars($r['ukuran'] ?? '-'); ?></td>
                        <td class="col-deskripsi"><?= htmlspecialchars($r['deskripsi'] ?? '-'); ?></td>
                        <td>
                            <?php if (!empty($r['gambar']) && $r['gambar'] != '-') : ?>
                                <img src="gambar/<?= $r['gambar']; ?>" class="product-img">
                            <?php else: ?>
                                <span style="color:#bbb;">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-wrapper">
                                <a href="barang_edit.php?id=<?= $r['idbrg']; ?>" class="icon-link icon-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="barang_del.php?id=<?= $r['idbrg']; ?>"
                                   class="icon-link icon-hapus"
                                   title="Hapus"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }
</script>

</body>
</html>