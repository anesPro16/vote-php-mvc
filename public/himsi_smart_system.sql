-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 31, 2024 at 12:56 PM
-- Server version: 8.0.30
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `himsi_smart_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim` bigint NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `phoneNumber` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupation` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(8) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `periode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`id`, `name`, `address`, `nim`, `status`, `phoneNumber`, `image`, `occupation`, `token`, `location`, `periode`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'has adhi', 'bekasi', 12345671, 1, '899926469501', NULL, 'ketua', '2TDSQDY2', NULL, '2024-2025', 2, '2024-07-23 03:06:34', NULL),
(2, 'sultan', 'bekasi', 12345672, 1, '899926469502', NULL, 'wakil ketua', 'Y0E9RWDZ', NULL, '2024-2025', 3, '2024-07-23 03:06:34', NULL),
(3, 'hani', 'bekasi', 12345673, 1, '899926469503', NULL, 'bendahara', 'P5LSIAFU', NULL, '2024-2025', 4, '2024-07-23 03:06:34', NULL),
(4, 'indah', 'bekasi', 12345674, 1, '899926469504', NULL, 'sekretaris', 'NGATPFI2', NULL, '2024-2025', 5, '2024-07-23 03:06:34', NULL),
(5, 'zaldi', 'bekasi', 12345675, 1, '899926469505', NULL, 'ketua koordinator rsdm', 'XHH1LHP6', NULL, '2024-2025', 6, '2024-07-23 03:06:34', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` bigint UNSIGNED NOT NULL,
  `roleName` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `roleName`, `created_at`, `updated_at`) VALUES
(1, 'member', '2024-07-23 03:06:33', NULL),
(2, 'guest', '2024-07-23 03:06:33', NULL),
(99, 'admin', '2024-07-23 03:06:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isGuest` tinyint(1) NOT NULL DEFAULT '0',
  `gender` enum('laki-laki','perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `university` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `email`, `password`, `isGuest`, `gender`, `university`, `role_id`, `created_at`, `updated_at`) VALUES
(1, 'admin@gmail.com', '$2y$10$/dAx0nyGiA9etZ7UayP9Q.zFbRh/CFz2UFsRT.5f65IiLjfBUhW.C', 0, 'laki-laki', 'UBSI KLA', 99, '2024-07-23 03:06:34', NULL),
(2, 'ketua@gmail.com', '$2y$10$/dAx0nyGiA9etZ7UayP9Q.zFbRh/CFz2UFsRT.5f65IiLjfBUhW.C', 0, 'laki-laki', 'UBSI KLA', 1, '2024-07-23 03:06:34', NULL),
(3, 'wakil@gmail.com', '$2y$10$/dAx0nyGiA9etZ7UayP9Q.zFbRh/CFz2UFsRT.5f65IiLjfBUhW.C', 0, 'laki-laki', 'UBSI KLA', 1, '2024-07-23 03:06:34', NULL),
(4, 'bendahara@gmail.com', '$2y$10$/dAx0nyGiA9etZ7UayP9Q.zFbRh/CFz2UFsRT.5f65IiLjfBUhW.C', 0, 'perempuan', 'UBSI KLA', 1, '2024-07-23 03:06:34', NULL),
(5, 'sekretaris@gmail.com', '$2y$10$/dAx0nyGiA9etZ7UayP9Q.zFbRh/CFz2UFsRT.5f65IiLjfBUhW.C', 0, 'perempuan', 'UBSI KLA', 1, '2024-07-23 03:06:34', NULL),
(6, 'rsdm@gmail.com', '$2y$10$/dAx0nyGiA9etZ7UayP9Q.zFbRh/CFz2UFsRT.5f65IiLjfBUhW.C', 0, 'laki-laki', 'UBSI KLA', 1, '2024-07-23 03:06:34', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `member_nim_unique` (`nim`),
  ADD UNIQUE KEY `member_phonenumber_unique` (`phoneNumber`),
  ADD UNIQUE KEY `member_token_unique` (`token`),
  ADD KEY `member_user_id_foreign` (`user_id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_email_unique` (`email`),
  ADD KEY `user_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `member`
--
ALTER TABLE `member`
  ADD CONSTRAINT `member_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
