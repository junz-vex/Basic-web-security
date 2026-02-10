-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2024 at 05:26 PM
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
-- Database: `books`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `id_number` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact_number` varchar(15) DEFAULT NULL,
  `first_name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `extension_name` varchar(10) DEFAULT NULL,
  `age` int(255) NOT NULL,
  `birthday` date NOT NULL,
  `sex` enum('male','female') NOT NULL,
  `password` varchar(255) NOT NULL,
  `street_purok` varchar(100) DEFAULT NULL,
  `barangay` varchar(50) DEFAULT NULL,
  `city_municipal` varchar(50) DEFAULT NULL,
  `province` varchar(50) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `zipcode` varchar(10) DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `id_number`, `email`, `contact_number`, `first_name`, `username`, `middle_name`, `last_name`, `extension_name`, `age`, `birthday`, `sex`, `password`, `street_purok`, `barangay`, `city_municipal`, `province`, `country`, `zipcode`, `registration_date`) VALUES
(31, '2022-0945', 'florencecris.solayao@csucc.edu.ph', '09234432111', 'Cris', 'admin', '', 'Cris', '', 0, '2003-04-04', 'male', '$2y$10$aNF8Eh6KuuabwveZ2n3it.VkcjOCxTnD70/A2XEujay63NA.8o0cq', 'Asdsad', 'Asdasd', 'Asdad', 'Adasd', 'Asdasd', '1234', '2024-11-25 22:25:23'),
(72, '2022-0804', 'richardjames.junio@csucc.edu.ph', '09441425279', 'Richard James', 'main.admin', 'Agoring', 'Junio', 'X', 22, '2002-10-16', 'male', '$2y$10$5SF6T9ODoOi.2FHc4QU5hOixyS7s2WHemk7lbPIYo6UxNShpWQ9km', '1b', 'Buhang1', 'Magallanes', 'Agusan Del Norte', 'Philippines', '8606', '2024-12-06 09:01:17'),
(73, '2022-0503', 'jobelynrose.japos@gmail.com', '09661625279', 'James', 'main.admin2', '', 'Junio', '', 22, '2002-10-16', 'male', '$2y$10$kgaAvgHPB0bT30IRVWBrSe8DKsc.NrMcbXMdxMg6tQevNa1Ao/odq', '1b', 'Buhang', 'Magallanes', 'Agusan Del Norte', 'Philippines', '8604', '2024-12-06 09:27:54'),
(74, '2022-0688', 'rjunioz@gmail.com', '09551525276', 'Richard James', 'upper.admin', '', 'Junio', '', 22, '2002-10-16', 'male', '$2y$10$z52huN4JlHgyyPXokQHDhu.XrkQji/UnBh2rRn.xLOdUQV59XEOYq', '1b', 'Buhang', 'Magallanes', 'Agusan Del Norte', 'Philippines', '8604', '2024-12-06 15:04:18'),
(75, '2022-0681', 'richardjames.junz.junio@csucc.edu.ph', '09661625270', 'Richard James', 'admin.richard', '', 'Junio', 'JR', 22, '2002-10-16', 'male', '$2y$10$CSRqLbQBmZPC8xqARkFrn.LAloJY6QEcxHWxpPvH1NaGwaVT4fpYG', 'Purok-1', 'Caloc-An', 'Magallanes', 'Agusan Del Norte', 'Philippines', '8604', '2024-12-16 08:22:37'),
(76, '', '', '', '', '', '', '', '', 0, '0000-00-00', '', '$2y$10$aR2vNG9jQyG1uCppjK5rW.Z4MM2GRhgSbQPt2jEbFL2HeZgaxAViu', '', 'caloc-an', '', '', '', '', '2024-12-17 01:55:33'),
(77, '2022-0680', 'jobelynrose.japosz@gmail.com', '09441425275', 'Richard James', 'main.admin12', '', 'Junio', '', 26, '1998-10-06', 'male', '$2y$10$mSI9lKsDTU9SWyVlHHG.CewIazdN6HLQkxN7SRw/XGnbvSJlYsjBK', 'Purok-11', 'Buhang', 'Magallanes', 'Agusan Del Norte', 'Philippines', '8604', '2024-12-17 02:55:09'),
(78, '2022-0687', 'jobelynrose.japoss@gmail.com', '09441425271', 'Richard James', 'main.admin14', '', 'Junio', '', 22, '2002-10-16', 'male', '$2y$10$j6mi7hjlgDiuVzOJuKZJUuEyhTPQy52mX2GZR7vz2.7yyaOM5Jf3.', 'Purok-11', 'Buhang', 'Magallanes', 'Agusan Del Norte', 'Philippines', '8604', '2024-12-17 14:22:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `id_number` (`id_number`),
  ADD UNIQUE KEY `password` (`password`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
