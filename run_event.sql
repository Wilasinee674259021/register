-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2025 at 05:02 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

CREATE DATABASE IF NOT EXISTS `run_event` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `run_event`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `run_event`
--

-- --------------------------------------------------------

--
-- Table structure for table `age_group`
--

CREATE TABLE `age_group` (
  `group_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `min_age` int(11) DEFAULT NULL,
  `max_age` int(11) DEFAULT NULL,
  `label` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `reg_id` int(11) DEFAULT NULL,
  `total_amount` float DEFAULT NULL,
  `payment_time` datetime DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `price_rate`
--

CREATE TABLE `price_rate` (
  `price_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `runner_type` varchar(50) DEFAULT NULL,
  `amount` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `race_category`
--

CREATE TABLE `race_category` (
  `category_id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `distance_km` float DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `time_limit` varchar(50) DEFAULT NULL,
  `giveaway_type` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `race_category`
--

INSERT INTO `race_category` (`category_id`, `name`, `distance_km`, `start_time`, `time_limit`, `giveaway_type`) VALUES
(1, 'Mini Marathon', NULL, NULL, NULL, NULL),
(2, 'Half Marathon', NULL, NULL, NULL, NULL),
(3, 'Full Marathon', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `reg_id` int(11) NOT NULL,
  `runner_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `price_id` int(11) DEFAULT NULL,
  `shipping_id` int(11) DEFAULT NULL,
  `reg_date` date DEFAULT NULL,
  `shirt_size` varchar(10) DEFAULT NULL,
  `bib_number` varchar(20) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `runner`
--

CREATE TABLE `runner` (
  `runner_id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `citizen_id` varchar(20) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_disabled` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `runner`
--

INSERT INTO `runner` (`runner_id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `citizen_id`, `phone`, `email`, `address`, `is_disabled`) VALUES
(1, 'วิลาสินี', 'จันทนะโสตถิ์', '2005-11-05', 'Female', NULL, NULL, NULL, NULL, 0),
(2, 'วิลาสินี', 'จันทนะโสตถิ์', '2005-11-05', 'Female', NULL, NULL, NULL, NULL, 0),
(3, 'วิลาสินี', 'จันทนะโสตถิ์', '2005-11-05', 'Female', NULL, NULL, NULL, NULL, 0),
(4, 'วิลาสินี', 'จันทนะโสตถิ์', '2005-11-05', 'Female', NULL, NULL, NULL, NULL, 0),
(5, 'วิลาสินี', 'จันทนะโสตถิ์', '2024-02-09', 'Female', NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `shipping_option`
--

CREATE TABLE `shipping_option` (
  `shipping_id` int(11) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `cost` float DEFAULT NULL,
  `detail` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `age_group`
--
ALTER TABLE `age_group`
  ADD PRIMARY KEY (`group_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `reg_id` (`reg_id`);

--
-- Indexes for table `price_rate`
--
ALTER TABLE `price_rate`
  ADD PRIMARY KEY (`price_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `race_category`
--
ALTER TABLE `race_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`reg_id`),
  ADD KEY `runner_id` (`runner_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `price_id` (`price_id`),
  ADD KEY `shipping_id` (`shipping_id`);

--
-- Indexes for table `runner`
--
ALTER TABLE `runner`
  ADD PRIMARY KEY (`runner_id`);

--
-- Indexes for table `shipping_option`
--
ALTER TABLE `shipping_option`
  ADD PRIMARY KEY (`shipping_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `age_group`
--
ALTER TABLE `age_group`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `price_rate`
--
ALTER TABLE `price_rate`
  MODIFY `price_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `race_category`
--
ALTER TABLE `race_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `reg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `runner`
--
ALTER TABLE `runner`
  MODIFY `runner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `shipping_option`
--
ALTER TABLE `shipping_option`
  MODIFY `shipping_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `age_group`
--
ALTER TABLE `age_group`
  ADD CONSTRAINT `age_group_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `race_category` (`category_id`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`reg_id`) REFERENCES `registration` (`reg_id`);

--
-- Constraints for table `price_rate`
--
ALTER TABLE `price_rate`
  ADD CONSTRAINT `price_rate_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `race_category` (`category_id`);

--
-- Constraints for table `registration`
--
ALTER TABLE `registration`
  ADD CONSTRAINT `registration_ibfk_1` FOREIGN KEY (`runner_id`) REFERENCES `runner` (`runner_id`),
  ADD CONSTRAINT `registration_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `race_category` (`category_id`),
  ADD CONSTRAINT `registration_ibfk_3` FOREIGN KEY (`price_id`) REFERENCES `price_rate` (`price_id`),
  ADD CONSTRAINT `registration_ibfk_4` FOREIGN KEY (`shipping_id`) REFERENCES `shipping_option` (`shipping_id`);

-- Compatibility fix: ensure `shipping_name` exists and populate from `type` if needed
ALTER TABLE `shipping_option` ADD COLUMN IF NOT EXISTS `shipping_name` VARCHAR(100) DEFAULT NULL;
UPDATE `shipping_option` SET `shipping_name` = TRIM(`type`) WHERE (`shipping_name` IS NULL OR TRIM(`shipping_name`) = '') AND (`type` IS NOT NULL AND TRIM(`type`) <> '');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
