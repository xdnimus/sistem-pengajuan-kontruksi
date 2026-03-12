-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 17, 2026 at 07:51 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `alkasva_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `email_admin` varchar(100) NOT NULL,
  `password_admin` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `email_admin`, `password_admin`, `created_at`) VALUES
(1, 'admin', 'dickyaidil871@gmail.com', '$2y$10$GMSTqGKLUZHV7k2OcqJII.ZOd/wuOyiI7AwZgKAwZ4br1Hwm5/eDq', '2025-12-25 15:41:41'),
(3, 'admin1', 'admin1@gmail.com', '$2y$10$n2XNyblh8JV7rFCrOX4Q1edoqHjVS3IIgEulf9hkuK8YuSmWsFTjO', '2025-12-26 10:02:29'),
(4, 'admin', 'admin2@gmail.com', '$2y$10$/bD77uzIgX.E/hswvQylY.7l9buQ9pYx2v4JkjA52Bc8mrmwQ6VyK', '2026-01-10 14:38:45');

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `id_chat` int(11) NOT NULL,
  `klien_id` int(11) NOT NULL,
  `pengirim` enum('admin','klien') NOT NULL,
  `pesan` text NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_baca` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`id_chat`, `klien_id`, `pengirim`, `pesan`, `waktu`, `status_baca`) VALUES
(1, 3, 'klien', 'hai min', '2026-01-04 17:45:58', 1),
(2, 3, 'klien', 'p', '2026-01-04 17:51:55', 1),
(3, 3, 'admin', 'iya ka?', '2026-01-04 18:00:12', 0),
(4, 3, 'admin', 'kenapa ya', '2026-01-04 18:00:21', 0),
(5, 3, 'klien', 'gapapa min', '2026-01-04 18:00:37', 1),
(6, 4, 'klien', 'aloo min...', '2026-01-04 18:08:06', 1),
(7, 4, 'admin', 'nggih mas?', '2026-01-04 18:08:51', 0),
(8, 4, 'klien', 'loro mas?', '2026-01-04 18:10:38', 1),
(9, 4, 'admin', 'asu kon', '2026-01-04 18:10:48', 0);

-- --------------------------------------------------------

--
-- Table structure for table `dokumen_proyek`
--

CREATE TABLE `dokumen_proyek` (
  `id_dokumen` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `file_desain` varchar(255) NOT NULL,
  `file_rab` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokumen_proyek`
--

INSERT INTO `dokumen_proyek` (`id_dokumen`, `id_pengajuan`, `file_desain`, `file_rab`, `uploaded_at`) VALUES
(10, 9, 'Desain_6964d8a0f1c26.pdf', 'RAB_6964d8a0f2239.xlsx', '2026-01-12 11:18:56');

-- --------------------------------------------------------

--
-- Table structure for table `klien`
--

CREATE TABLE `klien` (
  `klien_id` int(11) NOT NULL,
  `nama_klien` varchar(100) NOT NULL,
  `email_klien` varchar(100) NOT NULL,
  `password_klien` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `klien`
--

INSERT INTO `klien` (`klien_id`, `nama_klien`, `email_klien`, `password_klien`, `created_at`) VALUES
(3, 'iki', 'klien1@gmail.com', '$2y$10$Sv.WY0QHNIRfuxPfWy37QOYvdsa/fOTZiSRqq6rHlRFhYNnabyO9a', '2025-12-25 15:53:10'),
(4, 'ridho', 'klien2@gmail.com', '$2y$10$L9UQZz2Ji.SqBSZ4.DE9s.1xiXcs0j.Bbo5EtoWh9RueCL./j1MgS', '2025-12-26 10:04:34'),
(5, 'fakhri', 'klien3@gmail.com', '$2y$10$hiiFn0FUpLPklCUYvBUsMuOOZpS3JiMABTZTGx92eZQcl5LHvsMT6', '2025-12-26 10:05:38'),
(6, 'nathan', 'natan@gmail.com', '$2y$10$hbsJ.V3XNBlduqto8Z4bzuTO8aM/ou/2mYM4.N.H.qkBGyjjwPX76', '2026-01-06 15:53:47');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id_pengajuan` int(11) NOT NULL,
  `klien_id` int(11) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `tanggal_pengajuan` date NOT NULL,
  `deskripsi_proyek` text NOT NULL,
  `file_ktp` varchar(255) NOT NULL,
  `file_lokasi` varchar(255) NOT NULL,
  `status_pengajuan` enum('Pending','Disetujui','Ditolak','Proses') DEFAULT 'Pending',
  `tanggal_survei` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan`
--

INSERT INTO `pengajuan` (`id_pengajuan`, `klien_id`, `alamat`, `no_hp`, `tanggal_pengajuan`, `deskripsi_proyek`, `file_ktp`, `file_lokasi`, `status_pengajuan`, `tanggal_survei`, `created_at`) VALUES
(1, 3, 'griya hero abadi blok x no.9', '08993401674', '2025-12-26', 'buat rumah tipe 24', '1766747029_KTP_DATA PERUSAHAAN CV.ALKASVA 2025.pdf', '1766747029_LOK_003f72cc957ab545d8df3451990b9a3d.jpg', 'Proses', '2025-12-30', '2025-12-26 11:03:49'),
(8, 3, 'citraland, palembang, sumatera selatan', '08993401674', '2026-01-02', 'renovasi kolam berenang dan garasi pada halaman belakang rumah dengan ukuran 42m2', '1767342659_KTP_foto nib.pdf', '1767342659_LOK_aaa3f8b2-a612-4fd2-b233-9a0eff6dbf52.pdf', 'Proses', '2026-01-09', '2026-01-02 08:30:59'),
(9, 5, 'griya hero abadi blok x no.9 asdasd', '089173611414', '2026-01-12', 'membuat renovasi kamar', '1768214575_KTP_formulir KP dicky.pdf', '1768214575_LOK_Kartu Kip.pdf', 'Proses', '2026-01-15', '2026-01-12 10:42:55');

-- --------------------------------------------------------

--
-- Table structure for table `progress_proyek`
--

CREATE TABLE `progress_proyek` (
  `id_progress` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `minggu_ke` varchar(50) NOT NULL,
  `tanggal_laporan` date NOT NULL,
  `status_pekerjaan` varchar(255) NOT NULL,
  `persentase` int(11) NOT NULL,
  `file_bukti` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `progress_proyek`
--

INSERT INTO `progress_proyek` (`id_progress`, `id_pengajuan`, `minggu_ke`, `tanggal_laporan`, `status_pekerjaan`, `persentase`, `file_bukti`, `created_at`) VALUES
(7, 8, 'minggu ke 4', '2026-01-23', 'ee', 20, 'Bukti_mingguke4_ID8_695e6fefe2ef2.pdf', '2026-01-07 14:38:39'),
(8, 9, 'minggu ke 1', '2026-01-22', 'pembuatan pondasi', 23, 'Bukti_mingguke1_ID9_6964d2da64918.png', '2026-01-12 10:54:18'),
(9, 9, 'minggu ke 2', '2026-02-04', 'pembuatan dinding', 30, 'Bukti_mingguke2_ID9_6964d6b87c36a.png', '2026-01-12 11:10:48'),
(10, 9, 'minggu ke 3', '2026-02-20', 'pembuatan atap', 45, 'Bukti_mingguke3_ID9_6964db2e3119a.png', '2026-01-12 11:29:50'),
(11, 9, 'minggu ke 5', '2026-01-31', 'pembuatan dinding', 50, 'Bukti_mingguke5_ID9_6964dd1d1f9be.png', '2026-01-12 11:38:05'),
(12, 9, 'minggu ke 5', '2026-01-17', 'pembuatan pondasi', 51, 'Bukti_mingguke5_ID9_6964de32d6c82.png', '2026-01-12 11:42:42'),
(13, 9, 'minggu ke 5', '2026-01-31', 'pembuatan pondasi', 52, 'Bukti_mingguke5_ID9_6964dea884f87.png', '2026-01-12 11:44:40'),
(14, 9, 'minggu ke 5', '2026-01-31', 'pembuatan pondasi', 52, 'Bukti_mingguke5_ID9_6964deb127432.png', '2026-01-12 11:44:49'),
(15, 9, 'minggu ke 5', '2026-01-31', 'pembuatan pondasi', 55, 'Bukti_mingguke5_ID9_6964df2cb8ecb.png', '2026-01-12 11:46:52');

-- --------------------------------------------------------

--
-- Table structure for table `tim_proyek`
--

CREATE TABLE `tim_proyek` (
  `id_tim` int(11) NOT NULL,
  `nama_tim_proyek` varchar(100) NOT NULL,
  `email_tim_proyek` varchar(100) NOT NULL,
  `password_tim_proyek` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tim_proyek`
--

INSERT INTO `tim_proyek` (`id_tim`, `nama_tim_proyek`, `email_tim_proyek`, `password_tim_proyek`, `created_at`) VALUES
(2, 'dicky', 'tim1@gmail.com', '$2y$10$ayJ8onza.a0DsaCFzWgoL.CvcH2HbWrLMi2KbIblR6/AZ85ZUWxRa', '2025-12-25 15:55:02'),
(3, 'aidil', 'tim2@gmail.com', '$2y$10$ZK8vXYVFKqQ/GlPGNtaQvOio60OSIXIQpcwqRRmrKSHdLdxQfXwYK', '2025-12-26 10:09:15');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `order_id` varchar(50) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `klien_id` int(11) NOT NULL,
  `gross_amount` decimal(15,2) NOT NULL,
  `tipe_pembayaran` varchar(100) NOT NULL,
  `status_transaksi` varchar(20) DEFAULT 'pending',
  `snap_token` varchar(255) DEFAULT NULL,
  `nomor_va` varchar(50) DEFAULT NULL,
  `waktu_transaksi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`order_id`, `id_pengajuan`, `klien_id`, `gross_amount`, `tipe_pembayaran`, `status_transaksi`, `snap_token`, `nomor_va`, `waktu_transaksi`) VALUES
('INV-1768240314280', 9, 5, 123012.00, 'ee', 'success', '89aafa58-2396-43e1-90ac-d11bb041573f', '70131679401632777294194', '2026-01-12 17:59:57'),
('INV-1768240856184', 1, 3, 317713.00, 'qweq', 'success', '0e4ae3d3-cd12-4572-939e-588c96e7e096', '70131270671979976414294', '2026-01-12 18:02:12'),
('INV-1768447382968', 9, 5, 10000000.00, 'pembayaran tahap 2', 'success', '228cc18e-2651-40fb-b0b3-59c620a4b439', '70131573535121157609095', '2026-01-15 03:23:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `email_admin` (`email_admin`);

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id_chat`),
  ADD KEY `klien_id` (`klien_id`);

--
-- Indexes for table `dokumen_proyek`
--
ALTER TABLE `dokumen_proyek`
  ADD PRIMARY KEY (`id_dokumen`),
  ADD KEY `id_pengajuan` (`id_pengajuan`);

--
-- Indexes for table `klien`
--
ALTER TABLE `klien`
  ADD PRIMARY KEY (`klien_id`),
  ADD UNIQUE KEY `email_klien` (`email_klien`);

--
-- Indexes for table `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD PRIMARY KEY (`id_pengajuan`);

--
-- Indexes for table `progress_proyek`
--
ALTER TABLE `progress_proyek`
  ADD PRIMARY KEY (`id_progress`),
  ADD KEY `id_pengajuan` (`id_pengajuan`);

--
-- Indexes for table `tim_proyek`
--
ALTER TABLE `tim_proyek`
  ADD PRIMARY KEY (`id_tim`),
  ADD UNIQUE KEY `email_tim_proyek` (`email_tim_proyek`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`order_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `id_chat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `dokumen_proyek`
--
ALTER TABLE `dokumen_proyek`
  MODIFY `id_dokumen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `klien`
--
ALTER TABLE `klien`
  MODIFY `klien_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id_pengajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `progress_proyek`
--
ALTER TABLE `progress_proyek`
  MODIFY `id_progress` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tim_proyek`
--
ALTER TABLE `tim_proyek`
  MODIFY `id_tim` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chat`
--
ALTER TABLE `chat`
  ADD CONSTRAINT `chat_ibfk_1` FOREIGN KEY (`klien_id`) REFERENCES `klien` (`klien_id`) ON DELETE CASCADE;

--
-- Constraints for table `dokumen_proyek`
--
ALTER TABLE `dokumen_proyek`
  ADD CONSTRAINT `dokumen_proyek_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`) ON DELETE CASCADE;

--
-- Constraints for table `progress_proyek`
--
ALTER TABLE `progress_proyek`
  ADD CONSTRAINT `progress_proyek_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
