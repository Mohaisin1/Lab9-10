-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 03, 2026 at 04:23 AM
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
-- Database: `myapp`
--
CREATE DATABASE IF NOT EXISTS myapp
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE myapp;


-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT '',
  `city` varchar(100) DEFAULT '',
  `province` varchar(10) DEFAULT '',
  `postal_code` varchar(10) DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `username`, `email`, `password`, `address`, `city`, `province`, `postal_code`, `created_at`) VALUES
(1, 'mohaisin', 'shahadu', 'Moshaha', 'muhaisin555@gmail.com', '$2y$12$h448lHm3XRXR1IxFXAQFLe7HK.pJb.iYJS.Xtld388ah1KvLxxx1K', '17 rosepac avenue', 'brampton', 'ON', 'L6Z 3S1', '2026-04-03 02:17:53'),
(2, 'Salwa', 'shahadu', 'salwa1', 'salwa@gmail.com', '$2y$12$k7JM/tELulul0dw2P8rJF.YDN1Yu1V4P4.mwIgwGLv251DrUr5Cf.', '17 rosepac avenue', 'brampton', 'ON', 'L6Z 3S1', '2026-04-03 02:18:47'),
(3, 'Alibanda', 'Abu', 'Alibanda', 'alibanda@gmail.com', '$2y$12$i0rhrbSsH2BOTQ6AQc11a.YmVIi4yf2ZnfbxSJKfy4i5DkOVmlvAa', '96 cresent ave', 'toronto', 'ON', 'L7E 4Q1', '2026-04-03 02:20:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
