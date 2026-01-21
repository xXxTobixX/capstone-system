-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 20, 2026 at 03:18 AM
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
-- Database: `capstone_system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `otp_attempts` int(11) DEFAULT 0,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `first_name`, `last_name`, `email`, `password`, `otp_code`, `otp_expires_at`, `otp_attempts`, `reset_token`, `reset_token_expires_at`, `created_at`, `updated_at`) VALUES
(1, 'Ronil John', 'Gadot', 'roniljohngadot0@gmail.com', '$2y$10$8n8mDj3jkT2T2w0FHdRojevoHp1OAZrvwQ9VznoT8.BWdr5oqRAMq', NULL, NULL, 0, NULL, NULL, '2026-01-06 20:53:28', '2026-01-20 01:17:13');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `icon`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Food & Beverages', 'Delicious food items and refreshing beverages for every taste', 'fa-utensils', 'active', '2026-01-14 19:12:15', '2026-01-14 19:12:15'),
(2, 'Electronics', 'Latest gadgets, devices, and electronic accessories', 'fa-laptop', 'active', '2026-01-14 19:12:15', '2026-01-14 19:12:15'),
(3, 'Clothing & Accessories', 'Fashionable clothing and stylish accessories for all', 'fa-tshirt', 'active', '2026-01-14 19:12:15', '2026-01-14 19:12:15'),
(4, 'Home & Living', 'Everything you need to make your house a home', 'fa-home', 'active', '2026-01-14 19:12:15', '2026-01-14 19:12:15'),
(5, 'Health & Beauty', 'Healthcare products and beauty essentials', 'fa-heartbeat', 'active', '2026-01-14 19:12:15', '2026-01-14 19:12:15'),
(6, 'Sports & Outdoors', 'Sports equipment and outdoor adventure gear', 'fa-running', 'active', '2026-01-14 19:12:15', '2026-01-14 19:12:15'),
(7, 'Toys & Games', 'Fun toys and entertaining games for all ages', 'fa-gamepad', 'active', '2026-01-14 19:12:15', '2026-01-14 19:12:15'),
(8, 'Books & Stationery', 'Educational books and quality stationery supplies', 'fa-book', 'active', '2026-01-14 19:12:15', '2026-01-14 19:12:15'),
(9, 'Automotive', 'Car parts, accessories, and automotive supplies', 'fa-car', 'active', '2026-01-14 19:12:15', '2026-01-14 19:12:15');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `order_type` enum('local','export') DEFAULT 'local',
  `destination` varchar(255) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','in_transit','delivered','cancelled','pending_compliance') DEFAULT 'pending',
  `estimated_delivery_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `video_path` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `sku` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `vendor_id`, `name`, `description`, `category`, `video_path`, `status`, `created_at`, `updated_at`, `sku`) VALUES
(1, 1, 'CROCHET BOUQUET KEYCHAIN', 'asdasdsad', 'Other', NULL, 'active', '2026-01-11 11:34:43', '2026-01-12 17:29:04', 'CRO-260113-Q3N3-XXX');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `is_primary`, `sort_order`, `created_at`) VALUES
(1, 1, '../uploads/products/images/1768131283_69638ad3215c2_0.png', 0, 0, '2026-01-11 11:34:43');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `variant_name` varchar(255) DEFAULT NULL,
  `image_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `price`, `stock_quantity`, `variant_name`, `image_id`, `created_at`, `updated_at`) VALUES
(2, 1, 13112.00, 101, NULL, NULL, '2026-01-12 17:29:04', '2026-01-12 17:29:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role` enum('customer','vendor','admin') NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expires_at` timestamp NULL DEFAULT NULL,
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `otp_attempts` int(11) DEFAULT 0,
  `profile_image` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `first_name`, `last_name`, `email`, `password`, `created_at`, `updated_at`, `reset_token`, `reset_token_expires_at`, `otp_code`, `otp_expires_at`, `otp_attempts`, `profile_image`) VALUES
(1, 'vendor', 'John', 'John', 'sken2762@gmail.com', '$2y$10$8iQ0T/opWZV/OYPa/E1coeCx3D45oX5v3wWErR6zsX4Je1L3SBXUu', '2026-01-08 14:24:40', '2026-01-17 14:28:27', NULL, NULL, NULL, NULL, 0, NULL),
(2, 'customer', 'Lovely', 'Faye', 'salvatierra.lovely16@gmail.com', '$2y$10$AdRS1GP/WQkNu8Pe95CDWuRkD5EVXggFDR5HCAaFslsDgArt8oc4m', '2026-01-11 03:46:21', '2026-01-19 01:15:41', NULL, NULL, NULL, NULL, 0, NULL),
(3, 'vendor', 'John', 'Doe', 'tenshin564@gmail.com', '$2y$10$798IN36apjvdEVivDWyU/etFMVxNBUahgrXBW4UrGKxsFmfj99FKK', '2026-01-11 09:44:31', '2026-01-19 00:59:14', NULL, NULL, NULL, NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vendor_applications`
--

CREATE TABLE `vendor_applications` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `vendor_name` varchar(255) NOT NULL,
  `business_type` varchar(50) NOT NULL,
  `business_store_name` varchar(255) NOT NULL,
  `business_logo` varchar(255) DEFAULT NULL,
  `email_address` varchar(255) NOT NULL,
  `mobile_country_code` varchar(10) DEFAULT '+63',
  `mobile_no` varchar(20) NOT NULL,
  `alt_country_code` varchar(10) DEFAULT '+63',
  `alt_contact_number` varchar(20) DEFAULT NULL,
  `house_street` varchar(255) NOT NULL,
  `barangay` varchar(255) NOT NULL,
  `municipality_city` varchar(255) NOT NULL,
  `province` varchar(255) NOT NULL,
  `zip_code` varchar(10) NOT NULL,
  `same_as_production` tinyint(1) DEFAULT 0,
  `production_address` text DEFAULT NULL,
  `primary_id_type` varchar(50) NOT NULL,
  `primary_id_front` varchar(255) DEFAULT NULL,
  `primary_id_back` varchar(255) DEFAULT NULL,
  `registration_document` varchar(50) NOT NULL,
  `registration_document_file` varchar(255) DEFAULT NULL,
  `barangay_clearance` varchar(255) DEFAULT NULL,
  `mayors_permit` varchar(255) DEFAULT NULL,
  `bir_certificate` varchar(255) DEFAULT NULL,
  `primary_product_category` varchar(50) NOT NULL,
  `raw_materials_source` varchar(20) NOT NULL,
  `product_description` text NOT NULL,
  `monthly_production_volume` varchar(100) NOT NULL,
  `certifications` text DEFAULT NULL,
  `certificate_upload` varchar(255) DEFAULT NULL,
  `bank_options` text DEFAULT NULL,
  `other_bank_name` varchar(255) DEFAULT NULL,
  `account_name` varchar(255) NOT NULL,
  `account_number` varchar(50) NOT NULL,
  `agreements` text DEFAULT NULL,
  `digital_signature` varchar(255) NOT NULL,
  `signature_image` varchar(255) DEFAULT NULL,
  `date_submitted` date NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `rejection_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendor_applications`
--

INSERT INTO `vendor_applications` (`id`, `vendor_id`, `vendor_name`, `business_type`, `business_store_name`, `business_logo`, `email_address`, `mobile_country_code`, `mobile_no`, `alt_country_code`, `alt_contact_number`, `house_street`, `barangay`, `municipality_city`, `province`, `zip_code`, `same_as_production`, `production_address`, `primary_id_type`, `primary_id_front`, `primary_id_back`, `registration_document`, `registration_document_file`, `barangay_clearance`, `mayors_permit`, `bir_certificate`, `primary_product_category`, `raw_materials_source`, `product_description`, `monthly_production_volume`, `certifications`, `certificate_upload`, `bank_options`, `other_bank_name`, `account_name`, `account_number`, `agreements`, `digital_signature`, `signature_image`, `date_submitted`, `status`, `created_at`, `updated_at`, `rejection_reason`) VALUES
(2, 1, 'John John', 'sole_proprietor', 'John Store', NULL, 'roniljohngadot0@gmail.com', '+63', '9513336025', '+63', '', 'Sitao & Katmon', 'Barangay 178', 'Caloocan', 'National Capital Region (NCR)', '1401', 1, '', 'national_id', '../uploads/ids/1768122205_6963675d04937.png', '../uploads/ids/1768122205_6963675d04e60.png', 'dti', '../uploads/registrations/1768122205_6963675d05463.png', '', '', '', 'food_beverage', 'mixed', 'shdaosdhaidas', '250 units', '', '', 'gcash', '', 'ronil john gadot', '09513336025', 'certify_information,comply_regulations,authorize_verification', 'Ronil John Gadot', 'signature_1768122205_6963675d0452f.png', '2026-01-11', 'approved', '2026-01-11 09:03:25', '2026-01-11 09:36:07', NULL),
(3, 3, 'John Doe', 'sole_proprietor', 'Hassuru', NULL, 'tenshin564@gmail.com', '+63', '9123456789', '+63', '', 'Pechayan Camarin', 'Balili', 'Baguio', 'Cordillera Administrative Region (CAR)', '1401', 1, '', 'sss', '../uploads/ids/1768667619_696bb9e36f099.png', '../uploads/ids/1768667619_696bb9e36f099.png', 'dti', '../uploads/registrations/1768667619_696bb9e36f76c.png', '../uploads/permits/1768667619_696bb9e36fcfb.png', '../uploads/permits/1768667619_696bb9e37021a.png', '../uploads/tax/1768667619_696bb9e370948.png', 'textile', 'local', 'casdsad', '30kg', '', '', 'gcash', '', 'John Doe', '09123456789', 'certify_information,comply_regulations,authorize_verification', 'John Doe', 'signature_1768667619_696bb9e36eb7f.png', '2026-01-17', 'rejected', '2026-01-17 16:33:39', '2026-01-17 17:12:19', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `vendor_id` (`vendor_id`),
  ADD KEY `status` (`status`),
  ADD KEY `order_type` (`order_type`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD UNIQUE KEY `sku_2` (`sku`),
  ADD KEY `vendor_id` (`vendor_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `image_id` (`image_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vendor_applications`
--
ALTER TABLE `vendor_applications`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendor_applications`
--
ALTER TABLE `vendor_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_variants_ibfk_2` FOREIGN KEY (`image_id`) REFERENCES `product_images` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
