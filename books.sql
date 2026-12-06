-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 04:39 PM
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
-- Database: `ipt2`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `isbn` varchar(20) NOT NULL,
  `title` varchar(150) NOT NULL,
  `author` varchar(100) NOT NULL,
  `year` int(11) NOT NULL,
  `copies` int(11) NOT NULL,
  `available` tinyint(1) NOT NULL,
  `subtitle` varchar(150) DEFAULT NULL,
  `genres` varchar(150) NOT NULL,
  `shelf_floor` int(11) NOT NULL,
  `shelf_section` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`isbn`, `title`, `author`, `year`, `copies`, `available`, `subtitle`, `genres`, `shelf_floor`, `shelf_section`) VALUES
('978-971-0000-03', 'Florante at Laura', 'Francisco Balagtas', 1838, 4, 1, NULL, 'Poetry,Classic', 2, 'Filipiniana'),
('978-971-0000-04', 'Noli Me Tangere', 'Jose Rizal', 1887, 3, 1, 'The Social Cancer', 'Novel,Classic', 1, 'Filipiniana'),
('978-971-0000-05', 'El Filibusterismo', 'Jose Rizal', 1891, 2, 0, NULL, 'Novel,Classic', 1, 'Filipiniana'),
('978-971-0000-06', 'Ibong Adarna', 'Anonymous', 1800, 5, 1, NULL, 'Fantasy,Classic', 2, 'Literature'),
('978-971-0000-07', 'The Little Prince', 'Antoine de Saint-Exupery', 1943, 3, 0, 'A Children\'s Story', 'Fantasy,Adventure', 1, 'Foreign Books'),
('978-971-0000-08', 'Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', 1997, 6, 1, NULL, 'Fantasy,Adventure', 3, 'Fiction'),
('978-971-0000-09', 'The Art of Programming', 'John Smith', 2020, 4, 1, NULL, 'Technology,Education', 3, 'Computer Science'),
('978-971-0000-10', 'Introduction to Computers', 'David Johnson', 2022, 2, 1, 'Basic Computer Knowledge', 'Technology,Education', 3, 'Computer Science');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`isbn`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
