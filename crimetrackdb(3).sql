-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2024 at 12:05 PM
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
-- Database: `crimetrackdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `cases`
--

CREATE TABLE `cases` (
  `CaseID` int(13) NOT NULL,
  `CrimeType` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cases`
--

INSERT INTO `cases` (`CaseID`, `CrimeType`, `description`, `status`, `district`) VALUES
(4, 'OrganizedCrime', 'abcd', 'Open', 'District D'),
(5, 'Cybercrime', 'nothing', 'Open', 'District D'),
(6, 'PersonalCrimes', '', 'Open', 'District D');

-- --------------------------------------------------------

--
-- Table structure for table `case_assignments`
--

CREATE TABLE `case_assignments` (
  `officer_id` int(11) NOT NULL,
  `case_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `case_assignments`
--

INSERT INTO `case_assignments` (`officer_id`, `case_id`) VALUES
(2, 4),
(3, 5),
(3, 6);

-- --------------------------------------------------------

--
-- Table structure for table `crime_scenes`
--

CREATE TABLE `crime_scenes` (
  `SceneID` int(11) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `related_crimeID` int(11) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `crime_scenes`
--

INSERT INTO `crime_scenes` (`SceneID`, `location`, `description`, `date`, `related_crimeID`, `district`) VALUES
(4, 'lahore', 'murder', NULL, 4, NULL),
(5, 'gulberg', ' road accident', NULL, 5, NULL),
(6, 'huzaifa   street  thokar niaz baig', 'nothing happend', NULL, 6, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `evidence`
--

CREATE TABLE `evidence` (
  `EvidenceID` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `related_crime` int(11) DEFAULT NULL,
  `related_crime_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `officers`
--

CREATE TABLE `officers` (
  `Officer cnic` char(13) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `rank` varchar(50) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `cases` int(11) DEFAULT NULL,
  `super_off_id` int(11) DEFAULT NULL,
  `passwordd` varchar(255) NOT NULL,
  `district` varchar(255) NOT NULL,
  `officer_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `officers`
--

INSERT INTO `officers` (`Officer cnic`, `name`, `rank`, `contact`, `cases`, `super_off_id`, `passwordd`, `district`, `officer_id`) VALUES
('1234567890123', 'John Doe', 'senior officer', '03001234567', 2, NULL, 'password123', '', 1),
('2345678901234', 'Jane Smith', 'station head', '03112345678', 2, 1, 'password456', 'District D', 2),
('3456789012345', 'Ali Khan', 'officer', '03212345679', 2, 2, 'password789', 'District D', 3),
('4567890123456', 'Sara Ahmed', 'reporter', '03312345670', 0, 2, 'password321', 'District D', 4);

-- --------------------------------------------------------

--
-- Table structure for table `suspects`
--

CREATE TABLE `suspects` (
  `Suspect cnic` char(13) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `address` varchar(150) DEFAULT NULL,
  `history` text DEFAULT NULL,
  `association_with_crime` text DEFAULT NULL,
  `CaseID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suspects`
--

INSERT INTO `suspects` (`Suspect cnic`, `name`, `age`, `address`, `history`, `association_with_crime`, `CaseID`) VALUES
('1234567890', 'akthar ', 13, '123 add near ITU', 'no', 'no', 6),
('123456789123', 'akthar', 20, 'wapda town lahore', 'nothng', 'nothing', 4),
('35202323233', 'abcde', 20, '123 add near ITU', 'nothing', 'no', 5);

-- --------------------------------------------------------

--
-- Table structure for table `victims_witnesses`
--

CREATE TABLE `victims_witnesses` (
  `Person cnic` char(13) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `statement` text DEFAULT NULL,
  `CaseID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `victims_witnesses`
--

INSERT INTO `victims_witnesses` (`Person cnic`, `name`, `age`, `contact`, `statement`, `CaseID`) VALUES
('1234567891234', 'akthar', 20, '03035353534', 'nothing', 4),
('3520232323', 'abcdg', 20, '03035353534', 'someone', 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cases`
--
ALTER TABLE `cases`
  ADD PRIMARY KEY (`CaseID`);

--
-- Indexes for table `case_assignments`
--
ALTER TABLE `case_assignments`
  ADD PRIMARY KEY (`officer_id`,`case_id`);

--
-- Indexes for table `crime_scenes`
--
ALTER TABLE `crime_scenes`
  ADD PRIMARY KEY (`SceneID`);

--
-- Indexes for table `evidence`
--
ALTER TABLE `evidence`
  ADD PRIMARY KEY (`EvidenceID`);

--
-- Indexes for table `officers`
--
ALTER TABLE `officers`
  ADD PRIMARY KEY (`Officer cnic`),
  ADD UNIQUE KEY `officer_id` (`officer_id`);

--
-- Indexes for table `suspects`
--
ALTER TABLE `suspects`
  ADD PRIMARY KEY (`Suspect cnic`);

--
-- Indexes for table `victims_witnesses`
--
ALTER TABLE `victims_witnesses`
  ADD PRIMARY KEY (`Person cnic`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cases`
--
ALTER TABLE `cases`
  MODIFY `CaseID` int(13) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `crime_scenes`
--
ALTER TABLE `crime_scenes`
  MODIFY `SceneID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `evidence`
--
ALTER TABLE `evidence`
  MODIFY `EvidenceID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `officers`
--
ALTER TABLE `officers`
  MODIFY `officer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
