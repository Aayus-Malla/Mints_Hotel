-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: June 23, 2025
-- Server version: 10.1.37-MariaDB
-- PHP Version: 7.1.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- Database: `db_hotel`

-- Table structure for table `admin`
CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(500) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(100) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(500) NOT NULL,
  `gender` varchar(500) NOT NULL,
  `dob` text NOT NULL,
  `contact` text NOT NULL,
  `address` varchar(500) NOT NULL,
  `image` varchar(2000) NOT NULL,
  `created_on` date NOT NULL,
  `group_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Dumping data for table `admin`
INSERT INTO `admin` (`id`, `username`, `email`, `password`, `fname`, `lname`, `gender`, `dob`, `contact`, `address`, `image`, `created_on`, `group_id`) VALUES
(3, 'Mintu', 'mintu12@gmail.com', 'aa73bbbf34c66137eecf2ff4843d8f11116d2d75e9020a43b8cf3fcdd3901b2e', 'Aayush', 'Malla', 'Male', '2003-02-14', '9823776621', 'Kapan', 'img_2.jpg', '2025-06-23', 0);

-- Table structure for table `manage_website`
CREATE TABLE `manage_website` (
  `id` int(11) NOT NULL,
  `title` varchar(600) NOT NULL,
  `short_title` varchar(600) NOT NULL,
  `logo` text NOT NULL,
  `footer` text NOT NULL,
  `currency_code` varchar(600) NOT NULL,
  `currency_symbol` varchar(600) NOT NULL,
  `login_logo` text NOT NULL,
  `invoice_logo` text NOT NULL,
  `background_login_image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `manage_website` (`id`, `title`, `short_title`, `logo`, `footer`, `currency_code`, `currency_symbol`, `login_logo`, `invoice_logo`, `background_login_image`) VALUES
(0, '', '', 'mintu.png', '', '', '', 'mintu.png', '', 'u.png');

-- Table structure for table `tbl_booking`
CREATE TABLE `tbl_booking` (
  `id` int(200) NOT NULL,
  `name` varchar(500) NOT NULL,
  `roomname` varchar(500) NOT NULL,
  `kidno` int(200) NOT NULL,
  `adultno` int(200) NOT NULL,
  `fromdate` date NOT NULL,
  `todate` date NOT NULL,
  `taxamount` int(200) NOT NULL,
  `totalamount` int(200) NOT NULL,
  `paid` int(200) NOT NULL,
  `created_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `tbl_booking` (`id`, `name`, `roomname`, `kidno`, `adultno`, `fromdate`, `todate`, `taxamount`, `totalamount`, `paid`, `created_date`) VALUES
(43, 'Plant Based Store', '11', 1, 1, '2025-06-25', '2025-06-27', 6656, 6400, 0, '2025-06-22');

-- Table structure for table `tbl_customer`
CREATE TABLE `tbl_customer` (
  `id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `birthdate` date NOT NULL,
  `contact` varchar(200) NOT NULL,
  `address` varchar(300) NOT NULL,
  `created_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `tbl_customer` (`id`, `name`, `email`, `gender`, `birthdate`, `contact`, `address`, `created_date`) VALUES
(4, 'Aayush Bikram Malla', 'mallamalla11@gmail.com', 'Male', '2000-12-02', '9806742198', 'Kapan, Kathmandu', '2025-06-24');

-- Table structure for table `tbl_payment`
CREATE TABLE `tbl_payment` (
  `id` int(100) NOT NULL,
  `bookingid` int(100) NOT NULL,
  `amount` int(100) NOT NULL,
  `datee` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `tbl_payment` (`id`, `bookingid`, `amount`, `datee`) VALUES
(8, 43, 6656, '2025-06-26');

-- Table structure for table `tbl_rooms`
CREATE TABLE `tbl_rooms` (
  `id` int(50) NOT NULL,
  `floorno` int(50) NOT NULL,
  `roomname` varchar(50) NOT NULL,
  `peradultprice` int(50) NOT NULL,
  `perkidprice` int(50) NOT NULL,
  `color` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `tbl_rooms` (`id`, `floorno`, `roomname`, `peradultprice`, `perkidprice`, `color`) VALUES
(11, 2, 'Super A/C', 1800, 300, 'Mixed Green and White'),
(12, 1, 'Double', 1550, 200, 'Lite Pink'),
(13, 1, 'Superior', 1300, 150, 'Lite Orange'),
(14, 1, 'Triple', 1450, 250, 'Medium Yellow'),
(15, 1, 'Quad', 1100, 100, 'Purple'),
(18, 2, 'Deluxe', 1400, 130, 'Black'),
(19, 2, 'A/C', 1200, 130, 'Mint Green'),
(20, 3, 'ViewPoint', 2100, 500, 'White'),
(21, 3, 'ViewPoint2', 2300, 550, 'WaterBlue'),
(22, 4, 'TopView', 3100, 700, 'Night and Day View'),
(23, 4, 'TopView2', 3200, 720, 'Nature View');

-- Table structure for table `tbl_tax`
CREATE TABLE `tbl_tax` (
  `id` int(50) NOT NULL,
  `taxname` varchar(50) NOT NULL,
  `percentage` int(50) NOT NULL,
  `shortcode` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `tbl_tax` (`id`, `taxname`, `percentage`, `shortcode`) VALUES
(1, 'Goods And Services Tax', 5, 'GST'),
(4, 'Service Tax', 4, 'ST'),
(6, 'Goods Tax', 3, 'GT');

-- Indexes for tables
ALTER TABLE `admin` ADD PRIMARY KEY (`id`);
ALTER TABLE `manage_website` ADD PRIMARY KEY (`id`);
ALTER TABLE `tbl_booking` ADD PRIMARY KEY (`id`);
ALTER TABLE `tbl_customer` ADD PRIMARY KEY (`id`);
ALTER TABLE `tbl_payment` ADD PRIMARY KEY (`id`);
ALTER TABLE `tbl_rooms` ADD PRIMARY KEY (`id`);
ALTER TABLE `tbl_tax` ADD PRIMARY KEY (`id`);

-- AUTO_INCREMENT for tables
ALTER TABLE `admin` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `manage_website` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `tbl_booking` MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;
ALTER TABLE `tbl_customer` MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
ALTER TABLE `tbl_payment` MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
ALTER TABLE `tbl_rooms` MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
ALTER TABLE `tbl_tax` MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

COMMIT;
-- End of SQL Dump