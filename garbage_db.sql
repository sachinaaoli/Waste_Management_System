-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 16, 2025 at 11:54 AM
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
-- Database: `garbage_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activedriver`
--

CREATE TABLE `activedriver` (
  `id` int(11) NOT NULL,
  `fullname` varchar(150) NOT NULL,
  `age` int(11) NOT NULL,
  `address` varchar(200) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activedriver`
--

INSERT INTO `activedriver` (`id`, `fullname`, `age`, `address`, `phone`, `image`, `created_at`) VALUES
(1, 'Ranjana Panta', 23, 'Banasthali', '9810035661', 'rp.jpg', '2025-11-14 16:16:53'),
(2, 'sachina oli', 23, 'BANESHWOR', '9810035661', 'sachina.jpg', '2025-11-14 16:24:11'),
(3, 'ranjana panta', 23, 'BANESHWOR', '9810035661', 'ranjana.jpg', '2025-11-14 16:34:41'),
(5, 'ranjana panta', 23, 'kharobot', '9810035661', 'ranjana.jpg', '2025-11-15 15:13:34'),
(6, 'sachina oli', 22, 'BANESHWOR', '9810035431', 'sachina.jpg', '2025-11-15 21:18:56');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `appointment` date DEFAULT NULL,
  `payment` varchar(50) DEFAULT NULL,
  `items` text DEFAULT NULL,
  `total_cost` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `firstname`, `lastname`, `phone`, `email`, `address`, `appointment`, `payment`, `items`, `total_cost`, `created_at`) VALUES
(14, 'Sachina', 'oli', '9845050277', 'olisachina99@gmail.com', 'OldBaneshwor', '2025-11-29', 'COD', '[{\"id\":3,\"name\":\"Batteries\",\"quantity\":4,\"unitPrice\":35,\"unit\":\"kg\"}]', 140.00, '2025-11-16 09:04:59'),
(15, 'Ranjana', 'Panta', '9855050277', 'ranjanapanta@gmail.com', 'Balaju', '2025-11-22', 'COD', '[{\"id\":2,\"name\":\"newspaper\",\"quantity\":4,\"unitPrice\":30,\"unit\":\"kg\"}]', 120.00, '2025-11-16 09:08:50'),
(16, 'Amrit', 'Kandel', '9847592389', 'akandel99@gmail.com', 'Sinamangal', '2025-11-30', 'COD', '[{\"id\":6,\"name\":\"cardboard\",\"quantity\":6,\"unitPrice\":10,\"unit\":\"kg\"}]', 60.00, '2025-11-16 09:43:38');

-- --------------------------------------------------------

--
-- Table structure for table `complain`
--

CREATE TABLE `complain` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `locality` varchar(150) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complain`
--

INSERT INTO `complain` (`id`, `firstname`, `lastname`, `locality`, `subject`, `message`, `image`, `created_at`) VALUES
(1, 'Amrit', 'Kandel', 'Kathmandu', 'Garbage Issue', 'There is unmanaged garbage in my area.', 'uploads/image.jpg', '2025-11-14 15:31:15'),
(2, 'sita', 'panta', 'kathmandu', 'wasteproduct', 'Dustbin is not available', 'complain_images/ranjana.jpg', '2025-11-14 15:32:44'),
(5, 'Ranjna', 'Panta', 'kharibot', 'garbageproblem', 'Unmanaged garbage in my locality.', 'complain_images/rp.jpg', '2025-11-14 18:12:08');

-- --------------------------------------------------------

--
-- Table structure for table `driver`
--

CREATE TABLE `driver` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `driver`
--

INSERT INTO `driver` (`id`, `fullname`, `age`, `address`, `phone`, `message`, `image`, `status`) VALUES
(5, 'ranjana panta', 23, 'kharobot', '9810035661', 'I want to make my city garbage free.', 'aec6f1537de655db.jpg', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `driver_history`
--

CREATE TABLE `driver_history` (
  `id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `action` enum('approved','rejected') NOT NULL,
  `admin_user_id` int(11) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dustbin`
--

CREATE TABLE `dustbin` (
  `id` int(11) NOT NULL,
  `latitude` decimal(10,6) NOT NULL,
  `longitude` decimal(10,6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dustbin`
--

INSERT INTO `dustbin` (`id`, `latitude`, `longitude`) VALUES
(1, 27.717200, 85.324000),
(2, 27.717200, 85.324000),
(3, 30.002340, 90.123400),
(4, 0.000000, 0.000000),
(5, 27.717200, 85.324000),
(6, 27.350000, 84.300000);

-- --------------------------------------------------------

--
-- Table structure for table `dustbins`
--

CREATE TABLE `dustbins` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `status` enum('empty','half','full','overflow') DEFAULT 'empty',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dustbins`
--

INSERT INTO `dustbins` (`id`, `name`, `address`, `latitude`, `longitude`, `status`, `notes`, `created_at`) VALUES
(1, 'Dustbin A', 'Near Market', 27.7013160, 85.3420830, 'empty', 'Marked empty — ready for use. (updated at 2025-11-16 11:18:53)', '2025-11-15 16:27:49'),
(2, 'Dustbin B', 'Park Entrance', 27.7021000, 85.3435000, 'full', 'Full — needs immediate pickup. (updated at 2025-11-16 11:18:47)', '2025-11-15 16:27:49'),
(3, 'Dustbin C', 'School Gate', 27.7032000, 85.3419000, 'half', 'Half full — schedule pickup soon. (updated at 2025-11-16 11:17:13)', '2025-11-15 16:27:49');

-- --------------------------------------------------------

--
-- Table structure for table `dustbin_history`
--

CREATE TABLE `dustbin_history` (
  `id` int(11) NOT NULL,
  `dustbin_id` int(11) NOT NULL,
  `status` enum('empty','half','full','overflow') NOT NULL,
  `note` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dustbin_history`
--

INSERT INTO `dustbin_history` (`id`, `dustbin_id`, `status`, `note`, `user_id`, `changed_at`) VALUES
(2, 1, 'empty', 'Marked empty — ready for use. (updated at 2025-11-16 08:20:47)', 6, '2025-11-16 07:20:47'),
(3, 2, 'full', 'Full — needs immediate pickup. (updated at 2025-11-16 08:21:28)', 6, '2025-11-16 07:21:28'),
(4, 3, 'half', 'Half full — schedule pickup soon. (updated at 2025-11-16 08:21:39)', 0, '2025-11-16 07:21:39'),
(6, 2, 'full', 'Full — needs immediate pickup. (updated at 2025-11-16 11:18:47)', 6, '2025-11-16 10:18:47'),
(7, 1, 'empty', 'Marked empty — ready for use. (updated at 2025-11-16 11:18:53)', 6, '2025-11-16 10:18:53');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `usertype` varchar(20) NOT NULL DEFAULT 'people'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `email`, `password`, `usertype`) VALUES
(1, 'sachinaoli', '', '$2y$10$bzatbsjNtM7bdcdY7kbiIufq6eGv2DdeK3XM.pwOyJANS1JskeGUa', 'people'),
(3, 'ranjanapanta', '', '$2y$10$9gObe62W5AmvTOw.hibseeAtzQ6vI2OiQtXWA/mDNRuqflPje7L76', 'people'),
(4, 'sachinaoli', '', '', 'people'),
(5, 'admin', '', '$2y$10$DTOcH3QSNDW7T6bLYBROhuyDkR4aF4MbAVgHN10bryef3m0nkEYZO', 'admin'),
(6, 'driver1', '', '$2y$10$Q9ddbzkbNU9dqly6Ur56Y.ULFuLieOmySTraP0zNtikUNpiPPugUG', 'driver');

-- --------------------------------------------------------

--
-- Table structure for table `scrap`
--

CREATE TABLE `scrap` (
  `id` int(11) NOT NULL,
  `scrap_type` varchar(100) NOT NULL,
  `weight` float NOT NULL,
  `price` float NOT NULL,
  `address` varchar(255) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `category` varchar(100) NOT NULL DEFAULT 'plastic',
  `sname` varchar(100) NOT NULL,
  `sprice` float NOT NULL DEFAULT 0,
  `simage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scrap`
--

INSERT INTO `scrap` (`id`, `scrap_type`, `weight`, `price`, `address`, `contact_no`, `status`, `category`, `sname`, `sprice`, `simage`) VALUES
(1, 'plastic', 5, 40, 'Kathmandu', '9876543210', 'pending', 'plastic', 'Plastic Bottles', 50, 'plastic bottles.jpg'),
(2, '', 0, 0, '', '', 'pending', 'paper', 'newspaper', 30, 'newspaper.png'),
(3, '', 0, 0, '', '', 'pending', 'ewaste', 'Batteries', 35, 'battery.png'),
(4, '', 0, 0, '', '', 'pending', 'plastic', 'plastic bag', 5, 'plastic.png'),
(5, '', 0, 0, '', '', 'pending', 'glass', 'beer', 60, 'beer.png'),
(6, '', 0, 0, '', '', 'pending', 'paper', 'cardboard', 10, 'cardboard.png'),
(7, '', 0, 0, '', '', 'pending', 'ewaste', 'CD', 20, 'cd.png'),
(8, '', 0, 0, '', '', 'pending', 'glass', 'jam bottles', 15, 'jam.png');

-- --------------------------------------------------------

--
-- Table structure for table `scrap_orders`
--

CREATE TABLE `scrap_orders` (
  `id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `scrap_type` varchar(50) DEFAULT NULL,
  `status` enum('pending','completed') DEFAULT 'pending',
  `quantity_collected` decimal(10,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vans`
--

CREATE TABLE `vans` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT 'Van',
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `van_token` varchar(128) DEFAULT NULL,
  `driver_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vans`
--

INSERT INTO `vans` (`id`, `name`, `latitude`, `longitude`, `updated_at`, `van_token`, `driver_user_id`) VALUES
(1, 'Van1', 27.7015155, 85.3420912, '2025-11-16 10:12:21', 'your_generated_token_here', 6);

-- --------------------------------------------------------

--
-- Table structure for table `van_history`
--

CREATE TABLE `van_history` (
  `id` int(11) NOT NULL,
  `van_id` int(11) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `van_history`
--

INSERT INTO `van_history` (`id`, `van_id`, `latitude`, `longitude`, `recorded_at`) VALUES
(1, 1, 27.7015057, 85.3420735, '2025-11-16 07:15:08'),
(2, 1, 27.7015057, 85.3420735, '2025-11-16 07:15:09'),
(3, 1, 27.7014098, 85.3420643, '2025-11-16 07:15:58'),
(4, 1, 27.7014098, 85.3420643, '2025-11-16 07:16:03'),
(5, 1, 27.7014496, 85.3420632, '2025-11-16 07:16:16'),
(6, 1, 27.7014530, 85.3420852, '2025-11-16 07:18:43'),
(7, 1, 27.7014530, 85.3420852, '2025-11-16 07:18:50'),
(8, 1, 27.7013425, 85.3421057, '2025-11-16 07:19:05'),
(9, 1, 27.7013425, 85.3421057, '2025-11-16 07:19:10'),
(10, 1, 27.7013610, 85.3421264, '2025-11-16 07:19:59'),
(11, 1, 27.7013610, 85.3421264, '2025-11-16 07:20:01'),
(12, 1, 27.7015155, 85.3420912, '2025-11-16 10:12:14'),
(13, 1, 27.7015155, 85.3420912, '2025-11-16 10:12:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activedriver`
--
ALTER TABLE `activedriver`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complain`
--
ALTER TABLE `complain`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `driver`
--
ALTER TABLE `driver`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `driver_history`
--
ALTER TABLE `driver_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dustbin`
--
ALTER TABLE `dustbin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dustbins`
--
ALTER TABLE `dustbins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dustbin_history`
--
ALTER TABLE `dustbin_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dustbin_id` (`dustbin_id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scrap`
--
ALTER TABLE `scrap`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scrap_orders`
--
ALTER TABLE `scrap_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vans`
--
ALTER TABLE `vans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `van_history`
--
ALTER TABLE `van_history`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activedriver`
--
ALTER TABLE `activedriver`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `complain`
--
ALTER TABLE `complain`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `driver`
--
ALTER TABLE `driver`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `driver_history`
--
ALTER TABLE `driver_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dustbin`
--
ALTER TABLE `dustbin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `dustbins`
--
ALTER TABLE `dustbins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `dustbin_history`
--
ALTER TABLE `dustbin_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `scrap`
--
ALTER TABLE `scrap`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `scrap_orders`
--
ALTER TABLE `scrap_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vans`
--
ALTER TABLE `vans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `van_history`
--
ALTER TABLE `van_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
