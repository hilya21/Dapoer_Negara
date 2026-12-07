<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User - Dapoer Negara</title>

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
            background-image: linear-gradient(rgba(240, 240, 240, 0.85), rgba(240, 240, 240, 0.85));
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

        .sidebar.active { 
            left: 0; 
        }

        .sidebar-header {
            padding: 40px 25px;
            color: #fff;
            text-align: center;
            font-family: var(--font-title);
            font-size: 20px;
            letter-spacing: 2px;
            border-bottom: 1px solid #3d3d3d;
        }

        .sidebar-menu { 
            list-style: none; 
            padding-top: 20px; 
        }
        .sidebar-menu li a {
            display: flex; 
            align-items: center; 
            padding: 16px 25px;
            color: #d1d1d1; 
            text-decoration: none; 
            transition: 0.3s;
            font-size: 11px; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            font-weight: 600;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: #111; 
            color: var(--gold-accent); 
            border-left: 5px solid var(--gold-accent);
        }
        .sidebar-menu li a i { 
            margin-right: 15px; 
            width: 20px; 
        }

        .main-content {
            width: 100%;
            padding: 40px;
            transition: all 0.4s ease;
        }

        @media (min-width: 992px) {
            .sidebar.active ~ .main-content { 
                padding-left: 300px; 
            }
        }

        .container {
            background: #ffffff;
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }

        /* HEADER & MENU */
        .header-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #f4f4f4;
            padding-bottom: 15px;
        }

        .title-section { 
            display: flex; 
            align-items: center; 
            gap: 20px; 
        }

        .menu-toggle {
            font-size: 24px;
            cursor: pointer;
            color: var(--dark-text);
            transition: 0.3s;
        }
        .menu-toggle:hover { 
            color: var(--gold-accent); 
        }

        h2 {
            font-family: var(--font-title);
            color: var(--dark-text);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 24px;
        }

        .nav-icons { 
            display: flex; 
            gap: 25px; 
        }
        .nav-icon-link {
            color: var(--soft-black);
            text-decoration: none;
            font-size: 22px;
            transition: 0.3s;
        }
        .nav-icon-link:hover { 
            color: var(--gold-accent); 
            transform: translateY(-3px); 
        }

        .table-responsive { 
            overflow-x: auto; 
        }
        .data-table { 
            width: 100%; 
            min-width: 1300px; 
            border-collapse: collapse; 
        }
        
        .data-table th {
            background: #f8f8f8;
            color: var(--dark-text);
            padding: 18px 15px;
            font-size: 11px;
            text-transform: uppercase;
            text-align: left;
            border-bottom: 3px solid var(--gold-accent);
            font-weight: 700;
        }

        .data-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
            color: var(--dark-text);
            font-weight: 500;
        }

        .col-alamat {
            color: #111111; 
            font-weight: 500;
            line-height: 1.5;
            max-width: 250px;
            font-size: 13px;
        }

        .data-table tr:hover { 
            background: #fdfdfd; 
        }
        .user-highlight { 
            font-weight: 700; 
            color: var(--soft-black); 
        }
        .nim-text { 
            color: var(--gold-accent); 
            font-weight: 700; 
        }

        .action-wrapper { 
            display: flex; 
            gap: 20px; 
            font-size: 18px; 
        }
        .icon-link { 
            text-decoration: none; 
            transition: 0.2s; 
        }
        .icon-edit { 
            color: #0056b3; 
        }
        .icon-hapus { 
            color: #b02a37; 
        }
        .icon-link:hover { 
            transform: scale(1.2); 
        }

        .sidebar-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.5);
            display: none;
            z-index: 999;
        }
        .sidebar-overlay.active { 
            display: block; 
        }
    </style>
</head>

<body>

<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-leaf"></i> Hilya_80
    </div>
    <ul class="sidebar-menu">
        <li><a href="index.php"><i class="fas fa-home"></i> Daftar Barang</a></li>
        <li><a href="barang_add.php"><i class="fas fa-box"></i> Tambah Barang</a></li>
        <li><a href="data_user.php" class="active"><i class="fas fa-users"></i> Data User</a></li>
        <li><a href="riwayat.php"><i class="fas fa-history"></i> Riwayat</a></li>
        <li><a href="http://localhost/hilya_80/"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="container">
        <div class="header-wrapper">
            <div class="title-section">
                <i class="fas fa-bars menu-toggle" onclick="toggleSidebar()"></i>
                <h2>Data User</h2>
            </div>
            
            <div class="nav-icons">
                <a href="user_add.php" class="nav-icon-link" title="Tambah User Baru">
                    <i class="fas fa-user-plus"></i>
                </a>
                <a href="index.php" class="nav-icon-link" title="Daftar Barang">
                    <i class="fas fa-box-open"></i>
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
                        <th>Username</th>
                        <th>Password</th>
                        <th>Email</th>
                        <th>Nama Lengkap</th>
                        <th>NIM</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                include "koneksi.php";
                $sqln = mysqli_query($conn, "SELECT * FROM login_80 ORDER BY id_user DESC");
                $no = 1;
                while ($rn = mysqli_fetch_array($sqln)) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td class="user-highlight"><?= htmlspecialchars($rn['username']); ?></td>
                        <td style="color: #1a1a1a; font-family: monospace;"><?= htmlspecialchars($rn['password']); ?></td>
                        <td><?= htmlspecialchars($rn['email']); ?></td>
                        <td style="font-weight: 600;"><?= htmlspecialchars($rn['nama']); ?></td>
                        <td><span class="nim-text"><?= htmlspecialchars($rn['nim']); ?></span></td>
                        <td class="col-alamat"><?= htmlspecialchars($rn['alamat']); ?></td>
                        <td><?= htmlspecialchars($rn['no_telepon']); ?></td> 
                        <td>
                            <div class="action-wrapper">
                                <a href="user_edit.php?ids=<?= $rn['id_user']; ?>" 
                                    class="icon-link icon-edit" 
                                    title="Edit Profil">
                                    <i class="fas fa-user-edit"></i>
                                </a>
                                <a href="user_del.php?ids=<?= $rn['id_user']; ?>"
                                   class="icon-link icon-hapus"
                                   title="Hapus User"
                                   onclick="return confirm('Yakin ingin menghapus user ini?')">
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