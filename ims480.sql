-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2024 at 08:42 AM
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
-- Database: `ims480`
--

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `des` varchar(100) NOT NULL,
  `unit` int(100) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) NOT NULL,
  `critlvl` int(11) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `name`, `des`, `unit`, `cost_price`, `sale_price`, `critlvl`, `created_at`) VALUES
(1, 'Art Prints (300gsm)', 'Glossy', 39, 13.00, 20.00, 10, '2024-06-07 13:02:56'),
(2, 'Art Prints (300gsm)', 'Glass', 45, 20.00, 25.00, 10, '2024-06-08 07:43:02'),
(3, 'Button Pins (1 inch)', 'Matte', 45, 20.00, 50.00, 10, '2024-06-08 10:35:19'),
(4, 'Sticker', 'Glass', 48, 25.67, 97.56, 10, '2024-06-08 13:27:38'),
(5, 'Art Prints (300gsm)', 'Holo', 40, 300.00, 350.00, 20, '2024-06-09 08:51:14'),
(6, 'Art Prints (300gsm)', 'Glass', 48, 300.00, 350.00, 10, '2024-06-10 02:33:42');

-- --------------------------------------------------------

--
-- Table structure for table `purchase`
--

CREATE TABLE `purchase` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `des` varchar(100) NOT NULL,
  `unit` int(100) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase`
--

INSERT INTO `purchase` (`id`, `name`, `des`, `unit`, `cost_price`, `sale_price`, `created_at`) VALUES
(1, 'Art Prints (300gsm)', 'Rainbow Holo', 50, 13.00, 20.00, '2024-06-07 13:02:56'),
(2, 'Art Prints (300gsm)', 'Glass', 50, 20.00, 25.00, '2024-06-08 07:43:02'),
(3, 'Button Pins (1 inch)', 'Matte', 21, 20.00, 50.00, '2024-06-08 10:35:19'),
(4, 'Sticker', 'Glass', 23, 25.67, 97.56, '2024-06-08 13:27:38'),
(5, 'Art Prints (300gsm)', 'Glass', 35, 300.00, 350.00, '2024-06-09 08:51:14'),
(6, 'Art Prints (300gsm)', 'Glass', 30, 300.00, 350.00, '2024-06-10 02:33:42');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order`
--

CREATE TABLE `purchase_order` (
  `id` int(11) UNSIGNED NOT NULL,
  `supp_name` varchar(60) NOT NULL,
  `material` varchar(60) NOT NULL,
  `unitcost` decimal(10,2) NOT NULL,
  `quantity` int(10) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(10) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_order`
--

INSERT INTO `purchase_order` (`id`, `supp_name`, `material`, `unitcost`, `quantity`, `total`, `status`, `date`) VALUES
(1, 'dawdadw', 'Galvanized Square Steel', 21.00, 2, 42.00, 'cancelled', '2024-06-07 15:55:22'),
(3, 'Si koya', 'Wood Veneer', 553.75, 3, 1661.25, 'pending', '2024-06-08 16:07:42'),
(4, 'Joklat Baklesteros Trujohn', 'Paper', 300.00, 30, 9000.00, 'completed', '2024-06-09 10:48:50'),
(5, 'omg siya', 'Wood Veneer', 600.00, 5, 3000.00, 'completed', '2024-06-09 14:57:19');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `productid` int(10) NOT NULL,
  `description` varchar(100) NOT NULL,
  `sellunit` int(10) NOT NULL,
  `sale_price` decimal(10,2) NOT NULL,
  `totalprice` decimal(10,2) NOT NULL,
  `payment` decimal(10,2) NOT NULL,
  `change` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `name`, `productid`, `description`, `sellunit`, `sale_price`, `totalprice`, `payment`, `change`, `created_at`) VALUES
(1, 'Art Prints (300gsm)', 1, '', 3, 20.00, 60.00, 70.00, 10.00, '2024-06-10 06:00:07'),
(2, 'Art Prints (300gsm)', 2, '', 2, 25.00, 50.00, 350.00, 7.32, '2024-06-10 06:16:26'),
(3, 'Sticker', 4, '', 3, 97.56, 292.68, 350.00, 7.32, '2024-06-10 06:16:26'),
(4, 'Art Prints (300gsm)', 2, '', 3, 25.00, 75.00, 80.00, 5.00, '2024-06-10 06:16:43'),
(5, 'Art Prints (300gsm)', 1, 'Glossy', 6, 20.00, 120.00, 500.00, 5.00, '2024-06-10 06:22:13'),
(6, 'Art Prints (300gsm)', 2, 'Glass', 5, 25.00, 125.00, 500.00, 5.00, '2024-06-10 06:22:13'),
(7, 'Button Pins (1 inch)', 3, 'Matte', 5, 50.00, 250.00, 500.00, 5.00, '2024-06-10 06:22:13'),
(8, 'Art Prints (300gsm)', 1, 'Glossy', 3, 20.00, 60.00, 70.00, 10.00, '2024-06-10 06:25:47'),
(9, 'Art Prints (300gsm)', 5, 'Holo', 5, 350.00, 1750.00, 3000.00, 354.88, '2024-06-10 06:31:08'),
(10, 'Art Prints (300gsm)', 6, 'Glass', 2, 350.00, 700.00, 3000.00, 354.88, '2024-06-10 06:31:08'),
(11, 'Sticker', 4, 'Glass', 2, 97.56, 195.12, 3000.00, 354.88, '2024-06-10 06:31:08'),
(12, 'Art Prints (300gsm)', 1, 'Glossy', 1, 20.00, 20.00, 20.00, 0.00, '2024-06-10 06:36:13'),
(13, 'Art Prints (300gsm)', 1, 'Glossy', 1, 20.00, 20.00, 20.00, 0.00, '2024-06-10 06:36:59'),
(14, 'Art Prints (300gsm)', 5, 'Holo', 5, 350.00, 1750.00, 2000.00, 250.00, '2024-06-10 06:37:13');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL,
  `contactnum` varchar(20) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contactnum`, `address`, `status`) VALUES
(1, 'dawdadw', '(+63)9159295627', 'Barangay Tibay 143, Krusty Krab', 'not active'),
(2, 'dawdawd', '132132131223', 'Diyan lang po', 'Active'),
(3, 'Joklat Baklesteros Trujohn', '(046) 527 1934', 'Buhay na Water', 'Active'),
(4, 'Si Manong', '(046) 527 1934', 'Barangay Tibay 143, Krusty Krab', 'Active'),
(5, 'Si koya', '', 'Buhay na Water', 'Active'),
(6, 'omg siya', '', 'Bagumbayan ata', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_id`, `user_name`, `password`, `date`) VALUES
(1, 1, 'HoneyPeach', 'Peach-Honey4444', '2024-06-07 12:07:50');

-- --------------------------------------------------------

--
-- Table structure for table `variants`
--

CREATE TABLE `variants` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `variants`
--

INSERT INTO `variants` (`id`, `name`) VALUES
(1, 'Glass'),
(2, 'Glass'),
(3, 'Matte'),
(5, 'Glossy'),
(7, 'Holo');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase`
--
ALTER TABLE `purchase`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_order`
--
ALTER TABLE `purchase_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `productid` (`productid`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `variants`
--
ALTER TABLE `variants`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `purchase`
--
ALTER TABLE `purchase`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `purchase_order`
--
ALTER TABLE `purchase_order`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `variants`
--
ALTER TABLE `variants`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sales_productid` FOREIGN KEY (`productid`) REFERENCES `product` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
