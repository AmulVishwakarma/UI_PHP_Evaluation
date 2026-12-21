-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2026 at 06:28 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ev`
--
create database ev;
use ev;
-- --------------------------------------------------------

--
-- Table structure for table `charging_stations`
--

CREATE TABLE `charging_stations` (
  `station_name` varchar(50) DEFAULT NULL,
  `station_location` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `connector_type` varchar(50) DEFAULT NULL,
  `charging_power` int(11) DEFAULT NULL,
  `station_status` varchar(50) DEFAULT NULL,
  `technician_name` varchar(50) DEFAULT NULL,
  `technician_email` varchar(50) DEFAULT NULL,
  `Last_inspection_date` date DEFAULT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `charging_stations`
--

INSERT INTO `charging_stations` (`station_name`, `station_location`, `city`, `connector_type`, `charging_power`, `station_status`, `technician_name`, `technician_email`, `Last_inspection_date`, `id`) VALUES
('Mahanagar gas', 'borivali', 'Mumbai', 'abc', 20, 'open', 'henil', 'henil@gmail.com', '2026-12-04', 1),
('Mahanagar gas', 'borivali', 'Mumbai', 'abc', 20, 'open', 'varun', 'varun@gmail.com', '2026-12-02', 2);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `fullname` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `user_type` enum('Individual','Business') DEFAULT NULL,
  `preferred_vehicle` enum('Two Wheeler','Four Wheeler','Commercial') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `fullname`, `email`, `password`, `phone`, `dob`, `address`, `city`, `user_type`, `preferred_vehicle`) VALUES
(1, 'Amul', 'amul@gmail.com', '$2y$12$7TRKtA/ZT9IZYcZZWfFaBuDK9X1.fzxp2tZ3a0XrjBzr60yn2F6tO', '9793736037', '2006-12-26', 'Jogeshwari', 'Mumbai', 'Individual', 'Four Wheeler'),
(2, 'Tom', 'tom@gmail.com', '$2y$12$2d4nao30yECfmRipm72.Eus.ZrYRhR8oFPwxZbi465VSw7ir8UJ3q', '9793733535', '2006-07-11', 'borivali', 'Mumbai', 'Individual', 'Two Wheeler');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `charging_stations`
--
ALTER TABLE `charging_stations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `charging_stations`
--
ALTER TABLE `charging_stations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
