-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2025 at 11:11 AM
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
-- Database: `beautybuzz`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `a_id` int(13) NOT NULL,
  `a_name` varchar(40) NOT NULL,
  `a_email` varchar(255) NOT NULL,
  `a_pass` varchar(100) NOT NULL,
  `date` datetime(6) NOT NULL DEFAULT current_timestamp(6),
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`a_id`, `a_name`, `a_email`, `a_pass`, `date`, `status`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$10$sAcUtUV8svphmiLHsafuN.07r.LRtsoZ7s66b7OVQ4jdvAzBoGcx6', '0000-00-00 00:00:00.000000', '');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `ap_id` int(22) NOT NULL,
  `ap_no` int(11) NOT NULL,
  `c_id` int(22) NOT NULL,
  `s_id` int(22) NOT NULL,
  `ap_status` varchar(222) NOT NULL,
  `ap_date` date NOT NULL,
  `booked_date` date NOT NULL,
  `sl_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`ap_id`, `ap_no`, `c_id`, `s_id`, `ap_status`, `ap_date`, `booked_date`, `sl_id`) VALUES
(1, 9985680, 1, 2, 'Accepted', '2025-04-25', '2025-04-24', 14),
(2, 6337680, 1, 3, 'Rejected', '2025-04-25', '2025-04-24', 24),
(3, 2147483647, 1, 2, 'Accepted', '2025-05-07', '2025-05-05', 14);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `ct_id` int(22) NOT NULL,
  `ct_name` varchar(255) NOT NULL,
  `ct_pic` varchar(255) NOT NULL,
  `ct_caption` varchar(255) NOT NULL,
  `ct_date` date NOT NULL,
  `ct_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`ct_id`, `ct_name`, `ct_pic`, `ct_caption`, `ct_date`, `ct_status`) VALUES
(1, 'Serums', 'uploads/serumss.jpg', 'Serums are lightweight, fast-absorbing skincare products packed with high concentrations of active ingredients designed to target specific skin concerns.', '2025-03-22', 'active'),
(2, 'Blush', 'uploads/blushes.jpg', 'Blush is a makeup essential that adds a soft, youthful flush of color to the cheeks, enhancing your natural complexion and creating a healthy, radiant glow. Whether you prefer a subtle hint of warmth or a bold, statement look, blush can instantly brighten', '2025-02-25', 'active'),
(3, 'Moisturizer', 'uploads/moist.jpg', 'Moisturizer is an essential skincare product designed to hydrate, protect, and nourish the skin, keeping it soft, smooth, and healthy.', '2025-02-25', 'active'),
(4, 'hhf', 'uploads/mascaras.jpg', 'fgfg', '2025-03-22', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `co_id` int(11) NOT NULL,
  `c_name` varchar(255) NOT NULL,
  `c_email` varchar(255) NOT NULL,
  `c_phone` bigint(10) NOT NULL,
  `message` varchar(255) NOT NULL,
  `co_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`co_id`, `c_name`, `c_email`, `c_phone`, `message`, `co_date`) VALUES
(1, 'user user', 'user@gmail.com', 9878765679, ',mhmngngf', '2025-04-24');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `c_id` int(22) NOT NULL,
  `c_name` varchar(255) NOT NULL,
  `c_email` varchar(255) NOT NULL,
  `c_pass` varchar(200) NOT NULL,
  `c_phone` varchar(200) NOT NULL,
  `c_address` varchar(200) NOT NULL,
  `c_date` date NOT NULL,
  `c_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`c_id`, `c_name`, `c_email`, `c_pass`, `c_phone`, `c_address`, `c_date`, `c_status`) VALUES
(1, 'user ', 'user@gmail.com', '12345', '7865434567', 'mangalore', '2025-02-25', 'active'),
(2, 'zamiya', 'zamiya@gmail.com', '1234', '231432432', 'mangalore', '2025-02-27', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `f_id` int(22) NOT NULL,
  `c_id` int(22) NOT NULL,
  `message` varchar(222) NOT NULL,
  `f_date` date NOT NULL,
  `ratings` int(11) NOT NULL,
  `s_id` int(11) NOT NULL,
  `ap_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`f_id`, `c_id`, `message`, `f_date`, `ratings`, `s_id`, `ap_id`) VALUES
(1, 2, 'good', '2025-03-22', 5, 2, 0),
(2, 1, 'good', '2025-05-05', 4, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `py_id` int(22) NOT NULL,
  `o_no` int(11) NOT NULL,
  `c_id` int(22) NOT NULL,
  `or_id` int(22) NOT NULL,
  `total` int(100) NOT NULL,
  `trans_id` int(222) NOT NULL,
  `mode` varchar(222) NOT NULL,
  `py_status` varchar(222) NOT NULL,
  `py_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `s_id` int(22) NOT NULL,
  `s_name` varchar(255) NOT NULL,
  `s_pic` varchar(255) NOT NULL,
  `s_price` int(100) NOT NULL,
  `s_caption` varchar(255) NOT NULL,
  `s_date` date NOT NULL,
  `s_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`s_id`, `s_name`, `s_pic`, `s_price`, `s_caption`, `s_date`, `s_status`) VALUES
(2, 'Aroma Therapy', 'uploads/spa1.jpg', 900, 'jhhskjqejkhdkjerwhfkerhgjdfhgdfhjghdflherjkkhdsgfdkhsfdsghcghdsfhkwegfjlherkjerhklgh', '0000-00-00', 'active'),
(3, 'jbjhb', 'uploads/spa2.jpg', 1500, 'hjkjhg', '0000-00-00', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `slot`
--

CREATE TABLE `slot` (
  `sl_id` int(22) NOT NULL,
  `s_id` int(22) NOT NULL,
  `sl_timings` varchar(222) NOT NULL,
  `sl_status` varchar(222) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slot`
--

INSERT INTO `slot` (`sl_id`, `s_id`, `sl_timings`, `sl_status`) VALUES
(10, 2, '10:00AM', 'Available'),
(11, 2, '11:00AM', 'Available'),
(12, 2, '12:00PM', 'Available'),
(13, 2, '01:00PM', 'Available'),
(14, 2, '02:00PM', 'Available'),
(15, 2, '03:00PM', 'Available'),
(16, 2, '04:00PM', 'Available'),
(17, 2, '05:00PM', 'Available'),
(18, 2, '06:00PM', 'Available'),
(19, 2, '07:00PM', 'Available'),
(20, 3, '10:00AM', 'Available'),
(21, 3, '11:00AM', 'Available'),
(22, 3, '12:00PM', 'Available'),
(23, 3, '01:00PM', 'Available'),
(24, 3, '02:00PM', 'Available'),
(25, 3, '03:00PM', 'Available'),
(26, 3, '04:00PM', 'Available'),
(27, 3, '05:00PM', 'Available'),
(28, 3, '06:00PM', 'Available'),
(29, 3, '07:00PM', 'Available');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`a_id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`ap_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`ct_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`co_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`f_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`py_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`s_id`);

--
-- Indexes for table `slot`
--
ALTER TABLE `slot`
  ADD PRIMARY KEY (`sl_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `ap_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `ct_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `co_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `c_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `f_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `py_id` int(22) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `s_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `slot`
--
ALTER TABLE `slot`
  MODIFY `sl_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
