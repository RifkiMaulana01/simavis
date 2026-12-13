-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 12:37 PM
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
-- Database: `simavis`
--

-- --------------------------------------------------------

--
-- Table structure for table `album_foto`
--

CREATE TABLE `album_foto` (
  `id` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT 1,
  `nama_album` varchar(100) NOT NULL,
  `tanggal_foto` varchar(50) NOT NULL,
  `jumlah_foto` varchar(50) NOT NULL,
  `gambar_url` varchar(255) NOT NULL,
  `status_album` varchar(50) DEFAULT 'Siap diunduh'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `album_foto`
--

INSERT INTO `album_foto` (`id`, `id_pelanggan`, `nama_album`, `tanggal_foto`, `jumlah_foto`, `gambar_url`, `status_album`) VALUES
(1, 1, 'Personal Portrait', '20 Sep 2026', '5 foto edit', 'https://placehold.co/378x190', 'Siap diunduh'),
(2, 1, 'Family Moments', '2 Agu 2026', '15 foto edit', 'https://placehold.co/378x190', 'Siap diunduh'),
(3, 2, 'Album Personal Portrait', '14 Oct 2026', '1 foto edit', '../uploads/SIMAVIS_1791944253_199.webp', 'Siap diunduh'),
(4, 2, 'Album Personal Portrait', '14 Oct 2026', '1 foto edit', '../uploads/SIMAVIS_1791946773_135.jpeg', 'Siap diunduh'),
(5, 2, 'Album Personal Portrait', '19 Oct 2026', '1 foto edit', '../uploads/SIMAVIS_1792375270_941.jpg', 'Siap diunduh'),
(6, 1, 'Album Extra Person', '19 Oct 2026', '1 foto edit', '../uploads/SIMAVIS_1792375488_153.jpg', 'Siap diunduh'),
(7, 2, 'Album Personal Portrait', '19 Oct 2026', '1 foto edit', '../uploads/SIMAVIS_1792375595_910.jpg', 'Siap diunduh'),
(8, 3, 'Album Extra Person', '20 Oct 2026', '1 foto edit', '../uploads/SIMAVIS_1792472510_968.png', 'Siap diunduh'),
(9, 3, 'Album Extra Person', '20 Oct 2026', '1 foto edit', '../uploads/SIMAVIS_1792472528_492.png', 'Siap diunduh'),
(10, 2, 'Album Extra Person', '20 Oct 2026', '1 foto edit', '../uploads/SIMAVIS_1792472638_870.webp', 'Siap diunduh'),
(11, 4, 'Album Family Moments', '20 Oct 2026', '1 foto edit', '../uploads/SIMAVIS_1792473204_813.jpeg', 'Siap diunduh'),
(12, 4, 'Album Family Moments', '20 Oct 2026', '1 foto edit', '../uploads/SIMAVIS_1792473326_750.jpeg', 'Siap diunduh'),
(13, 2, 'Album Extra Person', '27 Oct 2026', '1 foto edit', '../uploads/SIMAVIS_1793076695_371.png', 'Siap diunduh'),
(14, 2, 'Album Family Moments', '11 Nov 2026', '1 foto edit', '../uploads/SIMAVIS_1794359953_855.jpg', 'Siap diunduh'),
(15, 2, 'Album Family Moments', '11 Nov 2026', '1 foto edit', '../uploads/SIMAVIS_1794360049_309.jpg', 'Siap diunduh'),
(16, 2, 'Album Family Moments', '11 Nov 2026', '1 foto edit', '../uploads/SIMAVIS_1794360113_277.jpg', 'Siap diunduh'),
(17, 4, 'Album Family Moments', '11 Nov 2026', '1 foto edit', '../uploads/SIMAVIS_1794385310_313.png', 'Siap diunduh'),
(18, 4, 'Album Sweet Moments', '12 Nov 2026', '1 foto edit', '../uploads/SIMAVIS_1794457048_818.jpg', 'Siap diunduh'),
(19, 1, 'Album Studio 2', '23 Nov 2026', '1 foto edit', '../uploads/SIMAVIS_1795406732_199.jpg', 'Siap diunduh'),
(20, 1, 'Album Studio 2', '23 Nov 2026', '5 foto edit', '../uploads/SIMAVIS_1795406865_0_967.jpg', 'Siap diunduh'),
(21, 1, 'Album Studio 2', '23 Nov 2026', '5 foto edit', '../uploads/SIMAVIS_1795406865_1_628.jpg', 'Siap diunduh'),
(22, 1, 'Album Studio 2', '23 Nov 2026', '5 foto edit', '../uploads/SIMAVIS_1795406865_2_840.jpg', 'Siap diunduh'),
(23, 1, 'Album Studio 2', '23 Nov 2026', '5 foto edit', '../uploads/SIMAVIS_1795406865_3_405.jpg', 'Siap diunduh'),
(24, 1, 'Album Studio 2', '23 Nov 2026', '5 foto edit', '../uploads/SIMAVIS_1795406865_4_796.jpg', 'Siap diunduh'),
(25, 1, 'Album Studio 2', '23 Nov 2026', '4 foto edit', '../uploads/SIMAVIS_1795407305_0_469.jpg', 'Siap diunduh'),
(26, 1, 'Album Studio 2', '23 Nov 2026', '4 foto edit', '../uploads/SIMAVIS_1795407305_1_458.jpg', 'Siap diunduh'),
(27, 1, 'Album Studio 2', '23 Nov 2026', '4 foto edit', '../uploads/SIMAVIS_1795407305_2_967.jpg', 'Siap diunduh'),
(28, 1, 'Album Studio 2', '23 Nov 2026', '4 foto edit', '../uploads/SIMAVIS_1795407305_3_584.jpg', 'Siap diunduh'),
(29, 1, 'Album Studio 2', '23 Nov 2026', '4 foto edit', '../uploads/SIMAVIS_1795408641_0_421.jpg', 'Siap diunduh'),
(30, 1, 'Album Studio 2', '23 Nov 2026', '4 foto edit', '../uploads/SIMAVIS_1795408641_1_662.jpg', 'Siap diunduh'),
(31, 1, 'Album Studio 2', '23 Nov 2026', '4 foto edit', '../uploads/SIMAVIS_1795408641_2_941.jpg', 'Siap diunduh'),
(32, 1, 'Album Studio 2', '23 Nov 2026', '4 foto edit', '../uploads/SIMAVIS_1795408641_3_405.jpg', 'Siap diunduh'),
(33, 1, 'Album Studio 2', '25 Nov 2026', '5 foto edit', '../uploads/SIMAVIS_1795573567_0_626.jpg', 'Siap diunduh'),
(34, 1, 'Album Studio 2', '25 Nov 2026', '5 foto edit', '../uploads/SIMAVIS_1795573567_1_958.jpg', 'Siap diunduh'),
(35, 1, 'Album Studio 2', '25 Nov 2026', '5 foto edit', '../uploads/SIMAVIS_1795573567_2_950.jpg', 'Siap diunduh'),
(36, 1, 'Album Studio 2', '25 Nov 2026', '5 foto edit', '../uploads/SIMAVIS_1795573567_3_122.jpg', 'Siap diunduh'),
(37, 1, 'Album Studio 2', '25 Nov 2026', '5 foto edit', '../uploads/SIMAVIS_1795573567_4_328.jpg', 'Siap diunduh'),
(38, 1, 'Album Studio 2', '26 Nov 2026', '3 foto edit', '../uploads/SIMAVIS_1795702925_0_940.jpg', 'Siap diunduh'),
(39, 1, 'Album Studio 2', '26 Nov 2026', '3 foto edit', '../uploads/SIMAVIS_1795702925_1_649.jpg', 'Siap diunduh'),
(40, 1, 'Album Studio 2', '26 Nov 2026', '3 foto edit', '../uploads/SIMAVIS_1795702925_2_151.jpg', 'Siap diunduh'),
(41, 8, 'Album Studio 2', '26 Nov 2026', '2 foto edit', '../uploads/SIMAVIS_1795703219_0_918.jpg', 'Siap diunduh'),
(42, 8, 'Album Studio 2', '26 Nov 2026', '2 foto edit', '../uploads/SIMAVIS_1795703219_1_357.jpg', 'Siap diunduh');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT 1,
  `nama_lengkap` varchar(100) NOT NULL,
  `no_whatsapp` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `jumlah_peserta` varchar(20) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `harga_paket` int(11) NOT NULL,
  `biaya_tambahan` int(11) DEFAULT 0,
  `total_harga` int(11) NOT NULL,
  `tanggal_sesi` date NOT NULL,
  `jam_sesi` varchar(50) NOT NULL,
  `kode_booking` varchar(50) NOT NULL,
  `status_pembayaran` varchar(50) DEFAULT 'Lunas',
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `uang_diterima` int(11) DEFAULT NULL,
  `uang_kembali` int(11) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `background` varchar(100) DEFAULT NULL,
  `status_sesi` enum('Mendatang','Selesai','Batal') DEFAULT 'Mendatang',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `rating` int(11) DEFAULT 0,
  `ulasan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `id_pelanggan`, `nama_lengkap`, `no_whatsapp`, `email`, `jumlah_peserta`, `nama_paket`, `harga_paket`, `biaya_tambahan`, `total_harga`, `tanggal_sesi`, `jam_sesi`, `kode_booking`, `status_pembayaran`, `metode_pembayaran`, `uang_diterima`, `uang_kembali`, `catatan`, `background`, `status_sesi`, `created_at`, `rating`, `ulasan`) VALUES
(1, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 650000, 100000, 750000, '2026-10-17', '13.00–14.00 WIB', 'SMV-261017-024', 'Lunas', 'Tunai', 750000, 0, NULL, NULL, 'Mendatang', '2026-10-13 05:02:31', 0, NULL),
(2, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '1 orang', 'Personal Portrait', 350000, 0, 350000, '2026-09-20', '10.00 WIB', 'SMV-260920-018', 'Lunas', 'Tunai', 350000, 0, NULL, NULL, 'Selesai', '2026-10-13 05:02:31', 0, NULL),
(3, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '5 orang', 'Family Moments', 950000, 0, 950000, '2026-08-02', '14.30 WIB', 'SMV-260802-009', 'Lunas', 'Tunai', 950000, 0, NULL, NULL, 'Selesai', '2026-10-13 05:02:31', 0, NULL),
(4, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 650000, 100000, 750000, '2026-10-17', '13.00–14.00 WIB', 'SMV-261013-239', 'Lunas', 'Tunai', 750000, 0, NULL, NULL, 'Mendatang', '2026-10-13 05:07:17', 0, NULL),
(5, 1, 'Rifki', '081234567890', 'RifkiMaulana@gmail.com', '1 orang', 'Couple & Friends', 650000, 100000, 750000, '2026-10-17', '13.00–14.00 WIB', 'SMV-261013-883', 'Lunas', 'Tunai', 750000, 0, NULL, NULL, 'Mendatang', '2026-10-13 05:08:50', 0, NULL),
(6, 1, 'Rifki', '081234567890', 'RifkiMaulana@gmail.com', '1 orang', 'Couple & Friends', 650000, 100000, 750000, '2026-10-17', '13.00–14.00 WIB', 'SMV-261013-993', 'Lunas', 'Tunai', 750000, 0, NULL, NULL, 'Mendatang', '2026-10-13 05:09:04', 0, NULL),
(7, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 650000, 100000, 750000, '2026-10-17', '13.00–14.00 WIB', 'SMV-261013-947', 'Lunas', 'Tunai', 750000, 0, NULL, NULL, 'Mendatang', '2026-10-13 05:26:23', 0, NULL),
(8, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '1 orang', 'Personal Portrait', 350000, 0, 350000, '2026-06-11', '12.00', 'SMV-261013-116', 'Lunas', 'Tunai', 350000, 0, NULL, NULL, 'Mendatang', '2026-10-13 05:40:13', 0, NULL),
(9, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '1 orang', 'Personal Portrait', 350000, 0, 350000, '2026-10-14', '14.30 - 14.45', 'SMV-261014-145', 'Lunas', 'Tunai', 350000, 0, NULL, NULL, 'Selesai', '2026-10-14 01:30:47', 0, NULL),
(10, 2, 'Naka', '083150719977', 'rm9320791@gmail.com', '2 orang', 'Extra Person', 35000, 0, 35000, '2026-10-14', '09.00 - 09.15', 'SMV-261014-744', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-10-14 05:55:56', 0, NULL),
(11, 2, 'Maul', '083150719977', 'rm9320791@gmail.com', '1 orang', 'Extra Person', 35000, 0, 35000, '2026-10-15', '17.30 - 17.45', 'SMV-261015-975', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-10-15 13:53:08', 0, NULL),
(12, 3, 'naka', '083150719977', 'naka@gmail.com', '2 orang', 'Extra Person', 35000, 0, 35000, '2026-10-15', '09.00 - 09.15', 'SMV-261015-888', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Selesai', '2026-10-15 14:10:05', 0, NULL),
(13, 1, 'Ervan Dhika', '081234567890', 'nadia.putri@email.com', '2 orang', 'Extra Person', 0, 0, 35000, '2026-10-15', '16:26 WIB', 'SIM-261015-401', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-10-15 14:26:06', 0, NULL),
(14, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 0, 0, 50000, '2026-10-15', '16:43 WIB', 'SIM-261015-368', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-10-15 14:43:49', 0, NULL),
(15, 3, 'naka', '083150719977', 'naka@gmail.com', '1 orang', 'Extra Person', 35000, 0, 35000, '2026-10-15', '10.30 - 10.45', 'SMV-261016-224', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-10-16 01:39:55', 0, NULL),
(16, 3, 'naka', '083150719977', 'naka@gmail.com', '1 orang', 'Couple & Friends', 50000, 0, 50000, '2026-10-16', '12.00 - 12.15', 'SMV-261016-168', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-10-16 01:41:50', 0, NULL),
(17, 1, 'Rifki Maulana', '081234567890', 'nadia.putri@email.com', '1 orang', 'Extra Person', 0, 0, 35000, '2026-10-16', '09:00 WIB', 'SIM-261016-635', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Selesai', '2026-10-16 02:06:28', 0, NULL),
(18, 1, 'Casnaka', '081234567890', 'nadia.putri@email.com', '2 orang', 'Extra Person', 0, 0, 1, '2026-10-20', '16:00 WIB', 'SIM-261020-764', 'Lunas', 'Tunai', 1, 0, NULL, NULL, 'Mendatang', '2026-10-20 04:52:56', 0, NULL),
(19, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '1 orang', 'Extra Person', 1, 0, 1, '2026-10-20', '13.00 - 13.15', 'SMV-261020-381', 'Belum Bayar (Bayar di Studio)', NULL, NULL, NULL, NULL, NULL, 'Selesai', '2026-10-20 04:56:06', 0, NULL),
(20, 4, 'Nakka', '083115995105', 'casnakakahanim@gmail.com', '2', 'Family Moments', 950000, 0, 950000, '2026-10-20', '12.00 - 12.15', 'SMV-261020-857', 'Belum Bayar (Bayar di Studio)', NULL, NULL, NULL, NULL, NULL, 'Selesai', '2026-10-20 05:09:55', 0, NULL),
(21, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 0, 0, 50000, '2026-10-20', '09:00 WIB', 'SIM-261020-441', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-10-20 05:12:46', 0, NULL),
(22, 4, 'Nakka', '083115995105', 'casnakakahanim@gmail.com', '1', 'Family Moments', 950000, 0, 950000, '2026-10-20', '14.30 - 14.45', 'SMV-261020-628', 'Lunas', 'Tunai', 950000, 0, NULL, NULL, 'Selesai', '2026-10-20 05:14:26', 0, NULL),
(23, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 0, 0, 50000, '2026-10-20', '10:00 WIB', 'SIM-261020-504', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-10-20 06:44:25', 0, NULL),
(24, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 0, 0, 50000, '2026-10-20', '11:00 WIB', 'SIM-261020-478', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-10-20 06:45:20', 0, NULL),
(25, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 0, 0, 50000, '2026-10-20', '20:00 WIB', 'SIM-261020-283', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-10-20 06:51:33', 0, NULL),
(26, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 0, 0, 50000, '2026-10-20', '13:00 WIB', 'SIM-261020-900', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-10-20 06:53:35', 0, NULL),
(27, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 0, 0, 50000, '2026-10-20', '14:00 WIB', 'SIM-261020-714', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-10-20 06:56:21', 0, NULL),
(28, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 0, 0, 50000, '2026-10-20', '15:00 WIB', 'SIM-261020-156', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-10-20 06:59:39', 0, NULL),
(29, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 0, 0, 50000, '2026-10-20', '17:00 WIB', 'SIM-261020-757', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-10-20 07:12:01', 0, NULL),
(30, 4, 'Nakka', '083115995105', 'casnakakahanim@gmail.com', '3', 'Couple & Friends', 50000, 0, 50000, '2026-10-20', '09.00 - 09.15', 'SMV-261020-486', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-10-20 08:12:58', 0, NULL),
(31, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '1', 'Extra Person', 25000, 0, 25000, '2026-10-25', '09.00 - 09.15', 'SMV-261025-245', 'Lunas', 'Tunai', 25000, 0, NULL, NULL, 'Mendatang', '2026-10-25 15:34:52', 0, NULL),
(32, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '1', 'Extra Person', 25000, 0, 25000, '2026-10-27', '14.30 - 14.45', 'SMV-261027-310', 'Lunas', 'Tunai', 25000, 0, NULL, NULL, 'Selesai', '2026-10-27 04:51:06', 0, NULL),
(33, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '1', 'Extra Person', 15000, 0, 15000, '2026-10-30', '09.00 - 09.15', 'SMV-261030-656', 'Lunas', 'Tunai', 15000, 0, NULL, NULL, 'Mendatang', '2026-10-30 02:43:28', 0, NULL),
(34, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '1', 'Extra Person', 15000, 0, 15000, '2026-11-10', '10.30 - 10.45', 'SMV-261110-544', 'Lunas', 'Tunai', 15000, 0, NULL, NULL, 'Mendatang', '2026-11-10 03:19:04', 0, NULL),
(35, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '1', 'Extra Person', 15000, 0, 15000, '2026-11-10', '17.30 - 17.45', 'SMV-261110-953', 'Lunas', 'Tunai', 15000, 0, NULL, NULL, 'Mendatang', '2026-11-10 03:43:09', 0, NULL),
(36, 4, 'Nakka', '083115995105', 'casnakakahanim@gmail.com', '2', 'Extra Person', 15000, 0, 15000, '2026-11-10', '09.00 - 09.15', 'SMV-261110-472', 'Lunas', 'Tunai', 15000, 0, NULL, NULL, 'Mendatang', '2026-11-10 04:28:17', 5, ''),
(37, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '1', 'Family Moments', 100000, 0, 100000, '2026-11-11', '14.30 - 14.45', 'SMV-261111-942', 'Lunas', 'Tunai', 100000, 0, NULL, NULL, 'Selesai', '2026-11-11 01:04:17', 5, 'keren'),
(38, 4, 'Nakka', '083115995105', 'casnakakahanim@gmail.com', '12', 'Family Moments', 100000, 0, 100000, '2026-11-11', '17.30 - 17.45', 'SMV-261111-967', 'Lunas', 'Tunai', 100000, 0, NULL, NULL, 'Selesai', '2026-11-11 07:52:23', 5, ''),
(39, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '2', 'Extra Person', 15000, 0, 15000, '2026-11-11', '16.00 - 16.15', 'SMV-261111-579', 'Belum Bayar (Bayar di Studio)', NULL, 0, 0, NULL, NULL, 'Mendatang', '2026-11-11 08:10:08', 0, NULL),
(40, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '2', 'Couple & Friends', 30000, 0, 30000, '2026-11-11', '13.00 - 13.15', 'SMV-261111-540', 'Lunas', 'Tunai', 30000, 0, NULL, NULL, 'Mendatang', '2026-11-11 08:11:29', 5, 'keren\r\n'),
(41, 4, 'Nakka', '083115995105', 'casnakakahanim@gmail.com', '2', 'Sweet Moments', 50000, 0, 50000, '2026-11-12', '16.00 - 16.15', 'SMV-261112-917', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Selesai', '2026-11-12 04:15:19', 5, ''),
(42, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '4', 'BESTIE VibesPackage', 0, 0, 50000, '2026-11-12', '13.00 - 13.15', 'SIM-261112-383', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-11-12 07:50:13', 0, NULL),
(43, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '2 Orang', 'COUPLE VibesPackage', 35000, 0, 35000, '2026-11-12', '14.30 - 14.45', 'SMV-261112-146', 'Belum Bayar (Bayar di Studio)', NULL, NULL, NULL, NULL, NULL, 'Mendatang', '2026-11-12 08:02:36', 0, NULL),
(44, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '3 Orang', 'COUPLE VibesPackage', 35000, 15000, 50000, '2026-11-12', '10.30 - 10.45', 'SMV-261112-197', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-11-12 08:06:33', 5, ''),
(45, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2', 'BESTIE VibesPackage', 0, 0, 50000, '2026-11-12', '14.30 - 14.45', 'SIM-261112-153', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-11-12 08:14:54', 0, NULL),
(46, 8, 'RIFKI MAULANA POLINDRA', '083150719977', '2505066@student.polindra.ac.id', '2 Orang', 'COUPLE VibesPackage', 35000, 0, 35000, '2026-11-17', '13.00 - 13.15', 'SMV-261117-314', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-11-17 03:40:45', 0, NULL),
(47, 4, 'Nakka', '083115995105', 'casnakakahanim@gmail.com', '3 Orang', 'GANG VibesPackage', 85000, 0, 85000, '2026-11-17', '12.00 - 12.15', 'SMV-261117-365', 'Belum Bayar (Bayar di Studio)', NULL, NULL, NULL, NULL, NULL, 'Mendatang', '2026-11-17 03:50:28', 0, NULL),
(48, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '3', 'BESTIE VibesPackage', 0, 0, 50000, '2026-11-17', '10.30 - 10.45', 'SIM-261117-612', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-11-17 04:02:53', 0, NULL),
(49, 1, 'Nakka', '083115995105', 'casnakakahanim@gmail.com', '9', 'BESTIE VibesPackage', 0, 0, 50000, '2026-11-17', '09.00 - 09.15', 'SIM-261117-815', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-11-17 04:05:20', 0, NULL),
(50, 8, 'RIFKI MAULANA POLINDRA', '083150719977', '2505066@student.polindra.ac.id', '2 Orang', 'COUPLE VibesPackage', 35000, 0, 35000, '2026-11-17', '10.20', 'SMV-261117-353', 'Belum Bayar (Bayar di Studio)', NULL, 59000, 24000, NULL, NULL, 'Mendatang', '2026-11-17 05:07:49', 0, NULL),
(51, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '2 Orang', 'Studio 3', 35000, 0, 35000, '2026-11-18', '10.20', 'SMV-261117-776', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-11-17 14:55:07', 5, ''),
(52, 2, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '2 Orang', 'Studio 2', 50000, 0, 50000, '2026-11-18', '12.00', 'SMV-261118-360', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-11-18 20:46:33', 5, ''),
(53, 1, 'Rifki Maulana', '081234567890', 'nadia.putri@email.com', '2', 'Studio 2', 0, 0, 50000, '2026-11-23', '18.20', 'SIM-261123-230', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Selesai', '2026-11-23 01:29:08', 0, NULL),
(54, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2', 'Studio 2', 0, 0, 50000, '2026-11-23', '', 'SIM-261123-482', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-11-23 03:48:20', 0, NULL),
(55, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2', 'Studio 2', 0, 0, 50000, '2026-11-23', '18.40', 'SIM-261123-193', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Selesai', '2026-11-23 03:49:18', 0, NULL),
(56, 1, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '2', 'Studio 2', 0, 0, 50000, '2026-11-23', '17.40', 'SIM-261123-519', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Selesai', '2026-11-23 04:36:34', 0, NULL),
(57, 1, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '2', 'Studio 2', 0, 0, 50000, '2026-11-25', '13.00', 'SIM-261125-651', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-11-25 02:38:00', 0, NULL),
(58, 1, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '2', 'Studio 2', 0, 0, 50000, '2026-11-26', '20.00', 'SIM-261126-574', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Selesai', '2026-11-26 12:07:06', 0, NULL),
(59, 8, 'RIFKI MAULANA POLINDRA', '083150719977', '2505066@student.polindra.ac.id', '4 Orang', 'Studio 2', 50000, 30000, 80000, '2026-11-26', '12.00', 'SMV-261126-995', 'Lunas', 'Tunai', 80000, 0, NULL, NULL, 'Selesai', '2026-11-26 14:26:04', 0, NULL),
(60, 1, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '2', 'Studio 4', 0, 0, 35000, '2026-11-26', '18.20', 'SIM-261126-103', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-11-26 15:17:16', 0, NULL),
(61, 1, 'Nadia Putri', '081234567890', 'nadia.putri@email.com', '2 orang', 'Couple & Friends', 0, 0, 750000, '2026-11-26', '10:00 WIB', 'SIM-261126-163', 'Lunas', 'Tunai', 750000, 0, NULL, NULL, 'Mendatang', '2026-11-26 15:21:59', 0, NULL),
(62, 1, 'Rifki Maulana', '083150719977', 'rm9320791@gmail.com', '2 Orang', 'Studio 4', 0, 0, 35000, '2026-11-26', '19.40', 'SIM-261126-229', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-11-26 15:32:11', 0, NULL),
(63, 8, 'RIFKI MAULANA POLINDRA', '083150719977', '2505066@student.polindra.ac.id', '4 Orang', 'Studio 3', 35000, 0, 35000, '2026-11-26', '13.20', 'SMV-261126-552', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-11-26 15:41:37', 0, NULL),
(64, 8, 'RIFKI MAULANA POLINDRA', '083150719977', '2505066@student.polindra.ac.id', '2 Orang', 'Studio 2', 50000, 0, 50000, '2026-11-26', '18.40', 'SMV-261126-245', 'Lunas', 'Tunai', 50000, 0, NULL, NULL, 'Mendatang', '2026-11-26 15:53:43', 0, NULL),
(65, 8, 'RIFKI MAULANA POLINDRA', '083150719977', '2505066@student.polindra.ac.id', '2 Orang', 'Studio 2', 35000, 0, 35000, '2026-12-10', '13.40', 'SMV-261127-819', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-11-27 02:47:22', 0, NULL),
(66, 1, 'Rifki', '083150719977', 'rm9320791@gmail.com', '2 Orang', 'Studio 1', 0, 0, 35000, '2026-11-27', '10.20', 'SIM-261127-488', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-11-27 04:52:25', 0, NULL),
(67, 1, 'Rifki', '083150719977', 'rm9320791@gmail.com', '2 Orang', 'Studio 4', 0, 0, 35000, '2026-11-27', '17.00', 'SIM-261127-165', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-11-27 06:30:26', 0, NULL),
(68, 1, 'rifki', '04389343734', 'rmjereg@gmail.com', '2 Orang', 'Studio 1', 0, 0, 35000, '2026-11-27', '19.40', 'SIM-261127-466', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-11-27 06:48:21', 0, NULL),
(69, 1, 'Naka', '0854765675685', 'naka@gmail.com', '2 Orang', 'Studio 4', 0, 0, 35000, '2026-11-27', '20.00', 'SIM-261127-834', 'Lunas', 'Tunai', 35000, 0, NULL, NULL, 'Mendatang', '2026-11-27 06:54:29', 0, NULL),
(71, 1, 'Rifki', '0233438743', 'rifki@gmail.com', '2 Orang', 'Studio 4', 0, 0, 35000, '2026-11-27', '18.40', 'SIM-261127-118', 'Lunas', 'Tunai', NULL, NULL, 'Tema/Background: Elevator Vibes', 'Elevator Vibes', 'Mendatang', '2026-11-27 07:09:08', 0, NULL),
(73, 1, 'Rifki', '0233438743', 'rifki@gmail.com', '2 Orang', 'Studio 4', 0, 0, 35000, '2026-11-27', '18.40', 'SIM-261127-700', 'Lunas', 'Tunai', NULL, NULL, 'Tema/Background: Elevator Vibes', 'Elevator Vibes', 'Mendatang', '2026-11-27 07:10:09', 0, NULL),
(76, 1, 'Rifki', '049395485', 'rifi@gmail.com', '2 Orang', 'Studio 1', 0, 0, 35000, '2026-11-27', '14.40', 'SIM-261127-494', 'Lunas', 'Tunai', 80000, 45000, 'Tema/Background: Theater Vibes', 'Theater Vibes', 'Mendatang', '2026-11-27 07:17:47', 0, NULL),
(77, 1, 'Sutan', '087456457', 'sutan@gmail.com', '2 Orang', 'Studio 4', 0, 0, 35000, '2026-11-29', '14.20', 'SIM-261129-330', 'Lunas', 'Tunai', 95000, 60000, 'Tema/Background: Elevator Vibes', 'Elevator Vibes', 'Mendatang', '2026-11-29 00:57:52', 0, NULL),
(78, 1, 'Sutan', '077438846', 'sutan@gmail.com', '2', 'Studio 1', 0, 0, 35000, '2026-11-29', '19.40', 'SIM-261129-221', 'Lunas', 'QRIS', 35000, 0, 'Tema/Background: Theater Vibes', 'Theater Vibes', 'Mendatang', '2026-11-29 00:59:02', 0, NULL),
(79, 1, 'RIFKI MAULANA POLINDRA', '083150719977', '2505066@student.polindra.ac.id', '2 Orang', 'Studio 2', 0, 0, 35000, '2026-11-29', '11.20', 'SMV-261129-153', 'Belum Bayar (Midtrans)', 'Midtrans', NULL, NULL, 'Tema/Background: 3D Theme', '3D Theme', 'Mendatang', '2026-11-29 01:23:46', 0, NULL),
(80, 8, 'RIFKI MAULANA POLINDRA', '083150719977', '2505066@student.polindra.ac.id', '2 Orang', 'Studio 2', 35000, 0, 35000, '2026-11-29', '11.20', 'SMV-261129-153', 'Belum Bayar (Bayar di Studio)', 'Bayar di Studio', NULL, NULL, 'Tema/Background: 3D Theme', '3D Theme', 'Mendatang', '2026-11-29 01:24:11', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `master_tema`
--

CREATE TABLE `master_tema` (
  `id` int(11) NOT NULL,
  `nama_tema` varchar(150) NOT NULL,
  `harga` int(11) DEFAULT 50000,
  `kapasitas` varchar(50) DEFAULT '1-2 Orang',
  `waktu` varchar(50) DEFAULT '15 Menit',
  `foto` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_tema`
--

INSERT INTO `master_tema` (`id`, `nama_tema`, `harga`, `kapasitas`, `waktu`, `foto`, `updated_at`) VALUES
(1, 'Polkadot Theme', 50000, '1-2 Orang', '15 Menit', 'tema_1794895386.jpeg', '2026-11-17 06:03:06'),
(2, 'Flowers Theme', 35000, '1-2 Orang', '7 Menit', 'tema_1794895795.jpeg', '2026-11-19 12:17:11'),
(3, '3D Theme', 35000, '1-2 Orang', '15 Menit', 'tema_1794896323.jpeg', '2026-11-17 06:18:43'),
(5, 'Elevator Vibes', 35000, '1-2 Orang', '15 Menit', 'tema_1794895991.jpeg', '2026-11-17 06:13:40'),
(6, 'Theater Vibes', 35000, '1-2 Orang', '7 Menit', 'tema_1794895848.jpeg', '2026-11-19 12:11:03'),
(9, 'Basic Theme', 35000, '3-4 Orang', '7 Menit', 'tema_1795090801.jpeg', '2026-11-19 12:20:01'),
(10, 'Homey Blue', 35000, '3-4 Orang', '7 Menit', 'tema_1795090827.jpeg', '2026-11-19 12:20:27'),
(11, 'Large Studio', 80000, '8-30 Orang', '10 menit', 'tema_1795574125.jpeg', '2026-11-25 02:35:25');

-- --------------------------------------------------------

--
-- Table structure for table `otp_login`
--

CREATE TABLE `otp_login` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `kode_hash` varchar(255) NOT NULL,
  `expired_at` int(11) NOT NULL,
  `percobaan` int(11) NOT NULL DEFAULT 0,
  `dibuat_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp_login`
--

INSERT INTO `otp_login` (`id`, `email`, `kode_hash`, `expired_at`, `percobaan`, `dibuat_at`) VALUES
(8, 'admin@simavis', '$2y$10$BwUWCNs.txOHcbsRPPN3eulXNiy1zmrJGPrn25hc8o/QQf6IhmTnu', 1795915792, 0, '2026-11-29 01:24:52');

-- --------------------------------------------------------

--
-- Table structure for table `paket_foto`
--

CREATE TABLE `paket_foto` (
  `id` int(11) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `durasi` varchar(50) DEFAULT NULL,
  `jam_sesi` varchar(100) DEFAULT NULL,
  `kapasitas` varchar(50) DEFAULT NULL,
  `backdrop` varchar(50) DEFAULT NULL,
  `sub_tema` text DEFAULT NULL,
  `foto_edit` varchar(50) DEFAULT NULL,
  `is_populer` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket_foto`
--

INSERT INTO `paket_foto` (`id`, `nama_paket`, `deskripsi`, `harga`, `durasi`, `jam_sesi`, `kapasitas`, `backdrop`, `sub_tema`, `foto_edit`, `is_populer`) VALUES
(1, 'Studio 1', 'Untuk profil profesional atau merayakan diri sendiri.', 35000, '10 menit', NULL, '1 - 2 Orang', '', 'Theater Vibes', '10 foto', 0),
(2, 'Studio 2', 'Rayakan pertemenan bersama Vibes Studio', 50000, '10 menit', NULL, '3–4 Orang', '', '3D Theme, Homey Blue, Polkadot Theme', 'Include Foto Cetak 2 lembar', 1),
(3, 'Studio 3', 'Dokumentasikan setiap moment bersama Vibes Studio', 85000, '10 menit', NULL, '5 - 8 Orang', '', 'Basic Theme, Large Studio', 'Cocok Untuk lebih dari 4 orang', 0),
(5, 'Studio 4', '', 50000, '15 Menit', NULL, '1-2 Orang', '', 'Flowers Theme, Elevator Vibes', '7 Menit sesi foto & dapatkan 2 lembar foto', 0);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `inisial` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `email`, `no_hp`, `inisial`) VALUES
(1, 'Nadia Anggraini', 'nadia.anggraini@gmail.com', '+62 812 3456 7890', 'NA'),
(2, 'Rifki Maulana', 'rm9320791@gmail.com', '083150719977', 'RM'),
(3, 'naka', 'naka@gmail.com', '083150719977', 'N'),
(4, 'Nakka', 'casnakakahanim@gmail.com', '083115995105', 'N'),
(5, 'Pengguna Google', 'user.google@gmail.com', '081299887766', 'PG'),
(6, 'Rifki Maulana', 'rifkimaulana@gmail.com', '083150719977', 'RM'),
(7, 'nadia', 'afrizaladitiyaaa@gmail.com', '0895336291716', 'N'),
(8, 'RIFKI MAULANA POLINDRA', '2505066@student.polindra.ac.id', '', 'RM'),
(9, 'Simavis', 'admin@adminsimavis', '123', 'S'),
(10, 'Rifki Maulana', 'simavis@gmail.com', '123', 'RM');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan_jam`
--

CREATE TABLE `pengaturan_jam` (
  `id` int(11) NOT NULL,
  `jam_tersedia` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan_jam`
--

INSERT INTO `pengaturan_jam` (`id`, `jam_tersedia`, `updated_at`) VALUES
(1, '09.00, 09.20, 09.40, 10.00, 10.20, 10.40, 11.00, 11.20, 11.40, 12.00, 12.20, 12.40, 13.00, 13.20, 13.40, 14.00, 14.20, 14.40, 15.00, 15.20, 15.40, 16.00, 16.20, 16.40, 17.00, 17.20, 17.40, 18.00, 18.20, 18.40, 19.00, 19.20, 19.40, 20.00', '2026-11-17 05:15:24');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan_tema`
--

CREATE TABLE `pengaturan_tema` (
  `id` int(11) NOT NULL,
  `daftar_tema` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `qr_akses`
--

CREATE TABLE `qr_akses` (
  `id` int(11) NOT NULL,
  `id_booking` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `token` char(32) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `kadaluarsa` datetime NOT NULL,
  `terakhir_dipakai` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qr_akses`
--

INSERT INTO `qr_akses` (`id`, `id_booking`, `id_pelanggan`, `token`, `aktif`, `dibuat_pada`, `kadaluarsa`, `terakhir_dipakai`) VALUES
(1, 57, 1, '95badf39474508c42a86e0658d4015c7', 1, '2026-11-26 18:57:26', '2027-01-25 12:57:26', NULL),
(2, 56, 1, '60c407bf8fad575c2e446ec4f79aa03a', 1, '2026-11-26 19:02:25', '2027-01-25 13:02:25', NULL),
(3, 55, 1, 'b25ce0804ba2e488a214bc42689ae056', 1, '2026-11-26 19:02:30', '2027-01-25 13:02:30', NULL),
(4, 58, 1, '2322165b026ec84bac06a67003298a45', 1, '2026-11-26 19:07:19', '2027-01-25 13:07:19', NULL),
(5, 59, 8, 'a1587a51023c01df39e917cb67383ce8', 1, '2026-11-26 21:26:49', '2027-01-25 15:26:49', NULL),
(6, 61, 1, '93a1c47d55ef119de8d666faae43864c', 1, '2026-11-26 22:24:44', '2027-01-25 16:24:44', '2026-11-26 22:30:15'),
(7, 60, 1, '8d2fd8425c3b0a77401d36809599b86b', 1, '2026-11-26 22:29:04', '2027-01-25 16:29:04', '2026-11-26 22:30:38'),
(8, 62, 1, 'd6fba942739b94296de064f40efb4f30', 1, '2026-11-26 22:32:11', '2027-01-25 16:32:11', '2026-11-26 22:33:29'),
(9, 49, 1, '2e4e304383c9382b613252c10b3a163e', 1, '2026-11-26 22:38:49', '2027-01-25 16:38:49', NULL),
(10, 64, 8, 'ecd2ff71b351f3e6f8842ca73624f103', 1, '2026-11-26 22:55:21', '2027-01-25 16:55:21', NULL),
(11, 63, 8, '46e51dd3d52708b8690a8cbd279fe40b', 1, '2026-11-27 09:30:08', '2027-01-26 03:30:08', NULL),
(12, 66, 1, 'b914bdb0d8b7905e4e9db5b26196a2aa', 1, '2026-11-27 11:52:25', '2027-01-26 05:52:25', NULL),
(13, 65, 8, 'ccc5284c4e132e53689399649a29fde8', 1, '2026-11-27 13:07:30', '2027-01-26 07:07:30', NULL),
(14, 67, 1, 'b78b180b6d429f70c85faec979339688', 1, '2026-11-27 13:30:26', '2027-01-26 07:30:26', NULL),
(15, 68, 1, 'b9bc4c3a7c3beb7926d6e48c879c16f2', 1, '2026-11-27 13:48:21', '2027-01-26 07:48:21', NULL),
(16, 69, 1, '7099e4a089776a09185d200e4ed30442', 1, '2026-11-27 13:54:30', '2027-01-26 07:54:30', NULL),
(17, 71, 1, '37bb683a1d614855e7c26231ef8dd7d0', 1, '2026-11-27 14:09:08', '2027-01-26 08:09:08', NULL),
(18, 73, 1, '360332ae73205b3cd104b67e0314e9a3', 1, '2026-11-27 14:10:10', '2027-01-26 08:10:10', NULL),
(19, 76, 1, '4ae38495f09d5f61473701088b1ba8a1', 1, '2026-11-27 14:17:48', '2027-01-26 08:17:48', NULL),
(20, 77, 1, 'ce8921ef4a9b4bd8818033807fbc8673', 1, '2026-11-29 07:57:53', '2027-01-28 01:57:53', NULL),
(21, 78, 1, '33ff42f493c0386f1488f5ba7ffcc834', 1, '2026-11-29 07:59:30', '2027-01-28 01:59:30', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staf`
--

CREATE TABLE `staf` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staf`
--

INSERT INTO `staf` (`id`, `nama`, `username`, `email`, `password`, `created_at`) VALUES
(2, 'Rifki Maulana', 'owner', 'owner@gmail.com', '123', '2026-10-25 15:27:19'),
(7, 'admin', 'Simavis', 'admin@simavis', '123', '2026-11-18 03:25:47');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `nama_lengkap`) VALUES
(1, 'admin@vibesstudio.com', '123456789', 'Admin Vibes Studio');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `album_foto`
--
ALTER TABLE `album_foto`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `master_tema`
--
ALTER TABLE `master_tema`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `otp_login`
--
ALTER TABLE `otp_login`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_otp_email` (`email`);

--
-- Indexes for table `paket_foto`
--
ALTER TABLE `paket_foto`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaturan_jam`
--
ALTER TABLE `pengaturan_jam`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaturan_tema`
--
ALTER TABLE `pengaturan_tema`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `qr_akses`
--
ALTER TABLE `qr_akses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `idx_booking` (`id_booking`);

--
-- Indexes for table `staf`
--
ALTER TABLE `staf`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `album_foto`
--
ALTER TABLE `album_foto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `master_tema`
--
ALTER TABLE `master_tema`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `otp_login`
--
ALTER TABLE `otp_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `paket_foto`
--
ALTER TABLE `paket_foto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pengaturan_jam`
--
ALTER TABLE `pengaturan_jam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengaturan_tema`
--
ALTER TABLE `pengaturan_tema`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `qr_akses`
--
ALTER TABLE `qr_akses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `staf`
--
ALTER TABLE `staf`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
