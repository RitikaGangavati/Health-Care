-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 13, 2026 at 10:04 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ci_practice`
--

-- --------------------------------------------------------

--
-- Table structure for table `camp_events`
--

CREATE TABLE `camp_events` (
  `id` int(11) NOT NULL,
  `camp_type_id` int(11) NOT NULL,
  `camp_date` date DEFAULT NULL,
  `district_id` int(200) DEFAULT NULL,
  `locations` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `camp_events`
--

INSERT INTO `camp_events` (`id`, `camp_type_id`, `camp_date`, `district_id`, `locations`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-01-22', 1, 'Oil Factory', 1, '2026-01-28 05:51:34', '2026-01-28 05:51:34'),
(2, 2, '2026-01-26', 2, 'Hospital area ', 1, '2026-01-28 05:51:34', '2026-01-28 05:51:34'),
(3, 3, '2026-01-31', 2, 'Oil Factory', 1, '2026-01-28 05:51:34', '2026-01-28 05:51:34'),
(4, 5, '2026-01-26', 1, 'Road Construction', 1, '2026-01-28 05:51:34', '2026-01-28 05:51:34'),
(5, 3, '2026-02-01', 2, 'industrial area', 1, '2026-01-28 02:11:09', '2026-01-28 02:11:09'),
(6, 3, '2026-02-06', 1, 'industrial area', 1, '2026-01-28 04:09:31', '2026-01-28 04:09:31'),
(7, 2, '2026-02-08', 2, 'Building construct', 1, '2026-01-30 02:00:08', '2026-01-30 02:00:08'),
(8, 4, '2026-01-31', 1, 'Building construct', 1, '2026-01-30 02:02:30', '2026-01-30 02:02:30'),
(9, 1, '2026-02-04', 1, 'industrial area', 1, '2026-01-30 02:29:25', '2026-01-30 02:29:25'),
(10, 4, '2026-02-20', 1, 'Building construct', 1, '2026-01-30 05:12:42', '2026-01-30 05:12:42'),
(11, 8, '2026-02-10', 2, 'Building construct', 1, '2026-02-02 00:42:03', '2026-02-02 00:42:03');

-- --------------------------------------------------------

--
-- Table structure for table `camp_types`
--

CREATE TABLE `camp_types` (
  `id` int(11) NOT NULL,
  `camp_name` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `camp_types`
--

INSERT INTO `camp_types` (`id`, `camp_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'General Screening', 1, '2026-01-21 10:14:05', '0000-00-00 00:00:00'),
(2, 'Lab Screening', 1, '2026-01-21 10:26:01', '0000-00-00 00:00:00'),
(3, 'Specialty Camp', 1, '2026-01-21 10:26:19', '0000-00-00 00:00:00'),
(4, 'Awareness Camp', 1, '2026-01-21 10:26:19', '0000-00-00 00:00:00'),
(5, 'Follow-up Camp', 1, '2026-01-21 10:26:19', '0000-00-00 00:00:00'),
(6, 'Registration Camp', 0, '2026-01-21 10:26:19', '0000-00-00 00:00:00'),
(7, 'X-rayy', 1, '2026-01-29 07:45:29', '2026-01-29 07:45:41'),
(8, 'jik', 1, '2026-01-29 07:59:34', '0000-00-00 00:00:00'),
(9, 'Skin ', 1, '2026-01-29 08:00:30', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `city_name` text DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `city_name`, `state_id`, `country_id`, `status`) VALUES
(1, 'Vijayapur', 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` int(11) NOT NULL,
  `country_name` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `country_name`, `status`) VALUES
(1, 'India', 1);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `dept_name` varchar(200) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `dept_name`, `status`) VALUES
(1, 'UI', 1);

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` int(11) NOT NULL,
  `district_name` varchar(100) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `districts`
--

INSERT INTO `districts` (`id`, `district_name`, `status`, `created_at`) VALUES
(1, 'vijayapur', 1, '2026-01-20 07:02:06'),
(2, 'Bagalkot', 1, '2026-01-20 07:11:08'),
(3, 'Hublii', 0, '2026-01-20 11:02:08');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` text DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `name`, `email`, `dept_id`, `country_id`, `state_id`, `city_id`, `status`) VALUES
(1, 'Djj', 'dj@gmail.com', 1, 1, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `uhid` varchar(30) NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `dob` date DEFAULT NULL,
  `age` int(3) DEFAULT NULL,
  `gender` varchar(100) DEFAULT NULL,
  `mobile` varchar(12) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `uhid`, `patient_name`, `dob`, `age`, `gender`, `mobile`, `district_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'MMU-2026-000001', 'yuki', NULL, 24, 'male', '2387560453', 1, 1, '2026-01-21 08:07:40', '2026-02-03 12:28:49'),
(2, 'MMU-2026-000002', 'Ritzz', NULL, 24, 'female', '2387560444', 1, 1, '2026-01-21 08:10:24', '2026-01-21 08:10:24'),
(3, 'MMU-2026-000003', 'ria', NULL, 30, 'female', '5989892345', 1, 1, '2026-01-21 09:47:23', '2026-01-21 09:47:23'),
(4, 'MMU-2026-000004', 'mika', NULL, 18, 'female', '5989992345', 2, 0, '2026-01-21 10:16:32', '2026-01-21 10:21:37'),
(5, 'MMU-2026-000005', 'svsf1', NULL, 49, 'male', '5779992345', 2, 1, '2026-01-22 06:03:17', '2026-01-22 06:03:17'),
(6, 'MMU-2026-000006', 'Dela', NULL, 34, 'female', '7795024638', 2, 1, '2026-01-28 07:42:05', '2026-01-28 07:42:05'),
(7, 'MMU-2026-000007', 'kyo', NULL, 29, 'male', '8319012197', 1, 1, '2026-01-28 09:40:43', '2026-01-28 09:40:43'),
(8, 'MMU-2026-000008', 'kira', NULL, 30, 'male', '3426568794', 1, 1, '2026-01-30 07:30:31', '2026-01-30 07:30:45'),
(9, 'MMU-2026-000009', 'otoko', NULL, 28, 'female', '2388549324', 2, 1, '2026-01-30 07:33:15', '2026-01-30 07:34:17'),
(10, 'MMU-2026-000010', 'suj', NULL, 40, 'male', '2388544424', 1, 1, '2026-01-30 07:59:56', '2026-01-30 07:59:56'),
(11, 'MMU-2026-000011', 'otama', NULL, 30, 'female', '5776592345', 1, 1, '2026-01-30 10:43:05', '2026-01-30 10:43:05'),
(12, 'MMU-2026-000012', 'kirn', NULL, 40, 'male', '9388543324', 2, 1, '2026-02-02 06:12:34', '2026-02-02 06:12:34');

-- --------------------------------------------------------

--
-- Table structure for table `patient_visits`
--

CREATE TABLE `patient_visits` (
  `id` int(11) NOT NULL,
  `visit_no` varchar(30) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `camp_event_id` int(11) NOT NULL,
  `visit_date` date NOT NULL,
  `status` enum('pending','completed') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_visits`
--

INSERT INTO `patient_visits` (`id`, `visit_no`, `patient_id`, `camp_event_id`, `visit_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'UPH-2026-001', 1, 1, '2026-01-10', 'completed', '2026-01-22 15:10:22', '2026-01-22 15:10:22'),
(2, 'UPH-2026-002', 2, 1, '2026-01-10', 'completed', '2026-01-22 15:10:50', '2026-01-22 15:10:50'),
(3, 'UPH-2026-003', 7, 6, '2026-01-28', 'completed', '2026-01-28 09:40:43', '2026-01-28 09:40:43'),
(4, 'UPH-2026-004', 8, 7, '2026-01-30', 'completed', '2026-01-30 07:30:31', '2026-01-30 07:30:31'),
(5, 'UPH-2026-005', 9, 8, '2026-01-30', 'completed', '2026-01-30 07:33:15', '2026-01-30 07:33:15'),
(6, 'UPH-2026-006', 10, 9, '2026-01-30', 'completed', '2026-01-30 07:59:56', '2026-01-30 07:59:56'),
(7, 'UPH-2026-007', 11, 10, '2026-01-30', 'completed', '2026-01-30 10:43:05', '2026-01-30 10:43:05'),
(8, 'UPH-2026-008', 12, 11, '2026-02-02', 'completed', '2026-02-02 06:12:34', '2026-02-02 06:12:34');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(100) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `status`) VALUES
(1, 'admin', 1),
(2, 'staff', 1),
(3, 'user', 1);

-- --------------------------------------------------------

--
-- Table structure for table `screening_general`
--

CREATE TABLE `screening_general` (
  `id` int(11) NOT NULL,
  `patient_visit_id` int(11) NOT NULL,
  `height_cm` decimal(5,2) DEFAULT NULL,
  `weight_kg` decimal(5,2) DEFAULT NULL,
  `bp` varchar(10) DEFAULT NULL,
  `pulse` int(11) DEFAULT NULL,
  `oxygen_saturation` decimal(10,0) DEFAULT NULL,
  `bmi` decimal(10,4) DEFAULT NULL,
  `temperature` decimal(4,1) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `screening_general`
--

INSERT INTO `screening_general` (`id`, `patient_visit_id`, `height_cm`, `weight_kg`, `bp`, `pulse`, `oxygen_saturation`, `bmi`, `temperature`, `created_at`, `updated_at`) VALUES
(1, 1, 167.00, 78.00, '120/80', 78, 98, 24.0000, 35.0, '2026-01-27 16:58:24', '2026-01-27 16:58:24'),
(2, 2, 150.00, 65.00, '110/70', 76, 97, 28.0000, 36.0, '2026-01-27 16:58:24', '2026-01-27 16:58:24'),
(3, 5, 150.00, 60.00, '110/80', 12, 24, 27.0000, 22.0, '2026-01-30 07:36:56', '2026-01-30 07:36:56'),
(4, 6, 149.00, 60.00, '120/80', 80, 99, 27.0000, 47.0, '2026-01-30 08:05:37', '2026-01-30 08:05:37'),
(5, 7, 150.00, 58.00, '120/80', 80, 99, 25.7800, 35.0, '2026-01-30 10:43:31', '2026-01-30 11:31:25');

-- --------------------------------------------------------

--
-- Table structure for table `screening_lab`
--

CREATE TABLE `screening_lab` (
  `id` int(11) NOT NULL,
  `patient_visit_id` int(11) NOT NULL,
  `hemoglobin` decimal(5,2) DEFAULT NULL,
  `blood_sugar` decimal(6,2) DEFAULT NULL,
  `hba1c` decimal(4,2) DEFAULT NULL,
  `urine_routine` varchar(20) DEFAULT NULL,
  `wbc_count` int(11) DEFAULT NULL,
  `platelet_count` decimal(6,2) DEFAULT NULL,
  `ecg` varchar(20) DEFAULT NULL,
  `chest_xray` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `screening_lab`
--

INSERT INTO `screening_lab` (`id`, `patient_visit_id`, `hemoglobin`, `blood_sugar`, `hba1c`, `urine_routine`, `wbc_count`, `platelet_count`, `ecg`, `chest_xray`, `created_at`, `updated_at`) VALUES
(1, 1, 14.30, 135.00, 5.40, 'abnormal', 7200, 2.80, 'normal', 'normal', '2026-01-27 17:41:16', '2026-01-27 17:41:16'),
(2, 2, 14.80, 155.00, 6.60, 'normal', 8200, 3.20, 'normal', 'abnormal', '2026-01-27 17:41:16', '2026-01-27 17:41:16'),
(3, 7, 14.40, 35.00, 34.00, 'Abnormal', 33333, 9999.99, 'Normal', 'Not Required', '2026-01-30 11:33:29', '2026-01-30 11:47:18');

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` int(11) NOT NULL,
  `state_name` text DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `state_name`, `country_id`, `status`) VALUES
(1, 'Karnataka', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` text NOT NULL,
  `role_id` int(11) NOT NULL,
  `photo` text DEFAULT NULL,
  `reset_otp` text DEFAULT NULL,
  `otp_expire` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role_id`, `photo`, `reset_otp`, `otp_expire`, `created_at`, `status`) VALUES
(1, 'rituu', 'ritu@gmail.com', 'Vision', 1, NULL, NULL, NULL, NULL, 1),
(2, 'ritu', 'ritika.gangavati@visionvyas.in', '$2y$10$XTsWGEA/DfvNgYa0fm6jSehyZNM6yh/V2VY6O1ArHm3unun0obTmq', 1, NULL, NULL, NULL, NULL, 1),
(3, 'mikey ', 'mikey@gmail.com', '$2y$10$5bq2OhqYw4ZDWg.yz7GldOPJcnN7I533K74HV.mh8VWyDwk1BdAMO', 3, NULL, NULL, NULL, NULL, 1),
(4, 'mikey ', 'mikey@gmail.com', '$2y$10$oxXpOEXWDPavBwEbzghPy.Zfpl5xGRzSYyO0hozHQBHxIP5CUWG36', 3, NULL, NULL, NULL, NULL, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `camp_events`
--
ALTER TABLE `camp_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `camp_types`
--
ALTER TABLE `camp_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uhid` (`uhid`);

--
-- Indexes for table `patient_visits`
--
ALTER TABLE `patient_visits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `visit_no` (`visit_no`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `camp_event_id` (`camp_event_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `screening_general`
--
ALTER TABLE `screening_general`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_visit_id` (`patient_visit_id`);

--
-- Indexes for table `screening_lab`
--
ALTER TABLE `screening_lab`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_visit_id` (`patient_visit_id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `camp_events`
--
ALTER TABLE `camp_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `camp_types`
--
ALTER TABLE `camp_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `patient_visits`
--
ALTER TABLE `patient_visits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `screening_general`
--
ALTER TABLE `screening_general`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `screening_lab`
--
ALTER TABLE `screening_lab`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `patient_visits`
--
ALTER TABLE `patient_visits`
  ADD CONSTRAINT `patient_visits_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `patient_visits_ibfk_2` FOREIGN KEY (`camp_event_id`) REFERENCES `camp_events` (`id`);

--
-- Constraints for table `screening_general`
--
ALTER TABLE `screening_general`
  ADD CONSTRAINT `screening_general_ibfk_1` FOREIGN KEY (`patient_visit_id`) REFERENCES `patient_visits` (`id`);

--
-- Constraints for table `screening_lab`
--
ALTER TABLE `screening_lab`
  ADD CONSTRAINT `screening_lab_ibfk_1` FOREIGN KEY (`patient_visit_id`) REFERENCES `patient_visits` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
