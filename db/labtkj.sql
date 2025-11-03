-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2025 at 08:00 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `labtkj`
--

-- --------------------------------------------------------

--
-- Table structure for table `alat_lab`
--

CREATE TABLE `alat_lab` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `jurusan` varchar(50) DEFAULT NULL,
  `kode` varchar(20) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `kondisi` enum('Baik','Perlu Perbaikan','Rusak') DEFAULT 'Baik',
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alat_lab`
--

INSERT INTO `alat_lab` (`id`, `nama`, `kategori`, `jurusan`, `kode`, `jumlah`, `kondisi`, `gambar`) VALUES
(9, 'switch', 'jaringan', 'Teknik Komputer dan Jaringan', '637', 6, 'Baik', 'uploads/1761979386_d52d0671f8a0d52c5d1343020b8f3e8e.jpg'),
(10, 'projector', 'alat', 'Teknik Komputer dan Jaringan', '9090', 13, 'Baik', 'uploads/1761979938_f660fdc0be1bc9faa08799fe28424dae.jpg'),
(11, 'alat gambar', 'alat', 'Desain Pemodelan dan Informasi Bangunan', '901', 9, 'Baik', 'uploads/1761980710_31c889ec397cbd0188e453206c3e44cc.jpg'),
(12, 'Kabel Lan', 'jaringan', 'Teknik Komputer dan Jaringan', '7070', 23, 'Baik', 'uploads/1762056378_af882e58286ead402898fd2538050567.jpg'),
(13, 'Kabel Lan', 'jaringan', 'Teknik Kendaraan Ringan', '7070', 24, 'Baik', 'uploads/1762138638_a272fa9b5cd5b73dc91c748968095542.jpg'),
(14, 'Router Cisco', 'jaringan', 'Teknik Komputer dan Jaringan', 'TKJ001', 5, 'Baik', 'uploads/1762084463_ead3e389c5a76c1cd118566b67eacc21.jpg'),
(15, 'Switch TP-Link', 'jaringan', 'Teknik Komputer dan Jaringan', 'TKJ002', 8, 'Baik', 'uploads/1762084423_4ecf64f213b2d4c574ba4ca9ae86328e.jpg'),
(16, 'Laptop Dell', 'komputer', 'Teknik Komputer dan Jaringan', 'TKJ003', 9, 'Perlu Perbaikan', 'uploads/1762084410_31c889ec397cbd0188e453206c3e44cc.jpg'),
(17, 'PC Rakitan', 'komputer', 'Teknik Komputer dan Jaringan', 'TKJ004', 6, 'Baik', 'uploads/1762084399_ad26512133d535c48424ecc29132a4cb.jpg'),
(18, 'Kabel UTP', 'jaringan', 'Teknik Komputer dan Jaringan', 'TKJ005', 50, 'Baik', 'uploads/1762084368_cf5917b0846734936ff4d8686a11a6dc.jpg'),
(19, 'Modem', 'jaringan', 'Teknik Komputer dan Jaringan', 'TKJ006', 3, 'Rusak', 'uploads/1762084357_728a6459457e12a436b47e6921d435c0.jpg'),
(20, 'UPS 1000VA', 'listrik', 'Teknik Komputer dan Jaringan', 'TKJ007', 4, 'Baik', 'uploads/1762084346_153e741388d96affc1cf9bd3fc4f1c29.jpg'),
(21, 'Multimeter', 'listrik', 'Teknik Komputer dan Jaringan', 'TKJ008', 7, 'Perlu Perbaikan', 'uploads/1762084326_ae2cdb8ebfce01af717dca55ac357515.jpg'),
(22, 'Power Supply', 'listrik', 'Teknik Komputer dan Jaringan', 'TKJ009', 4, 'Baik', 'uploads/1762084316_6c5b0d2c9ccd34f47b01bf3bd6859c0d.jpg'),
(23, 'Server HP', 'komputer', 'Teknik Komputer dan Jaringan', 'TKJ010', 2, 'Baik', 'uploads/1762084305_bb15bd31cc362c608f1215d0ebb8b163.jpg'),
(24, 'Kipas Pendingin', 'komputer', 'Teknik Komputer dan Jaringan', 'TKJ011', 12, 'Baik', 'uploads/1762084296_1dc9c508f7bc5d69b5dba959bacff314.jpg'),
(25, 'Patch Panel', 'jaringan', 'Teknik Komputer dan Jaringan', 'TKJ012', 6, 'Perlu Perbaikan', 'uploads/1762084288_019a02d0b8dfc22a8b0ca1eddef55cc0.jpg'),
(26, 'Crimping Tool', 'jaringan', 'Teknik Komputer dan Jaringan', 'TKJ013', 2, 'Baik', 'uploads/1762084174_6358a302741f830c5058071835f737a0.jpg'),
(27, 'Proyektor', 'mesin', 'Teknik Komputer dan Jaringan', 'TKJ014', 1, 'Perlu Perbaikan', 'uploads/1762084165_389394722eb6e5057adc9552399f2175.jpg'),
(28, 'Kabel Listrik', 'listrik', 'Teknik Komputer dan Jaringan', 'TKJ015', 30, 'Baik', 'uploads/1762084151_f7ec9f6fb92b2096d7147f07e6d1d3ce.jpg'),
(29, 'Harddisk 1TB', 'komputer', 'Teknik Komputer dan Jaringan', 'TKJ016', 8, 'Baik', 'uploads/1762084131_f5b1850f1eff35086c434dd354ac9425.jpg'),
(30, 'RAM 8GB', 'komputer', 'Teknik Komputer dan Jaringan', 'TKJ017', 14, 'Baik', 'uploads/1762084118_8aa03e20dea2144f51620f3560ab55d5.jpg'),
(31, 'Access Point', 'jaringan', 'Teknik Komputer dan Jaringan', 'TKJ018', 3, 'Rusak', 'uploads/1762084106_816ada2dfbffff0c9a45df3829d112be.jpg'),
(32, 'UPS 500VA', 'listrik', 'Teknik Komputer dan Jaringan', 'TKJ019', 2, 'Baik', 'uploads/1762084098_0ee5b80fef7c0ab3af09849c205cc48f.jpg'),
(33, 'Kamera CCTV', 'energi', 'Teknik Komputer dan Jaringan', 'TKJ020', 2, 'Baik', 'uploads/1762084086_067a13ab5824d6dbcc0251f24a6e31cd.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `nama_siswa` varchar(100) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `jurusan` varchar(50) DEFAULT NULL,
  `alat_id` int(11) DEFAULT NULL,
  `tanggal_pinjam` datetime DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` enum('Dipinjam','Dikembalikan') DEFAULT 'Dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `nama_siswa`, `kelas`, `jurusan`, `alat_id`, `tanggal_pinjam`, `tanggal_kembali`, `status`) VALUES
(66, 'Luthfi', 'X TKJ 1', 'Teknik Komputer dan Jaringan', 10, '2025-11-02 07:31:44', NULL, 'Dipinjam'),
(67, 'ilmi', 'X TKJ 1', 'Teknik Komputer dan Jaringan', 10, '2025-11-02 07:33:48', NULL, 'Dipinjam'),
(68, 'Luthfi', 'X TKJ 1', 'Teknik Komputer dan Jaringan', 10, '2025-11-02 07:36:46', NULL, 'Dipinjam'),
(69, 'Luthfi', 'X TKJ 1', 'Teknik Komputer dan Jaringan', 10, '2025-11-02 07:36:53', NULL, 'Dipinjam'),
(70, 'Luthfi', 'X TKJ 1', 'Teknik Komputer dan Jaringan', 9, '2025-11-02 07:36:53', NULL, 'Dipinjam'),
(71, 'ilmi', 'XI TKJ 1', 'Teknik Komputer dan Jaringan', 9, '2025-11-02 07:44:07', NULL, 'Dipinjam'),
(72, 'ilmi', 'XI TKJ 1', 'Teknik Komputer dan Jaringan', 10, '2025-11-02 07:44:07', NULL, 'Dipinjam'),
(75, 'Luthfi', 'XI TKJ 1', 'Teknik Komputer dan Jaringan', 10, '2025-11-02 10:21:23', NULL, 'Dipinjam'),
(76, 'ok', 'XII TKJ 1', 'Teknik Komputer dan Jaringan', 33, '2025-11-02 13:05:19', NULL, 'Dipinjam'),
(77, 'oke', 'XII TKJ 1', 'Teknik Komputer dan Jaringan', 30, '2025-11-02 13:11:26', NULL, 'Dipinjam'),
(78, 'awal', 'XII TKJ 1', 'Teknik Komputer dan Jaringan', 31, '2025-11-02 13:12:44', NULL, 'Dipinjam'),
(79, 'awal', 'XII TKJ 1', 'Teknik Komputer dan Jaringan', 27, '2025-11-02 13:12:44', NULL, 'Dipinjam'),
(80, 'awal', 'XII TKJ 1', 'Teknik Komputer dan Jaringan', 26, '2025-11-02 13:12:44', NULL, 'Dipinjam'),
(81, 'awal', 'XII TKJ 1', 'Teknik Komputer dan Jaringan', 22, '2025-11-02 13:12:44', NULL, 'Dipinjam'),
(82, 'awal', 'XII TKJ 1', 'Teknik Komputer dan Jaringan', 16, '2025-11-02 13:12:44', NULL, 'Dipinjam'),
(94, 'GEBY', 'XII TKJ 1', 'Teknik Komputer dan Jaringan', 33, '2025-11-03 02:59:34', NULL, 'Dipinjam'),
(95, 'GEBY', 'XII TKJ 1', 'Teknik Komputer dan Jaringan', 32, '2025-11-03 02:59:34', NULL, 'Dipinjam'),
(100, 'ilmi', 'XII TKJ 1', 'Teknik Kendaraan Ringan', 12, '2025-11-03 03:58:57', NULL, 'Dipinjam'),
(101, 'AHMAD', 'X TKJ 1', 'Teknik Komputer dan Jaringan', 31, '2025-11-03 03:59:41', NULL, 'Dipinjam');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_peminjaman`
--

CREATE TABLE `riwayat_peminjaman` (
  `id` int(11) NOT NULL,
  `nama_siswa` varchar(100) DEFAULT NULL,
  `alat_id` int(11) NOT NULL,
  `peminjam_id` int(11) NOT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `tanggal_pinjam` datetime DEFAULT NULL,
  `tanggal_kembali` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_peminjaman`
--

INSERT INTO `riwayat_peminjaman` (`id`, `nama_siswa`, `alat_id`, `peminjam_id`, `kelas`, `jurusan`, `tanggal_pinjam`, `tanggal_kembali`) VALUES
(10, 'IOMI', 9, 0, 'XI TKJ 1', 'Teknik Komputer dan Jaringan', '2025-11-01 09:22:34', '2025-11-01 09:22:39'),
(12, 'Luthfi', 9, 0, 'X TKJ 1', 'Teknik Komputer dan Jaringan', '2025-11-02 06:17:06', '2025-11-02 07:36:34'),
(13, 'Luthfi', 12, 0, 'X TKJ 1', 'Teknik Komputer dan Jaringan', '2025-11-02 07:09:01', '2025-11-02 07:36:37'),
(14, 'HERa', 10, 0, 'XI TKJ 1', 'Teknik Komputer dan Jaringan', '2025-11-02 07:47:46', '2025-11-02 08:12:30'),
(15, 'IOMI', 9, 0, 'XI TKJ 1', 'Teknik Komputer dan Jaringan', '2025-11-01 09:41:20', '2025-11-02 08:12:35'),
(16, 'ilmi', 10, 0, 'XI TKJ 1', 'Teknik Komputer dan Jaringan', '2025-11-02 07:45:33', '2025-11-02 08:13:34'),
(17, 'salwa', 32, 0, 'XII TKJ 2', 'Teknik Komputer dan Jaringan', '2025-11-02 13:22:37', '2025-11-02 13:24:50'),
(18, 'oke', 33, 0, 'XII TKJ 2', 'Teknik Komputer dan Jaringan', '2025-11-02 13:20:50', '2025-11-02 13:27:48'),
(19, 'anggi', 33, 0, 'XII TKJ 2', 'Teknik Komputer dan Jaringan', '2025-11-02 13:19:30', '2025-11-02 13:28:00'),
(20, 'anggi', 33, 0, 'XII TKJ 2', 'Teknik Komputer dan Jaringan', '2025-11-02 13:15:40', '2025-11-02 13:28:10'),
(21, 'anggi', 9, 0, 'XII TKJ 2', 'Teknik Komputer dan Jaringan', '2025-11-02 13:15:40', '2025-11-02 13:29:30'),
(22, 'anggi', 18, 0, 'XII TKJ 2', 'Teknik Komputer dan Jaringan', '2025-11-02 13:15:40', '2025-11-02 13:30:09'),
(23, 'anggi', 31, 0, 'XII TKJ 2', 'Teknik Komputer dan Jaringan', '2025-11-02 13:32:32', '2025-11-02 13:33:02'),
(24, 'geby', 33, 0, 'XII TKJ 2', 'Teknik Komputer dan Jaringan', '2025-11-02 13:37:40', '2025-11-02 13:37:45'),
(25, 'oke', 33, 0, 'XII TKJ 2', 'Teknik Komputer dan Jaringan', '2025-11-02 13:34:58', '2025-11-02 13:37:47'),
(26, 'oke', 33, 0, 'XII TKJ 2', 'Teknik Komputer dan Jaringan', '2025-11-02 13:33:25', '2025-11-02 13:37:49'),
(27, 'anggi', 32, 0, 'XII TKJ 2', 'Teknik Komputer dan Jaringan', '2025-11-02 13:32:32', '2025-11-02 13:37:51'),
(28, 'GEBY', 31, 0, 'XII TKJ 1', 'Teknik Komputer dan Jaringan', '2025-11-03 02:59:34', '2025-11-03 02:59:43'),
(29, 'GEBY', 33, 0, 'XII TKJ 1', 'Teknik Komputer dan Jaringan', '2025-11-03 02:59:57', '2025-11-03 03:00:03'),
(30, 'Luthfi', 32, 0, 'XII TKJ 1', 'Teknik Komputer dan Jaringan', '2025-11-03 03:09:18', '2025-11-03 03:09:26'),
(31, 'Luthfi', 33, 0, 'XII TKJ 1', 'Teknik Komputer dan Jaringan', '2025-11-03 03:09:18', '2025-11-03 03:09:29'),
(32, 'Luthfi', 12, 0, 'X TKJ 1', 'Teknik Komputer dan Jaringan', '2025-11-02 07:26:03', '2025-11-03 03:59:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','siswa','admintkj','admindpib','admintkr','admintitl','admintkp','admintesha','admintpfl') DEFAULT 'siswa',
  `kelas` varchar(20) DEFAULT NULL,
  `jurusan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `kelas`, `jurusan`) VALUES
(1, 'admintkj', 'admintkj', 'admintkj', 'Admin TKJ', 'Teknik Komputer dan Jaringan'),
(2, 'XTKJ1', 'XTKJ1', 'siswa', 'X TKJ 1', 'Teknik Komputer dan Jaringan'),
(3, 'XTKJ2', 'XTKJ2', 'siswa', 'X TKJ 2', 'Teknik Komputer dan Jaringan'),
(4, 'XITKJ1', 'XITKJ1', 'siswa', 'XI TKJ 1', 'Teknik Komputer dan Jaringan'),
(5, 'XITKJ2', 'XITKJ2', 'siswa', 'XI TKJ 2', 'Teknik Komputer dan Jaringan'),
(6, 'XIITKJ1', 'XIITKJ1', 'siswa', 'XII TKJ 1', 'Teknik Komputer dan Jaringan'),
(7, 'XIITKJ2', 'XIITKJ2', 'siswa', 'XII TKJ 2', 'Teknik Komputer dan Jaringan'),
(8, 'admindpib', 'admindpib', 'admindpib', 'Admin DPIB', 'Desain Pemodelan dan Informasi Bangunan'),
(9, 'admintitl', 'admintitl', 'admintitl', 'Admin TITL', 'Teknik Instalasi Tenaga Listrik'),
(10, 'admintkp', 'admintkp', 'admintkp', 'Admin TKP', 'Teknik Konstruksi dan Properti'),
(11, 'admintkr', 'admintkr', 'admintkr', 'Admin TKR', 'Teknik Kendaraan Ringan'),
(12, 'admintesha', 'admintesha', 'admintesha', 'Admin TESHA', 'Teknik Energi Surya, Hidro, dan Angin'),
(13, 'xdpib1', 'xdpib1', 'siswa', 'X DPIB 1', 'Desain Pemodelan dan Informasi Bangunan'),
(14, 'xdpib2', 'xdpib2', 'siswa', 'X DPIB 2', 'Desain Pemodelan dan Informasi Bangunan'),
(15, 'xidpib1', 'xidpib1', 'siswa', 'XI DPIB 1', 'Desain Pemodelan dan Informasi Bangunan'),
(16, 'xiidpib1', 'xiidpib1', 'siswa', 'XII DPIB 1', 'Desain Pemodelan dan Informasi Bangunan'),
(17, 'xtitl1', 'xtitl1', 'siswa', 'X TITL 1', 'Teknik Instalasi Tenaga Listrik'),
(18, 'xtitl2', 'xtitl2', 'siswa', 'X TITL 2', 'Teknik Instalasi Tenaga Listrik'),
(19, 'xititl1', 'xititl1', 'siswa', 'XI TITL 1', 'Teknik Instalasi Tenaga Listrik'),
(20, 'xiititl1', 'xiititl1', 'siswa', 'XII TITL 1', 'Teknik Instalasi Tenaga Listrik'),
(21, 'xtkp1', 'xtkp1', 'siswa', 'X TKP 1', 'Teknik Konstruksi dan Properti'),
(22, 'xtkp2', 'xtkp2', 'siswa', 'X TKP 2', 'Teknik Konstruksi dan Properti'),
(23, 'xitkp1', 'xitkp1', 'siswa', 'XI TKP 1', 'Teknik Konstruksi dan Properti'),
(24, 'xiitkp1', 'xiitkp1', 'siswa', 'XII TKP 1', 'Teknik Konstruksi dan Properti'),
(25, 'xtkr1', 'xtkr1', 'siswa', 'X TKR 1', 'Teknik Kendaraan Ringan'),
(26, 'xtkr2', 'xtkr2', 'siswa', 'X TKR 2', 'Teknik Kendaraan Ringan'),
(27, 'xitkr1', 'xitkr1', 'siswa', 'X TKR 1', 'Teknik Kendaraan Ringan'),
(28, 'xiitkr1', 'xiitkr1', 'siswa', 'XII TKR 1', 'Teknik Kendaraan Ringan'),
(29, 'xtesha1', 'xtesha1', 'siswa', 'X TESHA 1', 'Teknik Energi Surya, Hidro, dan Angin'),
(30, 'xtesha2', 'xtesha2', 'siswa', 'X TESHA 2', 'Teknik Energi Surya, Hidro, dan Angin'),
(31, 'xitesha1', 'xitesha1', 'siswa', 'XII TESHA 1', 'Teknik Energi Surya, Hidro, dan Angin'),
(32, 'xiitesha1', 'xiitesha1', 'siswa', 'XII TESHA 1', 'Teknik Energi Surya, Hidro, dan Angin'),
(33, 'admintpfl', 'admintpfl', 'admintpfl', 'Admin TPFL', 'Teknik Pengelasan dan Fabrikasi Logam'),
(34, 'xtpfl1', 'xtpfl1', 'siswa', 'X TPFL 1', 'Teknik Pengelasan dan Fabrikasi Logam'),
(35, 'xtpfl2', 'xtpfl2', 'siswa', 'X TPFL 2', 'Teknik Pengelasan dan Fabrikasi Logam'),
(36, 'xitpfl1', 'xitpfl1', 'siswa', 'XI TPFL 1', 'Teknik Pengelasan dan Fabrikasi Logam'),
(37, 'xiitpfl1', 'xiitpfl1', 'siswa', 'XII TPFL 1', 'Teknik Pengelasan dan Fabrikasi Logam');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alat_lab`
--
ALTER TABLE `alat_lab`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alat_id` (`alat_id`);

--
-- Indexes for table `riwayat_peminjaman`
--
ALTER TABLE `riwayat_peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alat_id` (`alat_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alat_lab`
--
ALTER TABLE `alat_lab`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `riwayat_peminjaman`
--
ALTER TABLE `riwayat_peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`alat_id`) REFERENCES `alat_lab` (`id`);

--
-- Constraints for table `riwayat_peminjaman`
--
ALTER TABLE `riwayat_peminjaman`
  ADD CONSTRAINT `riwayat_peminjaman_ibfk_1` FOREIGN KEY (`alat_id`) REFERENCES `alat_lab` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
