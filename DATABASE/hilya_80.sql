-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Des 2026 pada 12.56
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hilya_80`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_80`
--

CREATE TABLE `barang_80` (
  `idbrg` int(11) NOT NULL,
  `kdbrg` varchar(100) NOT NULL,
  `nmbrg` varchar(200) NOT NULL,
  `deskripsi` varchar(3000) DEFAULT NULL,
  `hrgbrg` double NOT NULL,
  `stokbrg` int(50) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `ukuran` varchar(50) DEFAULT NULL,
  `gambar` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang_80`
--

INSERT INTO `barang_80` (`idbrg`, `kdbrg`, `nmbrg`, `deskripsi`, `hrgbrg`, `stokbrg`, `kategori`, `ukuran`, `gambar`) VALUES
(1, '001', 'Sate', 'Sate adalah makanan khas Indonesia yang terbuat dari potongan daging yang ditusuk, dibakar di atas bara api, dan disajikan dengan bumbu khas seperti kacang atau kecap. Rasanya gurih, harum, dan menjadi salah satu kuliner favorit di berbagai daerah.', 20000, 984, 'Makanan', 'Perporsi 10 tusuk', '694e248d5cf80.jpg'),
(2, '002', 'Soto Ayam', 'Soto Ayam adalah hidangan khas Indonesia berupa sup ayam berkuah kuning yang gurih dan harum rempah. Biasanya disajikan dengan suwiran ayam, bihun, telur, dan pelengkap lainnya.', 15000, 90, 'Makanan', 'Diameter 10 cm', '1766728724_694e2414e80d4.jpg'),
(3, '003', 'Dumpling', 'Dumpling adalah makanan berbentuk adonan tepung yang berisi daging, sayuran, atau isian lainnya, lalu dikukus, direbus, atau digoreng. Teksturnya lembut dengan rasa gurih yang lezat.', 25000, 963, 'Makanan', 'Seporsi 3 pcs', '1766728824_694e24780db25.jpg'),
(4, '004', 'Gimbap', 'Gimbap adalah makanan khas Korea berupa nasi yang digulung dengan rumput laut dan berisi berbagai isian seperti sayuran, telur, dan daging. Rasanya gurih dan segar, cocok sebagai bekal atau camilan.\r\n', 35000, 190, 'Makanan', 'Standar', '1766728948_694e24f4bd3e2.jpg'),
(5, '005', 'Kebab', 'Kebab adalah makanan khas Timur Tengah berupa daging panggang yang dibungkus roti pipih dengan tambahan sayuran dan saus. Rasanya gurih dan mengenyangkan.', 30000, 284, 'Makanan', 'XL', '1766729076_694e2574a20ee.jpg'),
(6, '006', 'Lasagna', 'Lasagna adalah hidangan khas Italia berupa lapisan pasta yang disusun dengan saus daging, keju, dan saus tomat yang dipanggang hingga lezat. Rasanya gurih dan creamy.', 70000, 298, 'Makanan', '1.000 Ml', '1766729245_694e261d86189.jpg'),
(7, '007', 'Roti Maryam Jumbo', 'Roti Maryam Jumbo adalah roti khas Timur Tengah yang populer di Indonesia, teksturnya tipis, lembut di dalam dan renyah di luar, sering dinikmati hangat dengan topping seperti coklat, keju, atau susu kental manis. Rasanya gurih dan cocok sebagai camilan atau makanan ringan.', 15000, 295, 'Makanan', 'Xtra large', '1766729348_694e268421799.jpg'),
(8, '008', 'Siomay', 'Siomay adalah jajanan khas Indonesia berupa pangsit kukus yang terbuat dari campuran ikan (biasanya tenggiri), tahu, sayuran seperti kol, kentang, dan telur, disajikan dengan bumbu kacang yang gurih, manis, dan sedikit pedas. Rasanya kaya rempah dan cocok sebagai camilan atau makanan ringan yang mengenyangkan.', 25000, 990, 'Makanan', 'Perporsi 3 pcs', '1766729480_694e2708102ce.jpg'),
(9, '009', 'Takoyakki', 'Takoyaki adalah camilan khas Jepang berupa bola kecil dari adonan tepung yang dimasak di cetakan khusus, lalu diisi potongan gurita (octopus), disiram saus takoyaki, mayones, dan taburan serutan ikan kering. Rasanya gurih, lembut di dalam dan hangat saat disantap.', 18000, 234, 'Makanan', 'Standar', '1766729611_694e278bd5e49.jpg'),
(10, '010', 'Tteokbokki', 'Tteokbokki adalah makanan khas Korea berupa kue beras kenyal yang dimasak dengan saus gochujang pedas manis, sering ditambah fish cake, telur, dan daun bawang. Rasanya pedas, gurih, dan menggugah selera.', 40000, 195, 'Makanan', '600 ml', '1766729705_694e27e977bfa.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang_80`
--

CREATE TABLE `keranjang_80` (
  `idkjg` int(11) NOT NULL,
  `idbrg` int(11) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `login_80`
--

CREATE TABLE `login_80` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_80`
--

CREATE TABLE `transaksi_80` (
  `idtrans` int(11) NOT NULL,
  `idkjg` int(11) NOT NULL,
  `tgltrans` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(500) NOT NULL,
  `nohp` text NOT NULL,
  `jmlbeli` int(50) NOT NULL,
  `total` double NOT NULL,
  `bayar` double NOT NULL,
  `waktu_checkout` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang_80`
--
ALTER TABLE `barang_80`
  ADD PRIMARY KEY (`idbrg`);

--
-- Indeks untuk tabel `keranjang_80`
--
ALTER TABLE `keranjang_80`
  ADD PRIMARY KEY (`idkjg`);

--
-- Indeks untuk tabel `login_80`
--
ALTER TABLE `login_80`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `transaksi_80`
--
ALTER TABLE `transaksi_80`
  ADD PRIMARY KEY (`idtrans`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang_80`
--
ALTER TABLE `barang_80`
  MODIFY `idbrg` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `keranjang_80`
--
ALTER TABLE `keranjang_80`
  MODIFY `idkjg` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `login_80`
--
ALTER TABLE `login_80`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `transaksi_80`
--
ALTER TABLE `transaksi_80`
  MODIFY `idtrans` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
