-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 21, 2026 at 11:16 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `h2go_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `name`, `contact_number`, `address`, `email`, `created_at`) VALUES
(1, 4, 'TABIGS', '09865166', 'Basak', 'testset@gmail.com', '2026-03-15 02:12:21'),
(2, 5, 'Franny', '0978456123', 'Basak', 'fran@gmail.com', '2026-03-15 02:14:24'),
(3, 6, 'Jo Ana Bual', '09123456789', 'Lapux lapu2x', 'atejo@gmail.com', '2026-04-11 06:02:09'),
(4, 7, 'shena galenzoga', '12345678900', 'mcc', 'shen@gmail.com', '2026-04-14 10:04:50'),
(5, 8, 'Fit 8 Water Refilling Station', '09123456789', 'L. Jayme Street, Bakilid, Mandaue City Cebu, Philippines', 'fit8@gmail.com', '2026-04-14 12:31:32');

-- --------------------------------------------------------

--
-- Table structure for table `deliveries`
--

CREATE TABLE `deliveries` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `delivery_staff_id` int(11) NOT NULL,
  `scheduled_date` datetime NOT NULL,
  `delivery_status` enum('Pending','On the Way','Delivered') DEFAULT 'Pending',
  `actual_delivery_date` datetime DEFAULT NULL,
  `proof_of_delivery` varchar(255) DEFAULT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deliveries`
--

INSERT INTO `deliveries` (`id`, `order_id`, `delivery_staff_id`, `scheduled_date`, `delivery_status`, `actual_delivery_date`, `proof_of_delivery`, `notes`, `created_at`, `updated_at`) VALUES
(1, 3, 3, '2026-03-15 13:00:00', 'Pending', NULL, NULL, NULL, '2026-03-15 05:52:06', '2026-03-15 05:52:06');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comments` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `customer_id`, `order_id`, `rating`, `comments`, `created_at`) VALUES
(1, 2, 1, 5, 'i hate you', '2026-03-15 02:29:30'),
(2, 2, 2, 1, 'dugay kaayo naabot!', '2026-03-15 02:31:17');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `delivery_date` datetime NOT NULL,
  `payment_mode` enum('Cash on Delivery') DEFAULT 'Cash on Delivery',
  `special_instructions` varchar(500) DEFAULT NULL,
  `status` enum('Pending','On the Way','Delivered','Cancelled') DEFAULT 'Pending',
  `delivery_staff_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `quantity`, `delivery_date`, `payment_mode`, `special_instructions`, `status`, `delivery_staff_id`, `created_at`, `updated_at`) VALUES
(1, 2, 50, '2012-12-12 23:21:00', 'Cash on Delivery', 'DAPAT GWAPA AKONG GALLON', 'Delivered', NULL, '2026-03-15 02:15:16', '2026-03-15 02:26:22'),
(2, 2, 100, '2012-12-12 14:22:00', 'Cash on Delivery', 'help me alsa', 'Delivered', NULL, '2026-03-15 02:30:44', '2026-03-15 02:30:55'),
(3, 1, 10, '2026-03-29 12:00:00', 'Cash on Delivery', 'kanang gwapo ang mo deliver pls', 'On the Way', 3, '2026-03-15 05:48:03', '2026-03-15 05:52:28'),
(4, 1, 50, '2012-03-15 14:00:00', 'Cash on Delivery', 'thtujyuy', 'Pending', NULL, '2026-03-15 07:03:33', '2026-03-15 07:03:33');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('Pending','Paid','Cancelled') DEFAULT 'Pending',
  `receipt_number` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `order_id`, `amount`, `payment_status`, `receipt_number`, `created_at`) VALUES
(1, 1, '1111.00', 'Pending', 'RCP-20260315031517-2231', '2026-03-15 02:15:17'),
(2, 2, '6000.00', 'Pending', 'RCP-20260315033044-4509', '2026-03-15 02:30:44'),
(3, 3, '600.00', 'Pending', 'RCP-20260315064803-1029', '2026-03-15 05:48:03'),
(4, 4, '3000.00', 'Pending', 'RCP-20260315080333-6301', '2026-03-15 07:03:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Staff','Delivery Personnel','Customer') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@h2go.com', '$2y$10$i0pN2HMn.gEqivcPwX77Te./kVkUy7vykZYDO7ZI5zAUnB5azkhaa', 'Admin', '2026-03-08 13:16:53'),
(2, 'staff1', 'staff@h2go.com', '$2y$10$lSNrFmhkA0JrBm1m97cWIeXAJgVp9BDadxG0tfVu/vF4A.LmLAta2', 'Staff', '2026-03-08 13:16:53'),
(3, 'delivery1', 'delivery@h2go.com', '$2y$10$EcL8p0LKp6iJpVS5Xhg2S.It5C.h0vM9gxIbMMYjTwTDiL5JF3pTS', 'Delivery Personnel', '2026-03-08 13:16:53'),
(4, 'customer1', 'customer@h2go.com', '$2y$10$Jqs6UcWIwSx2f1ZlevHleeIUPq0j3NB1F9/kUbye20e8IFKLouOSy', 'Customer', '2026-03-08 13:16:53'),
(5, 'franfran', 'fran@gmail.com', '$2y$10$X6CMA4vtY/CbH9XscjFuYOTKBR60ZSxJJtPuKMmox8Wa1VwxngV4y', 'Customer', '2026-03-15 02:14:24'),
(6, 'atejo', 'atejo@gmail.com', '$2y$10$Wqz6atNABAJGbYahnKK0ZufSKsp6XJIx3XUhpqz.KAAar22jJ23CC', 'Customer', '2026-04-11 06:02:09'),
(7, 'shen', 'shen@gmail.com', '$2y$10$Ht.RC6w4CN25MB9MN55mJuSB.s2EHHCzxhurO6r7pOaJagceZNadK', 'Customer', '2026-04-14 10:04:50'),
(8, 'H2go', 'fit8@gmail.com', '$2y$10$QEAxz2rN6mudNJHAd3TgaezqA1G3S7.cAOsmDhZ09hc4XIDZf7qMO', 'Customer', '2026-04-14 12:31:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `deliveries`
--
ALTER TABLE `deliveries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD KEY `delivery_staff_id` (`delivery_staff_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `delivery_staff_id` (`delivery_staff_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`),
  ADD KEY `order_id` (`order_id`);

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
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `deliveries`
--
ALTER TABLE `deliveries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `deliveries`
--
ALTER TABLE `deliveries`
  ADD CONSTRAINT `deliveries_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `deliveries_ibfk_2` FOREIGN KEY (`delivery_staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`delivery_staff_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
