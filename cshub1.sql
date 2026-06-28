-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 04, 2024 at 03:56 AM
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
-- Database: `cshub`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `content` text DEFAULT NULL,
  `date` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `content`, `date`) VALUES
(17, 'Your Annual function is on 23/3/2024.', '2024-03-02'),
(20, 'Hii Students 12/02/2024', '2024-03-13');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `roll_no` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `attended` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `roll_no`, `date`, `attended`) VALUES
(142, 1, '2024-03-01', 1),
(143, 1, '2024-03-02', 0),
(145, 6, '2024-03-02', 1),
(146, 6, '2024-03-04', 1),
(147, 6, '2024-03-05', 1),
(148, 6, '2024-03-06', 1),
(149, 6, '2024-07-03', 1),
(150, 6, '2024-03-08', 1),
(151, 6, '2024-03-09', 1),
(152, 6, '2024-03-11', 1),
(153, 6, '2024-03-12', 0),
(154, 1, '2024-03-20', 1),
(155, 2, '2024-03-20', 0),
(156, 3, '2024-03-20', 1),
(157, 4, '2024-03-20', 1),
(158, 5, '2024-03-20', 1),
(159, 6, '2024-03-20', 1),
(160, 7, '2024-03-20', 1),
(161, 1, '2024-03-22', 1),
(162, 2, '2024-03-22', 0),
(163, 3, '2024-03-22', 1),
(164, 4, '2024-03-22', 1),
(165, 5, '2024-03-22', 1),
(166, 6, '2024-03-22', 1),
(167, 7, '2024-03-22', 1),
(168, 8, '2024-03-22', 1),
(169, 9, '2024-03-22', 1),
(170, 10, '2024-03-22', 1),
(171, 11, '2024-03-22', 1),
(172, 12, '2024-03-22', 1),
(173, 13, '2024-03-22', 1),
(174, 14, '2024-03-22', 1),
(175, 15, '2024-03-22', 1),
(176, 1, '2024-03-04', 1),
(177, 2, '2024-03-04', 0),
(178, 3, '2024-03-04', 1),
(179, 4, '2024-03-04', 1),
(180, 5, '2024-03-04', 1),
(182, 7, '2024-03-04', 1),
(183, 8, '2024-03-04', 1),
(184, 9, '2024-03-04', 1),
(185, 10, '2024-03-04', 1),
(186, 11, '2024-03-04', 1),
(187, 12, '2024-03-04', 1),
(188, 13, '2024-03-04', 1),
(189, 14, '2024-03-04', 1),
(190, 15, '2024-03-04', 1),
(191, 1, '2024-03-05', 1),
(192, 2, '2024-03-05', 1),
(193, 3, '2024-03-05', 1),
(194, 4, '2024-03-05', 1),
(195, 5, '2024-03-05', 1),
(197, 7, '2024-03-05', 1),
(198, 8, '2024-03-05', 1),
(199, 9, '2024-03-05', 1),
(200, 10, '2024-03-05', 1),
(201, 11, '2024-03-05', 1),
(202, 12, '2024-03-05', 1),
(203, 13, '2024-03-05', 1),
(204, 14, '2024-03-05', 0),
(205, 15, '2024-03-05', 0),
(211, 1, '2024-03-07', 0),
(212, 2, '2024-03-07', 1),
(213, 3, '2024-03-07', 0),
(214, 4, '2024-03-07', 0),
(215, 5, '2024-03-07', 1),
(216, 6, '2024-03-07', 1),
(217, 7, '2024-03-07', 1),
(218, 8, '2024-03-07', 1),
(219, 9, '2024-03-07', 1),
(220, 10, '2024-03-07', 1),
(221, 11, '2024-03-07', 1),
(222, 12, '2024-03-07', 0),
(223, 13, '2024-03-07', 0),
(224, 14, '2024-03-07', 0),
(225, 15, '2024-03-07', 1),
(226, 16, '2024-03-07', 0),
(227, 17, '2024-03-07', 1),
(228, 18, '2024-03-07', 0),
(229, 19, '2024-03-07', 1),
(230, 20, '2024-03-07', 0),
(231, 21, '2024-03-07', 1),
(232, 22, '2024-03-07', 0),
(233, 23, '2024-03-07', 1),
(234, 24, '2024-03-07', 0),
(235, 25, '2024-03-07', 1),
(236, 1, '2024-03-08', 1),
(237, 2, '2024-03-08', 1),
(238, 3, '2024-03-08', 1),
(239, 4, '2024-03-08', 1),
(240, 5, '2024-03-08', 1),
(242, 7, '2024-03-08', 1),
(243, 8, '2024-03-08', 1),
(244, 9, '2024-03-08', 1),
(245, 10, '2024-03-08', 1),
(246, 11, '2024-03-08', 1),
(247, 12, '2024-03-08', 1),
(248, 13, '2024-03-08', 1),
(249, 14, '2024-03-08', 1),
(250, 1, '2024-03-06', 1),
(251, 2, '2024-03-06', 1),
(252, 3, '2024-03-06', 1),
(253, 1, '2024-03-09', 1),
(254, 2, '2024-03-09', 1),
(255, 3, '2024-03-09', 1),
(256, 4, '2024-03-09', 1),
(257, 5, '2024-03-09', 1),
(258, 1, '2024-03-11', 1),
(259, 2, '2024-03-11', 0),
(260, 3, '2024-03-11', 1),
(261, 4, '2024-03-11', 1),
(262, 5, '2024-03-11', 1),
(264, 1, '2024-03-12', 0),
(265, 2, '2024-03-12', 0),
(266, 3, '2024-03-12', 0),
(267, 4, '2024-03-12', 0),
(268, 1, '2024-03-13', 1),
(269, 2, '2024-03-13', 0),
(270, 3, '2024-03-13', 1),
(271, 4, '2024-03-13', 1),
(272, 5, '2024-03-13', 1),
(273, 6, '2024-03-13', 1),
(274, 7, '2024-03-13', 1),
(275, 1, '2024-03-15', 0),
(276, 2, '2024-03-15', 0),
(277, 3, '2024-03-15', 1),
(278, 4, '2024-03-15', 0),
(279, 5, '2024-03-15', 0),
(280, 1, '2024-03-14', 0),
(281, 2, '2024-03-14', 0),
(282, 3, '2024-03-14', 0),
(283, 4, '2024-03-14', 0),
(284, 5, '2024-03-14', 0),
(285, 6, '2024-03-14', 0),
(286, 7, '2024-03-14', 0),
(287, 8, '2024-03-14', 0),
(288, 9, '2024-03-14', 0),
(289, 10, '2024-03-14', 1),
(290, 1, '2024-02-12', 0),
(291, 2, '2024-02-12', 0),
(292, 3, '2024-02-12', 0),
(293, 4, '2024-02-12', 0),
(294, 5, '2024-02-12', 0),
(295, 6, '2024-02-12', 0),
(307, 1, '2024-02-13', 1),
(308, 2, '2024-02-13', 1),
(309, 3, '2024-02-13', 1),
(310, 4, '2024-02-13', 1),
(311, 1, '2024-02-14', 0),
(312, 2, '2024-02-14', 0),
(313, 3, '2024-02-14', 0),
(314, 1, '2024-02-15', 0),
(315, 2, '2024-02-15', 0),
(316, 3, '2024-02-15', 0),
(317, 4, '2024-02-15', 1),
(318, 5, '2024-02-15', 1),
(319, 6, '2024-02-15', 1),
(320, 1, '2024-02-16', 1),
(321, 2, '2024-02-16', 1),
(322, 3, '2024-02-16', 1),
(323, 4, '2024-02-16', 1),
(324, 5, '2024-02-16', 1),
(325, 1, '2024-03-16', 1),
(326, 2, '2024-03-16', 1),
(327, 3, '2024-03-16', 1),
(328, 4, '2024-03-16', 1),
(329, 5, '2024-03-16', 1),
(330, 6, '2024-03-16', 1),
(331, 7, '2024-03-16', 1),
(332, 8, '2024-03-16', 1),
(333, 9, '2024-03-16', 1),
(334, 10, '2024-03-16', 1),
(335, 1, '2024-03-18', 1),
(336, 2, '2024-03-18', 1),
(337, 3, '2024-03-18', 1),
(338, 4, '2024-03-18', 1),
(339, 5, '2024-03-18', 1),
(340, 1, '2024-03-19', 1),
(341, 2, '2024-03-19', 1),
(342, 3, '2024-03-19', 1),
(343, 4, '2024-03-19', 1),
(344, 5, '2024-03-19', 1),
(345, 6, '2024-03-19', 1),
(346, 7, '2024-03-19', 1),
(347, 8, '2024-03-19', 1),
(348, 1, '2024-03-21', 0),
(349, 2, '2024-03-21', 0),
(350, 3, '2024-03-21', 0),
(351, 4, '2024-03-21', 0),
(352, 5, '2024-03-21', 0),
(353, 6, '2024-03-21', 0),
(354, 1, '2024-03-29', 1),
(355, 2, '2024-03-29', 0),
(356, 3, '2024-03-29', 1),
(357, 4, '2024-03-29', 1),
(358, 5, '2024-03-29', 1),
(359, 6, '2024-03-29', 1);

-- --------------------------------------------------------

--
-- Table structure for table `credentials`
--

CREATE TABLE `credentials` (
  `id` int(11) NOT NULL,
  `password` varchar(255) NOT NULL,
  `roll_no` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `credentials`
--

INSERT INTO `credentials` (`id`, `password`, `roll_no`) VALUES
(21, '$2y$10$7uMNmblIM8m.2Gx3RYbghusmP8TWJViRhwBu7eWUhaJS6uL9aQZlK', 1),
(22, '$2y$10$UpmXsij0G5GfXsi5xjlBEe5VVO5ETGIh4xpun1BuAHsKjXl/AyTBi', 2),
(23, '$2y$10$opecsESfYk.Xz54HuPX/..TcK8lmM/Rjerqr9JPVracKb43HuUny6', 3),
(24, '$2y$10$kjlSx3DRZ27kvAE8xPSrcerHDa/oVrKKE3mtror2G6U7OJyusNC1K', 6),
(26, '$2y$10$2rU1WmXiwr6ley2GzPtLseiRCGPkOANDuKynPVrMJ21AOHa.r8KdS', 4),
(27, '$2y$10$nfEJHvp93MmhZH0iXcROAOfTjxAoiTz0xB.NS7foqDLuy2QEA9v2q', 5),
(28, '$2y$10$13lKXFlLT7WdIqTwtX7S0OaB8sPzOWz/ItzQqmg.ZtttwqPqxz1.K', 7),
(29, '$2y$10$KWxbV.XYJcPMbGMUwqafB.J5OBojj8v0QLgs5zUsPnzDF.QOT6LcC', 8),
(30, '$2y$10$CsaX.YHp./RuiYd7GfISGeaPtgRFBLuGaiHZgcUw5qrr6I2p2n2Sy', 9),
(31, '$2y$10$p5ynDxcPNyJFXPw94rezT.D3IfJr3TYv64rK4VEfZ788UBPnSN0J6', 10),
(32, '$2y$10$0Fcl6s6hbD18W/wBzLo3CO94EfB7X76wW3dNCUdhzF1LhUAWSpgyy', 11),
(33, '$2y$10$ak5v27gcSIn5YLdPqKUXh.8xJuXGGpcUtPTtPfbYQc/j7UEFQcVFu', 12),
(34, '$2y$10$Zx2nkzdEanCeoqGx1mNv1eknnZOFxoLjv8KrYMSQk4JBAagn8kKTa', 13),
(35, '$2y$10$AwNpCGLcziRRqtKuyO.b7O6VS5oEEEpOVs2.7JSimVj5iaPm6CuGW', 14),
(36, '$2y$10$UTUNKtJoDGcf2Jzy5NS0u.r9lZAElypDN1LKvfr26hM4TN9E6Ut6u', 15),
(37, '$2y$10$XOg.VXXiDTcKrTDFyvwQ/u7nbodcsuxRnRZC9khqKUjMnkpVmERZe', 16),
(38, '$2y$10$XKmQaHdpIhBVF5iIvS5Ln.zZlM.9raxUViz25y6lViApeE93MRXZ6', 17),
(39, '$2y$10$1nu1JSSBYbPG6mESVyN5MeJzlaZET/MyUr/PBVNunU9ZzvlLy3Hgu', 18),
(40, '$2y$10$7a4ux70pEy3TUy3VbKeRou4LeORJtz.UALfwBGMBLKIqIa5N4GEY2', 19),
(41, '$2y$10$VvpaUsrpwr4tFszin3QuQuWEwlIBFHUBoYhrVpKgMdyWviFgWxeRS', 20),
(42, '$2y$10$sae4JXhaJ6sbfoeQVsIWUumuijFuM7r.kHgQHOYv09ewBlqRLVKzK', 21),
(43, '$2y$10$TWBlLQrufmjnU7WeipHAXeNxmGt/eRkQF40pnQSURrIYCA/I25w9G', 22),
(44, '$2y$10$KToSbfGUWYDkwAUnk50m3ubk4QqSiFgg9MCuoI6SHl8ckIW6Ci/q.', 23),
(45, '$2y$10$T9R8LjnEUpN6g1af2daBf.r7NZ0khDWOYNLifoD/DVSsFt6YalJIm', 24),
(46, '$2y$10$u/RewbjMosPyezapYMiNHe7LeedMCLbcZRGMA9B/c2oWaHgIeXuLy', 25);

-- --------------------------------------------------------

--
-- Table structure for table `exam_results`
--

CREATE TABLE `exam_results` (
  `id` int(11) NOT NULL,
  `roll_no` int(3) DEFAULT NULL,
  `subject` varchar(50) NOT NULL,
  `marks` int(11) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_results`
--

INSERT INTO `exam_results` (`id`, `roll_no`, `subject`, `marks`, `semester`) VALUES
(36, 1, 'java', 20, 6),
(37, 1, 'Java', 20, 1),
(38, 1, 'Linux', 20, 1),
(39, 1, 'Python', 20, 1),
(40, 6, 'Python', 16, 1),
(41, 6, 'Linux', 20, 1),
(42, 6, 'Python', 45, 6),
(43, 6, 'English', 35, 6),
(44, 1, 'C#', 37, 6),
(45, 6, 'Linux', 45, 6),
(46, 6, 'Java', 39, 6),
(47, 1, 'ffa', 15, 1),
(48, 1, 'Linux ', 48, 6),
(49, 1, 'Python', 48, 6),
(50, 1, 'Linux', 38, 5),
(51, 1, 'Python', 45, 5),
(52, 1, 'C#', 46, 5),
(53, 1, 'Java', 44, 5),
(54, 1, 'English', 49, 6),
(55, 1, 'English', 44, 5);

-- --------------------------------------------------------

--
-- Table structure for table `student_info`
--

CREATE TABLE `student_info` (
  `first_name` varchar(30) NOT NULL,
  `last_name` varchar(30) DEFAULT NULL,
  `mobile_number` bigint(10) NOT NULL,
  `roll_no` int(3) NOT NULL,
  `email` varchar(40) NOT NULL,
  `address` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_info`
--

INSERT INTO `student_info` (`first_name`, `last_name`, `mobile_number`, `roll_no`, `email`, `address`) VALUES
('Hitesh', 'Sheregar', 9423092956, 1, 'hitesh@gmail.com', 'At Chandgad'),
('Sujan', 'Upalkar', 9420360538, 2, 'sujan@gmail.com', 'At/po: Kajirne'),
('Rajesh', 'Desai', 1111111111, 3, 'raj@gmail.com', 'At/po Ganuchiwadi'),
('Sushant', 'Neugure', 1515151515, 4, 'sus@gmail.com', 'At/po Jambre'),
('Pavan', 'Gawade', 1414141414, 5, 'pavan@gmail.com', 'At/po Shirgaon'),
('Sujit', 'Gawade', 1212121212, 6, 'sujit@gmail.com', 'At/po Chandgad'),
('Nilesh', 'Gawade', 8978445555, 7, 'nilesh@gmail.com', 'at Umgoan'),
('Shradha', 'Patil', 9546761511, 8, 'shradha@gmail.com', 'at Naganwadi'),
('Rigveda', 'Chandgadkar', 4654979455, 9, 'rigveda@gmail.com', 'at Chandgad'),
('Rajesh', 'Gawade', 4512151111, 10, 'rajesh@gmail.com', 'at Adkur'),
('Rahul', 'Gawas', 5166489112, 11, 'rahul@gmail.com', 'at Keravade'),
('Om', 'Patil', 7895494454, 12, 'om@gmail.com', 'At Shivnage'),
('Pravin', 'Patil', 9839774636, 13, 'pravin@gmail.com', 'AT Shivnage\r\n12'),
('Omkar', 'gawade', 3947234678, 14, 'omkar1@gmail.com', 'AT Kanur'),
('Shubham', 'Jadhav', 4148273467, 15, 'Shubham@gmail.com', 'AT MAHALUNGE'),
('Aarti', 'Patil', 4578965212, 16, 'Aarti@gmail.com', 'At chandgad'),
('Snehal', 'gawade', 7894561230, 17, 'snehal@gmail.com', 'At Chandgad'),
('Vishal', 'waingade', 7894561230, 18, 'vishal@gmail.com', 'AT Gudewadi'),
('Pravin', 'Harer', 9887666555, 19, 'pravin@gmail.com', 'At Ibrahimpur'),
('Sangam', 'Jadhav', 9766755878, 20, 'sangam@gmail.com', 'at Mahalunge'),
('Pranav', 'Patil', 3774736678, 21, 'pranav@gmail.com', 'At Aamroli'),
('Shivraj', 'Pilare', 7894510000, 22, 'shivraj@gmail.com', 'AT Chandgad'),
('Sujit', 'Patil', 3476572368, 23, 'sujit@gmail.com', 'AT Mahalune'),
('Aaron', 'Pinto', 3857288788, 24, 'aaron@gmail.com', 'AT chandgad'),
('Sayali', 'Patil', 5876584778, 25, 'sayali@gmail.com', 'At Asgoan');

-- --------------------------------------------------------

--
-- Table structure for table `study_materials`
--

CREATE TABLE `study_materials` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `upload_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `study_materials`
--

INSERT INTO `study_materials` (`id`, `title`, `file_path`, `upload_date`) VALUES
(40, 'Java Notes', 'C:/xampp/uploads/65e2f44a82c2f_CsHub_project.docx', '2024-03-02'),
(41, 'C# Notes', 'C:/xampp/uploads/65e320138c8a6_Untitled.png', '2024-03-02'),
(42, 'Linux Notes', 'C:/xampp/uploads/65e3202280454_Untitled.png', '2024-03-02'),
(43, 'Python', 'C:/xampp/uploads/65e320351bcb3_Untitled.png', '2024-03-02'),
(44, 'Hardware Cource', 'C:/xampp/uploads/65e3451f7435d_Untitled.png', '2024-03-02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD UNIQUE KEY `unique_attendance` (`roll_no`,`date`);

--
-- Indexes for table `credentials`
--
ALTER TABLE `credentials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `credentials_ibfk_1` (`roll_no`);

--
-- Indexes for table `exam_results`
--
ALTER TABLE `exam_results`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_result` (`roll_no`,`subject`,`semester`);

--
-- Indexes for table `student_info`
--
ALTER TABLE `student_info`
  ADD PRIMARY KEY (`roll_no`);

--
-- Indexes for table `study_materials`
--
ALTER TABLE `study_materials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=360;

--
-- AUTO_INCREMENT for table `credentials`
--
ALTER TABLE `credentials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `exam_results`
--
ALTER TABLE `exam_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `study_materials`
--
ALTER TABLE `study_materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`roll_no`) REFERENCES `student_info` (`roll_no`) ON DELETE CASCADE;

--
-- Constraints for table `credentials`
--
ALTER TABLE `credentials`
  ADD CONSTRAINT `credentials_ibfk_1` FOREIGN KEY (`roll_no`) REFERENCES `student_info` (`roll_no`) ON DELETE CASCADE;

--
-- Constraints for table `exam_results`
--
ALTER TABLE `exam_results`
  ADD CONSTRAINT `exam_results_ibfk_1` FOREIGN KEY (`roll_no`) REFERENCES `student_info` (`roll_no`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
