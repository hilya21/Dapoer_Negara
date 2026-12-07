<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Dapoer Negara</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark-text: #000000; 
            --gold-accent: #a67c52;
            --soft-black: #252525; 
            --font-main: 'Montserrat', sans-serif;
            --font-title: 'Playfair Display', serif;
            --bg-form: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: var(--font-main); }

        body {
            background-color: #f8f9fa;
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url("bck.png");
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            padding: 40px; /* Memberikan ruang napas di pinggir layar */
        }

        .container {
            width: 100%;
            max-width: 1200px; /* Tetap full tapi dengan batas maksimal agar input tidak terlalu panjang */
            margin: 0 auto;
            /* Box-shadow, background, dan border-radius dihapus agar tidak terlihat seperti kotak */
        }

        .form-header {
            /* Menghilangkan background hitam agar tidak terlihat seperti box */
            padding: 20px 0 40px 0;
            text-align: center;
            color: #fff;
        }

        .form-header i {
            font-size: 40px;
            color: var(--gold-accent);
            margin-bottom: 15px;
        }

        h2 {
            font-family: var(--font-title);
            text-transform: uppercase;
            letter-spacing: 5px;
            font-size: 28px;
            color: #ffffff;
        }

        form {
            padding: 20px 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .full-width {
            grid-column: span 2;
        }

        .form-group {
            margin-bottom: 10px;
        }

        label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            font-weight: 700;
            font-size: 12px;
            color: #ffffff; /* Mengubah label menjadi putih agar kontras dengan background gelap */
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-input {
            width: 100%;
            padding: 15px 20px;
            border: 1px solid rgba(255,255,255,0.2); /* Border lebih halus */
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
            background: rgba(255, 255, 255, 0.95); /* Sedikit transparansi agar elegan */
            color: var(--dark-text); 
        }

        .form-input:focus {
            outline: none;
            border-color: var(--gold-accent);
            box-shadow: 0 0 0 3px rgba(166, 124, 82, 0.3);
        }

        textarea.form-input { 
            min-height: 120px; 
            resize: vertical;
        }

        .file-wrapper {
            background: rgba(255, 255, 255, 0.9);
            border: 2px dashed var(--gold-accent);
            padding: 30px;
            border-radius: 8px;
            text-align: center;
        }

        .button-section {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.2);
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .btn {
            padding: 16px 45px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .btn-save {
            background: var(--gold-accent);
            color: #ffffff; 
        }

        .btn-save:hover {
            background: #ffffff;
            color: var(--gold-accent);
            transform: translateY(-3px);
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            text-decoration: none;
            border: 1px solid #ffffff;
        }

        .btn-back:hover {
            background: #ffffff;
            color: var(--dark-text);
        }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .button-section { flex-direction: column; }
            .btn { width: 100%; justify-content: center; }
            body { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-header">
        <i class="fas fa-utensils"></i>
        <h2>Entry Data Barang</h2>
    </div>

    <form name="form1" method="post" action="barang_aksi.php" enctype="multipart/form-data">
        <div class="form-grid">
            <div class="form-group">
                <label><i class="fas fa-barcode"></i> Kode Barang</label>
                <input type="text" name="kdbrg" class="form-input" placeholder="Masukkan kode barang..." required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-hamburger"></i> Nama Barang</label>
                <input type="text" name="nmbrg" class="form-input" placeholder="Nama makanan / minuman" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-tag"></i> Harga Satuan (Rp)</label>
                <input type="number" name="hrgbrg" class="form-input" placeholder="0" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-boxes"></i> Jumlah Stok</label>
                <input type="number" name="stokbrg" class="form-input" placeholder="0" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-layer-group"></i> Kategori Menu</label>
                <select name="kategori" class="form-input" required>
                    <option value="" style="color: #888;">-- Pilih Kategori --</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                    <option value="Lain-lain">Lain-lain</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-expand-arrows-alt"></i> Ukuran / Porsi</label>
                <input type="text" name="ukuran" class="form-input" placeholder="Contoh: Small, Reguler" required>
            </div>

            <div class="form-group full-width">
                <label><i class="fas fa-quote-left"></i> Deskripsi Produk</label>
                <textarea name="deskripsi" class="form-input" placeholder="Tuliskan komposisi atau keunggulan menu..." required></textarea>
            </div>

            <div class="form-group full-width">
                <label><i class="fas fa-image"></i> Foto Produk</label>
                <div class="file-wrapper">
                    <input type="file" name="gambar" required>
                </div>
            </div>
        </div>

        <div class="button-section">
            <a href="index.php" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-save">
                <i class="fas fa-check-circle"></i> Simpan Barang
            </button>
        </div>
    </form>
</div>

</body>
</html>