-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 15 مايو 2025 الساعة 10:20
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
-- Database: `fundly_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `financial_status` varchar(20) DEFAULT NULL,
  `marital_status` varchar(20) DEFAULT NULL,
  `PASSWORD` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`user_id`, `username`, `gender`, `age`, `financial_status`, `marital_status`, `PASSWORD`) VALUES
(2, 'ahmed ', 'Male', 18, 'Student', 'Single', '$2y$10$kGT.rXXtutcjcuoAnFtTzO/vVzjEHxyaR.EfTOxMxEL'),
(3, 'reem', 'Female', 23, 'Employee', 'Married', '$2y$10$UcKHl.NbknGkQ/Nhsl3N7.5VD1qgTYBQLVc/oPHgmWf'),
(4, 'maryam', 'Female', 43, 'Other', 'Married', '$2y$10$.Yk/bLHKG05qyyg5XrvPPum7eaGWrHwKYK2onHcvae7'),
(5, 'mohammed', 'Male', 50, 'Retired', 'Married', '$2y$10$jE2U2hrni19dTZlG.Iknm.i8K8kUIT32De7GLEK6jN3'),
(6, 'ali', 'Male', 30, 'Employee', 'Married', '$2y$10$rrIbp9XeDIMikEpgzCQH5OmsNwHzLkM.1E9z./Fveko'),
(7, 'shahad', 'Female', 21, 'Student', 'Single', '$2y$10$g1Ijzo7Ujlea645rF93bPeLcx1u6PhwwnuiuTsU7pHq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
