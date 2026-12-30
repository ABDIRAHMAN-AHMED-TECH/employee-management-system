-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2026 at 07:22 PM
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
-- Database: `ems_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `content`) VALUES
(1, 'Home', 'Welcome to the Employee Management System.'),
(2, 'About', 'This system helps manage employee records.'),
(3, 'Contact', 'PHONE: +252618990077\r\n\r\nEMAIL: waahenresturant754@gmail.com\r\n\r\nADDRESS: Mogadishu,Bodan,Bakraha\r\n\r\nOFFICE HOURS: Saturday - Thursday, 8:00 AM - 4:00 PM');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `name` varchar(50) NOT NULL,
  `value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`name`, `value`) VALUES
('footer', 'Employee Management System Project'),
('header', 'Employee Management System'),
('sidebar', 'Office hours: 8 AM to 4 PM');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `user_type` enum('admin','employee') NOT NULL DEFAULT 'employee',
  `status` enum('active','not active') NOT NULL DEFAULT 'active',
  `remember_token` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `sex`, `username`, `password`, `phone`, `email`, `profile_picture`, `user_type`, `status`, `remember_token`, `reset_token`, `reset_expires`) VALUES
(4, 'ABDIRAHAMN', 'AHMED', 'Male', 'ABDIRAHMANAHMED', '$2y$10$xzSLhu/CNxcV4BylH9fuX.j1Tah2ofHSzyMC.n5uxRJ5HlR.rMjo.', '0611861345', 'ahmedabdirahman328@gmail.com', 'uploads/user_6b3411d91561e.png', 'admin', 'active', NULL, NULL, NULL),
(5, 'cali', 'cali', 'Male', 'cali', '$2y$10$H7yl6DG7V3NHLYvi4bnuC.tGhKWQhuJxz1Zx0GzE687TfZd4zTC.i', '61998877', 'ahmedabdirahman765@gmail.com', 'uploads/user_6b3417a083ee0.png', 'employee', 'active', NULL, NULL, NULL),
(6, 'caasho', 'axmad', 'Male', 'caashoaxmad', '$2y$10$QzVAKpk7ihndR7VUPV2g8.FEjiCBbwlZ4vlLxYW3FXqr5t5MZqj2S', '61998877', 'ahmedabdirahman123@gmail.com', 'uploads/user_6b3540f397b3e.png', 'employee', 'active', NULL, NULL, NULL),
(7, 'cali', 'cali', 'Male', 'calicali', '$2y$10$vpTIvQDDLShCd6iguZhmIu9Aaf44hVALqnkeVb.9tW8uB26b48NlK', '61998877', 'ahmedabdirahman1234@gmail.com', 'uploads/user_6b3542e69eced.jpg', 'employee', 'active', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`name`);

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
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
