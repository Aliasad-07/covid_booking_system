-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2025 at 01:16 PM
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
-- Database: `covid_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `hospital_id` int(11) NOT NULL,
  `appointment_date` datetime NOT NULL,
  `status` enum('pending','approved','rejected','completed') DEFAULT 'pending',
  `test_result` enum('positive','negative','NA') DEFAULT 'NA',
  `vaccine_status` enum('dose_1_done','dose_2_done','pending') DEFAULT 'pending',
  `booked_at` datetime DEFAULT current_timestamp(),
  `service_type` varchar(50) NOT NULL,
  `service_details` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_id`, `hospital_id`, `appointment_date`, `status`, `test_result`, `vaccine_status`, `booked_at`, `service_type`, `service_details`, `amount`) VALUES
(41, 22, 6, '2025-11-03 00:00:00', 'pending', 'NA', 'pending', '2025-11-02 14:52:01', 'Testing', 'COVID Testing', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `daily_token_tracker`
--

CREATE TABLE `daily_token_tracker` (
  `id` int(11) NOT NULL,
  `current_token` int(11) NOT NULL DEFAULT 0,
  `last_reset_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daily_token_tracker`
--

INSERT INTO `daily_token_tracker` (`id`, `current_token`, `last_reset_date`) VALUES
(1, 1, '2025-11-02');

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `hospital_id` int(11) NOT NULL,
  `hospital_name` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `testing_price` decimal(10,2) DEFAULT 0.00,
  `is_approved` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `deactivated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`hospital_id`, `hospital_name`, `email`, `mobile`, `password`, `address`, `testing_price`, `is_approved`, `created_at`, `is_active`, `deactivated_at`) VALUES
(6, 'Saifee', 'shayan.shahid9@gmail.com', '03432638052', '$2y$10$QxJkAEFAuJY9Og6tSoSl0.LjYpVFuiAlUWdnpLP.vtwKhhldiqphO', 'Orangi Sector 14 D, مومن آباد ٹاؤن, ضلع اورنگی, کراچی ڈویژن, 75890, پاکستان', 0.00, 1, '2025-10-12 19:48:35', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hospital_vaccine_stock`
--

CREATE TABLE `hospital_vaccine_stock` (
  `stock_id` int(11) NOT NULL,
  `hospital_id` int(11) NOT NULL,
  `vaccine_id` int(11) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `price_per_dose` decimal(10,2) NOT NULL DEFAULT 0.00,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospital_vaccine_stock`
--

INSERT INTO `hospital_vaccine_stock` (`stock_id`, `hospital_id`, `vaccine_id`, `stock_quantity`, `price_per_dose`, `updated_at`) VALUES
(10, 6, 8, 125, 6000.00, '2025-10-12 14:50:55'),
(11, 6, 9, 559, 2500.00, '2025-10-12 14:51:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `user_type` enum('admin','patient') NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `deactivated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `mobile`, `password`, `address`, `user_type`, `created_at`, `is_active`, `deactivated_at`) VALUES
(5, 'Shahid', '', '03332309063', '$2y$10$Yua8Evi7.is9LFSyp.1O2upFGctjEAUZBWfNooTHQxRIVbWDn8AMS', '14 H', 'admin', '2025-10-03 19:02:53', 1, NULL),
(21, 'Shayan', 'shayankhan559955@gmail.com', '03310224219', '$2y$10$kURfLogAJMVut8GipTKNyuJZgbz7oBuEREUZcqMK4dHZ48fUSy.h.', 'FB Area Block 1, گلبرگ ٹاؤن, ضلع ناظم آباد, کراچی ڈویژن, 75900, پاکستان', 'patient', '2025-10-12 19:46:32', 1, NULL),
(22, 'Samreen', 'samreenshahid1023@gmail.com', '03432638059', '$2y$10$rgVt0ee6fexS/TBWeF7P9.nVHR8NOhXmWiDAmgBhKb8kYpnV/PheK', 'Orangi Sector 14 D, مومن آباد ٹاؤن, ضلع اورنگی, کراچی ڈویژن, 75890, پاکستان', 'patient', '2025-10-31 20:20:34', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vaccines`
--

CREATE TABLE `vaccines` (
  `vaccine_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccines`
--

INSERT INTO `vaccines` (`vaccine_id`, `name`, `created_at`) VALUES
(8, 'Pfizer–BioNTech', '2025-10-12 14:45:14'),
(9, 'Sinopharm (BBIBP-CorV)', '2025-10-12 14:45:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `hospital_id` (`hospital_id`);

--
-- Indexes for table `daily_token_tracker`
--
ALTER TABLE `daily_token_tracker`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`hospital_id`),
  ADD UNIQUE KEY `mobile` (`mobile`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `hospital_vaccine_stock`
--
ALTER TABLE `hospital_vaccine_stock`
  ADD PRIMARY KEY (`stock_id`),
  ADD UNIQUE KEY `unique_stock` (`hospital_id`,`vaccine_id`),
  ADD KEY `vaccine_id` (`vaccine_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `mobile` (`mobile`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vaccines`
--
ALTER TABLE `vaccines`
  ADD PRIMARY KEY (`vaccine_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `hospital_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `hospital_vaccine_stock`
--
ALTER TABLE `hospital_vaccine_stock`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `vaccines`
--
ALTER TABLE `vaccines`
  MODIFY `vaccine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`hospital_id`);

--
-- Constraints for table `hospital_vaccine_stock`
--
ALTER TABLE `hospital_vaccine_stock`
  ADD CONSTRAINT `hospital_vaccine_stock_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`hospital_id`),
  ADD CONSTRAINT `hospital_vaccine_stock_ibfk_2` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`vaccine_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
