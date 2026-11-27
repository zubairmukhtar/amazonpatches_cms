-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 27, 2026 at 03:54 PM
-- Server version: 11.4.13-MariaDB-cll-lve-log
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yourawah_amazonpateches_cms`
--

-- --------------------------------------------------------

--
-- Table structure for table `action_history`
--

CREATE TABLE `action_history` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `website_id` int(11) DEFAULT NULL,
  `user_name` varchar(191) DEFAULT NULL,
  `menu_name` varchar(191) DEFAULT NULL,
  `permission_name` varchar(191) DEFAULT NULL,
  `website_name` varchar(191) DEFAULT NULL,
  `datetime` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `action_history`
--

INSERT INTO `action_history` (`id`, `user_id`, `menu_id`, `permission_id`, `website_id`, `user_name`, `menu_name`, `permission_name`, `website_name`, `datetime`) VALUES
(1, 1, 3, 10, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2021-11-27 02:15:22'),
(2, 1, 2, 2, NULL, 'Zubair Mukhtar', 'Users', 'edit', NULL, '2022-01-06 00:35:36'),
(3, 1, 3, 10, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-01-06 00:47:38'),
(4, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-01-06 01:17:28'),
(5, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-01-06 01:19:19'),
(6, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-02-09 03:31:23'),
(7, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-02-10 22:48:16'),
(8, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-02-10 22:55:10'),
(9, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-02-10 23:10:00'),
(10, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-02-10 23:13:22'),
(11, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-02-11 21:53:27'),
(12, 1, 2, 1, NULL, 'Zubair Mukhtar', 'Users', 'add', NULL, '2022-02-11 22:12:47'),
(13, 1, 3, 5, NULL, 'Zubair Mukhtar', 'Roles', 'add', NULL, '2022-02-11 22:18:05'),
(14, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-02-11 22:18:12'),
(15, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-02-11 22:34:11'),
(16, 1, 2, 1, NULL, 'Zubair Mukhtar', 'Users', 'add', NULL, '2022-02-11 22:35:28'),
(17, 1, 2, 2, NULL, 'Zubair Mukhtar', 'Users', 'edit', NULL, '2022-02-11 22:35:45'),
(18, 1, 2, 1, NULL, 'Zubair Mukhtar', 'Users', 'add', NULL, '2022-02-11 22:36:24'),
(19, 1, 2, 1, NULL, 'Zubair Mukhtar', 'Users', 'add', NULL, '2022-02-11 22:37:09'),
(20, 1, 2, 2, NULL, 'Zubair Mukhtar', 'Users', 'edit', NULL, '2022-02-11 22:37:44'),
(21, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-02-11 22:38:18'),
(22, 1, 2, 3, NULL, 'Zubair Mukhtar', 'Users', 'status', NULL, '2022-02-11 22:39:00'),
(23, 1, 2, 3, NULL, 'Zubair Mukhtar', 'Users', 'status', NULL, '2022-02-11 22:39:27'),
(24, 1, 3, 6, NULL, 'Zubair Mukhtar', 'Roles', 'edit', NULL, '2022-02-11 22:48:25'),
(25, 1, 2, 42, NULL, 'Admin', 'Users', 'settings', NULL, '2022-02-12 02:14:11'),
(26, 1, 3, 6, NULL, 'Admin', 'Roles', 'edit', NULL, '2022-02-12 20:54:37'),
(27, 1, 2, 1, NULL, 'Admin', 'Users', 'add', NULL, '2022-02-14 20:39:32'),
(28, 1, 2, 1, NULL, 'Admin', 'Users', 'add', NULL, '2022-02-14 20:40:35'),
(29, 1, 2, 4, NULL, 'Admin', 'Users', 'delete', NULL, '2022-02-14 20:42:35'),
(30, 1, 2, 4, NULL, 'Admin', 'Users', 'delete', NULL, '2022-02-14 20:42:39'),
(31, 1, 2, 1, NULL, 'Admin', 'Users', 'add', NULL, '2022-02-14 21:19:30'),
(32, 1, 2, 1, NULL, 'Admin', 'Users', 'add', NULL, '2022-02-14 23:07:31'),
(33, 1, 3, 6, NULL, 'Admin', 'Roles', 'edit', NULL, '2024-10-31 03:12:08'),
(34, 1, 26, 25, NULL, 'Admin', 'FAQ Category', 'add', NULL, '2024-10-31 06:03:13'),
(35, 1, 29, 29, NULL, 'Admin', 'FAQ', 'add', NULL, '2024-10-31 06:03:32'),
(36, 1, 28, 33, NULL, 'Admin', 'Category', 'add', NULL, '2024-11-06 07:37:29'),
(37, 1, 30, 37, NULL, 'Admin', 'Post', 'add', NULL, '2024-11-06 07:54:41'),
(38, 1, 30, 41, NULL, 'Admin', 'Post', 'delete', NULL, '2024-12-01 21:23:28'),
(39, 1, 30, 37, NULL, 'Admin', 'Post', 'add', NULL, '2024-12-01 21:24:13'),
(40, 1, 30, 38, NULL, 'Admin', 'Post', 'edit', NULL, '2024-12-01 21:54:05');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_files_id` int(11) DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `number` varchar(191) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_files`
--

CREATE TABLE `client_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(191) NOT NULL,
  `file` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `digitizing_quotes_inbox`
--

CREATE TABLE `digitizing_quotes_inbox` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `quote_name` varchar(191) NOT NULL,
  `width` varchar(191) NOT NULL,
  `height` varchar(191) NOT NULL,
  `quote_placement` varchar(191) NOT NULL,
  `order_fabric` varchar(191) NOT NULL,
  `status` varchar(191) NOT NULL,
  `to_user` varchar(191) NOT NULL,
  `from_user` int(11) NOT NULL,
  `instruction` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `digitizing_quotes_inbox`
--

INSERT INTO `digitizing_quotes_inbox` (`id`, `order_id`, `quote_name`, `width`, `height`, `quote_placement`, `order_fabric`, `status`, `to_user`, `from_user`, `instruction`, `created_at`, `updated_at`) VALUES
(8, 2, 'digitizing quote', '32', '23 inches', 'Cap Front', 'Wool', '2', '2', 1, 'dsfsd sdfds', '2022-02-12 20:53:05', '2022-02-12 20:53:05'),
(9, 2, 'digitizing quote', '32', '23 inches', 'Cap Front', 'Wool', '2', '1', 2, 'dsfsd sdfds', '2022-02-12 21:01:19', '2022-02-12 21:01:19');

-- --------------------------------------------------------

--
-- Table structure for table `digitizing_quote_inbox_details`
--

CREATE TABLE `digitizing_quote_inbox_details` (
  `id` int(11) NOT NULL,
  `digitizing_quotes_inbox_id` int(11) NOT NULL,
  `file` text NOT NULL,
  `compose_image` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `digitizing_quote_inbox_details`
--

INSERT INTO `digitizing_quote_inbox_details` (`id`, `digitizing_quotes_inbox_id`, `file`, `compose_image`, `created_at`, `updated_at`) VALUES
(1, 7, 'QJcuCz2v8EskNLnrI1bvMuxzZSe5JB7mWLpGqvfQ.png', 0, '2022-02-12 20:49:55', '2022-02-12 20:49:55'),
(2, 7, '6ue4h6VL6h2T22bpRfXFVtfiuhi09TTqD3NbpP92.png', 0, '2022-02-12 20:49:55', '2022-02-12 20:49:55'),
(3, 7, 'Gc2SFOHxIlX5wFYlLzTJ8qDEAhSedDGcgYkfanBU.png', 0, '2022-02-12 20:49:55', '2022-02-12 20:49:55'),
(4, 8, 'QJcuCz2v8EskNLnrI1bvMuxzZSe5JB7mWLpGqvfQ.png', 0, '2022-02-12 20:53:05', '2022-02-12 20:53:05'),
(5, 8, '6ue4h6VL6h2T22bpRfXFVtfiuhi09TTqD3NbpP92.png', 0, '2022-02-12 20:53:05', '2022-02-12 20:53:05'),
(6, 8, 'Gc2SFOHxIlX5wFYlLzTJ8qDEAhSedDGcgYkfanBU.png', 0, '2022-02-12 20:53:05', '2022-02-12 20:53:05'),
(7, 9, 'QJcuCz2v8EskNLnrI1bvMuxzZSe5JB7mWLpGqvfQ.png', 1, '2022-02-12 21:01:19', '2022-02-12 21:01:19'),
(8, 9, '6ue4h6VL6h2T22bpRfXFVtfiuhi09TTqD3NbpP92.png', 1, '2022-02-12 21:01:19', '2022-02-12 21:01:19'),
(9, 9, 'Gc2SFOHxIlX5wFYlLzTJ8qDEAhSedDGcgYkfanBU.png', 1, '2022-02-12 21:01:19', '2022-02-12 21:01:19');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inboxes`
--

CREATE TABLE `inboxes` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `order_name` varchar(255) DEFAULT NULL,
  `width` varchar(255) DEFAULT NULL,
  `height` varchar(255) DEFAULT NULL,
  `placement` varchar(255) DEFAULT NULL,
  `format` varchar(255) DEFAULT NULL,
  `fabric` varchar(255) DEFAULT NULL,
  `instruction` text DEFAULT NULL,
  `type` int(11) NOT NULL DEFAULT 1,
  `to_user` int(11) NOT NULL,
  `from_user` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inbox_details`
--

CREATE TABLE `inbox_details` (
  `id` int(11) NOT NULL,
  `inbox_id` int(11) NOT NULL,
  `file` text NOT NULL,
  `compose_images` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `inbox_details`
--

INSERT INTO `inbox_details` (`id`, `inbox_id`, `file`, `compose_images`, `created_at`, `updated_at`) VALUES
(1, 8, 'UQ7izHgUQ2k23QuRmAU4kX70dWgK8Q7D0JlDcenA.png', 1, '2022-01-06 00:24:13', '2022-01-06 00:24:13'),
(2, 9, 'UQ7izHgUQ2k23QuRmAU4kX70dWgK8Q7D0JlDcenA.png', 1, '2022-01-06 17:32:53', '2022-01-06 17:32:53'),
(3, 10, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-01-08 18:48:21', '2022-01-08 18:48:21'),
(4, 11, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-01-08 18:52:36', '2022-01-08 18:52:36'),
(5, 12, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-01-08 20:20:54', '2022-01-08 20:20:54'),
(6, 13, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-01-09 03:34:18', '2022-01-09 03:34:18'),
(7, 14, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-01-09 03:35:01', '2022-01-09 03:35:01'),
(8, 15, 'vtrMAglsHdFz4zNI3pmVD3pxSOKxW6PllVQNSV6Z.png', 1, '2022-02-09 03:22:42', '2022-02-09 03:22:42'),
(9, 15, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-02-09 03:22:42', '2022-02-09 03:22:42'),
(10, 16, 'vtrMAglsHdFz4zNI3pmVD3pxSOKxW6PllVQNSV6Z.png', 1, '2022-02-09 04:04:55', '2022-02-09 04:04:55'),
(11, 16, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-02-09 04:04:55', '2022-02-09 04:04:55'),
(12, 17, 'vtrMAglsHdFz4zNI3pmVD3pxSOKxW6PllVQNSV6Z.png', 1, '2022-02-11 21:17:18', '2022-02-11 21:17:18'),
(13, 17, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-02-11 21:17:18', '2022-02-11 21:17:18'),
(14, 18, 'vtrMAglsHdFz4zNI3pmVD3pxSOKxW6PllVQNSV6Z.png', 1, '2022-02-11 21:20:10', '2022-02-11 21:20:10'),
(15, 18, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-02-11 21:20:10', '2022-02-11 21:20:10'),
(16, 19, 'vtrMAglsHdFz4zNI3pmVD3pxSOKxW6PllVQNSV6Z.png', 1, '2022-02-11 21:26:39', '2022-02-11 21:26:39'),
(17, 19, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-02-11 21:26:39', '2022-02-11 21:26:39'),
(18, 20, 'DcHULh3O4MErVrQaVZ7uA1AnH52tmAWoFIoKJlYH.png', 1, '2022-02-11 22:32:34', '2022-02-11 22:32:34'),
(19, 20, 'CllBfNyi1TSuck59Vpu3geSilgOfKY6pmFXtSyXR.png', 1, '2022-02-11 22:32:34', '2022-02-11 22:32:34'),
(20, 20, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-02-11 22:32:34', '2022-02-11 22:32:34'),
(21, 21, '6ue4h6VL6h2T22bpRfXFVtfiuhi09TTqD3NbpP92.png', 1, '2022-02-11 22:49:13', '2022-02-11 22:49:13'),
(22, 21, 'DcHULh3O4MErVrQaVZ7uA1AnH52tmAWoFIoKJlYH.png', 1, '2022-02-11 22:49:13', '2022-02-11 22:49:13'),
(23, 21, 'CllBfNyi1TSuck59Vpu3geSilgOfKY6pmFXtSyXR.png', 1, '2022-02-11 22:49:13', '2022-02-11 22:49:13'),
(24, 22, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 04:20:57', '2022-02-19 04:20:57'),
(25, 23, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 04:24:34', '2022-02-19 04:24:34'),
(26, 24, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 04:25:31', '2022-02-19 04:25:31'),
(27, 25, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 04:27:38', '2022-02-19 04:27:38'),
(28, 26, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 04:29:34', '2022-02-19 04:29:34'),
(29, 27, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 04:47:55', '2022-02-19 04:47:55'),
(30, 28, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-19 05:10:03', '2022-02-19 05:10:03'),
(31, 28, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 05:10:03', '2022-02-19 05:10:03'),
(32, 29, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-19 05:10:56', '2022-02-19 05:10:56'),
(33, 29, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 05:10:56', '2022-02-19 05:10:56'),
(34, 30, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-19 05:12:45', '2022-02-19 05:12:45'),
(35, 30, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 05:12:45', '2022-02-19 05:12:45'),
(36, 31, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-19 05:13:03', '2022-02-19 05:13:03'),
(37, 31, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 05:13:03', '2022-02-19 05:13:03'),
(38, 32, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-19 05:13:28', '2022-02-19 05:13:28'),
(39, 32, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 05:13:28', '2022-02-19 05:13:28'),
(40, 33, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-19 05:14:25', '2022-02-19 05:14:25'),
(41, 33, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 05:14:25', '2022-02-19 05:14:25'),
(42, 34, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-19 05:15:46', '2022-02-19 05:15:46'),
(43, 34, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 05:15:46', '2022-02-19 05:15:46'),
(44, 34, '4QmsX7kSBTuruVmK4AWUkZlDM3GMus0aZid5j28H.png', 1, '2022-02-19 05:15:46', '2022-02-19 05:15:46'),
(45, 35, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-19 05:16:55', '2022-02-19 05:16:55'),
(46, 35, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 05:16:55', '2022-02-19 05:16:55'),
(47, 35, '4QmsX7kSBTuruVmK4AWUkZlDM3GMus0aZid5j28H.png', 1, '2022-02-19 05:16:55', '2022-02-19 05:16:55'),
(48, 36, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-19 05:19:23', '2022-02-19 05:19:23'),
(49, 36, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 05:19:23', '2022-02-19 05:19:23'),
(50, 36, '4QmsX7kSBTuruVmK4AWUkZlDM3GMus0aZid5j28H.png', 1, '2022-02-19 05:19:23', '2022-02-19 05:19:23'),
(51, 37, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-19 07:15:58', '2022-02-19 07:15:58'),
(52, 37, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 07:15:58', '2022-02-19 07:15:58'),
(53, 37, '4QmsX7kSBTuruVmK4AWUkZlDM3GMus0aZid5j28H.png', 1, '2022-02-19 07:15:58', '2022-02-19 07:15:58'),
(54, 38, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-19 07:29:18', '2022-02-19 07:29:18'),
(55, 38, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-19 07:29:18', '2022-02-19 07:29:18'),
(56, 38, '4QmsX7kSBTuruVmK4AWUkZlDM3GMus0aZid5j28H.png', 1, '2022-02-19 07:29:18', '2022-02-19 07:29:18'),
(57, 39, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-20 20:57:27', '2022-02-20 20:57:27'),
(58, 39, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-20 20:57:27', '2022-02-20 20:57:27'),
(59, 40, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-20 21:21:54', '2022-02-20 21:21:54'),
(60, 40, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-20 21:21:54', '2022-02-20 21:21:54'),
(61, 41, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-20 21:32:10', '2022-02-20 21:32:10'),
(62, 41, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-20 21:32:10', '2022-02-20 21:32:10'),
(63, 42, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-20 21:34:51', '2022-02-20 21:34:51'),
(64, 42, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-20 21:34:51', '2022-02-20 21:34:51'),
(65, 43, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-20 22:45:14', '2022-02-20 22:45:14'),
(66, 43, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-20 22:45:14', '2022-02-20 22:45:14'),
(67, 44, '4QmsX7kSBTuruVmK4AWUkZlDM3GMus0aZid5j28H.png', 1, '2022-02-21 04:23:27', '2022-02-21 04:23:27'),
(68, 45, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-21 04:30:58', '2022-02-21 04:30:58'),
(69, 45, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-21 04:30:58', '2022-02-21 04:30:58'),
(70, 45, 'S3GjwX6odSZaxkyU2En5KJaQDeYiNrDAoOPzIjC0.png', 1, '2022-02-21 04:30:58', '2022-02-21 04:30:58'),
(71, 46, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-21 04:31:24', '2022-02-21 04:31:24'),
(72, 46, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-21 04:31:24', '2022-02-21 04:31:24'),
(73, 46, 'S3GjwX6odSZaxkyU2En5KJaQDeYiNrDAoOPzIjC0.png', 1, '2022-02-21 04:31:24', '2022-02-21 04:31:24'),
(74, 47, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-02-21 04:31:58', '2022-02-21 04:31:58'),
(75, 47, 'ja1LD6XdFk6ls5l4BtDEidzAzoVrK6L2Y7uYyFE3.png', 1, '2022-02-21 04:31:58', '2022-02-21 04:31:58'),
(76, 47, 'S3GjwX6odSZaxkyU2En5KJaQDeYiNrDAoOPzIjC0.png', 1, '2022-02-21 04:31:58', '2022-02-21 04:31:58'),
(77, 48, 'gEunPGit2SFwT83suKm1BDim87qSzgasZqmJoq2Q.jpeg', 1, '2022-03-08 03:02:53', '2022-03-08 03:02:53'),
(78, 49, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-03-08 03:44:47', '2022-03-08 03:44:47');

-- --------------------------------------------------------

--
-- Table structure for table `media_directory`
--

CREATE TABLE `media_directory` (
  `id` bigint(20) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `name` varchar(191) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_gallery`
--

CREATE TABLE `media_gallery` (
  `id` bigint(20) NOT NULL,
  `storage_name` varchar(191) NOT NULL,
  `alt` varchar(191) NOT NULL,
  `file_size` bigint(20) NOT NULL COMMENT 'Size is KB',
  `type` varchar(191) NOT NULL,
  `reference_id` int(11) NOT NULL DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media_gallery`
--

INSERT INTO `media_gallery` (`id`, `storage_name`, `alt`, `file_size`, `type`, `reference_id`, `user_id`, `created_at`, `updated_at`) VALUES
(35, 'Nl9GrCjbw2nLy9ODFCGAnyPIWw49DGgkfTK62cdQ.PNG', 'dfdsf.PNG', 72, 'image', 0, 1, '2024-11-18 05:01:15', '2024-11-18 05:01:15'),
(36, 't3XTksuFIsUd1JgHxspartsyE88HN1lD96i360cu.zip', '25.zip', 30, 'zip', 0, 1, '2024-11-18 05:15:37', '2024-11-18 05:15:37'),
(37, 'iJdGgenXjHwJFRWlP9siQfKOeQtARzhNXjuGFOJw.png', '400x200.png', 3, 'image', 0, 1, '2024-11-28 05:37:38', '2024-11-28 05:37:38'),
(38, 'VKjJXDEg39UDAnoAOHcQzpQkryE2fdjnIr5VQ9fz.jpg', 'placeholder.jpg', 9, 'image', 0, 1, '2024-11-28 05:37:55', '2024-11-28 05:37:55'),
(39, 'Chn0X0hUSTMBktFB36wGX3L8sWM0VN8AMJoiaBIn.png', 'logo (2).png', 39, 'image', 0, 1, '2024-12-01 23:55:23', '2024-12-01 23:55:23'),
(40, 'dYm1NvUjn8SjjCQ33MnutOKGKFEZS0UbrrhcTwLA.png', '400x400.png', 3, 'image', 0, 1, '2024-12-02 02:45:11', '2024-12-02 02:45:11'),
(41, 'tX0aSghp9DBLvpne5pMbR8Fzdf3xAKBKLj00Fh3t.png', '800x400.png', 5, 'image', 0, 1, '2024-12-02 03:22:01', '2024-12-02 03:22:01'),
(42, '5S8y9TYyaWdMdUmPfYU1PIkxwZTASlH6XDBcjWqT.webp', 'dynamic-dummy-image-generator-1280x720.webp', 5, 'image', 0, 1, '2024-12-08 06:15:45', '2024-12-08 06:15:45'),
(43, 'LCI3LIEKxOiK5rMGhqLco8xKVNfG5eVvwEXTco5g.webp', 'dynamic-dummy-image-generator-1280x720 (1) .webp', 5, 'image', 0, 1, '2024-12-08 06:25:34', '2024-12-08 06:25:34'),
(44, 'OcI8Xu78LxrRWG6yGJ12EIBPyBRNbFcRp2xZ6Ask.png', '600x400.png', 5, 'image', 0, 1, '2024-12-09 05:51:10', '2024-12-09 05:51:10'),
(45, 'XAs8n087Ln86nM4L8Dzi9wpLDY2YdMbJZhMXLdil.jpg', 'c50b4353-d614-49d9-85af-39344dc0d0bc.jpg', 51, 'image', 0, 1, '2026-01-29 18:39:55', '2026-01-29 18:39:55');

-- --------------------------------------------------------

--
-- Table structure for table `media_logs`
--

CREATE TABLE `media_logs` (
  `id` bigint(20) NOT NULL,
  `action` varchar(191) NOT NULL,
  `file_name` varchar(191) NOT NULL,
  `user_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media_logs`
--

INSERT INTO `media_logs` (`id`, `action`, `file_name`, `user_name`, `created_at`, `updated_at`) VALUES
(54, 'Uploaded File', 'hr5Bnuy9PKFxoQ2rxqemoTv9fs5BdvaCeeGNZoqi.jpg', 'Zubair Mukhtar', '2021-11-28 20:15:04', '2021-11-28 20:15:04'),
(55, 'Uploaded File', 'hr5Bnuy9PKFxoQ2rxqemoTv9fs5BdvaCeeGNZoqi (1) .jpg', 'Zubair Mukhtar', '2021-11-28 20:29:30', '2021-11-28 20:29:30'),
(56, 'Uploaded File', 'Urban-01.jpg', 'Zubair Mukhtar', '2021-11-28 20:34:48', '2021-11-28 20:34:48'),
(57, 'delete', 'Urban-01.jpg', 'Zubair Mukhtar', '2021-11-28 20:36:14', '2021-11-28 20:36:14'),
(58, 'delete', 'hr5Bnuy9PKFxoQ2rxqemoTv9fs5BdvaCeeGNZoqi (1) .jpg', 'Zubair Mukhtar', '2021-11-28 20:36:18', '2021-11-28 20:36:18'),
(59, 'delete', 'hr5Bnuy9PKFxoQ2rxqemoTv9fs5BdvaCeeGNZoqi.jpg', 'Zubair Mukhtar', '2021-11-28 20:36:23', '2021-11-28 20:36:23'),
(60, 'Delete', 'deleted folders jkhkhjk', 'Zubair Mukhtar', '2021-11-28 20:36:27', '2021-11-28 20:36:27'),
(61, 'Moved files to root', 'Move', 'Zubair Mukhtar', '2021-11-28 20:36:27', '2021-11-28 20:36:27'),
(62, 'Delete', 'deleted folders ', 'Zubair Mukhtar', '2021-11-28 20:36:27', '2021-11-28 20:36:27'),
(63, 'delete', 'logo.png', 'Zubair Mukhtar', '2021-11-28 20:36:32', '2021-11-28 20:36:32'),
(64, 'delete', 'cv.pdf', 'Zubair Mukhtar', '2021-11-28 20:36:37', '2021-11-28 20:36:37'),
(65, 'Uploaded File', 'hr5Bnuy9PKFxoQ2rxqemoTv9fs5BdvaCeeGNZoqi.jpg', 'Zubair Mukhtar', '2021-11-28 20:37:31', '2021-11-28 20:37:31'),
(66, 'delete', 'hr5Bnuy9PKFxoQ2rxqemoTv9fs5BdvaCeeGNZoqi.jpg', 'Zubair Mukhtar', '2021-11-28 20:42:03', '2021-11-28 20:42:03'),
(67, 'Uploaded File', 'realstate.sql', 'Zubair Mukhtar', '2021-11-28 20:42:16', '2021-11-28 20:42:16'),
(68, 'delete', 'realstate.sql', 'Zubair Mukhtar', '2021-11-28 20:42:22', '2021-11-28 20:42:22'),
(69, 'Uploaded File', 'profile_logo_.jpg', 'Zubair Mukhtar', '2022-01-04 05:50:32', '2022-01-04 05:50:32'),
(70, 'delete', 'profile_logo_.jpg', 'Zubair Mukhtar', '2022-01-04 05:50:43', '2022-01-04 05:50:43'),
(71, 'Uploaded File', 'logo.png', 'Zubair Mukhtar', '2022-01-06 00:09:03', '2022-01-06 00:09:03'),
(72, 'delete', 'logo.png', 'Zubair Mukhtar', '2022-01-07 18:16:13', '2022-01-07 18:16:13'),
(73, 'Created Folder ', 'YYY', 'Zubair Mukhtar', '2022-01-07 18:16:39', '2022-01-07 18:16:39'),
(74, 'Delete', 'deleted folders YYY', 'Zubair Mukhtar', '2022-01-08 18:29:33', '2022-01-08 18:29:33'),
(75, 'Uploaded File', 'Screenshot_20220107_124243.png', 'Zubair Mukhtar', '2022-01-08 18:38:41', '2022-01-08 18:38:41'),
(76, 'Uploaded File', 'output-onlinepngtools.png', 'Zubair Mukhtar', '2022-02-07 21:58:26', '2022-02-07 21:58:26'),
(77, 'Uploaded File', 'php3pxlxz.png', 'Zubair Mukhtar', '2022-02-11 21:50:49', '2022-02-11 21:50:49'),
(78, 'Uploaded File', 'output-onlinepngtools (1) .png', 'Zubair Mukhtar', '2022-02-11 21:50:52', '2022-02-11 21:50:52'),
(79, 'delete', 'output-onlinepngtools.png', 'Zubair Mukhtar', '2022-02-11 21:50:57', '2022-02-11 21:50:57'),
(80, 'Uploaded File', 'phprMJzpM.png', 'Zubair Mukhtar', '2022-02-11 21:51:11', '2022-02-11 21:51:11'),
(81, 'Uploaded File', 'Barry Style Guides.png', 'Zubair Mukhtar', '2022-02-11 21:51:15', '2022-02-11 21:51:15'),
(82, 'Uploaded File', 'Screenshot_20220210_160250.png', 'Zubair Mukhtar', '2022-02-11 21:51:49', '2022-02-11 21:51:49'),
(83, 'delete', 'Screenshot_20220107_124243.png', 'Admin', '2022-02-13 21:28:13', '2022-02-13 21:28:13'),
(84, 'delete', 'php3pxlxz.png', 'Admin', '2022-02-13 21:28:13', '2022-02-13 21:28:13'),
(85, 'delete', 'output-onlinepngtools (1) .png', 'Admin', '2022-02-13 21:28:13', '2022-02-13 21:28:13'),
(86, 'delete', 'phprMJzpM.png', 'Admin', '2022-02-13 21:28:13', '2022-02-13 21:28:13'),
(87, 'delete', 'Barry Style Guides.png', 'Admin', '2022-02-13 21:28:13', '2022-02-13 21:28:13'),
(88, 'delete', 'Screenshot_20220210_160250.png', 'Admin', '2022-02-13 21:28:13', '2022-02-13 21:28:13'),
(89, 'Uploaded File', 'AA798E2E-6A45-4FAF-ACCD-6FA6D349A35F.jpeg', 'Admin', '2022-02-13 21:28:28', '2022-02-13 21:28:28'),
(90, 'Uploaded File', 'php3pxlxz.png', 'Admin', '2022-02-13 21:28:35', '2022-02-13 21:28:35'),
(91, 'Uploaded File', 'Screenshot_20220212_161734.png', 'Admin', '2022-02-13 21:28:38', '2022-02-13 21:28:38'),
(92, 'Uploaded File', 'phpTBlsYF.png', 'Admin', '2022-02-13 21:28:42', '2022-02-13 21:28:42'),
(93, 'Uploaded File', 'phprMJzpM.png', 'Admin', '2022-02-13 21:28:49', '2022-02-13 21:28:49'),
(94, 'Uploaded File', 'Barry Style Guides.png', 'Admin', '2022-02-13 21:28:55', '2022-02-13 21:28:55'),
(95, 'Uploaded File', 'moc.zip', 'Admin', '2022-02-13 21:30:25', '2022-02-13 21:30:25'),
(96, 'delete', 'AA798E2E-6A45-4FAF-ACCD-6FA6D349A35F.jpeg', 'Admin', '2022-03-18 02:51:37', '2022-03-18 02:51:37'),
(97, 'delete', 'php3pxlxz.png', 'Admin', '2022-03-18 02:51:37', '2022-03-18 02:51:37'),
(98, 'delete', 'Screenshot_20220212_161734.png', 'Admin', '2022-03-18 02:51:37', '2022-03-18 02:51:37'),
(99, 'delete', 'phpTBlsYF.png', 'Admin', '2022-03-18 02:51:37', '2022-03-18 02:51:37'),
(100, 'delete', 'phprMJzpM.png', 'Admin', '2022-03-18 02:51:37', '2022-03-18 02:51:37'),
(101, 'delete', 'Barry Style Guides.png', 'Admin', '2022-03-18 02:51:37', '2022-03-18 02:51:37'),
(102, 'Uploaded File', '61d5b8a90dc05_thumb900.jpg', 'Admin', '2022-03-18 02:52:13', '2022-03-18 02:52:13'),
(103, 'Uploaded File', 'croped_61d5b8a90dc05_thumb900 .png', 'Admin', '2024-09-27 02:23:23', '2024-09-27 02:23:23'),
(104, 'Uploaded File', 'home-services.png', 'Admin', '2024-09-27 02:26:34', '2024-09-27 02:26:34'),
(105, 'delete', 'home-services.png', 'Admin', '2024-10-22 01:18:31', '2024-10-22 01:18:31'),
(106, 'delete', 'croped_61d5b8a90dc05_thumb900 .png', 'Admin', '2024-10-22 01:18:34', '2024-10-22 01:18:34'),
(107, 'delete', '61d5b8a90dc05_thumb900.jpg', 'Admin', '2024-10-22 01:18:37', '2024-10-22 01:18:37'),
(108, 'delete', 'moc.zip', 'Admin', '2024-10-22 01:18:40', '2024-10-22 01:18:40'),
(109, 'Uploaded File', '0068e050eff6687ce8f73fc0b83df1e944e89277.jpeg', 'Admin', '2024-10-30 05:26:43', '2024-10-30 05:26:43'),
(110, 'Uploaded File', 'address.PNG', 'Admin', '2024-11-04 00:14:31', '2024-11-04 00:14:31'),
(111, 'Uploaded File', '400x200.png', 'Admin', '2024-11-05 07:56:46', '2024-11-05 07:56:46'),
(112, 'delete', '400x200.png', 'Admin', '2024-11-05 07:59:13', '2024-11-05 07:59:13'),
(113, 'delete', '0068e050eff6687ce8f73fc0b83df1e944e89277.jpeg', 'Admin', '2024-11-05 07:59:16', '2024-11-05 07:59:16'),
(114, 'delete', 'address.PNG', 'Admin', '2024-11-05 07:59:19', '2024-11-05 07:59:19'),
(115, 'Uploaded File', '400x200.png', 'Admin', '2024-11-05 07:59:38', '2024-11-05 07:59:38'),
(116, 'delete', '400x200.png', 'Admin', '2024-11-05 08:07:46', '2024-11-05 08:07:46'),
(117, 'Uploaded File', 'address.PNG', 'Admin', '2024-11-05 08:08:01', '2024-11-05 08:08:01'),
(118, 'Uploaded File', '400x200.png', 'Admin', '2024-11-06 07:38:04', '2024-11-06 07:38:04'),
(119, 'delete', '400x200.png', 'Admin', '2024-11-18 05:01:02', '2024-11-18 05:01:02'),
(120, 'delete', 'address.PNG', 'Admin', '2024-11-18 05:01:05', '2024-11-18 05:01:05'),
(121, 'Uploaded File', 'dfdsf.PNG', 'Admin', '2024-11-18 05:01:15', '2024-11-18 05:01:15'),
(122, 'Uploaded File', '25.zip', 'Admin', '2024-11-18 05:15:37', '2024-11-18 05:15:37'),
(123, 'Uploaded File', '400x200.png', 'Admin', '2024-11-28 05:37:38', '2024-11-28 05:37:38'),
(124, 'Uploaded File', 'placeholder.jpg', 'Admin', '2024-11-28 05:37:55', '2024-11-28 05:37:55'),
(125, 'Uploaded File', 'logo (2).png', 'Admin', '2024-12-01 23:55:23', '2024-12-01 23:55:23'),
(126, 'Uploaded File', '400x400.png', 'Admin', '2024-12-02 02:45:11', '2024-12-02 02:45:11'),
(127, 'Uploaded File', '800x400.png', 'Admin', '2024-12-02 03:22:01', '2024-12-02 03:22:01'),
(128, 'Uploaded File', 'dynamic-dummy-image-generator-1280x720.webp', 'Admin', '2024-12-08 06:15:45', '2024-12-08 06:15:45'),
(129, 'Uploaded File', 'dynamic-dummy-image-generator-1280x720 (1) .webp', 'Admin', '2024-12-08 06:25:34', '2024-12-08 06:25:34'),
(130, 'Uploaded File', '600x400.png', 'Admin', '2024-12-09 05:51:10', '2024-12-09 05:51:10'),
(131, 'Uploaded File', 'c50b4353-d614-49d9-85af-39344dc0d0bc.jpg', 'Admin', '2026-01-29 18:39:55', '2026-01-29 18:39:55');

-- --------------------------------------------------------

--
-- Table structure for table `mf_networks`
--

CREATE TABLE `mf_networks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mf_networks`
--

INSERT INTO `mf_networks` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'SDFDSFDSFDSF', 1, '2021-06-28 00:18:32', '2021-06-28 00:18:32');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2020_06_12_175956_create_permission_tables', 1),
(5, '2020_07_29_174531_create_inboxes_table', 1),
(6, '2020_11_27_190626_client_info', 1),
(7, '2021_03_06_174301_create_vector_inbox_table', 1),
(8, '2021_03_07_175953_create_patches_inbox_table', 1),
(9, '2021_04_15_012044_create_inboxes_add_order_id_column_table', 1),
(11, '2021_04_17_190359_add__status__inboxes_table', 3),
(12, '2021_05_23_185220_add_order_id_vector_inbox_table', 4),
(13, '2021_05_26_021952_create_add_order_id_pachtes_inbox_table', 5),
(14, '2021_11_13_012159_create_vector_order_details', 6),
(15, '2021_11_14_021619_create_vector_send_to_client_detail', 7),
(16, '2021_11_14_175227_create_patches_inbox_details', 8);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\User', 1),
(2, 'App\\User', 2),
(2, 'App\\User', 3),
(2, 'App\\User', 4),
(2, 'App\\User', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patches_inbox`
--

CREATE TABLE `patches_inbox` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `patches_name` varchar(255) DEFAULT NULL,
  `width` varchar(255) DEFAULT NULL,
  `height` varchar(255) DEFAULT NULL,
  `embroidered` varchar(255) DEFAULT NULL,
  `iron` varchar(255) DEFAULT NULL,
  `order_fabric` varchar(255) DEFAULT NULL,
  `quantity` text DEFAULT NULL,
  `instruction` text DEFAULT NULL,
  `type` int(11) NOT NULL DEFAULT 1,
  `to_user` int(11) NOT NULL,
  `from_user` int(11) NOT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patches_inbox`
--

INSERT INTO `patches_inbox` (`id`, `order_id`, `file`, `patches_name`, `width`, `height`, `embroidered`, `iron`, `order_fabric`, `quantity`, `instruction`, `type`, `to_user`, `from_user`, `status`, `created_at`, `updated_at`) VALUES
(24, 47, NULL, 'abc', '23', '44', 'Embroidered Patches', NULL, NULL, NULL, 'dsfsdfsdf', 1, 2, 1, 3, '2024-11-18 05:41:26', '2025-01-17 20:20:42'),
(26, 47, NULL, 'abc', '23', '44', 'Embroidered Patches', NULL, NULL, NULL, 'dsfsdfsdf', 1, 1, 2, 2, '2024-11-18 05:48:38', '2024-11-18 05:48:38'),
(27, 47, NULL, 'abc', '23', '44', 'Embroidered Patches', NULL, NULL, NULL, 'dsfsdfsdf fsdfsdf', 1, 2, 1, 3, '2025-01-17 20:20:42', '2025-01-17 20:20:42');

-- --------------------------------------------------------

--
-- Table structure for table `patches_inbox_details`
--

CREATE TABLE `patches_inbox_details` (
  `id` int(11) NOT NULL,
  `patches_inbox_id` int(11) NOT NULL,
  `file` text NOT NULL,
  `compose_images` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patches_inbox_details`
--

INSERT INTO `patches_inbox_details` (`id`, `patches_inbox_id`, `file`, `compose_images`, `created_at`, `updated_at`) VALUES
(32, 24, 'Nl9GrCjbw2nLy9ODFCGAnyPIWw49DGgkfTK62cdQ.PNG', 1, '2024-11-18 05:41:26', '2024-11-18 05:41:26'),
(33, 25, 'Nl9GrCjbw2nLy9ODFCGAnyPIWw49DGgkfTK62cdQ.PNG', 1, '2024-11-18 05:41:53', '2024-11-18 05:41:53'),
(34, 26, 'Nl9GrCjbw2nLy9ODFCGAnyPIWw49DGgkfTK62cdQ.PNG', 1, '2024-11-18 05:48:38', '2024-11-18 05:48:38'),
(35, 27, 'OcI8Xu78LxrRWG6yGJ12EIBPyBRNbFcRp2xZ6Ask.png', 1, '2025-01-17 20:20:42', '2025-01-17 20:20:42');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` int(11) NOT NULL DEFAULT 0,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `parent_id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 0, 'Message', 'web', '2021-05-10 22:38:57', '2021-05-10 22:38:57'),
(2, 1, 'Digitizing Inbox', 'web', '2021-05-10 22:38:57', '2021-05-10 22:38:57'),
(3, 2, 'Digitizing Inbox delete', 'web', '2021-05-10 22:38:57', '2021-05-10 22:38:57'),
(4, 1, 'Vector Inbox', 'web', '2021-05-10 22:38:57', '2021-05-10 22:38:57'),
(5, 4, 'Vector Inbox delete', 'web', '2021-05-10 22:38:57', '2021-05-10 22:38:57'),
(6, 1, 'Patches Inbox', 'web', '2021-05-10 22:38:57', '2021-05-10 22:38:57'),
(7, 6, 'Patches Inbox delete', 'web', '2021-05-10 22:38:57', '2021-05-10 22:38:57'),
(8, 0, 'DashBoard', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(9, 0, 'Users management', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(10, 9, 'Users', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(11, 10, 'User add', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(12, 10, 'User view', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(13, 10, 'User delete', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(14, 10, 'User edit', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(15, 10, 'User status', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(16, 9, 'Roles', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(17, 16, 'Roles add', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(18, 16, 'Roles edit', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(19, 16, 'Roles delete', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(20, 16, 'Roles status', 'web', '2021-05-10 22:38:58', '2021-05-10 22:38:58'),
(21, 0, 'Order Management', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(22, 21, 'Digitizing order', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(23, 22, 'Digitizing view', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(24, 22, 'Digitizing delete', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(25, 22, 'Digitizing edit', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(26, 21, 'Vector order', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(27, 26, 'Vector view', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(28, 26, 'Vector delete', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(29, 26, 'Vector edit', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(30, 21, 'Patches order', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(31, 30, 'Patches view', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(32, 30, 'Patches delete', 'web', '2021-05-10 22:38:59', '2021-05-10 22:38:59'),
(33, 30, 'Patches edit', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(34, 0, 'Quote Management', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(35, 34, 'Digitizing Quote', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(36, 35, 'Digitizing Quote view', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(37, 35, 'Digitizing Quote delete', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(38, 35, 'Digitizing Quote edit', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(39, 34, 'Vector Quote', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(40, 39, 'Vector Quote view', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(41, 39, 'Vector Quote delete', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(42, 39, 'Vector Quote edit', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(43, 34, 'Patches Quote', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(44, 43, 'Patches Quote view', 'web', '2021-05-10 22:39:00', '2021-05-10 22:39:00'),
(45, 43, 'Patches Quote delete', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(46, 43, 'Patches Quote edit', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(47, 0, 'Customer Management', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(48, 47, 'Customer', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(49, 48, 'Customer delete', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(50, 48, 'Customer edit', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(51, 48, 'Customer show', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(52, 48, 'Customer status', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(53, 0, 'Site management', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(54, 53, 'Free download', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(55, 53, 'Contact', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(56, 55, 'Contact deleteAll', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(57, 0, 'Designer report', 'web', '2021-05-10 22:39:01', '2021-05-10 22:39:01');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'super-admin', 'web', 1, '2021-05-10 22:39:01', '2021-05-10 22:39:01'),
(2, 'designer', 'web', 1, '2021-05-11 10:07:49', '2021-05-11 10:07:49');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(6, 2),
(7, 2),
(8, 2);

-- --------------------------------------------------------

--
-- Table structure for table `um_menus`
--

CREATE TABLE `um_menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` int(11) NOT NULL DEFAULT 0,
  `icon` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `sort` int(11) NOT NULL DEFAULT 0,
  `route` varchar(191) NOT NULL COMMENT 'menus that will host children will have a route of null',
  `model` varchar(191) NOT NULL,
  `count` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `um_menus`
--

INSERT INTO `um_menus` (`id`, `parent_id`, `icon`, `name`, `sort`, `route`, `model`, `count`, `status`, `created_at`, `updated_at`) VALUES
(1, 0, 'ti-user', 'User Management', 2, '', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(2, 1, '', 'Users', 1, 'users', 'App\\User', 1, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(3, 1, '', 'Roles', 3, 'roles', 'App\\Role', 1, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(4, 0, 'ti-files', 'Master File', 4, '', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(5, 4, '', 'Networks', 5, 'network', '', 0, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(9, 0, 'ti-bar-chart', 'Reports', 13, '', '', 0, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(10, 9, '', 'Report', 13, 'reports', '', 0, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(11, 0, 'ti-pencil-alt', 'Content Pages', 8, 'content', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(13, 0, 'ti-home', 'Dashboard', 1, 'dashboard', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(14, 0, 'fas fa-history', 'Logs', 12, '', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(15, 14, '', 'Users Logins', 11, 'log.user', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(16, 14, '', 'User Actions', 12, 'log.action', '', 0, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(21, 0, 'ti-settings', 'Settings', 16, 'settings', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(22, 0, 'fab fa-google', 'SEO', 14, 'seo', '', 0, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(23, 0, 'fa fa-id-card', 'Clients', 15, 'client', '', 0, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(25, 0, 'ti-layout', 'Site Management', 9, '', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(26, 25, '', 'FAQ Category', 17, 'faq.category', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(27, 0, 'fa fa-comment', 'Blogs', 2, '', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(28, 27, '', 'Category', 2, 'blog.category', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(29, 25, '', 'FAQ', 19, 'faq', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(30, 27, '', 'Post', 20, 'blog.post', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(31, 0, 'fas fa-photo-video', 'Media Gallery', 2, 'media', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(32, 4, '', 'Category Resources', 22, 'category', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(33, 34, '', 'Customer', 10, 'customer', 'App\\UserWeb', 1, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(34, 0, 'fas fa-user', 'Customers Info', 10, '', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(35, 36, 'ti-layout', 'Digitizing Order', 25, 'digitizing', 'App\\Digitizing', 1, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(36, 0, 'fas fa-cart-arrow-down', 'Customer Orders', 4, '', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(37, 25, '', 'Free Download', 27, 'freedownload', 'App\\FreeDownload', 1, 0, '2021-11-25 07:52:24', '2021-11-25 07:52:24'),
(38, 36, 'ti-layout', 'Vector Order', 28, 'vector', 'App\\Vector', 1, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(39, 36, 'ti-layout', 'Patches Order', 29, 'patches', 'App\\Patches', 1, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(39, 36, 'ti-layout', 'Sample Order', 29, 'order', 'App\\Order', 1, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(40, 0, 'fas fa-people-carry', 'Designers Order', 3, '', '', 1, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(41, 40, 'ti-layout', 'Digitizing Inbox ', 31, 'inbox', 'App\\Inbox', 1, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(42, 40, 'ti-layout', 'Vector Inbox ', 32, 'vector.inbox', 'App\\VectorInbox', 1, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(43, 40, 'ti-layout', 'Patches Inbox ', 33, 'patches.inbox', 'App\\PatchesInbox', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(44, 0, 'fas fa-cart-arrow-down', 'Customer Quotes', 6, '', '', 0, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(45, 44, 'ti-layout', 'Digitizing Quote\r\n\r\n\r\n', 35, 'digitizing.quote', 'App\\DigitizingQuote', 1, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(46, 0, 'fas fa-people-carry', 'Designers Quote', 5, '', '', 0, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(47, 46, 'ti-layout', 'Digitizing Quote', 37, 'digitizing.quote.inbox', 'App\\DigitizingQuoteInbox', 1, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(48, 44, 'ti-layout', 'Vector Quote\r\n\r\n\r\n', 38, 'vector.quote', 'App\\VectorQuote', 1, 0, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(49, 0, 'fa fa-address-book', 'Contact\r\n', 39, 'contact', '', 1, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22'),
(49, 44, 'ti-layout', 'Patches Quote\r\n\r\n', 39, 'patches.quote', 'App\\PatchQuote', 1, 1, '2021-06-04 13:55:22', '2021-06-04 13:55:22');

-- --------------------------------------------------------

--
-- Table structure for table `um_permissions`
--

CREATE TABLE `um_permissions` (
  `id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `name` varchar(191) NOT NULL,
  `route` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `um_permissions`
--

INSERT INTO `um_permissions` (`id`, `menu_id`, `name`, `route`, `created_at`, `updated_at`) VALUES
(1, 2, 'add', 'users.create', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(2, 2, 'edit', 'users.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(3, 2, 'status', 'users.status', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(4, 2, 'delete', 'users.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(5, 3, 'add', 'roles.create', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(6, 3, 'edit', 'roles.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(7, 3, 'delete', 'roles.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(8, 5, 'add', 'network.create', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(9, 5, 'edit', 'network.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(10, 5, 'delete', 'network.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(11, 5, 'status', 'network.status', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(12, 12, 'home-update', 'home.update', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(13, 12, 'highlight-add', 'highlight.create', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(14, 12, 'highlight-edit', 'highlight-edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(15, 12, 'highlight-status', 'highlight.status', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(16, 12, 'highlight-delete', 'highlight.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(17, 23, 'add', 'clients.create', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(18, 23, 'edit', 'clients.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(19, 23, 'status', 'clients.status', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(20, 23, 'delete', 'clients.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(21, 23, 'import', 'import.clients', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(22, 23, 'import-add', 'import.clients.create', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(23, 23, 'import-edit', 'import.clients.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(24, 23, 'import-delete', 'import.clients.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(25, 26, 'add', 'faq.category.create', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(26, 26, 'edit', 'faq.category.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(27, 26, 'status', 'faq.category.status', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(28, 26, 'delete', 'faq.category.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(29, 29, 'add', 'faq.create', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(30, 29, 'edit', 'faq.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(31, 29, 'status', 'faq.status', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(32, 29, 'delete', 'faq.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(33, 28, 'add', 'blog.category.create', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(34, 28, 'edit', 'blog.category.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(35, 28, 'status', 'blog.category.status', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(36, 28, 'delete', 'blog.category.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(37, 30, 'add', 'blog.post.create', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(38, 30, 'edit', 'blog.post.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(39, 30, 'featured', 'blog.post.featured', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(40, 30, 'status', 'blog.post.status', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(41, 30, 'delete', 'blog.post.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(42, 2, 'settings', 'users.settings', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(43, 22, 'edit', 'seo.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(44, 35, 'show', 'digitizing.show', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(45, 35, 'delete', 'digitizing.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(46, 35, 'edit', 'digitizing.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(47, 38, 'edit', 'vector.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(48, 38, 'delete', 'vector.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(49, 38, 'show', 'vector.show', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(50, 39, 'show', 'patches.show', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(51, 39, 'edit', 'patches.edit', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(52, 39, 'delete', 'patches.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(53, 41, 'delete', 'message.delete', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(54, 41, 'show', 'message.show', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(55, 42, 'show', 'vector.inbox.show', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(56, 42, 'delete', 'vector.inbox.delete', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(57, 43, 'show', 'patches.inbox.show', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(58, 43, 'delete', 'patches.inbox.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(59, 47, 'show', 'digitizing.quote.inbox.show', '2021-06-04 13:55:23', '2021-06-04 13:55:23'),
(60, 47, 'delete', 'digitizing.quote.destroy', '2021-06-04 13:55:23', '2021-06-04 13:55:23');

-- --------------------------------------------------------

--
-- Table structure for table `um_roles`
--

CREATE TABLE `um_roles` (
  `id` int(11) NOT NULL,
  `name` varchar(191) NOT NULL,
  `description` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `um_roles`
--

INSERT INTO `um_roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Designer', 'Designer', '2021-06-14 04:21:30', '2022-02-11 22:38:18'),
(2, 'Administration', 'administration', '2022-02-11 22:18:05', '2022-02-11 22:18:05');

-- --------------------------------------------------------

--
-- Table structure for table `um_role_menus`
--

CREATE TABLE `um_role_menus` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `um_role_menus`
--

INSERT INTO `um_role_menus` (`id`, `role_id`, `menu_id`, `created_at`, `updated_at`) VALUES
(96, 3, 40, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(97, 3, 41, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(98, 3, 42, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(99, 3, 43, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(100, 3, 46, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(101, 3, 47, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(156, 2, 13, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(157, 2, 1, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(158, 2, 2, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(159, 2, 3, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(160, 2, 31, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(161, 2, 40, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(162, 2, 41, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(163, 2, 42, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(164, 2, 43, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(165, 2, 36, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(166, 2, 35, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(167, 2, 38, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(168, 2, 39, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(169, 2, 46, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(170, 2, 47, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(171, 2, 44, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(172, 2, 45, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(173, 2, 48, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(174, 2, 49, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(175, 2, 25, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(176, 2, 37, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(177, 2, 34, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(178, 2, 33, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(179, 2, 14, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(180, 2, 15, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(181, 2, 9, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(182, 2, 10, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(198, 1, 40, '2024-10-31 03:12:08', '2024-10-31 03:12:08'),
(199, 1, 43, '2024-10-31 03:12:08', '2024-10-31 03:12:08');

-- --------------------------------------------------------

--
-- Table structure for table `um_role_permissions`
--

CREATE TABLE `um_role_permissions` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `um_role_permissions`
--

INSERT INTO `um_role_permissions` (`id`, `role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(50, 3, 53, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(51, 3, 54, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(52, 3, 55, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(53, 3, 56, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(54, 3, 57, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(55, 3, 58, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(56, 3, 59, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(57, 3, 60, '2022-02-11 21:53:27', '2022-02-11 21:53:27'),
(108, 2, 1, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(109, 2, 2, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(110, 2, 3, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(111, 2, 4, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(112, 2, 42, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(113, 2, 5, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(114, 2, 6, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(115, 2, 7, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(116, 2, 53, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(117, 2, 54, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(118, 2, 55, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(119, 2, 56, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(120, 2, 57, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(121, 2, 58, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(122, 2, 44, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(123, 2, 45, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(124, 2, 46, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(125, 2, 47, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(126, 2, 48, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(127, 2, 49, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(128, 2, 50, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(129, 2, 51, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(130, 2, 52, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(131, 2, 59, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(132, 2, 60, '2022-02-11 22:34:11', '2022-02-11 22:34:11'),
(154, 1, 57, '2024-10-31 03:12:08', '2024-10-31 03:12:08'),
(155, 1, 50, '2024-10-31 03:12:08', '2024-10-31 03:12:08');

-- --------------------------------------------------------

--
-- Table structure for table `um_users`
--

CREATE TABLE `um_users` (
  `id` int(11) NOT NULL,
  `name` varchar(191) NOT NULL,
  `user_type` int(11) NOT NULL DEFAULT 1 COMMENT '0 is for admin and 1 is for normal',
  `role_id` int(11) NOT NULL,
  `last_session_id` varchar(191) DEFAULT NULL,
  `last_session_data` text DEFAULT NULL,
  `avatar` varchar(191) DEFAULT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(191) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `um_users`
--

INSERT INTO `um_users` (`id`, `name`, `user_type`, `role_id`, `last_session_id`, `last_session_data`, `avatar`, `email`, `password`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 0, 1, NULL, NULL, NULL, 'admin@yourstitchart.com', '$2y$10$JvuBTzZwhwWoUh121/RqwOBkz76mAGPM3K8RQrzKhRMEKHmN79PIe', 1, '8ngov6GJDeazK9ZArjlXWXDHJoMIWEUHKqz6f1zDTcJye31Yczbs2bD0DSzj', NULL, '2025-01-17 20:56:43'),
(2, 'faizan', 1, 1, NULL, NULL, NULL, 'zubairmukhtar1992@gmail.com', '$2y$10$1jmMrpIybMWe6C9YTL.o6OEYLFZy8ynQQMS0BvRcrfp6df1zn5Z7e', 1, 'p5MDJExuhNiE5sNJ79YJugBoQVXEt7xteC4DAuaEsyKHA7u00up3N6p41DX8', '2021-11-26 17:34:25', '2022-02-11 22:39:27'),
(4, 'ahmed', 1, 1, NULL, NULL, NULL, 'ahmed@yourstitchart.com', '$2y$10$u9UGJ8.SNzqflMJ4C9lV6um1lukt8.HP3UXYf7yHfdQ22bqLOLoN2', 1, 'rV2668LmHyJFi1LAD07Ebt2NvSqpwxleRqGCcvdwWYKiqsxjAJLxSFgs6yHD', '2022-02-11 22:35:28', '2022-02-11 22:35:28'),
(5, 'amjad', 1, 1, NULL, NULL, NULL, 'amjad@yourstitchart.com', '$2y$10$O8YtJByjm6p0NqcAQH09b.yfvIw9QStVzx0RNBKbmtfiKxn/x2eUu', 1, NULL, '2022-02-11 22:36:24', '2022-02-11 22:36:24'),
(6, 'danish', 1, 1, NULL, NULL, NULL, 'danish@yourstitchart.com', '$2y$10$4pszekhKqtsxyvlzrpj1Jea146l2a5Dbvr2jPHneCDHCpCAjUQy2S', 1, NULL, '2022-02-11 22:37:09', '2022-02-11 22:37:09'),
(10, 'fyvod', 1, 2, NULL, NULL, NULL, 'pojyluz@mailinator.com', '$2y$10$vGGF5rHyNo865s6VJCx/k.Ly.gATatGKZDr0S.pCttzMyyvHzR1a.', 1, NULL, '2022-02-14 21:19:30', '2022-02-14 21:19:30'),
(11, 'lepymav', 1, 1, NULL, NULL, NULL, 'zubairmukhtar@gmail.com', '$2y$10$4ZUkTlT4db9PnYbiYRvXHuwjE6FYZRbM1mdFQ4mwTpySBnyZQs4cW', 1, NULL, '2022-02-14 23:07:31', '2022-02-14 23:07:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` int(11) NOT NULL DEFAULT 0 COMMENT '1=admin , 0 = normal',
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `type`, `email`, `email_verified_at`, `password`, `remember_token`, `status`, `created_at`, `updated_at`) VALUES
(1, 'yourstitchart', 1, 'zubairmukhtar92@gmail.com', '2021-05-11 02:39:02', '$2y$10$1XbouBAWVEvcdwJkwjnEXupQf152gnuJvBeIjr4w7RlcjqjvO5lAK', 'ElhPkPQMJqgHXF28ASRc4hOxrBDgoEBiQpc61oVatxhtn4Y7ffnE4lAZUUul', 1, '2021-05-11 02:39:02', '2021-05-11 02:39:02'),
(5, 'faizan', 0, 'faizan@gmail.com', NULL, '$2y$10$ZG6ORO116YrQMnE/v3Wsb.Pf1mqTC5EXhXAhsNCkTAoldybfS2dsW', NULL, 1, '2021-11-11 11:52:55', '2021-11-11 11:52:55');

-- --------------------------------------------------------

--
-- Table structure for table `users_login_history`
--

CREATE TABLE `users_login_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(191) NOT NULL,
  `type` varchar(191) NOT NULL,
  `datetime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users_login_history`
--

INSERT INTO `users_login_history` (`id`, `user_id`, `user_name`, `type`, `datetime`) VALUES
(1, 1, 'Zubair Mukhtar', 'Logout', '2022-01-04 06:22:11'),
(2, 1, 'Zubair Mukhtar', 'Login', '2022-01-04 18:03:55'),
(3, 1, 'Zubair Mukhtar', 'Login', '2022-01-05 05:28:22'),
(4, 1, 'Zubair Mukhtar', 'Login', '2022-01-05 23:30:21'),
(5, 1, 'Zubair Mukhtar', 'Login', '2022-01-06 00:24:40'),
(6, 1, 'Zubair Mukhtar', 'Logout', '2022-01-06 00:24:54'),
(7, 3, 'faizan', 'Login', '2022-01-06 00:36:02'),
(8, 1, 'Zubair Mukhtar', 'Login', '2022-01-06 05:20:47'),
(9, 1, 'Zubair Mukhtar', 'Login', '2022-01-06 17:27:04'),
(10, 1, 'Zubair Mukhtar', 'Login', '2022-01-07 02:09:52'),
(11, 1, 'Zubair Mukhtar', 'Login', '2022-01-07 17:40:02'),
(12, 1, 'Zubair Mukhtar', 'Login', '2022-01-07 23:14:01'),
(13, 1, 'Zubair Mukhtar', 'Logout', '2022-01-08 00:02:41'),
(14, 1, 'Zubair Mukhtar', 'Login', '2022-01-08 17:25:16'),
(15, 3, 'faizan', 'Login', '2022-01-08 18:48:54'),
(16, 1, 'Zubair Mukhtar', 'Login', '2022-01-08 23:47:54'),
(17, 1, 'Zubair Mukhtar', 'Login', '2022-01-09 03:21:08'),
(18, 3, 'faizan', 'Login', '2022-01-09 03:33:14'),
(19, 1, 'Zubair Mukhtar', 'Logout', '2022-01-09 04:02:21'),
(20, 3, 'faizan', 'Logout', '2022-01-09 04:02:40'),
(21, 1, 'Zubair Mukhtar', 'Login', '2022-01-09 21:33:58'),
(22, 1, 'Zubair Mukhtar', 'Login', '2022-01-10 04:30:40'),
(23, 1, 'Zubair Mukhtar', 'Logout', '2022-01-10 04:34:48'),
(24, 1, 'Zubair Mukhtar', 'Login', '2022-01-10 04:40:05'),
(25, 1, 'Zubair Mukhtar', 'Logout', '2022-01-10 04:40:16'),
(26, 1, 'Zubair Mukhtar', 'Login', '2022-01-25 22:44:04'),
(27, 1, 'Zubair Mukhtar', 'Logout', '2022-01-25 23:12:06'),
(28, 1, 'Zubair Mukhtar', 'Login', '2022-01-25 23:22:23'),
(29, 1, 'Zubair Mukhtar', 'Login', '2022-01-26 22:08:51'),
(30, 1, 'Zubair Mukhtar', 'Login', '2022-01-30 07:12:39'),
(31, 1, 'Zubair Mukhtar', 'Login', '2022-01-30 19:55:31'),
(32, 1, 'Zubair Mukhtar', 'Login', '2022-02-02 05:56:24'),
(33, 1, 'Zubair Mukhtar', 'Login', '2022-02-02 21:01:12'),
(34, 1, 'Zubair Mukhtar', 'Login', '2022-02-03 18:34:12'),
(35, 1, 'Zubair Mukhtar', 'Login', '2022-02-04 05:25:00'),
(36, 1, 'Zubair Mukhtar', 'Login', '2022-02-05 16:40:13'),
(37, 1, 'Zubair Mukhtar', 'Login', '2022-02-05 23:04:32'),
(38, 1, 'Zubair Mukhtar', 'Login', '2022-02-07 21:57:41'),
(39, 1, 'Zubair Mukhtar', 'Login', '2022-02-08 21:12:26'),
(40, 1, 'Zubair Mukhtar', 'Login', '2022-02-09 03:18:17'),
(41, 3, 'faizan', 'Login', '2022-02-09 03:30:24'),
(42, 1, 'Zubair Mukhtar', 'Login', '2022-02-09 20:40:19'),
(43, 3, 'faizan', 'Login', '2022-02-09 22:05:44'),
(44, 1, 'Zubair Mukhtar', 'Login', '2022-02-10 03:53:19'),
(45, 1, 'Zubair Mukhtar', 'Login', '2022-02-10 06:53:26'),
(46, 1, 'Zubair Mukhtar', 'Login', '2022-02-10 20:20:01'),
(47, 3, 'faizan', 'Login', '2022-02-10 21:53:18'),
(48, 1, 'Zubair Mukhtar', 'Login', '2022-02-11 21:09:32'),
(49, 3, 'faizan', 'Login', '2022-02-11 21:18:04'),
(50, 1, 'Zubair Mukhtar', 'Logout', '2022-02-11 22:00:01'),
(51, 1, 'Zubair Mukhtar', 'Login', '2022-02-11 22:00:25'),
(52, 1, 'Zubair Mukhtar', 'Logout', '2022-02-11 22:31:06'),
(53, 3, 'admin', 'Logout', '2022-02-11 22:31:20'),
(54, 1, 'Zubair Mukhtar', 'Login', '2022-02-11 22:32:15'),
(55, 2, 'faizan', 'Login', '2022-02-11 22:32:49'),
(56, 2, 'faizan', 'Login', '2022-02-11 22:39:20'),
(57, 2, 'faizan', 'Login', '2022-02-11 22:47:53'),
(58, 1, 'Zubair Mukhtar', 'Login', '2022-02-12 02:11:12'),
(59, 1, 'Admin', 'Login', '2022-02-12 05:38:35'),
(60, 1, 'Admin', 'Login', '2022-02-12 18:45:40'),
(61, 2, 'faizan', 'Login', '2022-02-12 20:53:38'),
(62, 1, 'Admin', 'Login', '2022-02-13 04:44:38'),
(63, 1, 'Admin', 'Login', '2022-02-13 19:34:12'),
(64, 1, 'Admin', 'Logout', '2022-02-13 19:35:23'),
(65, 1, 'Admin', 'Login', '2022-02-13 19:48:15'),
(66, 1, 'Admin', 'Login', '2022-02-14 00:24:48'),
(67, 1, 'Admin', 'Login', '2022-02-14 04:42:21'),
(68, 1, 'Admin', 'Login', '2022-02-14 09:21:07'),
(69, 1, 'Admin', 'Login', '2022-02-14 19:25:57'),
(70, 1, 'Admin', 'Login', '2022-02-14 20:24:52'),
(71, 1, 'Admin', 'Login', '2022-02-15 01:26:05'),
(72, 1, 'Admin', 'Logout', '2022-02-15 01:30:45'),
(73, 1, 'Admin', 'Login', '2022-02-19 04:18:55'),
(74, 1, 'Admin', 'Login', '2022-02-20 20:34:49'),
(75, 1, 'Admin', 'Login', '2022-02-21 04:22:44'),
(76, 1, 'Admin', 'Login', '2022-02-24 10:22:49'),
(77, 1, 'Admin', 'Login', '2022-03-08 03:02:06'),
(78, 1, 'Admin', 'Login', '2022-03-18 01:47:58'),
(79, 1, 'Admin', 'Login', '2022-04-19 18:21:04'),
(80, 1, 'Admin', 'Logout', '2022-04-19 18:33:34'),
(81, 1, 'Admin', 'Login', '2022-05-15 03:37:24'),
(82, 1, 'Admin', 'Login', '2022-05-27 15:35:00'),
(83, 1, 'Admin', 'Logout', '2022-05-27 15:35:18'),
(84, 1, 'Admin', 'Login', '2022-05-30 17:01:06'),
(85, 1, 'Admin', 'Logout', '2022-05-30 17:06:51'),
(86, 1, 'Admin', 'Login', '2022-10-03 13:44:42'),
(87, 1, 'Admin', 'Login', '2022-11-30 22:46:16'),
(88, 1, 'Admin', 'Login', '2023-01-18 02:18:24'),
(89, 1, 'Admin', 'Login', '2023-01-30 21:09:21'),
(90, 1, 'Admin', 'Login', '2023-02-06 21:16:44'),
(91, 1, 'Admin', 'Logout', '2023-02-06 21:17:20'),
(92, 1, 'Admin', 'Login', '2023-02-07 01:12:00'),
(93, 1, 'Admin', 'Login', '2023-04-17 00:20:06'),
(94, 1, 'Admin', 'Login', '2023-08-25 19:50:02'),
(95, 1, 'Admin', 'Logout', '2023-08-25 19:51:39'),
(96, 1, 'Admin', 'Login', '2023-09-27 18:09:33'),
(97, 1, 'Admin', 'Login', '2023-10-03 16:40:36'),
(98, 1, 'Admin', 'Logout', '2023-10-03 16:40:51'),
(99, 1, 'Admin', 'Login', '2023-10-03 16:41:21'),
(100, 1, 'Admin', 'Login', '2023-12-13 23:50:08'),
(101, 1, 'Admin', 'Login', '2023-12-18 20:35:01'),
(102, 1, 'Admin', 'Logout', '2023-12-18 20:36:43'),
(103, 1, 'Admin', 'Login', '2024-02-16 21:54:31'),
(104, 1, 'Admin', 'Login', '2024-09-27 02:22:26'),
(105, 1, 'Admin', 'Login', '2024-10-22 01:17:47'),
(106, 1, 'Admin', 'Login', '2024-10-23 21:47:01'),
(107, 1, 'Admin', 'Logout', '2024-10-23 22:00:48'),
(108, 1, 'Admin', 'Login', '2024-10-23 22:01:33'),
(109, 1, 'Admin', 'Login', '2024-10-25 02:10:33'),
(110, 1, 'Admin', 'Login', '2024-10-25 03:42:17'),
(111, 1, 'Admin', 'Login', '2024-10-26 21:47:38'),
(112, 1, 'Admin', 'Login', '2024-10-30 05:20:49'),
(113, 1, 'Admin', 'Login', '2024-10-31 02:58:11'),
(114, 2, 'faizan', 'Login', '2024-10-31 03:04:00'),
(115, 1, 'Admin', 'Logout', '2024-10-31 06:25:37'),
(116, 1, 'Admin', 'Login', '2024-11-03 19:15:20'),
(117, 1, 'Admin', 'Login', '2024-11-06 07:17:45'),
(118, 1, 'Admin', 'Login', '2024-11-17 11:09:28'),
(119, 1, 'Admin', 'Login', '2024-11-18 00:18:45'),
(120, 1, 'Admin', 'Login', '2024-11-18 02:48:57'),
(121, 2, 'faizan', 'Login', '2024-11-18 05:10:57'),
(122, 1, 'Admin', 'Login', '2024-11-24 21:30:04'),
(123, 1, 'Admin', 'Login', '2024-11-27 06:54:47'),
(124, 1, 'Admin', 'Login', '2024-11-28 05:33:23'),
(125, 4, 'ahmed', 'Login', '2024-11-29 04:08:14'),
(126, 4, 'ahmed', 'Logout', '2024-11-29 04:08:33'),
(127, 1, 'Admin', 'Login', '2024-11-29 04:09:21'),
(128, 1, 'Admin', 'Login', '2024-12-01 02:59:14'),
(129, 1, 'Admin', 'Login', '2024-12-01 20:18:13'),
(130, 1, 'Admin', 'Login', '2024-12-07 19:10:53'),
(131, 1, 'Admin', 'Login', '2024-12-07 19:59:54'),
(132, 1, 'Admin', 'Login', '2024-12-08 03:59:35'),
(133, 1, 'Admin', 'Login', '2024-12-09 05:13:04'),
(134, 1, 'Admin', 'Login', '2024-12-15 19:18:19'),
(135, 1, 'Admin', 'Login', '2024-12-21 23:18:52'),
(136, 1, 'Admin', 'Login', '2024-12-25 19:02:21'),
(137, 1, 'Admin', 'Login', '2024-12-26 03:25:20'),
(138, 1, 'Admin', 'Login', '2024-12-28 23:11:25'),
(139, 1, 'Admin', 'Login', '2024-12-29 21:06:34'),
(140, 1, 'Admin', 'Login', '2024-12-31 04:59:33'),
(141, 1, 'Admin', 'Login', '2025-01-02 04:22:17'),
(142, 1, 'Admin', 'Login', '2025-01-06 23:26:44'),
(143, 1, 'Admin', 'Login', '2025-01-07 04:05:28'),
(144, 1, 'Admin', 'Login', '2025-01-08 20:19:36'),
(145, 1, 'Admin', 'Login', '2025-01-09 22:51:47'),
(146, 1, 'Admin', 'Login', '2025-01-17 05:24:51'),
(147, 1, 'Admin', 'Login', '2025-01-17 19:21:21'),
(148, 1, 'Admin', 'Logout', '2025-01-17 20:56:43'),
(149, 1, 'Admin', 'Login', '2025-01-17 20:57:03'),
(150, 1, 'Admin', 'Login', '2025-01-18 23:03:19'),
(151, 1, 'Admin', 'Login', '2025-01-19 20:24:36'),
(152, 1, 'Admin', 'Login', '2025-01-21 21:53:57'),
(153, 1, 'Admin', 'Login', '2026-01-29 18:24:15'),
(154, 1, 'Admin', 'Logout', '2026-01-29 18:45:23');

-- --------------------------------------------------------

--
-- Table structure for table `vector_inbox`
--

CREATE TABLE `vector_inbox` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vector_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `width` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `height` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_fabric` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instruction` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` int(11) NOT NULL DEFAULT 1,
  `to_user` int(11) NOT NULL,
  `from_user` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `vector_inbox`
--

INSERT INTO `vector_inbox` (`id`, `order_id`, `file`, `vector_name`, `width`, `height`, `color_type`, `order_type`, `order_fabric`, `instruction`, `type`, `to_user`, `from_user`, `status`, `created_at`, `updated_at`) VALUES
(7, 19, NULL, 'vector logo', '22 inches', '23 inches', 'Three Color Process', 'Screen Printing', 'Coral Draw (CDR)', 'sdfds dsfds sdfds', 1, 2, 1, 1, '2022-02-11 23:15:31', '2022-02-11 23:15:31'),
(8, 19, NULL, 'vector logo', '22 inches', '23 inches', 'Three Color Process', 'Screen Printing', 'Coral Draw (CDR)', 'sdfds dsfds sdfds', 1, 1, 2, 2, '2022-02-11 23:18:27', '2022-02-11 23:18:27'),
(9, 19, NULL, 'vector logo', '22 inches', '23 inches', 'Three Color Process', 'Screen Printing', 'Coral Draw (CDR)', 'sdfds dsfds sdfds', 1, 1, 2, 2, '2022-02-12 00:32:01', '2022-02-12 00:32:01'),
(10, 20, NULL, '44', '44', '44', 'Pantone Matching System', 'DTG Printing', 'Coral Draw (CDR)', 'gfdgfd fdgfd', 1, 2, 1, 2, '2022-02-21 06:23:09', '2022-02-21 06:23:09'),
(11, 20, NULL, '44', '44', '44', 'Pantone Matching System', 'DTG Printing', 'Coral Draw (CDR)', 'gfdgfd fdgfd', 1, 2, 1, 2, '2022-03-08 03:36:57', '2022-03-08 03:36:57'),
(12, 20, NULL, '44', '44', '44', 'Pantone Matching System', 'DTG Printing', 'Coral Draw (CDR)', 'gfdgfd fdgfd', 1, 2, 1, 2, '2022-03-08 03:45:43', '2022-03-08 03:45:43');

-- --------------------------------------------------------

--
-- Table structure for table `vector_order_details`
--

CREATE TABLE `vector_order_details` (
  `id` int(11) NOT NULL,
  `vector_order_id` int(11) NOT NULL,
  `file` text NOT NULL,
  `compose_images` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `vector_order_details`
--

INSERT INTO `vector_order_details` (`id`, `vector_order_id`, `file`, `compose_images`, `created_at`, `updated_at`) VALUES
(1, 3, 'vtrMAglsHdFz4zNI3pmVD3pxSOKxW6PllVQNSV6Z.png', 1, '2022-02-09 05:33:40', '2022-02-09 05:33:40'),
(2, 3, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-02-09 05:33:40', '2022-02-09 05:33:40'),
(3, 4, 'vtrMAglsHdFz4zNI3pmVD3pxSOKxW6PllVQNSV6Z.png', 0, '2022-02-09 05:43:30', '2022-02-09 05:43:30'),
(4, 4, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 0, '2022-02-09 05:43:30', '2022-02-09 05:43:30'),
(5, 5, 'vtrMAglsHdFz4zNI3pmVD3pxSOKxW6PllVQNSV6Z.png', 1, '2022-02-09 05:46:28', '2022-02-09 05:46:28'),
(6, 5, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 1, '2022-02-09 05:46:28', '2022-02-09 05:46:28'),
(7, 6, 'vtrMAglsHdFz4zNI3pmVD3pxSOKxW6PllVQNSV6Z.png', 0, '2022-02-09 05:47:09', '2022-02-09 05:47:09'),
(8, 6, 'gTp8801dOmFfoC8tIxVwmgYJwWcdEk4rj0Fjqrlk.png', 0, '2022-02-09 05:47:09', '2022-02-09 05:47:09'),
(9, 7, 'QJcuCz2v8EskNLnrI1bvMuxzZSe5JB7mWLpGqvfQ.png', 1, '2022-02-11 23:15:31', '2022-02-11 23:15:31'),
(10, 7, '6ue4h6VL6h2T22bpRfXFVtfiuhi09TTqD3NbpP92.png', 1, '2022-02-11 23:15:31', '2022-02-11 23:15:31'),
(11, 7, 'Gc2SFOHxIlX5wFYlLzTJ8qDEAhSedDGcgYkfanBU.png', 1, '2022-02-11 23:15:31', '2022-02-11 23:15:31'),
(12, 8, 'QJcuCz2v8EskNLnrI1bvMuxzZSe5JB7mWLpGqvfQ.png', 0, '2022-02-11 23:18:27', '2022-02-11 23:18:27'),
(13, 8, '6ue4h6VL6h2T22bpRfXFVtfiuhi09TTqD3NbpP92.png', 0, '2022-02-11 23:18:27', '2022-02-11 23:18:27'),
(14, 8, 'Gc2SFOHxIlX5wFYlLzTJ8qDEAhSedDGcgYkfanBU.png', 0, '2022-02-11 23:18:27', '2022-02-11 23:18:27'),
(15, 8, 'DcHULh3O4MErVrQaVZ7uA1AnH52tmAWoFIoKJlYH.png', 0, '2022-02-11 23:18:27', '2022-02-11 23:18:27'),
(16, 9, 'QJcuCz2v8EskNLnrI1bvMuxzZSe5JB7mWLpGqvfQ.png', 0, '2022-02-12 00:32:01', '2022-02-12 00:32:01'),
(17, 9, '6ue4h6VL6h2T22bpRfXFVtfiuhi09TTqD3NbpP92.png', 0, '2022-02-12 00:32:01', '2022-02-12 00:32:01'),
(18, 9, 'Gc2SFOHxIlX5wFYlLzTJ8qDEAhSedDGcgYkfanBU.png', 0, '2022-02-12 00:32:01', '2022-02-12 00:32:01'),
(19, 10, '4QmsX7kSBTuruVmK4AWUkZlDM3GMus0aZid5j28H.png', 1, '2022-02-21 06:23:09', '2022-02-21 06:23:09'),
(20, 11, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-03-08 03:36:57', '2022-03-08 03:36:57'),
(21, 12, 'DSxwdp4S3sUoMJMaL2Aq3NZfJqSiulC9jmz1WWim.png', 1, '2022-03-08 03:45:43', '2022-03-08 03:45:43');

-- --------------------------------------------------------

--
-- Table structure for table `vector_quotes`
--

CREATE TABLE `vector_quotes` (
  `id` int(11) NOT NULL,
  `quote_name` varchar(191) NOT NULL,
  `instruction` text NOT NULL,
  `received_date` int(11) NOT NULL,
  `image` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ven_configurations`
--

CREATE TABLE `ven_configurations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(191) NOT NULL,
  `value` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ven_configurations`
--

INSERT INTO `ven_configurations` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'two_factor_authentication', '0', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(3, 'site_logo_desktop', 'YihOaCUsNWJj248XmkfH.png', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(6, 'site_name', 'CMS', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(7, 'mail_host', 'smtp.gmail.com', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(8, 'mail_port', '587', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(9, 'mail_username', 'zubairmukhtar92@gmail.com', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(10, 'mail_password', 'jqcxuvjfgvxjqida', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(11, 'from_address', 'zubairmukhtar92@gmail.com', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(12, 'from_name', 'CMS', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(13, 'mail_encryption', 'tls', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(14, 'mail_driver', 'smtp', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(15, 'single_user_session', '0', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(16, 'site_logo_smartphone', 'nwDkGsPSwwRzqUJ6zo4jeh9VInvcAmDgEdsmZped.png', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(17, 'text_graphic_logo', '1', '2021-06-04 09:55:23', '2021-06-04 09:55:23'),
(18, 'files_link', 'http://localhost/wap/WAP-v4-S/public/uploads/images/', '2021-06-04 09:55:23', '2021-06-04 09:55:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `action_history`
--
ALTER TABLE `action_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `digitizing_quotes_inbox`
--
ALTER TABLE `digitizing_quotes_inbox`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `digitizing_quote_inbox_details`
--
ALTER TABLE `digitizing_quote_inbox_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inboxes`
--
ALTER TABLE `inboxes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inbox_details`
--
ALTER TABLE `inbox_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_directory`
--
ALTER TABLE `media_directory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_gallery`
--
ALTER TABLE `media_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_logs`
--
ALTER TABLE `media_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patches_inbox`
--
ALTER TABLE `patches_inbox`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patches_inbox_details`
--
ALTER TABLE `patches_inbox_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `um_menus`
--
ALTER TABLE `um_menus`
  ADD PRIMARY KEY (`id`,`parent_id`,`icon`,`name`,`sort`,`route`,`status`,`created_at`,`updated_at`);

--
-- Indexes for table `um_permissions`
--
ALTER TABLE `um_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `um_roles`
--
ALTER TABLE `um_roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `um_role_menus`
--
ALTER TABLE `um_role_menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `um_role_permissions`
--
ALTER TABLE `um_role_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `um_users`
--
ALTER TABLE `um_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_login_history`
--
ALTER TABLE `users_login_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vector_inbox`
--
ALTER TABLE `vector_inbox`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vector_order_details`
--
ALTER TABLE `vector_order_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vector_quotes`
--
ALTER TABLE `vector_quotes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ven_configurations`
--
ALTER TABLE `ven_configurations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ven_configurations_key_index` (`key`),
  ADD KEY `ven_configurations_value_index` (`value`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `action_history`
--
ALTER TABLE `action_history`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `digitizing_quotes_inbox`
--
ALTER TABLE `digitizing_quotes_inbox`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `digitizing_quote_inbox_details`
--
ALTER TABLE `digitizing_quote_inbox_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `inboxes`
--
ALTER TABLE `inboxes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `inbox_details`
--
ALTER TABLE `inbox_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `media_directory`
--
ALTER TABLE `media_directory`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `media_gallery`
--
ALTER TABLE `media_gallery`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `media_logs`
--
ALTER TABLE `media_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `patches_inbox`
--
ALTER TABLE `patches_inbox`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `patches_inbox_details`
--
ALTER TABLE `patches_inbox_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `um_permissions`
--
ALTER TABLE `um_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `um_roles`
--
ALTER TABLE `um_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `um_role_menus`
--
ALTER TABLE `um_role_menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=200;

--
-- AUTO_INCREMENT for table `um_role_permissions`
--
ALTER TABLE `um_role_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=156;

--
-- AUTO_INCREMENT for table `um_users`
--
ALTER TABLE `um_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users_login_history`
--
ALTER TABLE `users_login_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `vector_inbox`
--
ALTER TABLE `vector_inbox`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `vector_order_details`
--
ALTER TABLE `vector_order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `vector_quotes`
--
ALTER TABLE `vector_quotes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ven_configurations`
--
ALTER TABLE `ven_configurations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
