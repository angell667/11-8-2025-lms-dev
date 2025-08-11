-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 11, 2025 at 12:39 PM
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
-- Database: `lms_course_registration`
--

-- --------------------------------------------------------

--
-- Table structure for table `enrolled_courses`
--

CREATE TABLE `enrolled_courses` (
  `id` int(11) NOT NULL,
  `course_code` varchar(15) DEFAULT NULL,
  `course_title` varchar(150) DEFAULT NULL,
  `credit_hours` varchar(15) DEFAULT NULL,
  `semester` varchar(10) DEFAULT NULL,
  `batch` varchar(20) DEFAULT NULL,
  `program` varchar(50) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `CSN` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrolled_courses`
--

INSERT INTO `enrolled_courses` (`id`, `course_code`, `course_title`, `credit_hours`, `semester`, `batch`, `program`, `start_date`, `end_date`, `CSN`) VALUES
(1, 'IET-154L', 'Object-Oriented Programming', '2', '2', 'F22', 'BScIET', '2024-12-12', '2024-12-18', 'IET-154L_F22-bsciet_S2_F24'),
(2, 'IET-162', 'Discrete Structures', '2', '2', 'F22', 'BScIET', '2024-12-12', '2024-12-18', 'IET-162_F22-bsciet_S2_F24'),
(3, 'IET-173', 'Electronic Devices and Circuits', '2', '2', 'F22', 'BScIET', '2024-12-12', '2024-12-18', 'IET-173_F22-bsciet_S2_F24'),
(4, 'IET-173L', 'Electronic Devices and Circuits', '1', '2', 'F22', 'BScIET', '2024-12-12', '2024-12-18', 'IET-173L_F22-bsciet_S2_F24'),
(5, 'IET-173L', 'Electronic Devices and Circuits', '1', '2', 'F22', 'BScIET', '2025-08-11', '2025-12-11', 'IET-173L_F22-bsciet_S2_Su25'),
(6, 'IET-173', 'Electronic Devices and Circuits', '2', '5', 'F22', 'BScIET', '2023-12-21', '2025-02-01', 'IET-173_SF22-bsciet_S5_F23'),
(7, 'IEM-313', 'Entrepreneurship', '2', '5', 'F22', 'BScIET', '2023-12-21', '2025-02-01', 'IEM-313_SF22-bsciet_S5_F23'),
(8, 'IDTE-L', 'IDTE-2', '1', '5', 'F22', 'BScIET', '2023-12-21', '2025-02-01', 'IDTE-L_SF22-bsciet_S5_F23'),
(9, 'IET-383L', 'FYP-2', '3', '5', 'F22', 'BScIET', '2023-12-21', '2025-02-01', 'IET-383L_SF22-bsciet_S5_F23'),
(10, 'IEM-222', 'Project Management', '2', '4', 'F22', 'BScIET', '2025-08-08', '2025-08-14', 'IEM-222_F22-bsciet_S4_Su25'),
(11, '', 'IDTE-1', '1', '4', 'F22', 'BScIET', '2025-08-08', '2025-08-14', '_F22-bsciet_S4_Su25'),
(12, 'IET-363L', 'Cybersecurity', '1', '6', 'F22', 'BScIET', '2024-09-05', '2025-01-11', 'IET-363L_F22-bsciet_S6_F24'),
(13, 'IET-372', 'Professional Practices in IT', '2', '6', 'F22', 'BScIET', '2024-09-05', '2025-01-11', 'IET-372_F22-bsciet_S6_F24'),
(14, 'IEM-313', 'Entrepreneurship', '2', '6', 'F22', 'BScIET', '2024-09-05', '2025-01-11', 'IEM-313_F22-bsciet_S6_F24'),
(15, 'IDTE', 'IDTE-2', '1', '6', 'F22', 'BScIET', '2024-09-05', '2025-01-11', 'IDTE_F22-bsciet_S6_F24'),
(16, 'IDTE-L', 'IDTE-2', '1', '6', 'F22', 'BScIET', '2024-09-05', '2025-01-11', 'IDTE-L_F22-bsciet_S6_F24'),
(17, 'IET-383L', 'FYP-2', '3', '6', 'F22', 'BScIET', '2024-09-05', '2025-01-11', 'IET-383L_F22-bsciet_S6_F24'),
(18, 'IET-224', 'Data Structures & Algorithms', '2', '3', 'F22', 'BScIET', '2024-01-20', '2025-01-02', 'IET-224_F22-bsciet_S3_S24'),
(19, 'IET-232', 'Data Communication', '2', '3', 'F22', 'BScIET', '2024-01-20', '2025-01-02', 'IET-232_F22-bsciet_S3_S24'),
(20, 'IET-243', 'Computer Network and Communication', '2', '3', 'F22', 'BScIET', '2024-01-20', '2025-01-02', 'IET-243_F22-bsciet_S3_S24'),
(21, 'IET-4116', 'Supervised Industrial Training', '16', '7', 'F22', 'BScIET', '2025-10-02', '2025-02-12', 'IET-4116_F22-bsciet_S7_F25');

-- --------------------------------------------------------

--
-- Table structure for table `scheme_of_study`
--

CREATE TABLE `scheme_of_study` (
  `ID` int(11) NOT NULL,
  `course_code` varchar(15) DEFAULT NULL,
  `course_title` varchar(150) DEFAULT NULL,
  `credit_hours` varchar(15) DEFAULT NULL,
  `pre_requisite` varchar(100) DEFAULT NULL,
  `semester` varchar(10) DEFAULT NULL,
  `program` varchar(50) DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `batch` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scheme_of_study`
--

INSERT INTO `scheme_of_study` (`ID`, `course_code`, `course_title`, `credit_hours`, `pre_requisite`, `semester`, `program`, `department`, `batch`) VALUES
(1, 'IET-114', 'Introduction to ICT', '2', '', '1', 'BScIET', 'IET', 'F22'),
(2, 'IET-114L', 'Introduction to ICT', '2', '', '1', 'BScIET', 'IET', 'F22'),
(3, 'IET-124', 'Programming Fundamentals', '2', '', '1', 'BScIET', 'IET', 'F22'),
(4, 'IET-124L', 'Programming Fundamentals', '2', '', '1', 'BScIET', 'IET', 'F22'),
(5, 'IET-133', 'Linear Circuit Analysis', '2', '', '1', 'BScIET', 'IET', 'F22'),
(6, 'IET-133L', 'Linear Circuit Analysis', '1', '', '1', 'BScIET', 'IET', 'F22'),
(7, 'IEQ-123', 'Calculus & Differential Equations', '3', '', '1', 'BScIET', 'IET', 'F22'),
(8, 'IEH-112', 'English Composition & Comprehension', '2', '', '1', 'BScIET', 'IET', 'F22'),
(9, 'IEH-122', 'Pakistan Studies', '2', '', '1', 'BScIET', 'IET', 'F22'),
(10, 'IET-154', 'Object-Oriented Programming', '2', 'IET-124', '2', 'BScIET', 'IET', 'F22'),
(11, 'IET-154L', 'Object-Oriented Programming', '2', 'IET-124L', '2', 'BScIET', 'IET', 'F22'),
(12, 'IET-162', 'Discrete Structures', '2', '', '2', 'BScIET', 'IET', 'F22'),
(13, 'IET-173', 'Electronic Devices and Circuits', '2', '', '2', 'BScIET', 'IET', 'F22'),
(14, 'IET-173L', 'Electronic Devices and Circuits', '1', '', '2', 'BScIET', 'IET', 'F22'),
(15, 'IEQ-133', 'Linear Algebra & Differential Equations', '3', '', '2', 'BScIET', 'IET', 'F22'),
(16, 'IEH-132', 'Islamic Studies', '2', '', '2', 'BScIET', 'IET', 'F22'),
(17, 'IEH-142', 'Communication & Presentation Skills', '2', '', '2', 'BScIET', 'IET', 'F22'),
(18, 'IET-214', 'Digital Logic Design', '2', '', '3', 'BScIET', 'IET', 'F22'),
(19, 'IET-214L', 'Digital Logic Design', '1', '', '3', 'BScIET', 'IET', 'F22'),
(20, 'IET-224', 'Data Structures & Algorithms', '2', 'IET-154', '3', 'BScIET', 'IET', 'F22'),
(21, 'IET-232', 'Data Communication', '2', 'IET-154L', '3', 'BScIET', 'IET', 'F22'),
(22, 'IET-243', 'Computer Network and Communication', '2', '', '3', 'BScIET', 'IET', 'F22'),
(23, 'IET-243L', 'Computer Network and Communication', '1', '', '3', 'BScIET', 'IET', 'F22'),
(24, 'IEM-221', 'Fundamentals of Economics and Management', '2', '', '3', 'BScIET', 'IET', 'F22'),
(25, 'IEQ-212', 'Probability and Statistics', '2', 'IEQ-133', '3', 'BScIET', 'IET', 'F22'),
(26, 'IET-254', 'Operating Systems', '2', 'IET-124', '4', 'BScIET', 'IET', 'F22'),
(27, 'IET-254L', 'Operating Systems', '2', 'IET-124L', '4', 'BScIET', 'IET', 'F22'),
(28, 'IET-263', 'Computer Organization and Assembly Language', '2', 'IET-214', '4', 'BScIET', 'IET', 'F22'),
(29, 'IET-263L', 'Computer Organization and Assembly Language', '1', 'IET-214L', '4', 'BScIET', 'IET', 'F22'),
(30, 'IET-273', 'Web Programming', '2', '', '4', 'BScIET', 'IET', 'F22'),
(31, 'IET-273L', 'Web Programming', '1', '', '4', 'BScIET', 'IET', 'F22'),
(32, 'IEM-222', 'Project Management', '2', '', '4', 'BScIET', 'IET', 'F22'),
(33, '', 'IDTE-1', '1', '', '4', 'BScIET', 'IET', 'F22'),
(34, '', 'IDTE-1 Lab', '1', '', '4', 'BScIET', 'IET', 'F22'),
(35, 'IET-314', 'Database Management System', '2', 'IET-224', '5', 'BScIET', 'IET', 'F22'),
(36, 'IET-314L', 'Database Management System', '2', 'IET-224L', '5', 'BScIET', 'IET', 'F22'),
(37, 'IET-323', 'Artificial Intelligence', '2', 'IET-162', '5', 'BScIET', 'IET', 'F22'),
(38, 'IET-323L', 'Artificial Intelligence', '1', 'IET-162', '5', 'BScIET', 'IET', 'F22'),
(39, 'IET-333', 'Cloud Computing', '2', '', '5', 'BScIET', 'IET', 'F22'),
(40, 'IET-333L', 'Cloud Computing', '1', '', '5', 'BScIET', 'IET', 'F22'),
(41, 'IEH-313', 'Technical & Business Writing', '3', '', '5', 'BScIET', 'IET', 'F22'),
(42, 'IET-345L', 'FYP-1', '3', '', '5', 'BScIET', 'IET', 'F22'),
(43, 'IET-353', 'Big Data Analytics', '2', '', '6', 'BScIET', 'IET', 'F22'),
(44, 'IET-353L', 'Big Data Analytics', '1', '', '6', 'BScIET', 'IET', 'F22'),
(45, 'IET-363', 'Cybersecurity', '2', '', '6', 'BScIET', 'IET', 'F22'),
(46, 'IET-363L', 'Cybersecurity', '1', '', '6', 'BScIET', 'IET', 'F22'),
(47, 'IET-372', 'Professional Practices in IT', '2', '', '6', 'BScIET', 'IET', 'F22'),
(48, 'IEM-313', 'Entrepreneurship', '2', '', '6', 'BScIET', 'IET', 'F22'),
(49, 'IDTE', 'IDTE-2', '1', '', '6', 'BScIET', 'IET', 'F22'),
(50, 'IDTE-L', 'IDTE-2', '1', '', '6', 'BScIET', 'IET', 'F22'),
(51, 'IET-383L', 'FYP-2', '3', '', '6', 'BScIET', 'IET', 'F22'),
(52, 'IET-4116', 'Supervised Industrial Training', '16', '', '7', 'BScIET', 'IET', 'F22'),
(53, 'IET-4216', 'Supervised Industrial Training', '16', '', '8', 'BScIET', 'IET', 'F22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','professor') DEFAULT 'professor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(5, 'root', '$2y$10$yUkVu5XBTx5lK9qf9zhqPeyEvCRt8p2b5fQAAI09W6iY/EvNy5Z2W', 'professor', '2025-08-11 03:53:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `enrolled_courses`
--
ALTER TABLE `enrolled_courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scheme_of_study`
--
ALTER TABLE `scheme_of_study`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `enrolled_courses`
--
ALTER TABLE `enrolled_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `scheme_of_study`
--
ALTER TABLE `scheme_of_study`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
