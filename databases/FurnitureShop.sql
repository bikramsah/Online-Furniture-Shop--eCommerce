-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 08, 2026 at 02:01 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `FurnitureShop`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `creationDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `creationDate`, `updationDate`) VALUES
(1, 'admin', '268b3295ebcc4f4ff2181ab92149a1b5', '2017-01-24 16:21:18', '29-11-2025 12:22:52 AM');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `categoryName` varchar(255) DEFAULT NULL,
  `categoryDescription` longtext DEFAULT NULL,
  `creationDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `categoryName`, `categoryDescription`, `creationDate`, `updationDate`) VALUES
(7, 'BEDS', 'Comfortable beds', '2023-07-28 17:54:56', NULL),
(8, 'SOFAS', 'Quality no.1', '2023-07-28 17:55:12', NULL),
(9, 'TABLES', 'Best Deals', '2023-07-28 17:55:30', NULL),
(10, 'CHAIRS', 'No Compromise Quality', '2023-07-28 17:56:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `khalti_transactions`
--

CREATE TABLE `khalti_transactions` (
  `id` int(11) NOT NULL,
  `orderId` varchar(100) NOT NULL,
  `pidx` varchar(100) NOT NULL,
  `status` varchar(50) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `response_json` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `khalti_transactions`
--

INSERT INTO `khalti_transactions` (`id`, `orderId`, `pidx`, `status`, `amount`, `mobile`, `email`, `response_json`, `created_at`) VALUES
(51, 'ORDER_687b9118545e5', 'ZkDRvA3MSPgUcHMc5Kvrvj', 'Completed', 5030000, '', '', '{\"pidx\":\"ZkDRvA3MSPgUcHMc5Kvrvj\",\"total_amount\":5030000,\"status\":\"Completed\",\"transaction_id\":\"EMd2XuCPuAZt9Bpni5TuWY\",\"fee\":0,\"refunded\":false}', '2025-07-19 12:35:54'),
(52, 'ORDER_687b92e7c66da', 'k7SNFPsADmaBDXxJBiE4uB', 'Completed', 2850000, '', '', '{\"pidx\":\"k7SNFPsADmaBDXxJBiE4uB\",\"total_amount\":2850000,\"status\":\"Completed\",\"transaction_id\":\"Rz4Hq3T6iRJWR6NYXVVBAk\",\"fee\":0,\"refunded\":false}', '2025-07-19 12:43:33'),
(53, 'ORDER_687b957963b36', 'wMHfqBBVwY9Jin8a3u5aoK', 'Completed', 3940000, '', '', '{\"pidx\":\"wMHfqBBVwY9Jin8a3u5aoK\",\"total_amount\":3940000,\"status\":\"Completed\",\"transaction_id\":\"ayzLJurnG7yChsrBWcVAwB\",\"fee\":0,\"refunded\":false}', '2025-07-19 12:54:35'),
(54, 'ORDER_687d0747d541e', 'MLkFZqnPSTQjGmxV4LxSCd', 'Completed', 3940000, '', '', '{\"pidx\":\"MLkFZqnPSTQjGmxV4LxSCd\",\"total_amount\":3940000,\"status\":\"Completed\",\"transaction_id\":\"fCdzVmuZKTQqzbF2DqDcnT\",\"fee\":0,\"refunded\":false}', '2025-07-20 15:12:28'),
(55, 'ORDER_687d091d876e9', 'z5THBdd5WciaCJCrQLgksA', 'Completed', 3940000, '', '', '{\"pidx\":\"z5THBdd5WciaCJCrQLgksA\",\"total_amount\":3940000,\"status\":\"Completed\",\"transaction_id\":\"trpxgkCVbFKQpwR8PmvoBT\",\"fee\":0,\"refunded\":false}', '2025-07-20 15:20:13'),
(56, 'ORDER_687d0c1e42c9e', 'L7RCHZBwz7rNc7qytW3ZgC', 'Completed', 1090000, '', '', '{\"pidx\":\"L7RCHZBwz7rNc7qytW3ZgC\",\"total_amount\":1090000,\"status\":\"Completed\",\"transaction_id\":\"JhjTMhmyDkPxQDp3d5pTeP\",\"fee\":0,\"refunded\":false}', '2025-07-20 15:33:01'),
(57, 'ORDER_687d0caa1e784', 'bXjotn9sytpqcVaj262uY5', 'Completed', 1090000, '', '', '{\"pidx\":\"bXjotn9sytpqcVaj262uY5\",\"total_amount\":1090000,\"status\":\"Completed\",\"transaction_id\":\"ypFmmcT67Mr6ZAwmZneKhB\",\"fee\":0,\"refunded\":false}', '2025-07-20 15:35:19'),
(58, 'ORDER_687d0e6f509c3', 'k2kYDSa2KYPzUXYzQnpbhA', 'Completed', 1090000, '', '', '{\"pidx\":\"k2kYDSa2KYPzUXYzQnpbhA\",\"total_amount\":1090000,\"status\":\"Completed\",\"transaction_id\":\"oi48v8cLj2hGJeJwKmgo2W\",\"fee\":0,\"refunded\":false}', '2025-07-20 15:42:58'),
(59, 'ORDER_687d0fcdc63bd', 'sbMeyuDtGLqutGTc8L9vWW', 'Completed', 1090000, '', '', '{\"pidx\":\"sbMeyuDtGLqutGTc8L9vWW\",\"total_amount\":1090000,\"status\":\"Completed\",\"transaction_id\":\"xN8ELvxp56VweWQtb9UnVT\",\"fee\":0,\"refunded\":false}', '2025-07-20 15:48:50'),
(60, 'ORDER_687d105d1232b', 'ca5puaMWEzBXxMLA4P5pfS', 'Completed', 1090000, '', '', '{\"pidx\":\"ca5puaMWEzBXxMLA4P5pfS\",\"total_amount\":1090000,\"status\":\"Completed\",\"transaction_id\":\"m8NVefsmRRTXJYYwpYZoQ3\",\"fee\":0,\"refunded\":false}', '2025-07-20 15:51:08'),
(61, 'ORDER_68dd3d5a41bed', 'VVneotGeNMSKnnRe32sPoE', 'Completed', 1090000, '', '', '{\"pidx\":\"VVneotGeNMSKnnRe32sPoE\",\"total_amount\":1090000,\"status\":\"Completed\",\"transaction_id\":\"jCPXJSWHp3E7Hm6meHJTL5\",\"fee\":0,\"refunded\":false}', '2025-10-01 14:40:52');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `userId` int(11) DEFAULT NULL,
  `productId` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `orderDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `paymentMethod` varchar(50) DEFAULT NULL,
  `orderStatus` varchar(55) DEFAULT NULL,
  `txnId` varchar(100) DEFAULT NULL,
  `paymentStatus` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `userId`, `productId`, `quantity`, `orderDate`, `paymentMethod`, `orderStatus`, `txnId`, `paymentStatus`) VALUES
(109, 14, '21', 1, '2025-07-19 10:45:10', 'COD', 'Delivered', NULL, NULL),
(136, 14, '24', 1, '2025-07-19 12:43:19', NULL, NULL, NULL, NULL),
(137, 14, '23', 1, '2025-07-19 12:54:17', NULL, NULL, NULL, NULL),
(138, 14, '24', 1, '2025-07-19 12:54:17', NULL, NULL, NULL, NULL),
(139, 14, '23', 1, '2025-07-20 15:12:07', NULL, NULL, NULL, NULL),
(140, 14, '24', 1, '2025-07-20 15:12:07', NULL, NULL, NULL, NULL),
(141, 14, '23', 1, '2025-07-20 15:30:46', NULL, NULL, NULL, NULL),
(142, 14, '23', 1, '2025-07-20 15:32:46', NULL, NULL, NULL, NULL),
(143, 14, '23', 1, '2025-07-20 15:50:53', NULL, NULL, NULL, NULL),
(144, 14, '23', 1, '2025-10-01 14:09:39', NULL, NULL, NULL, NULL),
(145, 14, '21', 1, '2025-11-28 18:51:42', NULL, NULL, NULL, NULL),
(146, 14, '23', 1, '2026-01-08 12:59:44', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ordertrackhistory`
--

CREATE TABLE `ordertrackhistory` (
  `id` int(11) NOT NULL,
  `orderId` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `remark` mediumtext DEFAULT NULL,
  `postingDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ordertrackhistory`
--

INSERT INTO `ordertrackhistory` (`id`, `orderId`, `status`, `remark`, `postingDate`) VALUES
(7, 7, 'Delivered', 'done', '2023-07-28 18:53:54'),
(9, 10, 'Delivered', 'thank you for pruchaseing', '2023-08-01 11:39:48'),
(18, 22, 'Delivered', 'thank you for purchasing the products.', '2023-08-02 03:33:57'),
(27, 109, 'Delivered', 'done your order', '2025-07-19 10:53:42'),
(28, 134, 'Delivered', 'done ur payment', '2025-07-19 12:37:19');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `productreviews`
--

CREATE TABLE `productreviews` (
  `id` int(11) NOT NULL,
  `productId` int(11) DEFAULT NULL,
  `quality` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `value` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `summary` varchar(255) DEFAULT NULL,
  `review` longtext DEFAULT NULL,
  `reviewDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category` int(11) NOT NULL,
  `subCategory` int(11) DEFAULT NULL,
  `productName` varchar(255) DEFAULT NULL,
  `productCompany` varchar(255) DEFAULT NULL,
  `productPrice` int(11) DEFAULT NULL,
  `productPriceBeforeDiscount` int(11) DEFAULT NULL,
  `productDescription` longtext DEFAULT NULL,
  `productImage1` varchar(255) DEFAULT NULL,
  `productImage2` varchar(255) DEFAULT NULL,
  `productImage3` varchar(255) DEFAULT NULL,
  `shippingCharge` int(11) DEFAULT NULL,
  `productAvailability` varchar(255) DEFAULT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category`, `subCategory`, `productName`, `productCompany`, `productPrice`, `productPriceBeforeDiscount`, `productDescription`, `productImage1`, `productImage2`, `productImage3`, `shippingCharge`, `productAvailability`, `postingDate`, `updationDate`) VALUES
(21, 7, 15, 'double seater bed for couple', 'NP House', 62900, 68000, 'best for couple', 'll.jpg', 'ppll.jpg', '1 (1).jpg', 0, 'In Stock', '2023-07-28 18:12:06', NULL),
(22, 7, 16, '4 side', 'mk funn', 11500, 12500, 'good', 'inaf245-queen-rosewood-sheesham-induscraft-na-honey-brown-original-1.jpeg', 'inaf245-queen-rosewood-sheesham-induscraft-na-honey-brown-original-2.jpeg', 'inaf245-queen-rosewood-sheesham-induscraft-na-honey-brown-original-3.jpeg', 0, 'In Stock', '2023-07-28 18:37:39', NULL),
(23, 8, 18, 'sofa a1', 'rk city', 10900, 12500, 'comfortable seat', 'sofa1.jpg', 'sofa2.jpg', 'WhatsApp Image 2023-07-11 at 21.17.06.jpg', 500, 'In Stock', '2023-07-29 17:47:48', NULL),
(24, 8, 17, 'sofa xcl', 'dk house', 28500, 30000, 'best for comfort', 'WhatsApp Image 2023-07-11 at 21.16.17.jpg', 'WhatsApp Image 2023-07-11 at 21.16.55.jpg', 'WhatsApp Image 2023-07-11 at 21.17.02.jpg', 500, 'In Stock', '2023-07-29 17:49:49', NULL),
(25, 7, 15, 'comfort bed', 'NP House', 81900, 90900, 'good', 'iiu.jpg', 'ppll.jpg', 'Upholstered-Bed-Design.jpg', 500, 'In Stock', '2023-07-29 17:53:05', NULL),
(26, 7, 15, '6 by7 feet bed', 'orss', 105000, 120000, 'no compromise in quality', 'Upholstered-Bed-Design.jpg', 'uu.jpg', 'uu.webp', 0, 'In Stock', '2023-07-29 17:56:35', NULL),
(27, 7, 15, 'sasto bed', 'hub nepal', 10, 10, 'new model sasto bed', '2.png', '3.png', 's290656g.png', 0, 'In Stock', '2025-07-15 16:51:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `repairs`
--

CREATE TABLE `repairs` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `product` varchar(255) NOT NULL,
  `issue_description` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `repairs`
--

INSERT INTO `repairs` (`id`, `name`, `email`, `phone`, `address`, `product`, `issue_description`, `created_at`) VALUES
(8, 'Bikram Sah', 'info@sahbikram.com.np', '9804729177', 'biratnagar', 'double seater bed for couple', 'cracked', '2025-07-10 01:01:06');

-- --------------------------------------------------------

--
-- Table structure for table `subcategory`
--

CREATE TABLE `subcategory` (
  `id` int(11) NOT NULL,
  `categoryid` int(11) DEFAULT NULL,
  `subcategory` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `subcategory`
--

INSERT INTO `subcategory` (`id`, `categoryid`, `subcategory`, `creationDate`, `updationDate`) VALUES
(15, 7, 'High-Price', '2023-07-28 18:10:07', NULL),
(16, 7, 'Low-Price', '2023-07-28 18:10:21', NULL),
(17, 8, 'High-Price', '2023-07-28 18:35:47', NULL),
(18, 8, 'Low-Price', '2023-07-28 18:35:54', NULL),
(19, 9, 'High-Price', '2023-07-28 18:36:01', NULL),
(20, 9, 'Low-Price', '2023-07-28 18:36:07', NULL),
(21, 10, 'High-Price', '2023-07-28 18:36:14', NULL),
(22, 10, 'Low-Price', '2023-07-28 18:36:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `userlog`
--

CREATE TABLE `userlog` (
  `id` int(11) NOT NULL,
  `userEmail` varchar(255) DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT current_timestamp(),
  `logout` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `userlog`
--

INSERT INTO `userlog` (`id`, `userEmail`, `userip`, `loginTime`, `logout`, `status`) VALUES
(99, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-07-19 11:20:49', '19-07-2025 05:21:55 PM', 1),
(100, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-07-19 11:52:11', '19-07-2025 05:25:00 PM', 1),
(101, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-07-19 11:55:08', NULL, 1),
(102, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-07-19 12:03:25', '19-07-2025 05:42:54 PM', 1),
(103, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-07-19 12:13:00', '19-07-2025 05:53:49 PM', 1),
(104, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-07-19 12:23:55', '19-07-2025 06:12:14 PM', 1),
(105, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-07-19 12:43:11', '20-07-2025 09:00:20 PM', 1),
(106, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-07-20 15:30:24', NULL, 1),
(107, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-01 14:09:00', '01-10-2025 07:39:06 PM', 1),
(108, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-01 14:09:24', NULL, 1),
(109, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-18 09:15:10', '18-11-2025 02:45:55 PM', 1),
(110, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-28 18:51:29', '29-11-2025 12:22:17 AM', 1),
(111, 'pooja@gmail.com', 0x3a3a3100000000000000000000000000, '2026-01-08 12:59:30', '08-01-2026 06:30:09 PM', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contactno` bigint(11) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `shippingAddress` longtext DEFAULT NULL,
  `shippingState` varchar(255) DEFAULT NULL,
  `shippingCity` varchar(255) DEFAULT NULL,
  `shippingPincode` int(11) DEFAULT NULL,
  `billingAddress` longtext DEFAULT NULL,
  `billingState` varchar(255) DEFAULT NULL,
  `billingCity` varchar(255) DEFAULT NULL,
  `billingPincode` int(11) DEFAULT NULL,
  `regDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `contactno`, `password`, `shippingAddress`, `shippingState`, `shippingCity`, `shippingPincode`, `billingAddress`, `billingState`, `billingCity`, `billingPincode`, `regDate`, `updationDate`, `address`) VALUES
(13, 'Bikram Sah', 'info@sahbikram.com.np', 9804729177, '268b3295ebcc4f4ff2181ab92149a1b5', 'Roadcess Chowk', 'koshi', 'Biratnagar', 56500, 'Roadcess Chowk', 'koshi', 'Biratnagar', 56500, '2025-07-09 19:03:50', NULL, 'biratnagar'),
(14, 'Pooja Bhandari', 'pooja@gmail.com', 9800000000, '9cbb6aebcf5ae14a9248b4c08165212e', 'tulsipur', 'lumbini', 'dang', 56689, 'tulsipur', 'lumbini', 'dang', 56689, '2025-07-09 19:25:11', NULL, 'Tulsipur');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `khalti_transactions`
--
ALTER TABLE `khalti_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ordertrackhistory`
--
ALTER TABLE `ordertrackhistory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id_idx` (`order_id`),
  ADD KEY `product_id_idx` (`product_id`);

--
-- Indexes for table `productreviews`
--
ALTER TABLE `productreviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `repairs`
--
ALTER TABLE `repairs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategory`
--
ALTER TABLE `subcategory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `userlog`
--
ALTER TABLE `userlog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `khalti_transactions`
--
ALTER TABLE `khalti_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- AUTO_INCREMENT for table `ordertrackhistory`
--
ALTER TABLE `ordertrackhistory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `productreviews`
--
ALTER TABLE `productreviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `repairs`
--
ALTER TABLE `repairs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `subcategory`
--
ALTER TABLE `subcategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `userlog`
--
ALTER TABLE `userlog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_fk` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_items_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
