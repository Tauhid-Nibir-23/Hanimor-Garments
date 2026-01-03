-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 28, 2025 at 02:57 PM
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
-- Database: `hanimor_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `auctions`
--

CREATE TABLE `auctions` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `starting_price` decimal(10,2) NOT NULL,
  `current_price` decimal(10,2) NOT NULL,
  `end_time` datetime NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','closed') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `auctions`
--

INSERT INTO `auctions` (`id`, `title`, `description`, `starting_price`, `current_price`, `end_time`, `image`, `status`, `created_at`) VALUES
(4, 'Bulk Fabric Jute 80-100 GSM 50KG', 'Mixture of total 7 different colore CVC,Cotton,Polyester fabric', 5555.00, 5700.00, '2025-12-31 23:59:00', 'Auction/694ec36296948-Jute A0025.png', 'active', '2025-12-26 23:18:26');

-- --------------------------------------------------------

--
-- Table structure for table `bids`
--

CREATE TABLE `bids` (
  `id` int(11) NOT NULL,
  `auction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bid_amount` decimal(10,2) NOT NULL,
  `bid_time` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','winning','outbid') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bids`
--

INSERT INTO `bids` (`id`, `auction_id`, `user_id`, `bid_amount`, `bid_time`, `status`) VALUES
(3, 4, 6, 5600.00, '2025-12-27 23:39:15', 'outbid'),
(4, 4, 7, 5700.00, '2025-12-28 19:31:51', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `added_on` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `added_on`) VALUES
(2, 5, 5, 1, '2025-12-26 20:01:03'),
(10, 6, 7, 2, '2025-12-28 18:48:54');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `submitted_at`, `is_read`) VALUES
(1, 'Tauhid Nibir', 'drogbaarnold83@gmail.com', 'I like your products', '2025-12-26 22:56:10', 0);

-- --------------------------------------------------------

--
-- Table structure for table `custom_orders`
--

CREATE TABLE `custom_orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `contact_person` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `fabric_type` varchar(120) DEFAULT NULL,
  `preferred_contact` enum('email','whatsapp') NOT NULL DEFAULT 'email',
  `reference_image` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `custom_orders`
--

INSERT INTO `custom_orders` (`id`, `user_id`, `company_name`, `contact_person`, `email`, `phone`, `quantity`, `fabric_type`, `preferred_contact`, `reference_image`, `notes`, `created_at`) VALUES
(1, 1, 'Nazmul LTD', 'Nibir', 'tauhidnibir23@gmail.com', '01893399532', 5000, 'CVC', 'whatsapp', '', 'Need to make this urgent', '2025-12-26 23:42:38'),
(2, NULL, 'Ekkannoborthi LTD', 'Tauhid Nibir', 'drogbaarnold83@gmail.com', '01893399532', 500, 'CVC 60-40 Cotton- Polyester ', 'whatsapp', '', 'A new type of Product', '2025-12-27 22:19:32');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_status` enum('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
  `delivery_address` text DEFAULT NULL,
  `delivery_city` varchar(100) DEFAULT NULL,
  `contact_email` varchar(120) DEFAULT NULL,
  `contact_phone` varchar(40) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `payment_status`, `delivery_address`, `delivery_city`, `contact_email`, `contact_phone`, `created_at`, `updated_at`) VALUES
(1, 5, 48.00, 'completed', 'paid', NULL, NULL, NULL, NULL, '2025-12-26 13:06:23', '2025-12-26 20:42:03'),
(2, 6, 350.00, 'completed', 'paid', 'Rokeya College Road,Konapara,Demra,Dhaka', 'Outside Dhaka City', NULL, NULL, '2025-12-27 23:15:18', '2025-12-27 23:25:53'),
(3, 6, 350.00, 'completed', 'paid', 'Rokeya College Road,Konapara,Demra,Dhaka', 'Outside Dhaka City', NULL, NULL, '2025-12-27 23:15:31', '2025-12-28 18:53:25'),
(4, 6, 225.00, 'completed', 'paid', 'Rokeya College Road,Konapara,Demra,Dhaka', 'Dhaka City', NULL, NULL, '2025-12-27 23:17:03', '2025-12-27 23:28:19'),
(5, 6, 760.00, 'completed', 'paid', 'Rokeya College Road,Konapara,Demra,Dhaka', 'Outside Dhaka City', NULL, NULL, '2025-12-27 23:18:49', '2025-12-27 23:26:53'),
(6, 6, 510.00, 'completed', 'paid', 'Rokeya College Road,Konapara,Demra,Dhaka', 'Dhaka City', NULL, NULL, '2025-12-27 23:37:39', '2025-12-28 18:53:22'),
(7, 6, 1898.00, 'completed', 'paid', 'Rokeya College Road,Konapara,Demra,Dhaka', 'Outside Dhaka City', NULL, NULL, '2025-12-27 23:38:34', '2025-12-28 18:53:20'),
(36, 7, 820.00, 'completed', 'paid', 'Dumki', 'Other District', NULL, NULL, '2025-12-28 19:40:43', '2025-12-28 19:44:42'),
(37, 7, 410.00, 'processing', 'unpaid', 'Rokeya College Road,Konapara,Demra,Dhaka', 'Dhaka City', NULL, NULL, '2025-12-28 19:41:11', '2025-12-28 19:44:39'),
(38, 7, 1185.00, 'completed', 'paid', 'Rokeya College Road,Konapara,Demra,Dhaka', 'Dhaka City', NULL, NULL, '2025-12-28 19:47:21', '2025-12-28 19:48:43');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES
(1, 36, 5, 2, 350.00, 700.00, '2025-12-28 19:40:43'),
(2, 37, 5, 1, 350.00, 350.00, '2025-12-28 19:41:11'),
(3, 38, 8, 5, 225.00, 1125.00, '2025-12-28 19:47:21');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `bid_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('card','manual') NOT NULL DEFAULT 'card',
  `status` enum('pending','successful','failed') NOT NULL DEFAULT 'pending',
  `transaction_reference` varchar(120) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `order_id`, `bid_id`, `amount`, `method`, `status`, `transaction_reference`, `created_at`) VALUES
(1, 5, 1, NULL, 48.00, 'card', 'successful', NULL, '2025-12-26 13:06:23'),
(2, 6, 3, NULL, 350.00, '', 'pending', 'COD_69501433d0ecc_1766855731', '2025-12-27 23:15:31'),
(3, 6, 4, NULL, 225.00, '', 'pending', 'COD_6950148f30642_1766855823', '2025-12-27 23:17:03'),
(4, 6, 5, NULL, 760.00, '', 'pending', 'COD_695014f926baa_1766855929', '2025-12-27 23:18:49'),
(5, 6, 6, NULL, 510.00, '', 'pending', 'COD_695019637223c_1766857059', '2025-12-27 23:37:39'),
(6, 6, 7, NULL, 1898.00, '', 'pending', 'COD_6950199aa5646_1766857114', '2025-12-27 23:38:34'),
(7, 7, 36, NULL, 820.00, '', 'pending', 'COD_6951335b477e8_1766929243', '2025-12-28 19:40:43'),
(8, 7, 37, NULL, 410.00, '', 'pending', 'COD_69513377e7794_1766929271', '2025-12-28 19:41:11'),
(9, 7, 38, NULL, 1185.00, '', 'pending', 'COD_695134e9ae4b1_1766929641', '2025-12-28 19:47:21');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_samples`
--

CREATE TABLE `portfolio_samples` (
  `id` int(11) NOT NULL,
  `company_name` varchar(150) NOT NULL,
  `fabric_type` varchar(120) NOT NULL,
  `quantity` int(11) NOT NULL,
  `design_description` text DEFAULT NULL,
  `colors` varchar(255) DEFAULT NULL,
  `turnaround_days` int(11) DEFAULT NULL,
  `image_filename` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `portfolio_samples`
--

INSERT INTO `portfolio_samples` (`id`, `company_name`, `fabric_type`, `quantity`, `design_description`, `colors`, `turnaround_days`, `image_filename`, `created_at`, `updated_at`) VALUES
(1, 'Ekkannoborthi LTD', 'CVC 60-40 Cotton- Polyester ', 225, 'A very unique choice of colour and simple design.\r\n\r\nIt was varsity tour polo t-shirt so we have very short time yet we maintain our products very professionalism. ', 'Charcoal Gey', 15, 'images/portfolio/portfolio_694f7950855a0.jpg', '2025-12-27 12:14:40', '2025-12-27 12:22:06'),
(2, 'Nazmul LTD', 'Cotton', 313, 'A Harry potter based  Rubber Print', 'Printed on Black', 10, 'images/portfolio/portfolio_1766816816_ef3ec76e92d4a1e9f421b9bc9cb34ae3.png', '2025-12-27 12:26:56', '2025-12-27 12:27:08');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_trending` tinyint(1) NOT NULL DEFAULT 0,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `category`, `image`, `is_featured`, `is_trending`, `stock`, `created_at`, `updated_at`) VALUES
(5, 'Male Hoddie', '250 GSM Full Black Man Hoodies', 350.00, 'Men', 'Products/694e9467c2ea5-Hoddie M0023.png', 0, 1, 22, '2025-12-26 19:57:59', NULL),
(6, 'Cute Hoddie', 'Soft and Smooth fabric', 449.00, 'Women', 'Products/694ec17481f0f-Hoddie F0021.png', 0, 1, 50, '2025-12-26 23:10:12', '2025-12-27 11:51:49'),
(7, 'Cat Features Hoodie', 'thick and soft 350 gsm cotton ', 949.00, 'Women', 'Products/694ec1c637b6d-Hoddie F0022.png', 0, 1, 30, '2025-12-26 23:11:34', '2025-12-26 23:33:19'),
(8, 'Ear Muffs', 'Soft and Cozy ', 225.00, 'Accessories ', 'Products/694ec2d92624b-Earmuffs A0031.png', 0, 1, 95, '2025-12-26 23:16:09', '2025-12-26 23:31:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `phone` varchar(40) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `created_at`) VALUES
(1, 'Site Admin', 'admin@hanimor.test', '$2y$10$chaGXGgLn8BmRzJCHRFHmu2lmbWTk6U9tpfu7qtEStzyEgBaVxn..', 'admin', '+1-202-555-0199', '2025-12-26 12:12:06'),
(2, 'Demo Customer', 'customer@hanimor.test', '$2y$10$IhFa4O1ZPLbbyZ1fHgnmb.kpzwaQWbf7Ux0A1qhn.h3h3MzIL3zoy', 'customer', '+1-202-555-0147', '2025-12-26 12:12:06'),
(3, 'Tauhid Nibir', 'tauhidnibir23@gmail.com', '$2y$10$8M3meg5BgZVmBfg2RICb8Og2K4GbkyThHH723k48l1ZMi./bA9RV6', 'admin', '01893399532', '2025-12-26 12:21:24'),
(5, 'Tauhid Nibir', 'tauhidnibir16@gmail.com', '$2y$10$ZE94XcacKT7UAKtnHaI.7uS/dHbpyh9n9ksdAnmBYsLBSXs0eYw2K', 'admin', '01893399532', '2025-12-26 13:01:04'),
(6, 'Arman Hossain', 'arman@gmail.com', '$2y$10$yGKF2CPHW/IlvCVpKsaYpeU6diO42XixnWOQRD9LQabC7miOm6nq.', 'customer', '01887679017', '2025-12-26 20:59:09'),
(7, 'Nafi', 'nafiuzzaman@gmail.com', '$2y$10$gbmYi9aQlaGZQ/rJA3RZYeCaq5h0ijRnFyH/wPM4KGw5dfnOa/blq', 'customer', '0191349545', '2025-12-28 18:55:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auctions`
--
ALTER TABLE `auctions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bids`
--
ALTER TABLE `bids`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bids_auction` (`auction_id`),
  ADD KEY `fk_bids_user` (`user_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cart_user` (`user_id`),
  ADD KEY `fk_cart_product` (`product_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_messages_email` (`email`),
  ADD KEY `idx_contact_messages_submitted` (`submitted_at`);

--
-- Indexes for table `custom_orders`
--
ALTER TABLE `custom_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_custom_orders_user` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_items_order` (`order_id`),
  ADD KEY `idx_order_items_product` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payments_user` (`user_id`),
  ADD KEY `fk_payments_order` (`order_id`),
  ADD KEY `fk_payments_bid` (`bid_id`);

--
-- Indexes for table `portfolio_samples`
--
ALTER TABLE `portfolio_samples`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auctions`
--
ALTER TABLE `auctions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bids`
--
ALTER TABLE `bids`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `custom_orders`
--
ALTER TABLE `custom_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `portfolio_samples`
--
ALTER TABLE `portfolio_samples`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bids`
--
ALTER TABLE `bids`
  ADD CONSTRAINT `fk_bids_auction` FOREIGN KEY (`auction_id`) REFERENCES `auctions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_bids_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `custom_orders`
--
ALTER TABLE `custom_orders`
  ADD CONSTRAINT `fk_custom_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_bid` FOREIGN KEY (`bid_id`) REFERENCES `bids` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
