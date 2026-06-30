-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 16, 2026 at 11:37 AM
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
-- Database: `arus_kas_fatimah`
--

-- --------------------------------------------------------

--
-- Table structure for table `cash_flow_transactions`
--

CREATE TABLE `cash_flow_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('income','expense') NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` varchar(255) NOT NULL,
  `transaction_date` date NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cash_flow_transactions`
--

INSERT INTO `cash_flow_transactions` (`id`, `type`, `amount`, `description`, `transaction_date`, `payment_method`, `reference_number`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'income', 1000000.00, 'Pembayaran Gamis', '2026-06-08', 'Tunai', 'INV-004', 'Order In', '2026-06-08 16:30:12', '2026-06-08 16:30:12'),
(2, 'income', 550000.00, 'Penjualan Produk Hijab Instan', '2026-01-12', 'Transfer Bank', 'INV-005', 'Lunas', '2026-01-12 03:00:00', '2026-01-12 03:00:00'),
(3, 'expense', 300000.00, 'Pembayaran Listrik & Internet', '2026-01-20', 'Transfer Bank', 'EXP-001', 'Bulan Januari', '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(4, 'income', 1250000.00, 'Pre-order Produk Gamis Syari', '2026-02-05', 'Transfer Bank', 'INV-006', 'DP 50%', '2026-02-05 06:20:00', '2026-02-05 06:20:00'),
(5, 'expense', 1500000.00, 'Belanja Kain Katun Roll', '2026-02-10', 'Tunai', 'EXP-002', 'Bahan Dasar Gamis', '2026-02-10 04:00:00', '2026-02-10 04:00:00'),
(6, 'income', 850000.00, 'Penjualan Produk Tunik', '2026-02-25', 'Qris', 'INV-007', 'Pembelian Offline', '2026-02-25 08:45:00', '2026-02-25 08:45:00'),
(8, 'income', 2100000.00, 'Penjualan Grosir Produk Hijab', '2026-03-10', 'Transfer Bank', 'INV-008', 'Toko Reseller', '2026-03-10 07:10:00', '2026-03-10 07:10:00'),
(9, 'income', 450000.00, 'Penjualan Produk Pashmina Ceruty', '2026-03-18', 'Tunai', 'INV-009', 'Toko Offline', '2026-03-18 03:05:00', '2026-03-18 03:05:00'),
(10, 'expense', 500000.00, 'Gaji Karyawan Part-time', '2026-03-25', 'Transfer Bank', 'EXP-004', 'Bulan Maret', '2026-03-25 09:00:00', '2026-03-25 09:00:00'),
(11, 'income', 3200000.00, 'Pelunasan Pre-order Gamis', '2026-04-05', 'Transfer Bank', 'INV-010', 'Lunas', '2026-04-05 02:20:00', '2026-04-05 02:20:00'),
(12, 'expense', 400000.00, 'Packaging & Plastik Sablon', '2026-04-12', 'Tunai', 'EXP-005', 'Restock Packaging', '2026-04-12 04:30:00', '2026-04-12 04:30:00'),
(13, 'income', 950000.00, 'Penjualan Produk Mukena', '2026-04-20', 'Qris', 'INV-011', 'Promo Spesial', '2026-04-20 06:50:00', '2026-04-20 06:50:00'),
(14, 'expense', 350000.00, 'Servis Mesin Jahit', '2026-04-28', 'Tunai', 'EXP-006', 'Maintenance', '2026-04-28 03:15:00', '2026-04-28 03:15:00'),
(15, 'income', 1800000.00, 'Penjualan Produk Setelan Celana', '2026-05-02', 'Transfer Bank', 'INV-012', 'Online Shop', '2026-05-02 08:00:00', '2026-05-02 08:00:00'),
(16, 'expense', 1200000.00, 'Belanja Bahan Renda & Kancing', '2026-05-08', 'Transfer Bank', 'EXP-007', 'Bahan Tambahan', '2026-05-08 02:45:00', '2026-05-08 02:45:00'),
(17, 'income', 750000.00, 'Penjualan Produk Tunik Katun', '2026-05-15', 'Qris', 'INV-013', 'Toko Offline', '2026-05-15 07:20:00', '2026-05-15 07:20:00'),
(18, 'expense', 250000.00, 'Listrik & Air', '2026-05-20', 'Transfer Bank', 'EXP-008', 'Bulan Mei', '2026-05-20 01:10:00', '2026-05-20 01:10:00'),
(19, 'income', 1450000.00, 'Penjualan Produk Mukena Premium', '2026-05-28', 'Transfer Bank', 'INV-014', 'Pesanan Khusus', '2026-05-28 09:30:00', '2026-05-28 09:30:00'),
(20, 'expense', 800000.00, 'Sewa Stand Bazar', '2026-06-02', 'Transfer Bank', 'EXP-009', 'Event Bazar Juni', '2026-06-02 03:00:00', '2026-06-02 03:00:00'),
(21, 'income', 2500000.00, 'Penjualan Tunai Bazar', '2026-06-05', 'Tunai', 'INV-015', 'Hasil Bazar Day 1', '2026-06-05 11:00:00', '2026-06-05 11:00:00'),
(22, 'income', 16500000.00, 'Modal Usaha', '2019-02-21', 'Kartu Kredit', 'INV-034', 'Pembelian Bahan dan konveksi', '2026-06-09 15:40:20', '2026-06-09 15:43:23'),
(23, 'income', 5000000.00, 'Penjualan Borongan Produk Hijab', '2021-11-15', 'Transfer Bank', 'INV-2021-01', 'Akhir Tahun', '2021-11-15 03:00:00', '2021-11-15 03:00:00'),
(24, 'expense', 2700000.00, 'Pembelian Mesin Jahit', '2022-07-10', 'Tunai', 'EXP-2022-34', 'Aset Bank', '2022-07-20 02:15:00', '2026-06-09 15:56:37'),
(25, 'income', 7500000.00, 'Penjualan Grosir Produk Gamis', '2023-04-10', 'Transfer Bank', 'INV-2023-01', 'Persiapan Lebaran', '2023-04-10 06:20:00', '2023-04-10 06:20:00'),
(26, 'expense', 3000000.00, 'Renovasi Booth Semi-Permanent', '2024-09-05', 'Tunai', 'EXP-2024-01', 'Perbaikan Fisik', '2024-09-05 04:00:00', '2024-09-05 04:00:00'),
(27, 'income', 8200000.00, 'Bazar Tahunan Produk Fashion', '2025-12-01', 'Qris', 'INV-2025-01', 'Event Akhir Tahun', '2025-12-01 08:45:00', '2025-12-01 08:45:00');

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
(1, '2026_06_08_000001_create_cash_flow_tables', 1),
(2, '0001_01_01_000000_create_users_table', 2),
(3, '2026_06_09_000001_remove_categories', 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@example.com', NULL, '$2y$12$ACx4eYGRnL.T7nrpImou2uTU.d4qt5xV.uS8glmN5zJaDWal8BWvW', NULL, '2026-06-08 15:40:30', '2026-06-08 15:51:59'),
(2, 'Ananda Alfian', 'ananda123@gmai.com', NULL, '$2y$12$pQpaac766H5s9tCkr0K.N.15gdA09CWIQ.Et0pPstYBo41kKlQj.K', NULL, '2026-06-08 16:13:05', '2026-06-08 16:13:05'),
(3, 'Alfian', 'Alfian123@gmail.com', NULL, '$2y$12$CentJSwD/JdtLxwwoUz0w.4.q57rf4MWiMcXvkCvlTmNrGCKzRMxe', NULL, '2026-06-09 15:25:44', '2026-06-09 15:25:44'),
(4, 'Adnan', 'andalfi123@gmail.com', NULL, '$2y$12$xaDo6uOyWhL/cUedeVaz0uvH1eQWkLPucuoRcGedzVhBp/lPWGCFq', NULL, '2026-06-09 15:51:02', '2026-06-09 15:51:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cash_flow_transactions`
--
ALTER TABLE `cash_flow_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cash_flow_transactions`
--
ALTER TABLE `cash_flow_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
