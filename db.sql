-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 01:53 PM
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
-- Database: `access_hub`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `section` enum('grafana','portal','rop','ssh') NOT NULL,
  `title` varchar(100) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  `ssh_username` varchar(100) DEFAULT NULL,
  `ssh_password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `section`, `title`, `url`, `ip_address`, `ssh_username`, `ssh_password`, `created_at`) VALUES
(1, 'grafana', 'Dashboard 1', 'https://play.grafana.org', '', '', '', '2026-11-30 14:37:51'),
(2, 'grafana', 'Dashboard 2', 'https://play.grafana.org/d/000000003', '', '', '', '2026-11-30 14:37:51'),
(3, 'portal', 'Portal 1', 'https://www.alzahra.ac.ir', '', '', '', '2026-11-30 14:37:51'),
(4, 'portal', 'Portal 2', 'http://edu1.alzahra.ac.ir', '', '', '', '2026-11-30 14:37:51'),
(5, 'rop', 'Remote Desktop 1', NULL, '192.168.1.10', NULL, NULL, '2026-11-30 14:37:51'),
(6, 'rop', 'Remote Desktop 2', NULL, '192.168.1.11', NULL, NULL, '2026-11-30 14:37:51'),
(7, 'ssh', 'Server 1', NULL, '192.168.1.20', 'root', '123456', '2026-11-30 14:37:51'),
(8, 'ssh', 'Server 2', NULL, '192.168.1.21', 'admin', 'admin123', '2026-11-30 14:37:51');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`id`, `user_id`, `action`, `created_at`) VALUES
(1, 1, 'ورود به سیستم', '2026-11-30 13:53:58'),
(2, 2, 'ورود به سیستم', '2026-11-30 14:06:38'),
(3, 1, 'ورود به سیستم', '2026-11-30 14:43:56'),
(4, 3, 'ورود به سیستم', '2026-11-30 14:52:42'),
(5, 3, 'ورود به سیستم', '2026-12-05 12:04:58'),
(6, 4, 'ورود به سیستم', '2026-12-05 12:13:53'),
(7, 4, 'کلیک روی: Dashboard 1 (بخش grafana)', '2026-12-05 12:24:23'),
(8, 4, 'کلیک روی: Dashboard 2 (بخش grafana)', '2026-12-05 12:24:28'),
(9, 1, 'ورود به سیستم', '2026-12-05 12:26:54'),
(10, 1, 'کلیک روی: Dashboard 1 (بخش grafana)', '2026-12-05 12:33:54'),
(11, 1, 'کلیک روی: Dashboard 2 (بخش grafana)', '2026-12-05 12:34:22'),
(12, 1, 'کلیک روی: Portal 1 (بخش portal)', '2026-12-05 12:34:28'),
(13, 1, 'کلیک روی: Portal 2 (بخش portal)', '2026-12-05 12:34:44'),
(14, 1, 'کلیک روی: Remote Desktop 1 (بخش rop)', '2026-12-05 12:39:12'),
(15, 1, 'خروج از سیستم', '2026-12-05 12:43:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin123', 'admin', '2026-11-25 10:59:11'),
(2, 'Sara', '123', 'user', '2026-11-30 14:06:14'),
(3, 'Mina', '1382', 'user', '2026-11-30 14:51:37'),
(4, 'zahra', '3322', 'user', '2026-12-05 12:12:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
