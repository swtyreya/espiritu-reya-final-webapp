-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2025 at 02:43 AM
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
-- Database: `veterinary_management_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `entity` varchar(100) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `timestamp` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`log_id`, `user_id`, `action`, `entity`, `entity_id`, `timestamp`) VALUES
(1, 2, 'Added vaccination record for Buddy', 'vaccinations', 1, '2025-10-14 12:10:12'),
(2, 2, 'Recorded treatment for Choco', 'treatments', 1, '2025-10-14 12:10:12'),
(4, 7, 'Deleted user \'Juan Dela Cruz\' (Role: ) by Reirei Laya', 'users', 4, '2025-10-21 12:09:09'),
(5, 7, 'Updated user ID #1', 'system', NULL, '2025-10-21 12:11:45'),
(7, 7, 'Updated appointment #2 (Status: cancelled)}', NULL, NULL, '2025-10-21 20:30:42'),
(8, 7, 'Updated pet record \'Buddy\' (Species: Dog)', NULL, NULL, '2025-10-21 21:30:58'),
(10, 7, 'Updated pet record \'Buddy\': Sex from \'Female\' to \'Male\' by Reirei Laya', 'admin', NULL, '2025-10-21 21:59:03'),
(11, 7, 'Updated pet record \'Buddy\': Sex from \'Male\' to \'Female\' by Reirei Laya', 'admin', NULL, '2025-10-21 22:04:16'),
(12, 7, 'Updated pet record \'Buddy\': Pet name from \'Buddy\' to \'Brownie\' by Reirei Laya', 'admin', NULL, '2025-10-21 22:07:08'),
(13, 7, 'Updated pet record \'Brownie\': Sex from \'Female\' to \'Male\' by Reirei Laya', 'admin', NULL, '2025-10-21 22:07:19'),
(14, 7, 'Deleted pet record \'Brownie\' (Species: Dog)', NULL, NULL, '2025-10-21 22:07:45'),
(15, 7, 'Updated vaccination for pet \'Buddy\' → Vaccine: \'Anti-Rabies\', Status: \'Up to Date\', Next Due: 2026-02-15', 'admin', NULL, '2025-10-22 09:59:29'),
(16, 7, 'Updated vaccination for pet \'Buddy\' → Vaccine: \'Anti-Rabies\', Status: \'Up to Date\', Next Due: 2026-02-15', 'admin', NULL, '2025-10-22 10:01:05'),
(17, 7, 'Updated vaccination record for \'Buddy\'. Changes: Notes updated', 'admin', NULL, '2025-10-22 10:17:54'),
(18, 7, 'Updated vaccination record for \'Buddy\'. Changes: Notes updated', 'vaccinations', 2, '2025-10-22 10:39:20'),
(19, 7, 'Updated vaccination record for \'Buddy\'. Changes: Notes updated', 'vaccinations', 2, '2025-10-22 14:43:54'),
(20, 7, 'Updated vaccination record for \'Buddy\'. Changes: Notes updated', 'vaccinations', 2, '2025-10-22 16:30:42'),
(21, 7, 'Updated appointment #2 (Status: completed)}', NULL, NULL, '2025-10-23 13:58:56'),
(22, 9, 'Updated vaccination for \'Buddy\'. Changes: Vaccine changed from \'Anti-Rabies\' to \'Extended Dog Vaccine\'', 'vaccinations', 2, '2025-10-24 01:40:00'),
(23, 9, 'Updated treatment record for \'Buddy\': Treatment Date updated; Next Visit updated', 'treatments', 2, '2025-10-24 22:37:36'),
(24, 9, 'Updated treatment record for \'Buddyy\': Treatment Date updated; Next Visit updated', 'treatments', 2, '2025-10-24 22:39:55'),
(25, 9, 'Added treatment \'Surgery\' for pet \'Mochi\'', 'treatments', 3, '2025-10-24 23:20:13'),
(26, 14, 'User scheduled new appointment (ID: 4)', 'appointments', 4, '2025-10-26 11:13:34'),
(27, 14, 'User added new pet \'Purple\'', 'pets', 19, '2025-10-26 20:38:01'),
(28, 14, 'User scheduled new appointment (ID: 5)', 'appointments', 5, '2025-10-26 20:39:14'),
(29, 14, 'User updated their profile information', 'users', 14, '2025-10-26 20:57:10'),
(30, 7, 'Deleted user \'Maria Santos\' (Role: ) by Reirei Laya', 'users', 3, '2025-10-27 13:52:19'),
(31, 7, 'Updated appointment #4 (Status: completed)}', NULL, NULL, '2025-10-27 13:53:38'),
(32, 9, 'Added treatment \'Check up\' for pet \'Purple\'', 'treatments', 4, '2025-10-27 13:58:20'),
(33, 9, 'Updated treatment record for \'Purple\': Diagnosis updated; Treatment Date updated; Next Visit updated', 'treatments', 4, '2025-10-27 13:58:42'),
(34, 9, 'Updated vaccination for \'Buddy\'. Changes: Vaccine changed from \'Extended Dog Vaccine\' to \'Canine Parvovirus\'', 'vaccinations', 2, '2025-10-27 13:59:11'),
(35, 7, 'Admin updated user ID 7', 'users', 7, '2025-10-27 18:39:29'),
(36, 7, 'Admin updated user ID 7', 'users', 7, '2025-10-27 18:43:05'),
(37, 7, 'Admin updated user ID 15', 'users', 15, '2025-10-27 18:48:03'),
(38, 7, 'Admin updated user ID 15', 'users', 15, '2025-10-27 18:48:43'),
(39, 7, 'Admin updated user ID 7', 'users', 7, '2025-10-27 18:53:44'),
(40, 7, 'Deleted user \'Reya Espiritu\' (Role: ) by Reirei Laya', 'users', 5, '2025-10-27 18:54:14'),
(41, 14, 'User cancelled appointment ID 1', 'appointments', 1, '2025-10-28 09:13:29'),
(42, 14, 'User added new pet \'Fendi\'', 'pets', 20, '2025-10-28 09:14:54'),
(43, 7, 'Admin updated user ID 6', 'users', 6, '2025-10-28 10:50:32'),
(44, 9, 'Updated vaccination for \'Buddy\'. Changes: Vaccine changed from \'Canine Parvovirus\' to \'Extended Dog Vaccine\'', 'vaccinations', 2, '2025-10-28 10:52:23');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `treatment_id` int(11) DEFAULT NULL,
  `appointment_date` datetime NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `status` enum('scheduled','completed','cancelled') DEFAULT 'scheduled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `owner_id`, `treatment_id`, `appointment_date`, `reason`, `status`, `created_at`) VALUES
(1, 14, 4, '2025-10-20 09:00:00', 'Annual Check-up', 'cancelled', '2025-10-14 04:09:02'),
(2, 14, 3, '2025-10-22 14:00:00', 'Rabies Vaccination', 'completed', '2025-10-14 04:09:02'),
(4, 14, 4, '2025-10-28 11:13:00', 'Check-up', 'completed', '2025-10-26 03:13:34'),
(5, 14, 2, '2025-10-30 08:29:00', 'Vaccination', 'scheduled', '2025-10-26 12:39:14');

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `pet_name` varchar(120) NOT NULL,
  `species` varchar(50) NOT NULL,
  `breed` varchar(80) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `sex` enum('Male','Female','Unknown') DEFAULT 'Unknown',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id`, `owner_id`, `pet_name`, `species`, `breed`, `birth_date`, `sex`, `notes`, `created_at`) VALUES
(1, 14, 'Buddy', 'Dog', 'Labrador Retriever', '2020-02-10', 'Male', 'Friendly and energetic.', '2025-10-14 04:08:35'),
(2, 14, 'Mochi', 'Cat', 'Persian', '2021-07-12', 'Female', 'Allergic to chicken.', '2025-10-14 04:08:35'),
(19, 14, 'Purple', 'Cat', 'Puskal', '2023-01-20', 'Male', 'He is white with blue eyes', '2025-10-26 12:38:01'),
(20, 14, 'Fendi', 'Cat', 'America ShortHair', '2022-10-03', 'Male', 'He is so sweet.', '2025-10-28 01:14:54');

-- --------------------------------------------------------

--
-- Table structure for table `treatments`
--

CREATE TABLE `treatments` (
  `id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `vet_id` int(11) DEFAULT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `treatment_type` varchar(100) NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `treatment` text DEFAULT NULL,
  `medication` text DEFAULT NULL,
  `treatment_date` datetime DEFAULT current_timestamp(),
  `next_visit` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `treatments`
--

INSERT INTO `treatments` (`id`, `pet_id`, `vet_id`, `appointment_id`, `treatment_type`, `diagnosis`, `treatment`, `medication`, `treatment_date`, `next_visit`) VALUES
(2, 1, 2, 1, 'Illness', 'Mild fever', 'Temperature check and hydration therapy', 'Paracetamol (Vet dosage)', '2025-09-15 09:00:00', '2025-10-31 08:00:00'),
(3, 2, 9, NULL, 'Surgery', 'Injury', 'It will take 2 days.', 'Biogesic', '2025-10-24 23:19:00', '2025-10-31 23:20:00'),
(4, 19, 9, NULL, 'Check up', 'Mild Fever', 'check up and give medicine.', 'Paracetamol (Vet dosage)', '2025-10-28 14:00:00', '2025-10-29 14:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstName` varchar(120) NOT NULL,
  `lastName` varchar(120) DEFAULT NULL,
  `midInitial` varchar(10) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','staff','admin') NOT NULL DEFAULT 'user',
  `contact_number` varchar(30) DEFAULT NULL,
  `house_no` varchar(50) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstName`, `lastName`, `midInitial`, `email`, `password`, `role`, `contact_number`, `house_no`, `street`, `barangay`, `city`, `province`, `created_at`) VALUES
(1, 'Janelle', 'Fajardo', 'M', 'admin@ilovevet.com', '$2y$10$GQ9pSaS4suKNkd4fe4v8zuRYKHXq48onZ3qK2fSkeC.qQ65zhtl0m', 'staff', '09865437654', '077', 'Lorenzo', 'Communal', 'Calapan City', 'Oriental Mindoro', '2025-10-14 04:03:17'),
(2, 'Dr. John Vet', 'De Torres', '0', 'vet@ilovevet.com', 'vet123', 'staff', '09234678475', NULL, NULL, NULL, NULL, NULL, '2025-10-14 04:03:17'),
(6, 'Jeric', 'Laya', 'R', 'jericrlaya@gmail.com', '$2y$10$hQutF5OR62EwKutKzre4I.u0gXNnQsTB3/2NWZRjoUrOg9lu674Nu', 'staff', '09879865476', '028', 'Rizal', 'Gulod', 'Calapan City', 'Oriental Mindoro', '2025-10-18 05:17:32'),
(7, 'Reirei', 'Laya', 'C', 'espiritureya@gmail.com', '$2y$10$vYWe.mBlH3AMsG150lZNK.XiWRW.i8Jn2FbOfJDuhpbGIBaAlAW0K', 'admin', '09270576316', '028', 'Rizal', 'Batino', 'Calapan City', 'Oriental Mindoro', '2025-10-19 17:16:27'),
(8, 'Pollene', 'De Chavez', 'M', 'dechavezpollene@gmail.com', '$2y$10$Zy0DtDbAA345qiZ.4MUtxOKGZdYv6vas7XmXxf1M5Rc9coN/2Kb2C', 'staff', '09067107405', '123', 'Dalig', 'Batino', 'Calapan City', 'Oriental Mindoro', '2025-10-20 01:13:51'),
(9, 'Irish', 'Villanueva', 'A', 'villanuevairish@gmail.com', '$2y$10$bk1/HJTCBlLmL0/mo4eq0u0jRffxP7UOWeoRLPCPQCagJ4DxcsXOu', 'staff', '09660445035', '012', 'Silangan', 'Gulod', 'Calapan City', 'Oriental Mindoro', '2025-10-20 06:59:25'),
(14, 'Irish', 'Caro', 'R', 'caroirish@gmail.com', '$2y$10$dmj7hW9pwW//55YpQCMkBO3CFw4WT9A.SbX2QqRMuS.9OMvWd535q', 'user', '09654187654', '099', 'Bulalo', 'Balite', 'Calapan City', 'Oriental Mindoro', '2025-10-20 08:20:24'),
(15, 'Trisha', 'Sapeda', 'D', 'shamae@gmail.com', '$2y$10$tbItkbeLNDin5F2YlegBauUquerspWUp2cddNpiyOHqy/carSZUDa', 'user', '09973526296', '002', 'Cavite', 'Bucayao', 'Calapan City', 'Oriental Mindoro', '2025-10-27 10:47:05'),
(16, 'Alexa', 'Bernal', 'L', 'alexa@gmail.com', '$2y$10$R4ilqtjaoAPg1WkrdQjisO2myVwyCrAl.PiXM5YU7nLMcY4zgL0ri', 'user', '09765243216', '111', 'Centro', 'Lumangbayan', 'Calapan City', 'Oriental Mindoro', '2025-10-27 10:55:53');

-- --------------------------------------------------------

--
-- Table structure for table `vaccinations`
--

CREATE TABLE `vaccinations` (
  `id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `vaccine_type_id` int(11) NOT NULL,
  `date_administered` date NOT NULL,
  `next_due_date` date DEFAULT NULL,
  `administered_by` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccinations`
--

INSERT INTO `vaccinations` (`id`, `pet_id`, `vaccine_type_id`, `date_administered`, `next_due_date`, `administered_by`, `notes`, `created_at`) VALUES
(1, 1, 1, '2025-01-10', '2026-01-10', 2, 'No side effects observed.', '2025-10-14 04:09:33'),
(2, 1, 18, '2025-02-15', '2026-02-15', 2, 'Mild fever for one day.', '2025-10-14 04:09:33');

-- --------------------------------------------------------

--
-- Table structure for table `vaccine_types`
--

CREATE TABLE `vaccine_types` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccine_types`
--

INSERT INTO `vaccine_types` (`id`, `name`, `description`) VALUES
(1, 'Anti-Rabies', 'Protects cats from feline distemper virus.'),
(2, 'Feline Distemper', 'Protects cats from feline distemper virus.'),
(3, 'Canine Parvovirus', 'Prevents parvovirus infection in dogs.'),
(12, 'Parainfluenza Vaccine', 'Protects animals from respiratory infections caused by the parainfluenza virus.'),
(13, 'Canine Distemper', 'Protects dogs from serious diseases like distemper, parvovirus, canine hepatitis, and parainfluenza.'),
(14, 'Leptospirosis Vaccine', 'Prevents infections caused by Leptospira bacteria that can harm the liver and kidneys of dogs.'),
(15, 'Calicivirus', 'Core vaccine for cats that prevents panleukopenia, calicivirus, and feline herpesvirus infections.'),
(16, 'Bordetella Vaccine', 'Prevents kennel cough and respiratory infections caused by Bordetella bronchiseptica in dogs.'),
(17, '(FeLV) Vaccine', 'Protects cats against feline leukemia virus, which weakens the immune system and increases disease risk.'),
(18, 'Extended Dog Vaccine', 'Extended protection for dogs against multiple viral and bacterial infections beyond core vaccines.'),
(19, 'Extended Cat Vaccine', 'Provides broader protection for cats against additional common viral diseases.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `fk_activity_user` (`user_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`),
  ADD KEY `appointment_date` (`appointment_date`),
  ADD KEY `fk_appointment_treatment` (`treatment_id`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `treatments`
--
ALTER TABLE `treatments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_treatment_pet` (`pet_id`),
  ADD KEY `fk_treatment_vet` (`vet_id`),
  ADD KEY `fk_treatment_appointment` (`appointment_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vaccinations`
--
ALTER TABLE `vaccinations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pet_id` (`pet_id`),
  ADD KEY `vaccine_type_id` (`vaccine_type_id`),
  ADD KEY `administered_by` (`administered_by`),
  ADD KEY `next_due_date` (`next_due_date`);

--
-- Indexes for table `vaccine_types`
--
ALTER TABLE `vaccine_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `treatments`
--
ALTER TABLE `treatments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `vaccinations`
--
ALTER TABLE `vaccinations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vaccine_types`
--
ALTER TABLE `vaccine_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_activity_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_appointment_treatment` FOREIGN KEY (`treatment_id`) REFERENCES `treatments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `pets`
--
ALTER TABLE `pets`
  ADD CONSTRAINT `pets_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `treatments`
--
ALTER TABLE `treatments`
  ADD CONSTRAINT `fk_treatment_appointment` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_treatment_pet` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_treatment_vet` FOREIGN KEY (`vet_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `vaccinations`
--
ALTER TABLE `vaccinations`
  ADD CONSTRAINT `vaccinations_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vaccinations_ibfk_2` FOREIGN KEY (`vaccine_type_id`) REFERENCES `vaccine_types` (`id`),
  ADD CONSTRAINT `vaccinations_ibfk_3` FOREIGN KEY (`administered_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
