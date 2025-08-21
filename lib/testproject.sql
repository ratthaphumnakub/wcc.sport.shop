-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 19, 2025 at 03:51 PM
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
-- Database: `testproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'บาสเกตบอล'),
(2, 'ฟุตบอล'),
(3, 'วอลเลย์บอล'),
(4, 'แบดมินตัน'),
(5, 'เสื้อผ้ากีฬา'),
(6, 'อุปกรณ์เสริม');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fullname` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` text NOT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) DEFAULT 'placeholder.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `image`, `created_at`) VALUES
(1, 1, 'Nike JA 1 (bright mandarin / multi-color-vapor green)', 'รองเท้าบาสเกตบอล ทนปูน ยอดนิยม', 3690.00, '1755363236_JA1.jpg', '2025-08-16 16:36:18'),
(2, 2, 'Nike Mercurial Vapor 16 Pro', 'รองเท้าฟุตบอลไม่หุ้มข้อสำหรับพื้นสนามหญ้าเทียมสั้น', 3289.00, '1755364526_cropped-image.png', '2025-08-16 16:36:18'),
(3, 3, 'Women\'s Future Court Volleyball Shoes', 'รองเท้าวอลเลย์บอล เล่นได้ทั้งในสนามกลางแจ้งและในอาคาร', 3438.00, '1755364463_s-l1600.jpg', '2025-08-16 16:36:18'),
(4, 3, 'Mikasa Volleyball MVA 300', 'หนังคุณภาพสูง น้ำและเหงื่อไม่เกาะผิว จึงทำให้ไม่ลื่น วอลเล่ย์บอลรุ่น Pro Model วอลเล่ย์บอลหนังอัด PU Super Soft พื้นผิวนุ่มและยืดหยุ่นเพิ่มประสิทธิภาพในการเล่น \r\nสีเหลือง / สีฟ้า เบอร์5 ใช้ในการแข่งขันวอลเล่ย์บอลไทยลีก 2552-2555', 663.00, '1755363847_Volleball_MVA300.jpg', '2025-08-16 16:36:18'),
(5, 2, 'Football F3N1000', 'ลูกฟุตบอล Molten รุ่น F3N1000 หนังพีทียู เบอร์ 3', 470.00, '1755363511__________________________________________F3N1000.jpg', '2025-08-16 16:36:18'),
(6, 1, 'Basketball Wilson Evolution', 'ลูกบาสเกตบอล มาตรฐาน NBA', 2250.00, '1755362839_basketball_wilson.jpg', '2025-08-16 16:36:18'),
(7, 5, 'Golden State Warriors Icon Edition 2022/23', 'เสื้อบาสเกตบอล NBA ทีม Golden State Warriors ของแท้', 2400.00, '1755365545_GSWMNKDFSWGMNJSYASC22.jpg', '2025-08-16 17:32:25'),
(8, 5, 'Golden State Warriors 2024/25 Swingman Icon Edition', 'กางเกงเกตบอล NBA ทีม Golden State Warriors ของแท้', 1600.00, '1755365906_OIP.jpg', '2025-08-16 17:35:44'),
(9, 5, 'Manchester United Home Shirt 2023 2024 Adults', 'เสื้อทีฟุตบอล Manchester United ของแท้', 1750.00, '1755366251_37893608_xxl.jpg', '2025-08-16 17:44:11'),
(10, 5, 'Adidas Chelsea FC Home 2017 Jersey', 'เสื้อทีมฟุตบอล Chelsea FC ของแท้', 1750.00, '1755366545_adidas_chelsea_fc_home_2017_jersey_26866_2_20211018200238.jpg', '2025-08-16 17:49:05'),
(11, 5, 'Chicago Bulls Essential', 'เสื้อยืดผู้ชาย Nike NBA', 1100.00, '1755367230_CHIMNKESLOGO1SSTEE.jpg', '2025-08-16 18:00:30'),
(12, 5, 'Chicago Bulls Courtside Windrunner', 'เสื้อแจ็คเก็ตอโนแรคผู้ชาย Nike NBA', 3100.00, '1755367366_CHIMNKWRANORAKCTS.jpg', '2025-08-16 18:02:46'),
(13, 5, 'Ja Morant Memphis Grizzlies 2025/26 Select Series', 'เสื้อแข่งผู้ชาย Nike Dri-FIT NBA Swingman', 4600.00, '1755367532_SELMNKDFJSYV5MORANT.jpg', '2025-08-16 18:05:32');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `slip_image` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `username` varchar(60) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `phone`, `username`, `password_hash`, `created_at`, `balance`) VALUES
(1, 'รัฐภูมิ แสนเมือง', '0864777404', 'leoadmin', '$2y$10$rsOlbekpc.Fip9el6zBNaubssoKcWaaaouC2oMNEVhxTvten4xe7i', '2025-08-16 16:39:32', 100.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
