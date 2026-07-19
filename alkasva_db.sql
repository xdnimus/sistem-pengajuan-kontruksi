-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 18, 2026 at 09:36 AM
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
(4, 'admin', 'admin2@gmail.com', '$2y$10$/bD77uzIgX.E/hswvQylY.7l9buQ9pYx2v4JkjA52Bc8mrmwQ6VyK', '2026-01-10 14:38:45'),
(5, 'admintes', 'admintes@gmail.com', '$2y$10$S225v.Lmz3eRENnMdj9mKOEGztElOmT8eGEGHQpVvhmD8zhD.j5G.', '2026-02-09 02:20:56');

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
(10, 14, 'klien', 'min', '2026-02-09 02:22:06', 1),
(11, 18, 'klien', 'p', '2026-07-18 07:14:51', 0);

-- --------------------------------------------------------

--
-- Table structure for table `dokumen_proyek`
--

CREATE TABLE `dokumen_proyek` (
  `id_dokumen` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `id_tim` int(11) DEFAULT NULL,
  `file_desain` varchar(255) NOT NULL,
  `file_rab` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokumen_proyek`
--

INSERT INTO `dokumen_proyek` (`id_dokumen`, `id_pengajuan`, `id_tim`, `file_desain`, `file_rab`, `uploaded_at`) VALUES
(19, 19, 2, 'Desain_698948ba9c5dc.pdf', 'RAB_698948ba9dd46.pdf', '2026-02-09 02:38:50'),
(21, 22, 2, 'Desain_6991dcc704df7.pdf', 'RAB_6991dcc706493.pdf', '2026-02-15 14:48:39'),
(24, 24, 2, 'Desain_6995e81f5306c.pdf', 'RAB_6995e81f53781.pdf', '2026-02-18 16:26:07'),
(25, 25, 2, 'Desain_6a5b288bd32f6.pdf', 'RAB_6a5b288bd3bd9.pdf', '2026-07-18 07:17:31');

-- --------------------------------------------------------

--
-- Table structure for table `klien`
--

CREATE TABLE `klien` (
  `klien_id` int(11) NOT NULL,
  `nama_klien` varchar(100) NOT NULL,
  `email_klien` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `password_klien` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `klien`
--

INSERT INTO `klien` (`klien_id`, `nama_klien`, `email_klien`, `no_hp`, `password_klien`, `created_at`) VALUES
(13, 'dicky', 'klien1@gmail.com', '074724284242', '$2y$10$eNGzmpmp0QPZ8xBnASgWN.0cD3iaEzSEm.V3vMmsqrCIK58fjzzU2', '2026-02-05 15:20:13'),
(14, 'klientes', 'klientes@gmail.com', '08752742424', '$2y$10$oD0tqM/b80AflqJOvxicyu5XqdJpybGG/14.4xDr9qE.lMXDIn0.y', '2026-02-09 02:19:51'),
(16, '123', '123@gmail.com', '123', '$2y$10$FAs7rTZmOEeFqREMeuBbYOCEM7E9kmmQQLmtabAJ03mhDAIrq.JcW', '2026-06-29 15:07:53'),
(17, 'iki', 'iki@gmail.com', '294724242', '$2y$10$JGahvbax.X/18h67l.vA3./vMiBKjh2djte23J64My2Z/yLHToJvG', '2026-07-02 07:14:46'),
(18, 'asdasd', 'asd@gmail.com', '1414312441', '$2y$10$capJGWayBl1N2/0mDNsKs.1i5LXWFHuBzTkpYeQR0MA/cDmGx/K6W', '2026-07-18 07:14:16');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id_pengajuan` int(11) NOT NULL,
  `klien_id` int(11) NOT NULL,
  `alamat` text NOT NULL,
  `kategori_proyek` enum('Rumah Tinggal','Perumahan / Cluster','Ruko / Komersial','Gedung Kantor','Gedung Pemerintah','Pendidikan / Sekolah','Fasilitas Kesehatan','Tempat Ibadah','Renovasi Bangunan','Desain Interior','Lansekap / Taman','Infrastruktur / Jalan','Lainnya') NOT NULL DEFAULT 'Lainnya',
  `luas_tanah` int(11) NOT NULL,
  `luas_bangunan` int(11) NOT NULL,
  `estimasi_budget` decimal(15,2) NOT NULL,
  `tanggal_pengajuan` date NOT NULL,
  `deskripsi_proyek` text NOT NULL,
  `file_ktp` varchar(255) NOT NULL,
  `file_lokasi` varchar(255) NOT NULL,
  `status_pengajuan` enum('Pending','Disetujui','Ditolak','Proses','Selesai') DEFAULT 'Pending',
  `tanggal_survei` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan`
--

INSERT INTO `pengajuan` (`id_pengajuan`, `klien_id`, `alamat`, `kategori_proyek`, `luas_tanah`, `luas_bangunan`, `estimasi_budget`, `tanggal_pengajuan`, `deskripsi_proyek`, `file_ktp`, `file_lokasi`, `status_pengajuan`, `tanggal_survei`, `created_at`) VALUES
(18, 13, 'adsas', 'Pendidikan / Sekolah', 0, 0, 0.00, '2026-02-05', 'pembuatan teras rumah', '1770304843_KTP_WhatsApp Image 2026-02-05 at 08.42.25.jpeg', '1770304843_LOK_2026012822091524b79ffaa357cea3285eb04333139e7c.pdf', 'Proses', '2026-03-14', '2026-02-05 15:20:43'),
(19, 14, 'Citra Grand City https://maps.app.goo.gl/vna9Uf9FvBssaSCb6', 'Rumah Tinggal', 0, 0, 0.00, '2026-02-09', 'Pembuatan Kolam Berenang 20m2', '1770603866_KTP_Curriculum Vitae DICKY AIDIL PRATAMA.pdf', '1770603866_LOK_2026012822091524b79ffaa357cea3285eb04333139e7c.pdf', 'Selesai', '2026-02-27', '2026-02-09 02:24:26'),
(22, 14, 'ddd', 'Rumah Tinggal', 13, 1341, 0.00, '2026-02-15', 'asddasd', '1771165101_KTP_6991d5ade364c.pdf', '1771165101_LOK_6991d5ade3651.pdf', 'Proses', '2026-02-27', '2026-02-15 14:18:21'),
(24, 14, 'asda', 'Rumah Tinggal', 123, 12312, 0.00, '2026-02-18', 'asdaasdda', '1771431835_KTP_6995e79b76803.pdf', '1771431835_LOK_6995e79b7680c.pdf', 'Proses', '2026-02-12', '2026-02-18 16:23:55'),
(25, 18, 'asddas', 'Rumah Tinggal', 123, 123, 0.00, '2026-07-18', 'azsxfczxcfzxc', '1784358881_KTP_6a5b27e1562a3.pdf', '1784358881_LOK_6a5b27e1562a6.pdf', 'Selesai', '2026-07-24', '2026-07-18 07:14:41');

-- --------------------------------------------------------

--
-- Table structure for table `progress_proyek`
--

CREATE TABLE `progress_proyek` (
  `id_progress` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `id_tim` int(11) DEFAULT NULL,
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

INSERT INTO `progress_proyek` (`id_progress`, `id_pengajuan`, `id_tim`, `minggu_ke`, `tanggal_laporan`, `status_pekerjaan`, `persentase`, `file_bukti`, `created_at`) VALUES
(34, 19, 2, 'minggu ke 1', '2026-02-09', 'pembuatan pondasi ', 10, 'Bukti_mingguke1_ID19_698948dfbddd2.jpeg', '2026-02-09 02:39:27'),
(36, 19, 2, 'minggu ke 78', '2026-03-14', 'finalisasi', 100, 'Bukti_mingguke78_ID19_6989498d57ce5.jpeg', '2026-02-09 02:42:21'),
(40, 22, 2, 'sadad', '2026-02-13', 'asddasd', 80, 'Bukti_sadad_ID22_6991dcdebb352.pdf', '2026-02-15 14:49:02'),
(45, 22, 2, '123', '0123-12-12', '123', 100, 'Bukti_123_ID22_6995e3e3def89.pdf', '2026-02-18 16:08:03'),
(46, 25, 2, '3', '2026-07-15', '1232142q4', 80, 'Bukti_3_ID25_6a5b28a65587c.jpg', '2026-07-18 07:17:58'),
(47, 25, 2, '5', '2026-07-23', 'asdadd', 100, 'Bukti_5_ID25_6a5b28c045429.jpg', '2026-07-18 07:18:24');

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
(3, 'aidil', 'tim2@gmail.com', '$2y$10$ZK8vXYVFKqQ/GlPGNtaQvOio60OSIXIQpcwqRRmrKSHdLdxQfXwYK', '2025-12-26 10:09:15'),
(5, 'timtes', 'timtes@gmail.com', '$2y$10$0tN5FL00SM1WCSde.pP5iOZlPh4q1faxz.UoUhPQ9x1kKxihk8R..', '2026-02-09 02:29:32');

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
('INV-1770605024391', 19, 14, 125000000.00, 'full cash', 'success', 'bceb5297-9d52-4df1-9eb0-3aaea6ea9b5a', '70131993839099438519541', '2026-02-09 02:44:33'),
('INV-1770605146457', 18, 13, 50000000.00, 'cicilan', 'success', 'b764a731-0198-4535-8601-540124510437', '70131088593538667612769', '2026-02-09 02:47:12'),
('INV-1771432006258', 24, 14, 100000.00, 'pembayaran desain awal', 'pending', NULL, NULL, '2026-02-18 16:26:46'),
('INV-1784359140230', 25, 18, 100000.00, 'pembayaran desain awal', 'pending', '12084594-dc6c-4458-ad39-feec2547627c', '', '2026-07-18 07:19:26');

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
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `id_chat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `dokumen_proyek`
--
ALTER TABLE `dokumen_proyek`
  MODIFY `id_dokumen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `klien`
--
ALTER TABLE `klien`
  MODIFY `klien_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id_pengajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `progress_proyek`
--
ALTER TABLE `progress_proyek`
  MODIFY `id_progress` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `tim_proyek`
--
ALTER TABLE `tim_proyek`
  MODIFY `id_tim` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
