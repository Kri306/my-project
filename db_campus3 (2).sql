-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 08, 2024 at 07:53 PM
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
-- Database: `db_campus3`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_apply`
--

CREATE TABLE `tbl_apply` (
  `app_id` int(100) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `cn_id` int(100) NOT NULL,
  `v_id` int(100) NOT NULL,
  `app_date` date NOT NULL,
  `status` varchar(100) NOT NULL DEFAULT '0',
  `msg` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_apply`
--

INSERT INTO `tbl_apply` (`app_id`, `company_id`, `cn_id`, `v_id`, `app_date`, `status`, `msg`) VALUES
(9, 29, 30, 29, '2024-04-03', '1', 'you are shortlist');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_education`
--

CREATE TABLE `tbl_education` (
  `Id` int(10) NOT NULL,
  `User_Id` int(10) NOT NULL,
  `Secondary_Board` varchar(120) NOT NULL,
  `Secondary_Board_yop` varchar(120) NOT NULL,
  `Secondary_Board_per` varchar(120) NOT NULL,
  `Secondary_Board_cgpa` varchar(120) NOT NULL,
  `HSecondary_Board` varchar(120) NOT NULL,
  `Hsecondary_Board_yop` varchar(120) NOT NULL,
  `Hsecondary_Board_per` varchar(120) NOT NULL,
  `Hsecondary_Board_cgpa` varchar(120) NOT NULL,
  `Ug_Uni` varchar(120) NOT NULL,
  `Ug_yop` varchar(120) NOT NULL,
  `Ug_per` varchar(120) NOT NULL,
  `Ug_cgpa` varchar(120) NOT NULL,
  `Pg_uni` varchar(120) NOT NULL,
  `Pg_yop` varchar(120) NOT NULL,
  `Pg_per` varchar(120) NOT NULL,
  `Pg_cgpa` varchar(120) NOT NULL,
  `Extra_Curriculars` varchar(120) NOT NULL,
  `Other_Achievements` varchar(120) NOT NULL,
  `Resume` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_education`
--

INSERT INTO `tbl_education` (`Id`, `User_Id`, `Secondary_Board`, `Secondary_Board_yop`, `Secondary_Board_per`, `Secondary_Board_cgpa`, `HSecondary_Board`, `Hsecondary_Board_yop`, `Hsecondary_Board_per`, `Hsecondary_Board_cgpa`, `Ug_Uni`, `Ug_yop`, `Ug_per`, `Ug_cgpa`, `Pg_uni`, `Pg_yop`, `Pg_per`, `Pg_cgpa`, `Extra_Curriculars`, `Other_Achievements`, `Resume`) VALUES
(5, 30, 'GSEB', '2018', '76', '7', 'GSEB', '2020', '75', '7', 'vnsgu', '2024', '70', '7', 'vnsgu', '2026', '78', '8', '-', '-', '6185_PATELKRISH_FACEDETECTION.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vacancy`
--

CREATE TABLE `tbl_vacancy` (
  `v_id` int(100) NOT NULL,
  `c_id` int(100) NOT NULL,
  `j_title` varchar(100) NOT NULL,
  `j_details` varchar(100) NOT NULL,
  `j_timings` varchar(100) NOT NULL,
  `j_qualification` varchar(100) NOT NULL,
  `j_esalary` int(100) NOT NULL,
  `j_location` varchar(100) NOT NULL,
  `j_openings` int(100) NOT NULL,
  `j_op_date` date NOT NULL,
  `j_clo_date` date NOT NULL,
  `status` int(11) NOT NULL,
  `post_date` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_vacancy`
--

INSERT INTO `tbl_vacancy` (`v_id`, `c_id`, `j_title`, `j_details`, `j_timings`, `j_qualification`, `j_esalary`, `j_location`, `j_openings`, `j_op_date`, `j_clo_date`, `status`, `post_date`) VALUES
(29, 29, 'web designer', 'design for web site', '10AM TO 7PM', 'B.E / B.Tech / M.E / M.Tech / M.Sc / MCA - 2023 Year of Pass-out.', 0, 'xyz', 12, '2024-04-03', '2024-04-10', 1, '2024-04-02 18:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `c_contact` varchar(255) DEFAULT NULL,
  `c_email` varchar(255) DEFAULT NULL,
  `c_location` text DEFAULT NULL,
  `c_url` text DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `type` int(11) DEFAULT NULL,
  `regdate` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `address`, `dob`, `age`, `email`, `contact`, `c_contact`, `c_email`, `c_location`, `c_url`, `password`, `image`, `type`, `regdate`, `created_at`) VALUES
(22, 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '12344321', NULL, 1, NULL, NULL),
(30, 'Krish Patel', 'C-6', '2003-06-30', 21, 'krishpatel7366@gmail.com', '9016161519', NULL, NULL, NULL, NULL, '111', NULL, 3, '2024-04-03', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_apply`
--
ALTER TABLE `tbl_apply`
  ADD PRIMARY KEY (`app_id`);

--
-- Indexes for table `tbl_education`
--
ALTER TABLE `tbl_education`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `tbl_vacancy`
--
ALTER TABLE `tbl_vacancy`
  ADD PRIMARY KEY (`v_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_apply`
--
ALTER TABLE `tbl_apply`
  MODIFY `app_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_education`
--
ALTER TABLE `tbl_education`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_vacancy`
--
ALTER TABLE `tbl_vacancy`
  MODIFY `v_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
