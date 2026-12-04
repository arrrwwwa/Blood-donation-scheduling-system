-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 04:18 PM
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
-- Database: `blood_donation`
--

-- --------------------------------------------------------

--
-- Table structure for table `blood_bank_centers`
--

CREATE TABLE `blood_bank_centers` (
  `user_id` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `type` enum('government','private') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blood_bank_centers`
--

INSERT INTO `blood_bank_centers` (`user_id`, `city_id`, `address`, `contact_no`, `type`) VALUES
(1, 1, 'helwan', '01111111111', 'government'),
(6, 3, 'somewhere in alex', '+201222222222', 'government');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int(11) NOT NULL,
  `donor_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `issued_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`) VALUES
(3, 'Alexandria'),
(1, 'Cairo'),
(2, 'Giza'),
(4, 'Mansora');

-- --------------------------------------------------------

--
-- Table structure for table `donation_types`
--

CREATE TABLE `donation_types` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `min_gap_days` int(11) NOT NULL,
  `medical_precautions` text NOT NULL,
  `required_sessions` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donation_types`
--

INSERT INTO `donation_types` (`id`, `name`, `min_gap_days`, `medical_precautions`, `required_sessions`) VALUES
(1, 'Plasma', 14, 'Drink extra water and eat a low-fat, protein-rich meal within 3 hours before donating (avoid fatty foods, which can interfere with testing). Donor must be well-hydrated and free of cold or flu symptoms. Avoid alcohol and heavy exercise for the remainder of the day.', 2),
(2, 'Whole Blood', 56, 'Donor must weigh at least 50 kg, have normal hemoglobin levels (at least 12.5 g/dL for women, 13.0 g/dL for men), and be free of fever, cold, or active infections. Eat an iron-rich meal and drink 500 mL of water before donating. Avoid heavy lifting, strenuous exercise, and smoking for the rest of the day', 2),
(3, 'Double Red Cells', 112, 'Donor must have healthy hemoglobin and iron levels and feel well on the day of donation. Hydrate well before and after the session, and avoid strenuous physical activity for 24 hours', 1),
(4, 'Platelets', 7, 'Do not take aspirin or NSAIDs (such as ibuprofen) for at least 48 hours prior to donation. Donor must meet minimum platelet count requirements and be free of active infections. Drink plenty of fluids beforehand and rest for 15 minutes after the apheresis session.', 4);

-- --------------------------------------------------------

--
-- Table structure for table `donors`
--

CREATE TABLE `donors` (
  `user_id` int(11) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `national_id` varchar(20) NOT NULL,
  `city_id` int(11) NOT NULL,
  `sessions_done` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donors`
--

INSERT INTO `donors` (`user_id`, `phone`, `national_id`, `city_id`, `sessions_done`) VALUES
(1, '01152993550', '30604586214789', 1, 0),
(2, '011657779635', '30605978564568', 1, 0),
(3, '01111111111', '30303030404040', 1, 0),
(4, '01111111112', '30303030404041', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `reservation_no` varchar(20) NOT NULL,
  `donor_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `scheduled_date` date NOT NULL,
  `status` enum('booked','completed','cancelled') NOT NULL DEFAULT 'booked'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `reservation_no`, `donor_id`, `center_id`, `type_id`, `scheduled_date`, `status`) VALUES
(1, 'RES-20261203-EE0C79', 1, 1, 1, '2026-12-10', 'booked'),
(2, 'RES-20261203-B14B08', 4, 1, 1, '2026-12-06', 'booked');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('donor','admin','center') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`) VALUES
(1, 'sarah samir', 'sara70648@gmail.com', 'sara70648@gmail.com', '$2y$12$HIAhNsaQ/dB2.etdtzupyOhw/WTnKBePFFGIGjevEkVyoGnBCe2mm', 'donor'),
(2, 'fiona', 'test@gmail.com', 'test@gmail.com', '$2y$12$IUU6iK98mjmBoyWqhqksdeQs4TcR6caa3.DZ0ZxCFNBCsVaGjSF3q', 'donor'),
(3, 'Arwa', 'arwa@gmail.com', 'arwa@gmail.com', '$2y$10$FhuRh7JM.I6WWEbtl9JBYOUOZoOI9SdZekvlB2cFWnarkIKlc3Y22', 'donor'),
(4, 'Ari', 'ari@gmail.com', 'ari@gmail.com', '$2y$10$2N3syocYeHvbfHDSkGeeKevre06iWEsn0jKcddD5RZJ4xd2BGdYnK', 'donor'),
(5, '', 'admin2', NULL, '$2y$10$WyF8Jn5kGsYJAGSpD.zHJuay56Nll1ubI7oLOT.bdRAjW60ZkE5qS', 'admin'),
(6, 'Alex bb', 'alexbank', NULL, '$2y$10$u1A/O6QpPLfQ/pPFSCZk/.gdMddpK9QaUXg045AKRodCjuCgDfoTa', 'center');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blood_bank_centers`
--
ALTER TABLE `blood_bank_centers`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `city_id` (`city_id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donor_id` (`donor_id`),
  ADD KEY `center_id` (`center_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `donation_types`
--
ALTER TABLE `donation_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `donors`
--
ALTER TABLE `donors`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `national_id` (`national_id`),
  ADD KEY `city_id` (`city_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reservation_no` (`reservation_no`),
  ADD KEY `donor_id` (`donor_id`),
  ADD KEY `center_id` (`center_id`),
  ADD KEY `type_id` (`type_id`);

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
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `donation_types`
--
ALTER TABLE `donation_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blood_bank_centers`
--
ALTER TABLE `blood_bank_centers`
  ADD CONSTRAINT `blood_bank_centers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blood_bank_centers_ibfk_2` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`);

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `certificates_ibfk_1` FOREIGN KEY (`donor_id`) REFERENCES `donors` (`user_id`),
  ADD CONSTRAINT `certificates_ibfk_2` FOREIGN KEY (`center_id`) REFERENCES `blood_bank_centers` (`user_id`);

--
-- Constraints for table `donors`
--
ALTER TABLE `donors`
  ADD CONSTRAINT `donors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `donors_ibfk_2` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`);

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`donor_id`) REFERENCES `donors` (`user_id`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`center_id`) REFERENCES `blood_bank_centers` (`user_id`),
  ADD CONSTRAINT `reservations_ibfk_3` FOREIGN KEY (`type_id`) REFERENCES `donation_types` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
