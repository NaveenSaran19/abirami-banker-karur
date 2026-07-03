-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 03, 2026 at 10:57 AM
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
-- Database: `abi`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `kyc_type` varchar(255) DEFAULT NULL,
  `kyc_no` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `phone`, `kyc_type`, `kyc_no`, `email`, `address`, `created_at`, `updated_at`) VALUES
(1, 'VAIRAKANNAN', '9843749287', 'Aadhar', NULL, NULL, 'VELLIYANAI VADAKUTHERU KARUR', '2026-05-23 00:42:22', '2026-05-23 00:42:22'),
(2, 'சுரேஷ்', '9943774587', 'Aadhar', NULL, NULL, 'தாளியபட்டி,வெள்ளியணை,கரூர்', '2026-06-10 00:26:13', '2026-06-10 00:26:13'),
(3, 'அரவிந்த்', '7904932985', 'Aadhar', NULL, NULL, 'சுரபி காலேஜ் கரூர்', '2026-06-10 00:38:25', '2026-06-10 00:38:25'),
(4, 'சிலம்புலிசெல்வன்', '7904937117', 'Aadhar', NULL, NULL, 'கத்தாளபட்டி,மணவாடி,கரூர்', '2026-06-10 00:48:51', '2026-06-10 00:48:51'),
(5, 'லதா', '7639596441', 'Aadhar', NULL, NULL, '123/81 இந்திராநகர்,பச்சப்பட்டிவெள்ளியணைகரூர்', '2026-06-10 00:57:20', '2026-06-10 00:57:20'),
(6, 'கார்த்தி', '8270460205', 'Aadhar', NULL, NULL, 'மருதம்பட்டி காலனி,கத்தாளபட்டி,மணவாடி,கரூர்', '2026-06-10 01:06:56', '2026-06-10 01:06:56'),
(7, 'பால்ராஜ்', '9360274431', 'Aadhar', NULL, NULL, 'மருதம்பட்டிகாலனி,மணவாடி,கரூர்', '2026-06-10 01:12:45', '2026-06-10 01:12:45'),
(8, 'காமராஜ்', '9865726535', 'Aadhar', NULL, NULL, 'பெருமாள்பட்டி காலனி ,கல்லுமடை ,கரூர்', '2026-06-10 01:19:07', '2026-06-10 01:19:07');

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
(4, '2026_05_06_101932_create_products_table', 1),
(5, '2026_05_06_102300_create_customers_table', 1),
(6, '2026_05_06_103517_create_sales_table', 1),
(7, '2026_05_06_103524_create_sale_items_table', 1),
(8, '2026_05_06_111502_add_kyc_to_customers_table', 1),
(9, '2026_05_06_114931_create_settings_table', 2),
(13, '2026_05_06_120646_create_pawns_table', 3),
(14, '2026_05_06_120648_create_pawn_items_table', 3),
(16, '2026_05_06_120649_create_pawn_payments_table', 4),
(18, '2026_05_07_121119_add_due_columns_to_sales_table', 5),
(19, '2026_05_08_051030_create_users_table', 6),
(21, '2026_05_08_123500_add_credit_days_to_sales_table', 7),
(23, '2026_05_09_090618_add_redeemed_at_to_pawns_table', 8),
(24, '2026_05_09_114229_add_total_interest_to_pawns_table', 9),
(25, '2026_05_18_081806_add_status_to_pawn_items_table', 10),
(26, '2026_05_18_153300_add_pawn_item_id_to_pawn_payments_table', 10),
(27, '2026_07_03_132000_add_password_changed_at_to_users_table', 11);

-- --------------------------------------------------------

--
-- Table structure for table `pawns`
--

CREATE TABLE `pawns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ticket_no` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `pawn_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_interest` decimal(15,2) NOT NULL DEFAULT 0.00,
  `interest_rate` decimal(5,2) NOT NULL DEFAULT 1.50,
  `tenure_months` int(11) NOT NULL DEFAULT 12,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `redeemed_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pawns`
--

INSERT INTO `pawns` (`id`, `ticket_no`, `customer_id`, `pawn_date`, `total_amount`, `total_interest`, `interest_rate`, `tenure_months`, `status`, `redeemed_at`, `notes`, `created_at`, `updated_at`) VALUES
(1, '1115', 1, '2025-04-10 18:30:00', 3000.00, 756.00, 2.10, 12, 'active', NULL, NULL, '2026-05-23 00:45:02', '2026-05-23 00:45:02'),
(2, '1156', 2, '2025-09-29 18:30:00', 5300.00, 1335.60, 2.10, 12, 'active', NULL, NULL, '2026-06-10 00:29:54', '2026-06-10 00:29:54'),
(3, '1158', 3, '2025-09-30 18:30:00', 2000.00, 504.00, 2.10, 12, 'active', NULL, NULL, '2026-06-10 00:42:08', '2026-06-10 00:42:08'),
(4, '1180', 4, '2025-10-09 18:30:00', 26600.00, 6703.20, 2.10, 12, 'active', NULL, NULL, '2026-06-10 00:51:19', '2026-06-10 00:51:19'),
(5, '1204', 5, '2025-10-18 18:30:00', 3000.00, 756.00, 2.10, 12, 'active', NULL, NULL, '2026-06-10 01:03:11', '2026-06-10 01:03:11'),
(6, '1222', 6, '2025-10-29 18:30:00', 4000.00, 1008.00, 2.10, 12, 'active', NULL, NULL, '2026-06-10 01:09:40', '2026-06-10 01:09:40'),
(7, '1241', 7, '2025-11-08 18:30:00', 1400.00, 352.80, 2.10, 12, 'active', NULL, NULL, '2026-06-10 01:14:55', '2026-06-10 01:14:55'),
(8, '1248', 8, '2025-11-10 18:30:00', 1000.00, 252.00, 2.10, 12, 'active', NULL, NULL, '2026-06-10 01:21:10', '2026-06-10 01:21:10'),
(9, '1254', 2, '2025-11-12 18:30:00', 10600.00, 2671.20, 2.10, 12, 'active', NULL, NULL, '2026-06-10 01:29:53', '2026-06-10 01:29:53');

-- --------------------------------------------------------

--
-- Table structure for table `pawn_items`
--

CREATE TABLE `pawn_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pawn_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `weight` decimal(10,3) NOT NULL DEFAULT 0.000,
  `rate` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `redeemed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pawn_items`
--

INSERT INTO `pawn_items` (`id`, `pawn_id`, `product_name`, `quantity`, `weight`, `rate`, `total`, `status`, `redeemed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'ALLAKATHU', 2, 0.600, 3000.00, 3000.00, 'active', NULL, '2026-05-23 00:45:02', '2026-05-23 00:45:02'),
(2, 2, 'தாலிகுண்டு', 2, 1.000, 5300.00, 5300.00, 'active', NULL, '2026-06-10 00:29:55', '2026-06-10 00:29:55'),
(3, 3, 'வெள்ளி கொலுசு', 1, 34.000, 2000.00, 2000.00, 'active', NULL, '2026-06-10 00:42:09', '2026-06-10 00:42:09'),
(4, 4, 'மோதிரம்', 1, 3.000, 26600.00, 26600.00, 'active', NULL, '2026-06-10 00:51:19', '2026-06-10 00:51:19'),
(5, 5, 'தோடு', 1, 0.470, 3000.00, 3000.00, 'active', NULL, '2026-06-10 01:03:11', '2026-06-10 01:03:11'),
(6, 5, 'வெள்ளிஅரணா', 1, 31.000, 0.00, 0.00, 'active', NULL, '2026-06-10 01:03:11', '2026-06-10 01:03:11'),
(7, 6, 'வெள்ளி கொலுசு', 2, 56.000, 4000.00, 4000.00, 'active', NULL, '2026-06-10 01:09:40', '2026-06-10 01:09:40'),
(8, 7, 'வெள்ளி  காப்பு', 1, 25.000, 1400.00, 1400.00, 'active', NULL, '2026-06-10 01:14:55', '2026-06-10 01:14:55'),
(9, 8, 'வெள்ளி கை செயின்', 1, 22.000, 1000.00, 1000.00, 'active', NULL, '2026-06-10 01:21:10', '2026-06-10 01:21:10'),
(10, 9, 'மோதிரம்', 1, 2.000, 10600.00, 10600.00, 'active', NULL, '2026-06-10 01:29:54', '2026-06-10 01:29:54');

-- --------------------------------------------------------

--
-- Table structure for table `pawn_payments`
--

CREATE TABLE `pawn_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pawn_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_date` date NOT NULL,
  `month_number` int(11) DEFAULT NULL,
  `payment_type` varchar(255) NOT NULL DEFAULT 'interest',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pawn_item_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `weight` decimal(8,3) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `net_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `due_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `credit_days` int(11) NOT NULL DEFAULT 30,
  `payment_status` varchar(255) NOT NULL DEFAULT 'paid',
  `sale_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` decimal(15,3) NOT NULL,
  `rate` decimal(15,2) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'business_name', 'SRI ABIRAMI BANKERS', '2026-05-12 06:19:57', '2026-05-12 06:20:13'),
(2, 'business_mobile', '9486304144', '2026-05-12 06:19:58', '2026-05-12 06:19:58'),
(3, 'gst_number', NULL, '2026-05-12 06:19:58', '2026-05-12 06:19:58'),
(4, 'business_address', '16/138 ,DINDUKKAL MAIN ROAD ,VELLIYANAI', '2026-05-12 06:19:58', '2026-05-12 06:19:58'),
(5, 'auto_backup_enabled', '1', '2026-07-03 02:30:27', '2026-07-03 02:30:27'),
(6, 'auto_backup_time', '00:00', '2026-07-03 02:30:27', '2026-07-03 02:30:27'),
(7, 'auto_backup_frequency', 'every_2_hours_8_to_20', '2026-07-03 02:41:04', '2026-07-03 02:41:04');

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
  `password_changed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `password_changed_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Abirami Admin', 'abiramibank@gmail.com', NULL, '$2y$12$FhQqcIfJBb8jyS51ddCjw.DzsQoHiR8mNMTAENYKzdcs.LsyxbhiO', '2026-07-03 02:24:05', 'WqJ1ZwkmFQKmHmNOyyflz3IWitK19vu9GEJH3hN8ZbGKQrp9SZgcWkEoBWMn', '2026-05-22 03:01:40', '2026-07-03 02:24:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_kyc_no_unique` (`kyc_no`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pawns`
--
ALTER TABLE `pawns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pawns_ticket_no_unique` (`ticket_no`),
  ADD KEY `pawns_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `pawn_items`
--
ALTER TABLE `pawn_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pawn_items_pawn_id_foreign` (`pawn_id`);

--
-- Indexes for table `pawn_payments`
--
ALTER TABLE `pawn_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pawn_payments_pawn_id_foreign` (`pawn_id`),
  ADD KEY `pawn_payments_pawn_item_id_foreign` (`pawn_item_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_items_sale_id_foreign` (`sale_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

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
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `pawns`
--
ALTER TABLE `pawns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pawn_items`
--
ALTER TABLE `pawn_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pawn_payments`
--
ALTER TABLE `pawn_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pawns`
--
ALTER TABLE `pawns`
  ADD CONSTRAINT `pawns_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pawn_items`
--
ALTER TABLE `pawn_items`
  ADD CONSTRAINT `pawn_items_pawn_id_foreign` FOREIGN KEY (`pawn_id`) REFERENCES `pawns` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pawn_payments`
--
ALTER TABLE `pawn_payments`
  ADD CONSTRAINT `pawn_payments_pawn_id_foreign` FOREIGN KEY (`pawn_id`) REFERENCES `pawns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pawn_payments_pawn_item_id_foreign` FOREIGN KEY (`pawn_item_id`) REFERENCES `pawn_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
