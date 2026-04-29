-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 01:59 AM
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
-- Database: `inventory_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Electronics', 'Mobile, laptop and accessories', '2025-11-21 16:30:56'),
(2, 'Stationery', 'Pens, notebooks, office items', '2025-11-21 16:30:56'),
(3, 'Groceries', 'Daily grocery items', '2025-11-21 16:30:56');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  -- যদি আপনি image_url কলামটি পরে যোগ করে থাকেন, তবে এখানে যোগ করা উচিত:
  -- `image_url` varchar(255) DEFAULT NULL, 
  `added_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items` (নতুন স্টেশনারি আইটেম সহ)
--

INSERT INTO `items` (`id`, `category_id`, `name`, `quantity`, `price`, `added_by`, `created_at`) VALUES
(1, 1, 'Laptop', 5, 65000.00, NULL, '2025-11-21 16:30:56'),
(2, 1, 'Smartphone', 10, 22000.00, NULL, '2025-11-21 16:30:56'),
(3, 2, 'Notebook', 99, 50.00, NULL, '2025-11-21 16:30:56'),
(4, 2, 'Blue Pen', 198, 10.00, NULL, '2025-11-21 16:30:56'),
(5, 3, 'Rice 5kg', 20, 550.00, NULL, '2025-11-21 16:30:56'),
(6, 1, 'Tablet Pro 11', 50, 45000.00, 1, '2025-11-25 18:40:00'),
(7, 1, 'Wireless Headphones', 120, 3500.00, 1, '2025-11-25 18:40:00'),
(8, 1, 'Power Bank 20K', 150, 2200.00, 1, '2025-11-25 18:40:00'),
(9, 1, 'Gaming Mouse', 80, 1800.00, 1, '2025-11-25 18:40:00'),
(10, 2, 'Pen Box (12 pcs)', 90, 150.00, 1, '2025-11-26 01:30:00'),
(11, 2, 'Stapler (Heavy Duty)', 40, 320.00, 1, '2025-11-26 01:30:00'),
(12, 2, 'Eraser (Pack of 5)', 200, 60.00, 1, '2025-11-26 01:30:00'),
(13, 2, 'Pencil (Pack of 10)', 180, 85.00, 1, '2025-11-26 01:30:00'),
(14, 2, 'Scale (30cm)', 75, 45.00, 1, '2025-11-26 01:30:00'),
(15, 2, 'Marker Set (6 colors)', 65, 280.00, 1, '2025-11-26 01:30:00');


-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `customer_phone` varchar(30) NOT NULL,
  `customer_address` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_phone`, `customer_address`, `total_amount`, `status`, `created_at`) VALUES
(1, 'xyz', '01700000001', 'Dhaka Bangladesh', 10.00, 'pending', '2025-11-22 03:18:49'),
(2, 'xyz', '01700000001', 'Dhaka Bangladesh', 10.00, 'pending', '2025-11-22 03:19:20'),
(3, 'Mamdani', '01700000002', 'Dhaka Bangladesh', 50.00, 'pending', '2025-11-22 03:30:24');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `item_id`, `quantity`, `price`) VALUES
(1, 1, 4, 1, 10.00),
(2, 2, 4, 1, 10.00),
(3, 3, 3, 1, 50.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Israt Jahan', 'admin@emu.com', '$2y$10$Alqf9kJ9ubv1GDfr81Gsx.GlfjTMWciFr2R/bwoZR9tmBpovkQjWS', 'admin', '2025-11-21 16:33:54'),
(2, 'Ayesha', 'ayeshaa@gmail.com', '$2y$10$QxR8L7iP0sF1vN6G3t2t5u0.L5eK4g9hZ0x.W2j9Y0b.N9v.P1s2', 'user', '2025-11-26 06:40:00'); 

--
-- Indexes for dumped tables
--

ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_items_category` (`category_id`),
  ADD KEY `fk_items_user` (`added_by`);

ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_item_id_foreign` (`item_id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3; 

--
-- Constraints for dumped tables
--

ALTER TABLE `items`
  ADD CONSTRAINT `fk_items_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_items_user` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;