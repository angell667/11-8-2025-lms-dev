-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2025 at 09:21 PM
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
-- Table structure for table `batches`
--

CREATE TABLE `batches` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `batches`
--

INSERT INTO `batches` (`id`, `name`) VALUES
(1, 'Fall 2024'),
(2, 'Spring 2025');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `code`, `name`) VALUES
(1, 'CS101', 'Introduction to Programming'),
(2, 'CS102', 'Data Structures'),
(3, 'CS201', 'Algorithms'),
(4, 'CS202', 'Operating Systems');

-- --------------------------------------------------------

--
-- Table structure for table `course_prerequisites`
--

CREATE TABLE `course_prerequisites` (
  `course_id` int(11) NOT NULL,
  `prerequisite_course_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_prerequisites`
--

INSERT INTO `course_prerequisites` (`course_id`, `prerequisite_course_id`) VALUES
(2, 1),
(3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `degree_programs`
--

CREATE TABLE `degree_programs` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `degree_programs`
--

INSERT INTO `degree_programs` (`id`, `name`) VALUES
(1, 'BSCS'),
(2, 'BSIT');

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
(30, 'IET-154', 'Object-Oriented Programming', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', ''),
(31, 'IET-154L', 'Object-Oriented Programming', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', ''),
(32, 'IET-162', 'Discrete Structures', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', ''),
(33, 'IEH-132', 'Islamic Studies', '2', '2', 'F22', 'BScIET', '2025-09-01', '2026-01-05', ''),
(34, 'IEH-142', 'Communication & Presentation Skills', '2', '2', 'F22', 'BScIET', '2025-09-01', '2026-01-05', ''),
(35, 'IET-162', 'Discrete Structures', '2', '2', 'F22', 'BScIET', '2025-09-01', '2026-01-05', ''),
(36, 'IET-173', 'Electronic Devices and Circuits', '2', '2', 'F22', 'BScIET', '2025-09-01', '2026-01-05', ''),
(37, 'IET-124L', 'Programming Fundamentals', '2', '1', 'F22', 'BScIET', '2025-06-16', '2025-08-30', ''),
(38, 'IET-133', 'Linear Circuit Analysis', '2', '1', 'F22', 'BScIET', '2025-06-16', '2025-08-30', ''),
(39, 'IET-224', 'Data Structures & Algorithms', '2', '3', 'F22', 'BScIET', '2025-06-16', '2025-08-30', ''),
(40, 'IET-232', 'Data Communication', '2', '3', 'F22', 'BScIET', '2025-06-16', '2025-08-30', ''),
(41, 'IET-154', 'Object-Oriented Programming', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-154_F22_BScIET_2_Summer'),
(42, 'IET-154L', 'Object-Oriented Programming', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-154L_F22_BScIET_2_Summer'),
(43, 'IET-232', 'Data Communication', '2', '3', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-232-F22-BScIET-3-Summer'),
(44, 'IET-243', 'Computer Network and Communication', '2', '3', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-243-F22-BScIET-3-Summer'),
(45, 'IET-154', 'Object-Oriented Programming', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-154-F22-BScIET-2-Summer'),
(46, 'IET-154L', 'Object-Oriented Programming', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-154L-F22-BScIET-2-Summer'),
(47, 'IET-154', 'Object-Oriented Programming', '2', '', '', '', '0000-00-00', '0000-00-00', 'IET-154---S-'),
(48, 'IET-154L', 'Object-Oriented Programming', '2', '', '', '', '0000-00-00', '0000-00-00', 'IET-154L---S-'),
(49, 'IEH-132', 'Islamic Studies', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IEH-132-F22-bsciet-2S-Summer'),
(50, 'IEH-142', 'Communication & Presentation Skills', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IEH-142-F22-bsciet-2S-Summer'),
(51, 'IET-114', 'Introduction to ICT', '2', '1', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-114-F22-bsciet-S1-Summer'),
(52, 'IET-124', 'Programming Fundamentals', '2', '1', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-124-F22-bsciet-S1-Summer'),
(53, 'IET-114', 'Introduction to ICT', '2', '', '', '', '0000-00-00', '0000-00-00', 'IET-114---S-'),
(54, 'IET-124', 'Programming Fundamentals', '2', '', '', '', '0000-00-00', '0000-00-00', 'IET-124---S-'),
(55, 'IET-154L', 'Object-Oriented Programming', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-154L-F22-bsciet-S2-Summer'),
(56, 'IET-162', 'Discrete Structures', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-162-F22-bsciet-S2-Summer'),
(57, 'IET-173', 'Electronic Devices and Circuits', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-173-F22-bsciet-S2-Summer'),
(58, 'IET-173', 'Electronic Devices and Circuits', '2', '', '', '', '0000-00-00', '0000-00-00', 'IET-173---S-'),
(59, 'IET-314', 'Database Management System', '2', '5', 'F22', 'BScIET', '2025-09-01', '2026-01-05', 'IET-314-F22-bsciet-S5-F22'),
(60, 'IET-314L', 'Database Management System', '2', '5', 'F22', 'BScIET', '2025-09-01', '2026-01-05', 'IET-314L-F22-bsciet-S5-F22'),
(61, 'IET-323', 'Artificial Intelligence', '2', '5', 'F22', 'BScIET', '2025-09-01', '2026-01-05', 'IET-323-F22-bsciet-S5-F22'),
(62, 'IET-133', 'Linear Circuit Analysis', '2', '1', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-133-F22-bsciet-S1-F22'),
(63, 'IET-133L', 'Linear Circuit Analysis', '1', '1', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-133L-F22-bsciet-S1-F22'),
(65, 'IEH-142', 'Communication & Presentation Skills', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IEH-142-F22-bsciet-S2-F22'),
(66, 'IEH-142', 'Communication & Presentation Skills', '2', '', '', '', '0000-00-00', '0000-00-00', 'IEH-142---S-'),
(67, 'IET-243', 'Computer Network and Communication', '2', '3', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-243-F22-bsciet-S3-SU25'),
(68, 'IET-243L', 'Computer Network and Communication', '1', '3', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-243L-F22-bsciet-S3-SU25'),
(69, 'IET-224', 'Data Structures & Algorithms', '2', '3', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-224-F22-bsciet-S3-SU25'),
(70, 'IET-232', 'Data Communication', '2', '3', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-232-F22-bsciet-S3-SU25'),
(71, 'IET-243', 'Computer Network and Communication', '2', '3', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-243-F22-bsciet-S3-SU25'),
(72, 'IET-243L', 'Computer Network and Communication', '1', '3', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-243L-F22-bsciet-S3-SU25'),
(73, 'IET-154L', 'Object-Oriented Programming', '2', '2', 'F22', 'BScIET', '2025-06-16', '2025-08-30', 'IET-154L_F22-bsciet_S2_Summer'),
(74, 'IET-154L', 'Object-Oriented Programming', '2', '2', 'F22', 'BScIET', '2025-08-07', '2025-12-07', 'IET-154L_F22-bsciet_S2_Su25'),
(75, 'IET-162', 'Discrete Structures', '2', '2', 'F22', 'BScIET', '2025-08-07', '2025-12-07', 'IET-162_F22-bsciet_S2_Su25'),
(76, 'IET-173', 'Electronic Devices and Circuits', '2', '2', 'F22', 'BScIET', '2025-08-07', '2025-12-07', 'IET-173_F22-bsciet_S2_Su25'),
(77, 'IET-4116', 'Supervised Industrial Training', '16', '7', 'F22', 'BScIET', '0000-00-00', '0000-00-00', 'IET-4116_F22-bsciet_S7_S24'),
(78, 'IEM-221', 'Fundamentals of Economics and Management', '2', '3', 'F22', 'BScIET', '2025-08-07', '2025-12-07', 'IEM-221_F22-bsciet_S3_Su25'),
(79, 'IET-363', 'Cybersecurity', '2', '6', 'F22', 'BScIET', '0000-00-00', '0000-00-00', 'IET-363_F22-bsciet_S6_S25'),
(80, 'IET-363L', 'Cybersecurity', '1', '6', 'F22', 'BScIET', '0000-00-00', '0000-00-00', 'IET-363L_F22-bsciet_S6_S25'),
(81, 'IEM-313', 'Entrepreneurship', '2', '6', 'F22', 'BScIET', '0000-00-00', '0000-00-00', 'IEM-313_F22-bsciet_S6_S25');

-- --------------------------------------------------------

--
-- Table structure for table `registered_courses`
--

CREATE TABLE `registered_courses` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `batch_id` int(11) NOT NULL,
  `degree_id` int(11) NOT NULL,
  `semester_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registered_courses`
--

INSERT INTO `registered_courses` (`id`, `course_id`, `batch_id`, `degree_id`, `semester_id`, `term_id`, `created_at`) VALUES
(1, 1, 1, 1, 1, 1, '2025-08-05 07:25:04'),
(2, 3, 1, 2, 2, 2, '2025-08-05 07:25:35'),
(3, 3, 1, 1, 1, 1, '2025-08-05 10:21:39'),
(4, 1, 2, 2, 1, 1, '2025-08-05 10:47:05'),
(5, 1, 2, 2, 1, 1, '2025-08-05 10:48:48');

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
-- Table structure for table `semesters`
--

CREATE TABLE `semesters` (
  `id` int(11) NOT NULL,
  `label` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `semesters`
--

INSERT INTO `semesters` (`id`, `label`) VALUES
(1, 'Semester 1'),
(2, 'Semester 2'),
(3, 'Semester 3'),
(4, 'Semester 4');

-- --------------------------------------------------------

--
-- Table structure for table `terms`
--

CREATE TABLE `terms` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `terms`
--

INSERT INTO `terms` (`id`, `name`) VALUES
(1, 'Fall 2025'),
(2, 'Spring 2025');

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
(1, 'codinator', '$2y$10$COIii8nkixrnDaRE0elOIuJPrc6FcoDUN6iQJ6lH56N.4LQTzsyZ.', 'professor', '2025-08-07 18:10:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `batches`
--
ALTER TABLE `batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_prerequisites`
--
ALTER TABLE `course_prerequisites`
  ADD PRIMARY KEY (`course_id`,`prerequisite_course_id`),
  ADD KEY `prerequisite_course_id` (`prerequisite_course_id`);

--
-- Indexes for table `degree_programs`
--
ALTER TABLE `degree_programs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrolled_courses`
--
ALTER TABLE `enrolled_courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registered_courses`
--
ALTER TABLE `registered_courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `batch_id` (`batch_id`),
  ADD KEY `degree_id` (`degree_id`),
  ADD KEY `semester_id` (`semester_id`),
  ADD KEY `term_id` (`term_id`);

--
-- Indexes for table `scheme_of_study`
--
ALTER TABLE `scheme_of_study`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `terms`
--
ALTER TABLE `terms`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `batches`
--
ALTER TABLE `batches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `degree_programs`
--
ALTER TABLE `degree_programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `enrolled_courses`
--
ALTER TABLE `enrolled_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `registered_courses`
--
ALTER TABLE `registered_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `scheme_of_study`
--
ALTER TABLE `scheme_of_study`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `terms`
--
ALTER TABLE `terms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course_prerequisites`
--
ALTER TABLE `course_prerequisites`
  ADD CONSTRAINT `course_prerequisites_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  ADD CONSTRAINT `course_prerequisites_ibfk_2` FOREIGN KEY (`prerequisite_course_id`) REFERENCES `courses` (`id`);

--
-- Constraints for table `registered_courses`
--
ALTER TABLE `registered_courses`
  ADD CONSTRAINT `registered_courses_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  ADD CONSTRAINT `registered_courses_ibfk_2` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`),
  ADD CONSTRAINT `registered_courses_ibfk_3` FOREIGN KEY (`degree_id`) REFERENCES `degree_programs` (`id`),
  ADD CONSTRAINT `registered_courses_ibfk_4` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`),
  ADD CONSTRAINT `registered_courses_ibfk_5` FOREIGN KEY (`term_id`) REFERENCES `terms` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
