-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2026 at 08:08 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `travel_umroh`
--

-- --------------------------------------------------------

--
-- Table structure for table `cabang`
--

CREATE TABLE `cabang` (
  `cabang_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama_cabang` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `paket_umroh`
--

CREATE TABLE `paket_umroh` (
  `id` int(11) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `durasi` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `fasilitas` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `pesawat_id` int(11) DEFAULT NULL,
  `kelas_seat` enum('Ekonomi','Bisnis','First') DEFAULT NULL,
  `jumlah_kursi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket_umroh`
--

INSERT INTO `paket_umroh` (`id`, `nama_paket`, `harga`, `durasi`, `deskripsi`, `fasilitas`, `created_at`, `pesawat_id`, `kelas_seat`, `jumlah_kursi`) VALUES
(5, 'Umroh Plus ', 37000000, 9, 'keberangkatan biasanya 1-3 bulan setelah pendaftaran,', 'Hotel bintang 4–5 dekat Masjidil Nabawi', '2025-12-20 18:24:29', NULL, NULL, NULL),
(6, 'Umroh reguler', 22000000, 6, 'mengikuti slot penumpang tahunan ', '- Akomodasi hotel bintang 3 dengan jarak agak jauh dari Masjidil Haram/Nabawi.\r\n- Kamar standar berisi 3–4 orang per kamar.\r\n- Tiket pesawat pulang–pergi (Jakarta–Jeddah/Madinah).\r\n- Transportasi bus AC untuk perjalanan lokal dan ziarah.\r\n- Visa Umroh resmi.\r\n- Makan 3 kali sehari dengan menu standar Indonesia/Asia.\r\n- Pembimbing ibadah (ustadz/mutawwif) yang mendampingi jamaah.\r\n- Perlengkapan Umroh berupa tas kecil, kain ihram/mukena, buku doa, dan ID card jamaah.\r\n- Program ziarah ke tempat bersejarah di Mekkah dan Madinah.\r\n- Asuransi perjalanan (opsional, tergantung travel).\r\n\r\n\r\n', '2025-12-27 16:36:13', 4, 'Ekonomi', 20);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `pelanggan_id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `cabang_id` int(11) DEFAULT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `no_paspor` varchar(30) DEFAULT NULL,
  `tgl_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`pelanggan_id`, `id_user`, `cabang_id`, `nama_lengkap`, `nik`, `no_paspor`, `tgl_lahir`, `jenis_kelamin`, `no_telepon`, `email`, `alamat`, `created_at`) VALUES
(2, 0, NULL, 'muchammad rizal', '12', '12', '0000-00-00', 'L', '21', 'madararizal123@gmai.com', '21', '2025-12-27 12:14:18'),
(3, 3, NULL, 'muchammad rizal', '12', NULL, '2002-02-12', 'L', '21', 'madararizal123@gmai.com', '12', '2025-12-27 12:19:37'),
(4, 2, NULL, 'chisa', '1212', NULL, '2222-02-11', 'L', '21', '21@gmail.com', '21', '2025-12-27 19:06:27'),
(5, 4, NULL, 'muchammad rizal', 'wadawdawdws', NULL, '1211-12-12', 'L', '2123123', '3123123@gmail.com', 'adasdasd', '2025-12-31 08:06:17'),
(6, 5, NULL, 'Vina Lucita Harahap', '123', NULL, '2006-03-09', 'P', '082244764704', 'vinalucita1@gmail.com', 'cimahi', '2026-01-04 06:38:52');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan_paket`
--

CREATE TABLE `pelanggan_paket` (
  `id` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `paket_id` int(11) NOT NULL,
  `tanggal_daftar` datetime DEFAULT current_timestamp(),
  `status` enum('Aktif','Batal') DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `pembayaran_id` int(11) NOT NULL,
  `pemesanan_id` int(11) NOT NULL,
  `tanggal_bayar` datetime DEFAULT current_timestamp(),
  `jumlah_bayar` int(11) NOT NULL,
  `metode` enum('Transfer','Cash') NOT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Valid','Ditolak') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`pembayaran_id`, `pemesanan_id`, `tanggal_bayar`, `jumlah_bayar`, `metode`, `bukti_bayar`, `status`) VALUES
(13, 15, '2026-01-04 14:01:46', 37000000, '', NULL, 'Valid'),
(14, 16, '2026-01-04 14:06:06', 37000000, '', NULL, 'Valid');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `pemesanan_id` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `paket_id` int(11) NOT NULL,
  `tanggal_pesan` datetime DEFAULT current_timestamp(),
  `status` enum('Menunggu','Dibayar','Batal') DEFAULT 'Menunggu',
  `status_fasilitas` enum('Belum','Disediakan') DEFAULT 'Belum',
  `seat_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`pemesanan_id`, `pelanggan_id`, `paket_id`, `tanggal_pesan`, `status`, `status_fasilitas`, `seat_id`) VALUES
(15, 3, 5, '2026-01-04 14:00:31', 'Dibayar', 'Belum', NULL),
(16, 4, 5, '2026-01-04 14:05:59', 'Dibayar', 'Belum', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pesawat`
--

CREATE TABLE `pesawat` (
  `pesawat_id` int(11) NOT NULL,
  `maskapai` varchar(100) DEFAULT NULL,
  `kode_pesawat` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `waktu_berangkat` datetime DEFAULT NULL,
  `waktu_pulang` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesawat`
--

INSERT INTO `pesawat` (`pesawat_id`, `maskapai`, `kode_pesawat`, `created_at`, `waktu_berangkat`, `waktu_pulang`) VALUES
(4, '211', NULL, '2025-12-27 16:22:36', '2025-12-30 12:25:00', '2026-01-05 18:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `seat_pesawat`
--

CREATE TABLE `seat_pesawat` (
  `seat_id` int(11) NOT NULL,
  `pesawat_id` int(11) NOT NULL,
  `nomor_seat` varchar(10) DEFAULT NULL,
  `kelas_seat` enum('Ekonomi','Bisnis','First') DEFAULT NULL,
  `status_seat` enum('Tersedia','Terisi') DEFAULT 'Tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seat_pesawat`
--

INSERT INTO `seat_pesawat` (`seat_id`, `pesawat_id`, `nomor_seat`, `kelas_seat`, `status_seat`) VALUES
(24, 4, '1', 'Ekonomi', 'Tersedia'),
(25, 4, '2', 'Ekonomi', 'Tersedia'),
(26, 4, '3', 'Ekonomi', 'Tersedia'),
(27, 4, '4', 'Ekonomi', 'Tersedia'),
(28, 4, '5', 'Ekonomi', 'Tersedia'),
(29, 4, '6', 'Ekonomi', 'Tersedia'),
(30, 4, '7', 'Ekonomi', 'Tersedia'),
(31, 4, '8', 'Ekonomi', 'Tersedia'),
(32, 4, '9', 'Ekonomi', 'Tersedia'),
(33, 4, '10', 'Ekonomi', 'Tersedia'),
(34, 4, '11', 'Ekonomi', 'Tersedia'),
(35, 4, '12', 'Ekonomi', 'Tersedia'),
(36, 4, '13', 'Ekonomi', 'Tersedia'),
(37, 4, '14', 'Ekonomi', 'Tersedia'),
(38, 4, '15', 'Ekonomi', 'Tersedia'),
(39, 4, '16', 'Ekonomi', 'Tersedia'),
(40, 4, '17', 'Ekonomi', 'Tersedia'),
(41, 4, '18', 'Ekonomi', 'Tersedia'),
(42, 4, '19', 'Ekonomi', 'Tersedia'),
(43, 4, '20', 'Ekonomi', 'Tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('jamaah','cabang') DEFAULT 'jamaah',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'cabang1', 'cabang1@travel.com', '12345', 'cabang', '2025-12-20 16:40:36'),
(2, 'markus', 'markusjohnatan@gmail.com', '$2y$10$9eDxLrAuYarYFO9vQjrr5.saTKrMLsnJnyqrUKnWfcqdFkRJpeGUK', 'jamaah', '2025-12-20 17:04:49'),
(3, 'muchammad rizal sobari', 'madararizal123@gmai.com', '$2y$10$7oARE3NeNwQBouNr4YCsxewr/MQ1srK1odll8RPKCTiNnuaM2R3qy', 'jamaah', '2025-12-27 12:13:16'),
(4, 'sobat', 'madararizal322131231@gmail.com', '$2y$10$T16iXbKVrttPZpUBDlCOX.b4UkDt/PSU8wS21HIztZE7fu.3n/zfy', 'jamaah', '2025-12-31 08:05:34'),
(5, '2450081070', 'vinalucita1@gmail.com', '$2y$10$uCxhgMWUo9.SmulppU4ETOQWXsyBqA1jn0ONGA1FJeAIHVrKWcOxC', 'jamaah', '2026-01-04 06:37:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cabang`
--
ALTER TABLE `cabang`
  ADD PRIMARY KEY (`cabang_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `paket_umroh`
--
ALTER TABLE `paket_umroh`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_paket_pesawat` (`pesawat_id`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`pelanggan_id`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD KEY `fk_pelanggan_cabang` (`cabang_id`);

--
-- Indexes for table `pelanggan_paket`
--
ALTER TABLE `pelanggan_paket`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pp_pelanggan` (`pelanggan_id`),
  ADD KEY `fk_pp_paket` (`paket_id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`pembayaran_id`),
  ADD KEY `pemesanan_id` (`pemesanan_id`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`pemesanan_id`),
  ADD KEY `pelanggan_id` (`pelanggan_id`),
  ADD KEY `paket_id` (`paket_id`);

--
-- Indexes for table `pesawat`
--
ALTER TABLE `pesawat`
  ADD PRIMARY KEY (`pesawat_id`);

--
-- Indexes for table `seat_pesawat`
--
ALTER TABLE `seat_pesawat`
  ADD PRIMARY KEY (`seat_id`),
  ADD KEY `pesawat_id` (`pesawat_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cabang`
--
ALTER TABLE `cabang`
  MODIFY `cabang_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `paket_umroh`
--
ALTER TABLE `paket_umroh`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `pelanggan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pelanggan_paket`
--
ALTER TABLE `pelanggan_paket`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `pembayaran_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `pemesanan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `pesawat`
--
ALTER TABLE `pesawat`
  MODIFY `pesawat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `seat_pesawat`
--
ALTER TABLE `seat_pesawat`
  MODIFY `seat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cabang`
--
ALTER TABLE `cabang`
  ADD CONSTRAINT `fk_cabang_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `paket_umroh`
--
ALTER TABLE `paket_umroh`
  ADD CONSTRAINT `fk_paket_pesawat` FOREIGN KEY (`pesawat_id`) REFERENCES `pesawat` (`pesawat_id`) ON DELETE SET NULL;

--
-- Constraints for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `fk_pelanggan_cabang` FOREIGN KEY (`cabang_id`) REFERENCES `cabang` (`cabang_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pelanggan_paket`
--
ALTER TABLE `pelanggan_paket`
  ADD CONSTRAINT `fk_pp_paket` FOREIGN KEY (`paket_id`) REFERENCES `paket_umroh` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pp_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`pelanggan_id`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`pemesanan_id`) REFERENCES `pemesanan` (`pemesanan_id`) ON DELETE CASCADE;

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`pelanggan_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pemesanan_ibfk_2` FOREIGN KEY (`paket_id`) REFERENCES `paket_umroh` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seat_pesawat`
--
ALTER TABLE `seat_pesawat`
  ADD CONSTRAINT `seat_pesawat_ibfk_1` FOREIGN KEY (`pesawat_id`) REFERENCES `pesawat` (`pesawat_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
