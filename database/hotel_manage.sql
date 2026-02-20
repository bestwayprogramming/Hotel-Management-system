-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 17, 2023 at 06:22 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel_manage`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `id` int(100) NOT NULL,
  `email` varchar(89) NOT NULL,
  `password` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`id`, `email`, `password`) VALUES
(1, 'admin@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `city_master`
--

CREATE TABLE `city_master` (
  `city_id` int(67) NOT NULL,
  `state_id` varchar(89) NOT NULL,
  `city_name` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `city_master`
--

INSERT INTO `city_master` (`city_id`, `state_id`, `city_name`) VALUES
(1, '1', 'Surat'),
(2, '2', 'Mumbai'),
(4, '', 'lithiyanaa'),
(5, '4', 'Bhubaneswar'),
(6, '4', 'puri'),
(7, '5', 'Ranchi'),
(8, '6', ' Dehradun ');

-- --------------------------------------------------------

--
-- Table structure for table `cust_booking`
--

CREATE TABLE `cust_booking` (
  `bookingid` int(11) NOT NULL,
  `roomid` int(11) NOT NULL,
  `cname` varchar(50) NOT NULL,
  `caddress` varchar(100) NOT NULL,
  `cemail` varchar(50) NOT NULL,
  `ccontact` varchar(10) NOT NULL,
  `cpincode` varchar(6) NOT NULL,
  `bookingdate` date NOT NULL,
  `checkoutdate` date NOT NULL,
  `payment` varchar(50) NOT NULL,
  `days` varchar(20) NOT NULL,
  `hotelstatus` varchar(20) NOT NULL,
  `paymenttype` varchar(20) NOT NULL,
  `paymentdate` varchar(20) NOT NULL,
  `advancepayment` varchar(20) NOT NULL,
  `remainingpayment` varchar(40) NOT NULL,
  `remaipaymentdate` date NOT NULL,
  `remainingpaymenttype` varchar(20) NOT NULL,
  `remainpayment` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `cust_reg`
--

CREATE TABLE `cust_reg` (
  `cust_id` int(67) NOT NULL,
  `fname` varchar(89) NOT NULL,
  `mname` varchar(22) NOT NULL,
  `lname` varchar(10) NOT NULL,
  `gender` varchar(11) NOT NULL,
  `address` varchar(45) NOT NULL,
  `mnumber` varchar(50) NOT NULL,
  `state` varchar(20) NOT NULL,
  `city` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `Email` varchar(45) NOT NULL,
  `password` varchar(34) NOT NULL,
  `image` varchar(100) NOT NULL,
  `status` varchar(67) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cust_reg`
--

INSERT INTO `cust_reg` (`cust_id`, `fname`, `mname`, `lname`, `gender`, `address`, `mnumber`, `state`, `city`, `dob`, `Email`, `password`, `image`, `status`) VALUES
(1, 'Ravindra', 'Jagdishbhai', 'Mistry', 'Male', 'Vanesa', '7573065677', '1', '1', '1989-05-19', 'ravi@gmail.com', '123', 'images/aaa.jfif', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_gallery`
--

CREATE TABLE `hotel_gallery` (
  `hg_id` int(12) NOT NULL,
  `hgallery` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hotel_gallery`
--

INSERT INTO `hotel_gallery` (`hg_id`, `hgallery`) VALUES
(1, 'image/gallery1.jpg'),
(2, 'image/gallery2.jpg'),
(3, 'image/gallery3.jpg'),
(4, 'image/gallery4.jpg'),
(5, 'image/gallery5.jpg'),
(6, 'image/gallery6.jpg'),
(7, 'image/gallery8.jpg'),
(8, 'image/gallery7.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_reg`
--

CREATE TABLE `hotel_reg` (
  `hid` int(11) NOT NULL,
  `hname` varchar(50) NOT NULL,
  `haddress` varchar(100) NOT NULL,
  `mobileno` varchar(10) NOT NULL,
  `hstateid` int(11) NOT NULL,
  `hcityid` int(11) NOT NULL,
  `hemailid` varchar(50) NOT NULL,
  `hpassword` varchar(20) NOT NULL,
  `hlogo` varchar(200) NOT NULL,
  `hmap` varchar(5000) NOT NULL,
  `hstatus` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hotel_reg`
--

INSERT INTO `hotel_reg` (`hid`, `hname`, `haddress`, `mobileno`, `hstateid`, `hcityid`, `hemailid`, `hpassword`, `hlogo`, `hmap`, `hstatus`) VALUES
(1, 'Sai Pak', 'Mumbai', '7474747474', 2, 2, 'sai@gmail.com', 'Admin@12345', 'image/aaa.jfif', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d7813392.964549121!2d72.24440521179588!3d17.01713117640833!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1673886924858!5m2!1sen!2sin\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'Active'),
(2, 'Tulsi Hotel', 'Bardoli', '7474747474', 1, 1, 'tulsi@gmail.com', '123', 'image/download (6).jfif', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d7813392.964549121!2d72.24440521179588!3d17.01713117640833!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1673886924858!5m2!1sen!2sin\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_type`
--

CREATE TABLE `hotel_type` (
  `htid` int(67) NOT NULL,
  `htype` varchar(89) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hotel_type`
--

INSERT INTO `hotel_type` (`htid`, `htype`) VALUES
(1, 'Single Room'),
(2, 'Double Room'),
(3, 'Hall'),
(4, 'Family Room'),
(5, 'Single room Ac'),
(6, 'Double Room Ac');

-- --------------------------------------------------------

--
-- Table structure for table `inquire`
--

CREATE TABLE `inquire` (
  `iid` int(67) NOT NULL,
  `iname` varchar(89) NOT NULL,
  `inumber` varchar(90) NOT NULL,
  `imessage` varchar(1000) NOT NULL,
  `istatus` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `room_entry`
--

CREATE TABLE `room_entry` (
  `room_id` int(11) NOT NULL,
  `ht_id` int(11) NOT NULL,
  `floor_type` varchar(20) NOT NULL,
  `roomno` varchar(20) NOT NULL,
  `description` varchar(5000) NOT NULL,
  `price` varchar(20) NOT NULL,
  `image1` varchar(50) NOT NULL,
  `image2` varchar(50) NOT NULL,
  `image3` varchar(50) NOT NULL,
  `image4` varchar(50) NOT NULL,
  `image5` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL,
  `hotelid` int(11) NOT NULL,
  `adult` varchar(10) NOT NULL,
  `child` varchar(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `room_entry`
--

INSERT INTO `room_entry` (`room_id`, `ht_id`, `floor_type`, `roomno`, `description`, `price`, `image1`, `image2`, `image3`, `image4`, `image5`, `status`, `hotelid`, `adult`, `child`) VALUES
(1, 1, 'Ground Floor', '1', 'good room', '1500', 'abc/download (6).jfif', 'abc/download (6).jfif', 'abc/download (6).jfif', 'abc/download (6).jfif', 'abc/download (6).jfif', 'Active', 2, '2', '1'),
(2, 1, 'First Floor', '101', 'Good Room', '1500', 'abc/download (6).jfif', 'abc/download (6).jfif', 'abc/download (6).jfif', 'abc/download (6).jfif', 'abc/download (6).jfif', 'Active', 2, '2', '1'),
(3, 2, 'First Floor', '111', 'good room', '3000', 'abc/download (8).jfif', 'abc/download (8).jfif', 'abc/download (8).jfif', 'abc/download (8).jfif', 'abc/download (8).jfif', 'Active', 2, '4', '0'),
(4, 1, 'Third Floor', '301', 'Good room', '2000', 'abc/images.jfif', 'abc/images.jfif', 'abc/images.jfif', 'abc/images.jfif', 'abc/images.jfif', 'Active', 1, '1', '1'),
(5, 2, 'Second Floor', '201', 'Good', '2000', 'abc/kkkk.jfif', 'abc/kkkk.jfif', 'abc/kkkk.jfif', 'abc/kkkk.jfif', 'abc/kkkk.jfif', 'Active', 1, '4', '2');

-- --------------------------------------------------------

--
-- Table structure for table `state_master`
--

CREATE TABLE `state_master` (
  `state_id` int(67) NOT NULL,
  `state_name` varchar(89) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `state_master`
--

INSERT INTO `state_master` (`state_id`, `state_name`) VALUES
(1, 'Gujarat'),
(2, 'Maharastra'),
(4, 'aodisha'),
(5, 'Jharkhand '),
(6, 'Uttarakhand');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `city_master`
--
ALTER TABLE `city_master`
  ADD PRIMARY KEY (`city_id`);

--
-- Indexes for table `cust_booking`
--
ALTER TABLE `cust_booking`
  ADD PRIMARY KEY (`bookingid`);

--
-- Indexes for table `cust_reg`
--
ALTER TABLE `cust_reg`
  ADD PRIMARY KEY (`cust_id`);

--
-- Indexes for table `hotel_gallery`
--
ALTER TABLE `hotel_gallery`
  ADD PRIMARY KEY (`hg_id`);

--
-- Indexes for table `hotel_reg`
--
ALTER TABLE `hotel_reg`
  ADD PRIMARY KEY (`hid`);

--
-- Indexes for table `hotel_type`
--
ALTER TABLE `hotel_type`
  ADD PRIMARY KEY (`htid`);

--
-- Indexes for table `inquire`
--
ALTER TABLE `inquire`
  ADD PRIMARY KEY (`iid`);

--
-- Indexes for table `room_entry`
--
ALTER TABLE `room_entry`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `state_master`
--
ALTER TABLE `state_master`
  ADD PRIMARY KEY (`state_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `city_master`
--
ALTER TABLE `city_master`
  MODIFY `city_id` int(67) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cust_booking`
--
ALTER TABLE `cust_booking`
  MODIFY `bookingid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cust_reg`
--
ALTER TABLE `cust_reg`
  MODIFY `cust_id` int(67) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hotel_gallery`
--
ALTER TABLE `hotel_gallery`
  MODIFY `hg_id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `hotel_reg`
--
ALTER TABLE `hotel_reg`
  MODIFY `hid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `hotel_type`
--
ALTER TABLE `hotel_type`
  MODIFY `htid` int(67) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `inquire`
--
ALTER TABLE `inquire`
  MODIFY `iid` int(67) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `room_entry`
--
ALTER TABLE `room_entry`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `state_master`
--
ALTER TABLE `state_master`
  MODIFY `state_id` int(67) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
