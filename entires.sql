-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 09, 2025 at 08:19 AM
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
-- Database: `diary`
--

-- --------------------------------------------------------

--
-- Table structure for table `entires`
--

CREATE TABLE `entires` (
  `id` int(11) NOT NULL,
  `title` varchar(1023) NOT NULL,
  `message` text NOT NULL,
  `date` date NOT NULL,
  `image_name` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `entires`
--

INSERT INTO `entires` (`id`, `title`, `message`, `date`, `image_name`) VALUES
(1, 'Why PHP is Amazing?', 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Unde tempore ipsum quam praesentium dignissimos iure eaque, natus libero laborum molestiae! Sint tempore rerum facilis repudiandae doloremque maxime saepe officia natus quos recusandae qui, accusamus dicta! Earum placeat laboriosam atque porro, tempore autem eligendi modi ipsa beatae temporibus numquam quidem repellendus?', '2025-02-09', 'b2.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `entires`
--
ALTER TABLE `entires`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `entires`
--
ALTER TABLE `entires`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
