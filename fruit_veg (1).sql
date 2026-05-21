-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 19, 2026 at 06:47 PM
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
-- Database: `fruit_veg`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Placed',
  `address` text DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `delivered_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `product_name`, `Quantity`, `price`, `customer_name`, `status`, `address`, `order_date`, `delivered_date`) VALUES
(1, 'Apple', 1, 120, 'sneha', 'Placed', 'latur', '2026-02-01 14:56:22', NULL),
(2, 'Cherry', 2, 150, 'Rutuja shinde', 'Placed', 'Naigaon', '2026-02-01 14:56:22', NULL),
(3, 'Carrot', 1, 100, 'Nandini ingle', 'Delivered', 'Hattrga', '2026-02-01 14:56:22', '2026-02-01 15:05:34'),
(4, 'Apple', 1, 120, 'patil sneha', 'Delivered', 'latur', '2026-02-01 14:56:22', NULL),
(5, 'Cherry', 2, 150, 'anjali', 'Delivered', 'pune', '2026-02-01 14:56:22', NULL),
(7, 'Bellpepper', 1, 60, 'Trupti Sakle', 'Placed', 'Dharashiv', '2026-02-01 15:24:05', NULL),
(8, 'Bellpepper', 1, 60, 'Nikita shinde', 'Delivered', 'Latur', '2026-02-02 12:46:09', '2026-02-02 12:47:09'),
(11, 'Beetroot', 2, 50, 'sneha', 'Delivered', 'latur', '2026-03-04 13:26:05', '2026-03-04 21:59:45'),
(12, 'Apple', 5, 120, 'patil supriya', 'Placed', 'pune', '2026-03-04 13:50:53', NULL),
(13, 'Apple', 1, 120, 'mane swati', 'Delivered', 'murud', '2026-03-04 13:56:56', '2026-03-04 21:41:00'),
(14, 'Grapes', 1, 80, 'snehaxds', 'Delivered', 'latur', '2026-03-05 09:14:36', '2026-03-05 09:15:32'),
(15, 'Bellpepper', 4, 60, 'werfr', 'Delivered', 'ytgf', '2026-03-05 09:16:32', '2026-03-05 09:17:09'),
(16, 'Apple', 9, 120, 'gauri', 'Placed', 'palam road ', '2026-03-05 09:59:41', NULL),
(17, 'Beetroot', 1, 50, 'sneha', 'Placed', 'pune', '2026-03-17 14:19:09', NULL),
(18, 'Bellpepper', 11, 60, 'sneha', 'Dispatched', 'latur', '2026-03-17 14:41:45', NULL),
(20, 'Apple', 1, 120, 'edsfds', 'Placed', 'srre', '2026-03-19 19:19:04', NULL),
(21, 'Bellpepper', 1, 60, 'eqwewrewtretgt', 'Placed', 'yre4w3ereqrqw3r', '2026-03-19 19:35:43', NULL),
(22, 'Mint', 1, 80, 'sneha', 'Placed', 'latur', '2026-03-19 19:37:21', NULL),
(23, 'Apple', 1, 120, 'dfgser', 'Placed', 'latur', '2026-03-19 19:45:28', NULL),
(24, 'Mint', 12, 80, 'dfggfh', 'Placed', 'aerrfdgr', '2026-03-19 20:02:45', NULL),
(26, 'Avocado', 1, 130, 'sneha shitole', 'Delivered', 'latur', '2026-03-19 22:14:26', '2026-03-19 22:15:07');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `price`, `image`) VALUES
(1, 'Apple', 120, 'Apple.jpg'),
(2, 'Avocado', 130, 'Avocado.jpg'),
(3, 'Blueberry', 190, 'blueberry.jpg'),
(4, 'Blackberry', 400, 'blackberry.jpg'),
(5, 'Banana', 50, 'banana.jpg'),
(6, 'Cherry', 150, 'Cherry.jpg'),
(7, 'Coconut', 60, 'Cocount.jpg'),
(8, 'Custard apple', 70, 'CustardApple.jpg'),
(9, 'Dragon Fruit', 120, 'Dragon.jpg'),
(10, 'Dates', 100, 'dates.jpg'),
(11, 'Elderberry', 880, 'Elderberry.jpg'),
(12, 'Fig', 120, 'fig.jpg'),
(13, 'Grapes', 80, 'grapes.jpg'),
(14, 'Guava', 50, 'Guava.jpg'),
(15, 'Indian Gooseberry', 100, 'Gooseberry.jpg'),
(16, 'Kiwi', 200, 'kiwi.jpg'),
(17, 'Lemon', 150, 'Lemon.jpg'),
(18, 'Lychee', 180, 'Lychee.jpg'),
(19, 'Mango', 150, 'Mango.jpg'),
(20, 'Orange', 140, 'orange.jpg'),
(21, 'Papaya', 50, 'Papaya.jpg'),
(22, 'Pineapple', 150, 'pineapple.jpg'),
(23, 'Pomegranate', 150, 'Pomegranate.jpg'),
(24, 'RawMango', 100, 'RawMango.jpg'),
(25, 'Strawberry', 220, 'straw.jpg'),
(26, 'Watermelon', 80, 'Watermelon.jpg'),
(27, 'woodApple', 150, 'WoodApple.jpg'),
(28, 'Yellow Passion', 230, 'Yellow Passion.jpg'),
(29, 'Zucchini', 40, 'Zucchini.jpg'),
(30, 'Bellpepper', 60, 'Bellpepper.jpg'),
(31, 'Beetroot', 50, 'Beet.jpg'),
(32, 'Bitter Gourd', 80, 'Bitter Gourd.jpg'),
(33, 'Brinjal', 70, 'Brinjal.jpg'),
(34, 'Carrot', 100, 'Carrot.jpg'),
(35, 'Cashewapple', 50, 'CashewApple.jpg'),
(36, 'Cauliflower', 60, 'Cauliflower.jpg'),
(37, 'Chili', 120, 'Chili.jpg'),
(38, 'Coriander', 80, 'Coriander.jpg'),
(39, 'corn', 140, 'corn.jpg'),
(40, 'Cocumber', 180, 'Cucumber.jpg'),
(41, 'Fenugreek', 20, 'Fenugreek.jpg'),
(42, 'Garlic', 200, 'Garlic.jpg'),
(43, 'Ginger', 100, 'Ginger.jpg'),
(44, 'GreenBeans', 40, 'GreenBeans.jpg'),
(45, 'GreenFlower', 60, 'greenflower.jpg'),
(46, 'Greengabbage', 80, 'greengabbage.jpg'),
(47, 'GreenLeafy', 20, 'GreenLeafy.jpg'),
(48, 'Greensorrel', 20, 'GreenSorrel.jpg'),
(49, 'Okra', 60, 'Okra.jpg'),
(50, 'Onion', 50, 'onion.jpg'),
(51, 'Peas', 100, 'peas.jpg'),
(52, 'Potato', 30, 'potato.jpg'),
(53, 'Pumpkin', 100, 'Pumpkin.jpg'),
(54, 'Radish', 80, 'radish.jpg'),
(55, 'Ridge', 140, 'Ridge.jpg'),
(56, 'Ridegourd', 40, 'Ridgegourd.jpg'),
(57, 'Spinach', 20, 'Spinach.jpg'),
(58, 'Springonin', 40, 'Springonion.jpg'),
(59, 'SweetPotato', 100, 'SweetPotato.jpg'),
(60, 'Taro', 40, 'Taro.jpg'),
(61, 'Tomato', 80, 'Tomato.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'sneha shitole', 'snehashitole061@gmail.com', '$2y$10$2MoYNj9IOulpJHtoMckJ..RtLYIIPY7A8QnEnCS36k6/k70OIAUS.'),
(2, 'Rutuja Shinde', 'rutujashinde1783@gmail.com', '$2y$10$p8bGqzGJXoluxeqRjXgwpe9pOXWDHXGWvaseksdAszBNGvZgLDWNi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
