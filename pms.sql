-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2023 at 04:57 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`) VALUES
(2, 'admin', 'ahirheni55@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `phno` bigint(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `sub` varchar(50) NOT NULL,
  `msg` varchar(300) NOT NULL,
  `cdate` date NOT NULL DEFAULT current_timestamp(),
  `approval` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `phno`, `email`, `sub`, `msg`, `cdate`, `approval`) VALUES
(1, 'heni', 9898931184, 'heni@gmail.com', 'inquire', 'vcsr7hsbeoifoh', '2023-03-12', ''),
(2, 'meet', 98765322, 'meet@gmail.com', 'inquire', 'djokjd', '0000-00-00', ''),
(3, 'aeni', 8907654321, 'aeni@gmail.com', 'inquire', 'nothing', '2023-03-13', '');

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `fid` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `femail` varchar(50) NOT NULL,
  `fpwd` varchar(50) NOT NULL,
  `degree` varchar(50) NOT NULL,
  `fmob` varchar(10) NOT NULL,
  `gender` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`fid`, `fname`, `femail`, `fpwd`, `degree`, `fmob`, `gender`) VALUES
(2, 'heni', 'heni@gmail.com', '123', 'MCA', '7812345645', 'female'),
(3, 'tisha', 'tisha@gmail.com', '123', 'B.E.', '9876987645', 'female'),
(4, 'neelam', 'neelam@gmail.com', '123', 'MCA , PhD', '9724893178', 'female'),
(6, 'ved', 'v@gmail.com', '123', 'MCA', '9724893178', 'male'),
(7, 'sahil', 's@gmail.com', '123', 'MSc. IT', '8234567890', 'male');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `sid` int(11) NOT NULL,
  `sname` varchar(50) NOT NULL,
  `semail` varchar(50) NOT NULL,
  `spwd` varchar(10) NOT NULL,
  `smob` varchar(10) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `address` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`sid`, `sname`, `semail`, `spwd`, `smob`, `dob`, `gender`, `address`) VALUES
(1, 'tisha', 'tishamistry26@gmail.com', '123', '8976543210', '2003-02-01', 'female', 'sayan'),
(2, 'heni', 'heni@gmail.com', '123', '9876543210', '2002-12-11', 'female', 'jlkdhslk'),
(3, 'nilam nakrani', 'nilam@gmail.com', '123', '8899123450', '2003-01-01', 'female', 'surat'),
(4, 'aeni', '2003heniahir@gmail.com', '123', '9912345678', '2002-03-01', 'female', 'surat');

-- --------------------------------------------------------

--
-- Table structure for table `tblnotice`
--

CREATE TABLE `tblnotice` (
  `id` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `msg` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblnotice`
--

INSERT INTO `tblnotice` (`id`, `title`, `msg`) VALUES
(1, 'Sport Day', 'to inform all the students and faculty that on the date of 28 feb 2023 there is a sport day in our college');

-- --------------------------------------------------------

--
-- Table structure for table `tblproject`
--

CREATE TABLE `tblproject` (
  `pid` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL,
  `gmember` int(10) NOT NULL,
  `mname1` varchar(100) NOT NULL,
  `memail1` varchar(50) NOT NULL,
  `mmob1` bigint(10) NOT NULL,
  `mname2` varchar(100) NOT NULL,
  `memail2` varchar(50) NOT NULL,
  `mmob2` bigint(10) NOT NULL,
  `mname3` varchar(100) NOT NULL,
  `memail3` varchar(50) NOT NULL,
  `mmob3` bigint(10) NOT NULL,
  `mname4` varchar(100) DEFAULT NULL,
  `memail4` varchar(50) DEFAULT NULL,
  `mmob4` bigint(10) DEFAULT NULL,
  `guide` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblproject`
--

INSERT INTO `tblproject` (`pid`, `title`, `type`, `gmember`, `mname1`, `memail1`, `mmob1`, `mname2`, `memail2`, `mmob2`, `mname3`, `memail3`, `mmob3`, `mname4`, `memail4`, `mmob4`, `guide`) VALUES
(2, 'sms', 'web', 3, 'tisha', 't@gmail.com', 9876543210, 'heni', 'h@gmail.com', 9087654321, 'nilam', 'n@gmail.com', 8907654321, '', '', 0, 'ved');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`fid`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `tblnotice`
--
ALTER TABLE `tblnotice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblproject`
--
ALTER TABLE `tblproject`
  ADD PRIMARY KEY (`pid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `fid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblnotice`
--
ALTER TABLE `tblnotice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblproject`
--
ALTER TABLE `tblproject`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
