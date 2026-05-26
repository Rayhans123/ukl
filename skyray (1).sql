-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2026 at 03:15 AM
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
-- Database: `skyray`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','paid','shipped','delivered') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `created_at`) VALUES
(1, 1, 12323.00, 'pending', '2026-04-13 04:58:18'),
(2, 1, 0.00, 'pending', '2026-04-14 02:35:55'),
(3, 1, 200000.00, 'pending', '2026-04-14 02:37:11'),
(4, 1, 200000.00, 'pending', '2026-04-14 02:37:16'),
(5, 1, 200000.00, 'pending', '2026-04-14 02:38:26'),
(6, 1, 200000.00, 'pending', '2026-04-14 02:38:28'),
(7, 1, 200000.00, 'pending', '2026-04-14 02:38:31'),
(8, 1, 200000.00, 'pending', '2026-04-14 02:38:40'),
(9, 1, 200000.00, 'pending', '2026-04-14 02:41:08'),
(10, 1, 100000.00, 'pending', '2026-04-14 02:41:36'),
(11, 1, 100000.00, 'pending', '2026-04-14 02:42:56'),
(12, 2, 100000.00, 'pending', '2026-04-15 05:40:27'),
(13, 2, 123.00, 'pending', '2026-04-15 05:44:27'),
(14, 1, 100000.00, 'pending', '2026-04-16 02:55:41'),
(15, 1, 1000002.00, 'pending', '2026-04-17 00:49:09'),
(16, 1, 1000002.00, 'pending', '2026-04-23 02:20:03'),
(17, 1, 1000002.00, 'pending', '2026-04-23 02:27:22'),
(18, 3, 1000002.00, 'pending', '2026-05-19 15:13:31'),
(19, 3, 1000000.00, '', '2026-05-19 16:08:30'),
(20, 3, 100000.00, 'delivered', '2026-05-20 16:43:10'),
(21, 3, 100000.00, 'delivered', '2026-05-20 17:08:11'),
(22, 3, 100000.00, 'delivered', '2026-05-21 00:37:41'),
(23, 3, 10000.00, 'delivered', '2026-05-24 11:46:58');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 5, 1, 12323.00),
(21, 20, 19, 1, 100000.00),
(22, 21, 19, 1, 100000.00),
(23, 22, 21, 1, 10000.00),
(24, 22, 20, 9, 10000.00),
(25, 23, 21, 1, 10000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `nama_produk`, `harga`, `stok`, `description`, `image`, `category_id`, `created_at`) VALUES
(5, 'baju merah', 12323.00, 1, NULL, '69dc771261973.png', 1, '2026-04-13 04:54:42'),
(6, 'sa', 100000.00, 1, NULL, '69dc7be40f66e.png', 1, '2026-04-13 05:15:16'),
(7, 'baju merah', 100000.00, 1, NULL, '69dc7c4b4fe9c.png', 1, '2026-04-13 05:16:59');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `gambar` varchar(255) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `harga`, `stok`, `created_at`, `gambar`, `product_id`) VALUES
(15, 'puding', 100000.00, 0, '2026-04-15 23:53:14', '69e024ead57f7.png', NULL),
(17, 'vanila', 1000002.00, 0, '2026-04-15 23:53:59', NULL, NULL),
(18, 'caramel', 1000000.00, 0, '2026-05-19 13:08:28', NULL, NULL),
(20, 'cake', 10000.00, 1, '2026-05-20 15:49:49', NULL, NULL),
(21, 'pudding', 10000.00, 3, '2026-05-21 00:34:07', NULL, NULL),
(22, 'pudding', 1123231.00, 2, '2026-05-21 00:35:41', '0', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `request_barang`
--

CREATE TABLE `request_barang` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('Pending','Disetujui','Ditolak') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `product_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `request_barang`
--

INSERT INTO `request_barang` (`id`, `customer_id`, `nama_barang`, `jumlah`, `keterangan`, `status`, `created_at`, `product_id`) VALUES
(1, 3, 'cake', 2, '', 'Disetujui', '2026-05-19 16:24:40', NULL),
(2, 3, 'sus', 1, '', 'Ditolak', '2026-05-19 16:33:46', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', NULL, '$2y$10$kEbHM5Z1abea258woSGo.eTAJg3DdVlF.ThpVEHhd1NWeO6wDJAS6', 'admin', '2026-04-13 04:35:32'),
(2, 'root', NULL, '$2y$10$XCDr3fTqoL7.mc3rqwltR.TdG5NIf/CPeTzMDpUEOqNZ.kQpbXyZq', 'customer', '2026-04-14 02:48:31'),
(3, 'ray', NULL, '$2y$10$.u9Qiq0MHpc9SVBX3vT/QubxB4zQTcbftFYDTEp82WDXm.sd3t3dy', 'customer', '2026-05-19 14:28:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_users` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orderitems_orders` (`order_id`),
  ADD KEY `fk_orderitems_products` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `fk_produk_products` (`product_id`);

--
-- Indexes for table `request_barang`
--
ALTER TABLE `request_barang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_requestbarang_products` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `request_barang`
--
ALTER TABLE `request_barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_orderitems_orders` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orderitems_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `request_barang`
--
ALTER TABLE `request_barang`
  ADD CONSTRAINT `fk_requestbarang_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
