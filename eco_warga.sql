-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 04:39 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eco_warga`
--

-- --------------------------------------------------------

--
-- Table structure for table `cluster`
--

CREATE TABLE `cluster` (
  `id_cluster` int(11) NOT NULL,
  `nama_cluster` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cluster`
--

INSERT INTO `cluster` (`id_cluster`, `nama_cluster`, `alamat`, `status`, `created_at`) VALUES
(1, '', NULL, 'aktif', '2026-12-10 13:18:56'),
(2, 'montana', 'maja', 'aktif', '2026-12-10 13:52:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `id_warga` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','warga') DEFAULT 'warga',
  `status_akun` enum('pending','aktif','nonaktif') DEFAULT 'pending',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `id_warga`, `username`, `email`, `password_hash`, `role`, `status_akun`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 4, 'Dea_utami', 'deautami23@gmail.com', '$2y$12$8GR1HwW74rUjXqXlusfq.O4RnAWwBTDX9qVw5i99lZr3JlsQdxCqC', 'warga', 'aktif', '2026-12-10 22:10:12', '2026-12-10 14:16:43', '2026-12-10 15:10:12');

-- --------------------------------------------------------

--
-- Table structure for table `warga`
--

CREATE TABLE `warga` (
  `id_warga` int(11) NOT NULL,
  `id_cluster` int(11) NOT NULL,
  `nik` char(16) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `no_hp` varchar(20) NOT NULL,
  `blok` varchar(20) NOT NULL,
  `nomor_rumah` varchar(10) NOT NULL,
  `alamat_lengkap` text DEFAULT NULL,
  `status_warga` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `warga`
--

INSERT INTO `warga` (`id_warga`, `id_cluster`, `nik`, `nama_lengkap`, `jenis_kelamin`, `no_hp`, `blok`, `nomor_rumah`, `alamat_lengkap`, `status_warga`, `created_at`, `updated_at`) VALUES
(1, 1, '3276010101900001', 'Budi Santoso', 'L', '081234567890', 'A', '01', NULL, 'aktif', '2026-12-10 13:30:30', '2026-12-10 13:30:30'),
(2, 1, '3276010202920002', 'Siti Aminah', 'P', '081234567891', 'A', '02', NULL, 'aktif', '2026-12-10 13:30:30', '2026-12-10 13:30:30'),
(3, 1, '3276010303950003', 'Andi Saputra', 'L', '081234567892', 'B', '01', NULL, 'aktif', '2026-12-10 13:30:30', '2026-12-10 13:30:30'),
(4, 2, '', 'Dea Utami', NULL, '081278304628', 'B5', '08', 'Jakarta', 'aktif', '2026-12-10 13:58:09', '2026-12-10 13:58:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cluster`
--
ALTER TABLE `cluster`
  ADD PRIMARY KEY (`id_cluster`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `id_warga` (`id_warga`);

--
-- Indexes for table `warga`
--
ALTER TABLE `warga`
  ADD PRIMARY KEY (`id_warga`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `unique_rumah` (`id_cluster`,`blok`,`nomor_rumah`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cluster`
--
ALTER TABLE `cluster`
  MODIFY `id_cluster` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `warga`
--
ALTER TABLE `warga`
  MODIFY `id_warga` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_user_warga` FOREIGN KEY (`id_warga`) REFERENCES `warga` (`id_warga`);

--
-- Constraints for table `warga`
--
ALTER TABLE `warga`
  ADD CONSTRAINT `fk_warga_cluster` FOREIGN KEY (`id_cluster`) REFERENCES `cluster` (`id_cluster`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
