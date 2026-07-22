-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2026 at 04:15 PM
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
-- Database: `kidswhocode`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customer_id` int(11) NOT NULL COMMENT 'unique identifier',
  `name` varchar(100) NOT NULL COMMENT 'customer''s name',
  `contact` varchar(13) NOT NULL COMMENT 'customer''s contact info',
  `medical` varchar(255) DEFAULT NULL COMMENT 'customer''s medical info'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `name`, `contact`, `medical`) VALUES
(2, 'Arthur Shelby', '07700900001', 'Sample medical note'),
(4, 'Tommy Shelby', '07700900002', NULL),
(5, 'Finn Shelby', '07700900003', NULL),
(6, 'John Shelby', '07700900004', 'Lactose intolerance'),
(8, 'Thomas Shelby', '07700900005', NULL),
(9, 'Alex Carter', '07700900006', NULL),
(10, 'Grace Burgess', '07700900007', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customersession`
--

CREATE TABLE `customersession` (
  `customer_id` int(6) NOT NULL COMMENT 'customer''s unique identifier',
  `session_id` int(6) NOT NULL COMMENT 'session''s unique identifier',
  `attended` tinyint(1) NOT NULL COMMENT 'customer''s attendance (y/n)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customersession`
--

INSERT INTO `customersession` (`customer_id`, `session_id`, `attended`) VALUES
(2, 3, 0),
(2, 4, 0),
(4, 2, 0),
(4, 3, 0),
(5, 3, 0),
(5, 4, 0),
(6, 2, 0),
(8, 4, 0);

-- --------------------------------------------------------

--
-- Table structure for table `donation`
--

CREATE TABLE `donation` (
  `donation_id` int(6) NOT NULL COMMENT 'unique identifier',
  `supporter_id` int(6) NOT NULL COMMENT 'supporter''s unique identifier',
  `date` date NOT NULL COMMENT 'date of the donation',
  `amount` decimal(10,2) NOT NULL COMMENT 'donation amount'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donation`
--

INSERT INTO `donation` (`donation_id`, `supporter_id`, `date`, `amount`) VALUES
(1, 1, '2026-05-06', 100.00),
(3, 3, '2026-05-07', 50.50),
(4, 3, '2026-05-04', 500.50),
(5, 4, '2026-05-05', 9999.99),
(6, 1, '2026-05-02', 190.99),
(7, 5, '2026-05-07', 69.00);

-- --------------------------------------------------------

--
-- Table structure for table `school`
--

CREATE TABLE `school` (
  `school_id` int(11) NOT NULL COMMENT 'unique identifier',
  `name` varchar(100) NOT NULL COMMENT 'school''s name',
  `contact` varchar(13) NOT NULL COMMENT 'school''s contact number',
  `location` varchar(255) NOT NULL COMMENT 'school''s address'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `school`
--

INSERT INTO `school` (`school_id`, `name`, `contact`, `location`) VALUES
(1, 'St. Hilda\'s Orphanage', '07700900008', 'Hoghton Tower, Lancashire, England'),
(2, 'Grace Shelby Institute', '07700900009', 'Birmingham, England'),
(3, 'Cebu Institute of Technology', '07700900010', 'Cambridge, England'),
(4, 'San Carlos University', '07700900011', 'Birmingham, England');

-- --------------------------------------------------------

--
-- Table structure for table `session`
--

CREATE TABLE `session` (
  `session_id` int(11) NOT NULL COMMENT 'unique identifier',
  `name` varchar(100) NOT NULL COMMENT 'session''s name',
  `date` date NOT NULL COMMENT 'session''s date',
  `school_id` int(5) NOT NULL COMMENT 'school''s unique identifier',
  `vol_capacity` int(3) NOT NULL COMMENT 'capacity of volunteers',
  `cust_capacity` int(4) NOT NULL COMMENT 'capacity of customers'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `session`
--

INSERT INTO `session` (`session_id`, `name`, `date`, `school_id`, `vol_capacity`, `cust_capacity`) VALUES
(1, 'Code Jam Session 2026', '2026-08-30', 2, 10, 100),
(2, 'Summer Code Jam Session', '2026-06-01', 1, 2, 3),
(3, 'Anniversary Jam', '2026-09-12', 2, 10, 50),
(4, 'Inuman Session', '2026-05-10', 3, 3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `supporter`
--

CREATE TABLE `supporter` (
  `supporter_id` int(11) NOT NULL COMMENT 'unique identifier',
  `name` varchar(100) NOT NULL COMMENT 'supporter''s name',
  `contact` varchar(13) NOT NULL COMMENT 'supporter''s contact info'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supporter`
--

INSERT INTO `supporter` (`supporter_id`, `name`, `contact`) VALUES
(1, 'Ada Shelby', '07700900012'),
(2, 'Polly Gray', '07700900013'),
(3, 'May Carleton', '07700900014'),
(4, 'Winston Churchill', '07700900015'),
(5, 'Tatiana Petrovna', '07700900016');

-- --------------------------------------------------------

--
-- Table structure for table `volunteer`
--

CREATE TABLE `volunteer` (
  `volunteer_id` int(11) NOT NULL COMMENT 'unique identifier',
  `name` varchar(100) NOT NULL COMMENT 'volunteer''s name',
  `contact` varchar(13) NOT NULL COMMENT 'volunteer''s contact info'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteer`
--

INSERT INTO `volunteer` (`volunteer_id`, `name`, `contact`) VALUES
(1, 'Billy Kimber', '07700900017'),
(2, 'Oswald Mosley', '07700900018'),
(3, 'Chester Campbell', '07700900019'),
(4, 'Isaiah Jesus', '07700900020'),
(5, 'Luca Changretta', '07700900021');

-- --------------------------------------------------------

--
-- Table structure for table `volunteersession`
--

CREATE TABLE `volunteersession` (
  `volunteer_id` int(6) NOT NULL COMMENT 'volunteer''s unique identifier',
  `session_id` int(6) NOT NULL COMMENT 'session''s unique identifier',
  `attended` tinyint(1) NOT NULL COMMENT 'volunteer''s attendance (y/n)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteersession`
--

INSERT INTO `volunteersession` (`volunteer_id`, `session_id`, `attended`) VALUES
(1, 3, 0),
(1, 4, 0),
(2, 2, 1),
(2, 3, 0),
(3, 2, 0),
(3, 4, 0),
(4, 1, 0),
(4, 3, 0),
(4, 4, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `customersession`
--
ALTER TABLE `customersession`
  ADD PRIMARY KEY (`customer_id`,`session_id`),
  ADD KEY `fk_customersession_session` (`session_id`);

--
-- Indexes for table `donation`
--
ALTER TABLE `donation`
  ADD PRIMARY KEY (`donation_id`),
  ADD KEY `fk_donation_supporter` (`supporter_id`);

--
-- Indexes for table `school`
--
ALTER TABLE `school`
  ADD PRIMARY KEY (`school_id`);

--
-- Indexes for table `session`
--
ALTER TABLE `session`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `fk_session_school` (`school_id`);

--
-- Indexes for table `supporter`
--
ALTER TABLE `supporter`
  ADD PRIMARY KEY (`supporter_id`);

--
-- Indexes for table `volunteer`
--
ALTER TABLE `volunteer`
  ADD PRIMARY KEY (`volunteer_id`);

--
-- Indexes for table `volunteersession`
--
ALTER TABLE `volunteersession`
  ADD PRIMARY KEY (`volunteer_id`,`session_id`),
  ADD KEY `fk_volunteersession_session` (`session_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'unique identifier', AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `donation`
--
ALTER TABLE `donation`
  MODIFY `donation_id` int(6) NOT NULL AUTO_INCREMENT COMMENT 'unique identifier', AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `school`
--
ALTER TABLE `school`
  MODIFY `school_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'unique identifier', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `session`
--
ALTER TABLE `session`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'unique identifier', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `supporter`
--
ALTER TABLE `supporter`
  MODIFY `supporter_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'unique identifier', AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `volunteer`
--
ALTER TABLE `volunteer`
  MODIFY `volunteer_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'unique identifier', AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customersession`
--
ALTER TABLE `customersession`
  ADD CONSTRAINT `fk_customersession_customer` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_customersession_session` FOREIGN KEY (`session_id`) REFERENCES `session` (`session_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `donation`
--
ALTER TABLE `donation`
  ADD CONSTRAINT `fk_donation_supporter` FOREIGN KEY (`supporter_id`) REFERENCES `supporter` (`supporter_id`) ON UPDATE CASCADE;

--
-- Constraints for table `session`
--
ALTER TABLE `session`
  ADD CONSTRAINT `fk_session_school` FOREIGN KEY (`school_id`) REFERENCES `school` (`school_id`) ON UPDATE CASCADE;

--
-- Constraints for table `volunteersession`
--
ALTER TABLE `volunteersession`
  ADD CONSTRAINT `fk_volunteersession_session` FOREIGN KEY (`session_id`) REFERENCES `session` (`session_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_volunteersession_volunteer` FOREIGN KEY (`volunteer_id`) REFERENCES `volunteer` (`volunteer_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
