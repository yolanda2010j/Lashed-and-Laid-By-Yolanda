-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 02, 2026 at 02:58 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lashed_laid`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `service` varchar(255) NOT NULL,
  `lashes` varchar(50) DEFAULT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('Pending','Done') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `client_name`, `email`, `phone`, `service`, `lashes`, `date`, `time`, `total`, `status`, `created_at`) VALUES
(10, 'Yolanda Joyisa', 'nomfundo12@gmail.com', '0659519872', 'Two Styles Installation', 'Cat Eye Cluster Lashes', '2026-01-03', '13:57:00', 250.00, 'Done', '2026-01-02 12:27:09'),
(11, 'Yolanda Joyisa', 'nomfundo12@gmail.com', '0659519872', 'Two Styles Installation', 'Cat Eye Cluster Lashes', '2026-01-03', '13:57:00', 250.00, 'Done', '2026-01-02 12:35:48'),
(12, 'Nomfundo Ngcobo', 'nomfundo12@gmail.com', '0723660121', 'Two Styles Installation', 'Cat Eye Cluster Lashes', '2026-01-10', '00:00:15', 350.00, '', '2026-01-02 12:45:02');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('New','Responded') DEFAULT 'New',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `message`, `status`, `created_at`) VALUES
(1, 'Yolanda Joyisa', 'joyisayolanda25@gmail.com', '0659519872', 'Hi', 'Responded', '2026-01-02 11:50:01');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `image`) VALUES
(1, 'Basic Installation', 'Clean install(side or middle part)', 100.00, 'basic (1).jpeg'),
(2, 'Basic Installation with Edges', 'Clean install with edges(side part or middle part).', 150.00, 'basicEdges.jpeg'),
(3, 'One Style Installation', 'Any one style of your choice install.', 200.00, '1767346651_oneStyle.jpeg'),
(5, 'Two Styles Installation', 'Any two styles of your choice', 250.00, '1767346792_twoStyle.jpeg'),
(6, 'Classic Cluster Lashes', 'Same size length lashes.', 50.00, '1767346851_classic.jfif'),
(7, 'Cat Eye Cluster Lashes', 'Highest length on the outer eye to the shortest length on the inner eye.', 100.00, '1767347966_cateye.jfif');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `client_name`, `message`, `image`) VALUES
(1, 'Zoe Gumede', 'She said it was her first time installing someone and she ate me up. Loved it sm', 'zoe.jpeg'),
(2, 'Khanyo', 'I did my install somewhere else and they missed it up but she fixed it for me and damn it was clean.', 'khanyo.jpeg'),
(3, 'Yolanda Zondo', 'Loved my install so much😍😍', 'WhatsApp Video 2026-01-02 at 10.40.26.mp4');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
