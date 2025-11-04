-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2025 at 01:11 PM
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
-- Database: `deigarage_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `log_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `compatibility_finder`
--

CREATE TABLE `compatibility_finder` (
  `finder_id` int(11) NOT NULL,
  `motorcycle_model` varchar(100) NOT NULL,
  `product_id` int(11) NOT NULL,
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `compatibility_finder`
--

INSERT INTO `compatibility_finder` (`finder_id`, `motorcycle_model`, `product_id`, `note`) VALUES
(1, 'Yamaha Mio', 1, 'Perfect fit for Mio Sporty, Mio i125'),
(2, 'Honda Click 125', 3, 'Recommended for Click 125/150 series');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_logs`
--

CREATE TABLE `inventory_logs` (
  `log_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `action` enum('Added','Updated','Sold','Returned') NOT NULL,
  `quantity` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `total` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `status`, `total`, `payment_method`) VALUES
(7, 4, '2025-10-29 13:56:14', 'Pending', 0.00, 'COD'),
(8, 4, '2025-10-29 13:56:33', 'Pending', 0.00, 'GCash'),
(9, 4, '2025-10-29 13:57:27', 'Pending', 0.00, 'GCash'),
(10, 4, '2025-10-29 13:57:31', 'Pending', 0.00, 'GCash'),
(11, 4, '2025-10-29 14:08:44', 'Pending', 800.00, 'GCash'),
(12, 4, '2025-10-29 14:17:41', 'Pending', 2700.00, 'GCash'),
(13, 9, '2025-10-29 17:34:18', 'Pending', 4800.00, 'GCash'),
(14, 9, '2025-10-29 18:36:26', 'Pending', 3840.00, 'Cash on Delivery'),
(15, 6, '2025-10-29 19:39:51', 'Pending', 380.00, 'Cash on Delivery'),
(16, 6, '2025-10-29 19:54:22', 'Pending', 450.00, 'Cash on Delivery'),
(17, 6, '2025-10-29 19:56:48', 'Pending', 420.00, 'Cash on Delivery'),
(18, 6, '2025-10-29 20:00:33', 'Pending', 450.00, 'Cash on Delivery'),
(19, 4, '2025-10-29 20:01:59', 'Pending', 650.00, 'Cash on Delivery'),
(20, 4, '2025-10-29 20:03:18', 'Pending', 650.00, 'Cash on Delivery'),
(21, 4, '2025-10-29 20:08:15', 'Pending', 420.00, 'Cash on Delivery'),
(22, 4, '2025-10-29 20:26:50', 'Pending', 310.00, 'Cash on Delivery'),
(23, 4, '2025-10-29 20:29:17', 'Pending', 310.00, 'Cash on Delivery'),
(24, 4, '2025-10-29 20:31:06', 'Pending', 450.00, 'Cash on Delivery'),
(25, 4, '2025-10-29 20:31:28', 'Pending', 450.00, 'Cash on Delivery'),
(26, 4, '2025-10-29 20:31:58', 'Pending', 3150.00, 'Cash on Delivery'),
(27, 4, '2025-10-29 20:38:22', 'Pending', 1860.00, 'Cash on Delivery'),
(28, 4, '2025-10-29 20:47:48', 'Pending', 420.00, 'Cash on Delivery'),
(29, 4, '2025-10-29 20:47:57', 'Pending', 310.00, 'Cash on Delivery'),
(30, 4, '2025-10-29 20:48:53', 'Pending', 2250.00, 'Cash on Delivery'),
(31, 4, '2025-10-29 20:50:58', 'Pending', 450.00, 'Cash on Delivery'),
(32, 4, '2025-10-29 22:17:12', 'Pending', 650.00, 'Cash on Delivery'),
(33, 10, '2025-10-29 22:18:22', 'Pending', 3510.00, 'Cash on Delivery'),
(34, 7, '2025-10-29 23:40:17', 'Pending', NULL, 'Bank Transfer'),
(35, 7, '2025-10-29 23:47:32', 'Pending', 5600.00, 'Cash on Delivery'),
(36, 11, '2025-10-29 23:54:24', 'Pending', 3900.00, 'Cash on Delivery'),
(37, 7, '2025-11-03 01:08:41', 'Pending', 2250.00, 'GCash'),
(38, 14, '2025-11-03 07:02:00', 'Pending', 2250.00, 'Cash on Delivery');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `order_detail_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 11, 3, 1, 800.00),
(2, 12, 3, 1, 800.00),
(3, 12, 2, 5, 380.00),
(4, 13, 3, 6, 800.00),
(5, 14, 2, 8, 380.00),
(6, 14, 3, 1, 800.00),
(7, 15, 2, 1, 380.00),
(8, 16, 1, 1, 450.00),
(9, 17, 5, 1, 420.00),
(10, 18, 1, 1, 450.00),
(11, 19, 4, 1, 650.00),
(12, 20, 4, 1, 650.00),
(13, 21, 5, 1, 420.00),
(14, 22, 6, 1, 310.00),
(15, 23, 6, 1, 310.00),
(16, 24, 1, 1, 450.00),
(17, 25, 1, 1, 450.00),
(18, 26, 1, 7, 450.00),
(19, 27, 6, 6, 310.00),
(20, 28, 5, 1, 420.00),
(21, 29, 6, 1, 310.00),
(22, 30, 1, 5, 450.00),
(23, 31, 1, 1, 450.00),
(24, 32, 4, 1, 650.00),
(25, 33, 1, 1, 450.00),
(26, 33, 5, 5, 420.00),
(27, 33, 18, 1, 960.00),
(28, 34, 4, 4, 650.00),
(29, 35, 3, 7, 800.00),
(30, 36, 4, 6, 650.00),
(31, 37, 1, 5, 450.00),
(32, 38, 1, 5, 450.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `compatibility` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `brand`, `category`, `price`, `stock`, `compatibility`, `description`, `date_added`) VALUES
(1, 'Brake Pad Set', 'Yamaha', 'Brakes', 450.00, 50, 'Yamaha Mio', 'High quality front brake pads', '2025-10-28 12:21:13'),
(2, 'Engine Oil 1L', 'Motul', 'Lubricants', 380.00, 50, 'Universal', 'Premium 10W40 semi-synthetic oil', '2025-10-28 12:21:13'),
(3, 'Motorcycle Chain', 'RK Takasago', 'Drive', 800.00, 50, 'Honda Click 125', 'Durable heavy-duty chain', '2025-10-28 12:21:13'),
(4, 'Yamaha Mio Chain Set', 'Yamaha', 'Drive', 650.00, 50, 'Yamaha Mio', 'Rust-proof chain set for smooth ride.', '2025-10-28 17:49:50'),
(5, 'Yamaha Mio Brake Pads', 'Yamaha', 'Brakes', 420.00, 50, 'Yamaha Mio', 'Durable brake pads for safe stopping.', '2025-10-28 17:49:50'),
(6, 'Yamaha Mio Air Filter', 'Yamaha', 'Maintenance', 310.00, 50, 'Yamaha Mio', 'Premium air filter for efficient airflow.', '2025-10-28 17:49:50'),
(7, 'Yamaha Mio Spark Plug', 'Yamaha', 'Ignition', 180.00, 50, 'Yamaha Mio', 'Long-lasting spark plug for powerful ignition.', '2025-10-28 17:49:50'),
(8, 'Yamaha Mio LED Headlight', 'Yamaha', 'Lighting', 950.00, 50, 'Yamaha Mio', 'Bright LED headlight for night rides.', '2025-10-28 17:49:50'),
(9, 'Yamaha Mio Engine Oil 1L', 'Yamaha', 'Maintenance', 520.00, 50, 'Yamaha Mio', 'Premium engine oil for 4T engines.', '2025-10-28 17:49:50'),
(10, 'Yamaha Mio Clutch Plate', 'Yamaha', 'Transmission', 780.00, 50, 'Yamaha Mio', 'Heavy-duty clutch plate.', '2025-10-28 17:49:50'),
(11, 'Yamaha Mio Tire Set', 'Yamaha', 'Wheels', 2550.00, 50, 'Yamaha Mio', 'Durable tires with road-grip.', '2025-10-28 17:49:50'),
(12, 'Yamaha Mio Brake Fluid DOT4', 'Yamaha', 'Fluids', 270.00, 50, 'Yamaha Mio', 'High-quality brake fluid.', '2025-10-28 17:49:50'),
(13, 'Yamaha Mio Oil Filter', 'Yamaha', 'Maintenance', 350.00, 50, 'Yamaha Mio', 'High-performance oil filter.', '2025-10-28 17:49:50'),
(14, 'Honda Click 125 Chain Set', 'Honda', 'Drive', 670.00, 50, 'Honda Click 125', 'Rust-proof chain set for smooth ride.', '2025-10-28 17:49:50'),
(15, 'Honda Click 125 Brake Pads', 'Honda', 'Brakes', 430.00, 50, 'Honda Click 125', 'Durable brake pads for safe stopping.', '2025-10-28 17:49:50'),
(16, 'Honda Click 125 Air Filter', 'Honda', 'Maintenance', 320.00, 50, 'Honda Click 125', 'Premium air filter for efficient airflow.', '2025-10-28 17:49:50'),
(17, 'Honda Click 125 Spark Plug', 'Honda', 'Ignition', 185.00, 50, 'Honda Click 125', 'Long-lasting spark plug for powerful ignition.', '2025-10-28 17:49:50'),
(18, 'Honda Click 125 LED Headlight', 'Honda', 'Lighting', 960.00, 50, 'Honda Click 125', 'Bright LED headlight for night rides.', '2025-10-28 17:49:50'),
(19, 'Honda Click 125 Engine Oil 1L', 'Honda', 'Maintenance', 530.00, 50, 'Honda Click 125', 'Premium engine oil for 4T engines.', '2025-10-28 17:49:50'),
(20, 'Honda Click 125 Clutch Plate', 'Honda', 'Transmission', 790.00, 50, 'Honda Click 125', 'Heavy-duty clutch plate.', '2025-10-28 17:49:50'),
(21, 'Honda Click 125 Tire Set', 'Honda', 'Wheels', 2600.00, 50, 'Honda Click 125', 'Durable tires with road-grip.', '2025-10-28 17:49:50'),
(22, 'Honda Click 125 Brake Fluid DOT4', 'Honda', 'Fluids', 280.00, 50, 'Honda Click 125', 'High-quality brake fluid.', '2025-10-28 17:49:50'),
(23, 'Honda Click 125 Oil Filter', 'Honda', 'Maintenance', 360.00, 50, 'Honda Click 125', 'High-performance oil filter.', '2025-10-28 17:49:50'),
(24, 'Suzuki Raider Chain Set', 'Suzuki', 'Drive', 660.00, 50, 'Suzuki Raider', 'Rust-proof chain set for smooth ride.', '2025-10-28 17:49:50'),
(25, 'Suzuki Raider Brake Pads', 'Suzuki', 'Brakes', 425.00, 50, 'Suzuki Raider', 'Durable brake pads for safe stopping.', '2025-10-28 17:49:50'),
(26, 'Suzuki Raider Air Filter', 'Suzuki', 'Maintenance', 315.00, 50, 'Suzuki Raider', 'Premium air filter for efficient airflow.', '2025-10-28 17:49:50'),
(27, 'Suzuki Raider Spark Plug', 'Suzuki', 'Ignition', 182.00, 50, 'Suzuki Raider', 'Long-lasting spark plug for powerful ignition.', '2025-10-28 17:49:50'),
(28, 'Suzuki Raider LED Headlight', 'Suzuki', 'Lighting', 955.00, 50, 'Suzuki Raider', 'Bright LED headlight for night rides.', '2025-10-28 17:49:50'),
(29, 'Suzuki Raider Engine Oil 1L', 'Suzuki', 'Maintenance', 525.00, 50, 'Suzuki Raider', 'Premium engine oil for 4T engines.', '2025-10-28 17:49:50'),
(30, 'Suzuki Raider Clutch Plate', 'Suzuki', 'Transmission', 785.00, 50, 'Suzuki Raider', 'Heavy-duty clutch plate.', '2025-10-28 17:49:50'),
(31, 'Suzuki Raider Tire Set', 'Suzuki', 'Wheels', 2575.00, 50, 'Suzuki Raider', 'Durable tires with road-grip.', '2025-10-28 17:49:50'),
(32, 'Suzuki Raider Brake Fluid DOT4', 'Suzuki', 'Fluids', 275.00, 50, 'Suzuki Raider', 'High-quality brake fluid.', '2025-10-28 17:49:50'),
(33, 'Suzuki Raider Oil Filter', 'Suzuki', 'Maintenance', 355.00, 50, 'Suzuki Raider', 'High-performance oil filter.', '2025-10-28 17:49:50'),
(34, 'Kawasaki Ninja Chain Set', 'Kawasaki', 'Drive', 680.00, 50, 'Kawasaki Ninja', 'Rust-proof chain set for smooth ride.', '2025-10-28 17:49:50'),
(35, 'Kawasaki Ninja Brake Pads', 'Kawasaki', 'Brakes', 440.00, 50, 'Kawasaki Ninja', 'Durable brake pads for safe stopping.', '2025-10-28 17:49:50'),
(36, 'Kawasaki Ninja Air Filter', 'Kawasaki', 'Maintenance', 330.00, 50, 'Kawasaki Ninja', 'Premium air filter for efficient airflow.', '2025-10-28 17:49:50'),
(37, 'Kawasaki Ninja Spark Plug', 'Kawasaki', 'Ignition', 190.00, 50, 'Kawasaki Ninja', 'Long-lasting spark plug for powerful ignition.', '2025-10-28 17:49:50'),
(38, 'Kawasaki Ninja LED Headlight', 'Kawasaki', 'Lighting', 970.00, 50, 'Kawasaki Ninja', 'Bright LED headlight for night rides.', '2025-10-28 17:49:50'),
(39, 'Kawasaki Ninja Engine Oil 1L', 'Kawasaki', 'Maintenance', 540.00, 50, 'Kawasaki Ninja', 'Premium engine oil for 4T engines.', '2025-10-28 17:49:50'),
(40, 'Kawasaki Ninja Clutch Plate', 'Kawasaki', 'Transmission', 800.00, 50, 'Kawasaki Ninja', 'Heavy-duty clutch plate.', '2025-10-28 17:49:50'),
(41, 'Kawasaki Ninja Tire Set', 'Kawasaki', 'Wheels', 2650.00, 50, 'Kawasaki Ninja', 'Durable tires with road-grip.', '2025-10-28 17:49:50'),
(42, 'Kawasaki Ninja Brake Fluid DOT4', 'Kawasaki', 'Fluids', 290.00, 50, 'Kawasaki Ninja', 'High-quality brake fluid.', '2025-10-28 17:49:50'),
(43, 'Kawasaki Ninja Oil Filter', 'Kawasaki', 'Maintenance', 370.00, 50, 'Kawasaki Ninja', 'High-performance oil filter.', '2025-10-28 17:49:50'),
(50, 'abc', 'abc', NULL, 1200.00, 12, 'asdsadas', 'asdbhvsjd', '2025-11-03 09:23:17'),
(51, 'qwr', 'wefsc', NULL, 3442.00, 123, 'qsdf', 'casdf', '2025-11-03 09:23:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fullname`, `email`, `password`, `role`, `date_created`) VALUES
(3, 'terter 123', 'testing@gmail.com', '$2y$10$x3yKgnnIh9mOlNkVNi8h3.sUpGb1N8XTx7lBrVjKc.wUD2GDGbtCq', 'customer', '2025-10-28 16:30:41'),
(4, 'admin2', 'admin2@gmail.com', '$2y$10$BKXebymlgfo99lcg5IwhJek6xSerlTApbMWw0WU0a9Lhy/q1NF026', 'customer', '2025-10-28 16:52:31'),
(5, 'admin3', 'admin3@gmail.com', '$2y$10$ReRmCHuOxEQKtsS9uGo9duUH.EtCBhLypXaWfVldK3uk75ZJZtutW', 'customer', '2025-10-28 17:06:20'),
(6, 'admin', 'admin@gmail.com', '$2y$10$ZXtuQ6Prjjmk46XHu66mJe0Z2gXqjVyJBH6Y/EKUZUa9zVZmuyWri', 'admin', '2025-10-28 18:00:53'),
(7, 'admin4', 'admin4@gmail.com', '$2y$10$4NS5a/QlJlRqqtkULewbzOqWmwVkFpuAY6.MpnDt5bIVTI5gu1G.e', 'customer', '2025-10-29 05:42:42'),
(8, '123', '123@gmail.com', '$2y$10$QN6USrVnG9sa0MmEbvWc1OVSjoLdkcfd3Nvugj24LaHa1mCRuKXqm', 'customer', '2025-10-29 11:09:26'),
(9, 'qwe', 'qwe@gmail.com', '$2y$10$aaBum3Cj0KBbCITLs.fcVe7FQDRb1HymRpvQ4fdVPiAlrHzdnmTIW', 'customer', '2025-10-29 17:33:58'),
(10, '1233', '1233@gmail.com', '$2y$10$9sGNAlRlQ0mcLUHGsk2wDe8f5BB.p2ukGnvHN5RNAq7Dj13DCcFve', 'customer', '2025-10-29 22:17:48'),
(11, '1', '1@gmail.com', '$2y$10$f6cennbQSIPCMvST/SJ5V.q7VpySng4/XK2nrLPYl1R/9wOCs3uza', 'admin', '2025-10-29 23:54:00'),
(12, 'zxc', 'zxc@gmail.com', '$2y$10$sRXZNMUjeLaPLZJDOybuQeTgqbJcPPNENOfsSgFZecQsu6IzDokiO', 'customer', '2025-11-03 06:56:36'),
(13, '1234', '1234@gmail.com', '$2y$10$JrMDW9oF3AfPoHYjc7ARrOou3.Bf7nm5cnJESUIK72Es3IYSjVUm.', 'customer', '2025-11-03 06:58:40'),
(14, '12345', '12345@gmail.com', '$2y$10$SbX5SNWCG7bhF.2hWs.JauGzEsDKSmK20sLe6mDpw.pmYs/TqC6gW', 'customer', '2025-11-03 06:59:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `compatibility_finder`
--
ALTER TABLE `compatibility_finder`
  ADD PRIMARY KEY (`finder_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_detail_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `compatibility_finder`
--
ALTER TABLE `compatibility_finder`
  MODIFY `finder_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_detail_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `compatibility_finder`
--
ALTER TABLE `compatibility_finder`
  ADD CONSTRAINT `compatibility_finder_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD CONSTRAINT `inventory_logs_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
