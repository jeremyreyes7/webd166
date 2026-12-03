-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 02:22 AM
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
-- Database: `myblog`
--

-- --------------------------------------------------------

--
-- Table structure for table `entries`
--

CREATE TABLE `entries` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `entry` text NOT NULL,
  `date_entered` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `entries`
--

INSERT INTO `entries` (`id`, `title`, `entry`, `date_entered`) VALUES
(1, 'The tallest mountain on Earth isn\'t what you think it is', 'While most people think Mt Everest, it is actually Mauna Kea and Mauna Loa in Hawaii, the twin volcanoes, are taller than Mount Everest as 4.2km of their height is submerged underwater.', '2026-12-02 17:12:20'),
(2, 'A horsepower isn\'t actually a single horse', 'From a study in 1993, data showed that the maximum power a horse can produce is 18,000W, or around 24 horsepower.', '2026-12-02 17:13:15'),
(3, 'Driving into the air and then into space', 'If we could drive straight up without any restrictions (gravity, air, etc), it would only take one hour to get to space', '2026-12-02 17:16:23'),
(4, 'Apple trees', 'In terms of plant families, apples are actually in the Rosaceae family.', '2026-12-02 17:17:14'),
(5, 'Elephants can\'t jump', 'Because of the way their legs are built, they can carry an insane amount of weight but not spring upwards (to jump).', '2026-12-02 17:18:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `entries`
--
ALTER TABLE `entries`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `entries`
--
ALTER TABLE `entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
