-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 15 مايو 2025 الساعة 10:19
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `expense_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `daily_expenses`
--

CREATE TABLE `daily_expenses` (
  `id` int(11) NOT NULL,
  `day_date` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `frequency` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `daily_expenses`
--

INSERT INTO `daily_expenses` (`id`, `day_date`, `category`, `amount`, `frequency`) VALUES
(1, '1/1/2025', 'Food', 2.60, '2'),
(2, '2/1/2025', 'Family', 80.30, '1'),
(3, '3/1/2025', 'Transportation', 2.00, '3'),
(4, '4/1/2025', 'Entertainment', 30.23, '1'),
(5, '5/1/2025', 'Phone Bills', 5.00, '1');

-- --------------------------------------------------------

--
-- بنية الجدول `weekly_expenses`
--

CREATE TABLE `weekly_expenses` (
  `id` int(11) NOT NULL,
  `week_name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `frequency` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `weekly_expenses`
--

INSERT INTO `weekly_expenses` (`id`, `week_name`, `category`, `amount`, `frequency`) VALUES
(1, '1', 'Transportation', 334.00, '3'),
(2, '2', 'Food', 23.40, '2'),
(3, '3', 'Phone Bills', 124.30, '1'),
(4, '5', 'Entertainment', 12.60, '4'),
(5, '5', 'Others', 3112.50, '1'),
(6, '6', 'Transportation', 22.00, '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `daily_expenses`
--
ALTER TABLE `daily_expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `weekly_expenses`
--
ALTER TABLE `weekly_expenses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `daily_expenses`
--
ALTER TABLE `daily_expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `weekly_expenses`
--
ALTER TABLE `weekly_expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
