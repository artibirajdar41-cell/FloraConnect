-- FloraConnect (plantsell) - database structure only.
-- Personal data removed. Add your own sample data after importing.

-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Apr 19, 2025 at 05:54 AM
-- Server version: 10.1.16-MariaDB
-- PHP Version: 5.6.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `plantsell`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `a_id` int(50) NOT NULL,
  `a_flag` int(5) NOT NULL,
  `a_name` varchar(255) NOT NULL,
  `a_email` varchar(255) NOT NULL,
  `a_pass` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `bid_his`
--

CREATE TABLE `bid_his` (
  `bd_id` int(10) NOT NULL,
  `p_id` int(10) NOT NULL,
  `u_id` int(10) NOT NULL,
  `bd_price` bigint(15) NOT NULL,
  `bd_time` varchar(100) NOT NULL,
  `bd_flag` smallint(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `brand`
--

CREATE TABLE `brand` (
  `b_id` int(50) NOT NULL,
  `c_id` int(50) NOT NULL,
  `a_id` int(50) NOT NULL,
  `b_name` varchar(255) NOT NULL,
  `b_desc` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cr_id` int(10) NOT NULL,
  `u_id` int(10) NOT NULL,
  `p_id` int(10) NOT NULL,
  `cr_flag` smallint(5) NOT NULL,
  `ca_dt` varchar(200) NOT NULL,
  `o_code` varchar(100) NOT NULL,
  `cr_qty` int(10) NOT NULL,
  `cr_tot` varchar(100) NOT NULL,
  `on_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `c_id` int(255) NOT NULL,
  `a_id` int(50) NOT NULL,
  `c_nm` varchar(255) NOT NULL,
  `c_desc` varchar(500) NOT NULL,
  `c_parent` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `dealer`
--

CREATE TABLE `dealer` (
  `d_id` int(100) NOT NULL,
  `o_id` int(100) NOT NULL,
  `a_id` int(50) NOT NULL,
  `d_name` varchar(255) NOT NULL,
  `d_addr` varchar(255) NOT NULL,
  `d_contact` bigint(15) NOT NULL,
  `d_altcnt` bigint(20) NOT NULL,
  `d_protype` varchar(255) NOT NULL,
  `d_proid` varchar(255) NOT NULL,
  `d_email` varchar(255) NOT NULL,
  `d_pass` varchar(500) NOT NULL,
  `d_flag` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `obill`
--

CREATE TABLE `obill` (
  `o_id` int(10) NOT NULL,
  `o_code` varchar(100) NOT NULL,
  `h_id` varchar(200) NOT NULL,
  `u_id` int(10) NOT NULL,
  `o_flag` int(10) NOT NULL,
  `o_tot` varchar(100) NOT NULL,
  `o_auth` varchar(500) NOT NULL,
  `o_addr` varchar(500) NOT NULL,
  `ob_dt` varchar(200) NOT NULL,
  `sts_flag` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `organization`
--

CREATE TABLE `organization` (
  `o_id` int(100) NOT NULL,
  `o_name` varchar(255) NOT NULL,
  `o_contact` bigint(15) NOT NULL,
  `o_addr` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `p_id` int(100) NOT NULL,
  `b_id` int(50) NOT NULL,
  `c_id` int(50) NOT NULL,
  `a_id` int(50) NOT NULL,
  `u_id` int(50) NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `p_price` bigint(15) NOT NULL,
  `up_price` bigint(10) NOT NULL,
  `p_brand` varchar(255) NOT NULL,
  `p_desc` varchar(500) NOT NULL,
  `p_proimg` varchar(255) NOT NULL,
  `p_title` varchar(100) NOT NULL,
  `p_link` varchar(100) NOT NULL,
  `token` varchar(500) NOT NULL,
  `p_time` varchar(100) NOT NULL,
  `p_flag` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `providertype`
--

CREATE TABLE `providertype` (
  `spt_id` int(50) NOT NULL,
  `c_id` int(50) NOT NULL,
  `a_id` int(50) NOT NULL,
  `o_id` int(50) NOT NULL,
  `spt_typeheading` varchar(255) NOT NULL,
  `spt_desc` varchar(500) NOT NULL,
  `spt_logo` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `serviceprovider`
--

CREATE TABLE `serviceprovider` (
  `s_id` int(50) NOT NULL,
  `a_id` int(50) NOT NULL,
  `spt_id` int(50) NOT NULL,
  `s_name` varchar(250) NOT NULL,
  `s_address` varchar(255) NOT NULL,
  `s_contact` bigint(15) NOT NULL,
  `s_alternatecnt` bigint(15) NOT NULL,
  `s_email` varchar(255) NOT NULL,
  `s_desc` varchar(255) NOT NULL,
  `s_minvisit` int(50) NOT NULL,
  `s_landmark` varchar(255) NOT NULL,
  `reg_date` varchar(255) NOT NULL,
  `s_latlong` int(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `u_id` int(100) NOT NULL,
  `u_name` varchar(255) NOT NULL,
  `u_addr` varchar(255) NOT NULL,
  `u_contact` bigint(15) NOT NULL,
  `u_email` varchar(255) NOT NULL,
  `u_pass` varchar(500) NOT NULL,
  `u_flag` int(5) NOT NULL,
  `pincode` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`a_id`);

--
-- Indexes for table `bid_his`
--
ALTER TABLE `bid_his`
  ADD PRIMARY KEY (`bd_id`);

--
-- Indexes for table `brand`
--
ALTER TABLE `brand`
  ADD PRIMARY KEY (`b_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cr_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `dealer`
--
ALTER TABLE `dealer`
  ADD PRIMARY KEY (`d_id`);

--
-- Indexes for table `obill`
--
ALTER TABLE `obill`
  ADD PRIMARY KEY (`o_id`);

--
-- Indexes for table `organization`
--
ALTER TABLE `organization`
  ADD PRIMARY KEY (`o_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`p_id`);

--
-- Indexes for table `providertype`
--
ALTER TABLE `providertype`
  ADD PRIMARY KEY (`spt_id`);

--
-- Indexes for table `serviceprovider`
--
ALTER TABLE `serviceprovider`
  ADD PRIMARY KEY (`s_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`u_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `a_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `bid_his`
--
ALTER TABLE `bid_his`
  MODIFY `bd_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `brand`
--
ALTER TABLE `brand`
  MODIFY `b_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cr_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;
--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `c_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
--
-- AUTO_INCREMENT for table `dealer`
--
ALTER TABLE `dealer`
  MODIFY `d_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `obill`
--
ALTER TABLE `obill`
  MODIFY `o_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;
--
-- AUTO_INCREMENT for table `organization`
--
ALTER TABLE `organization`
  MODIFY `o_id` int(100) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `p_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;
--
-- AUTO_INCREMENT for table `providertype`
--
ALTER TABLE `providertype`
  MODIFY `spt_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `serviceprovider`
--
ALTER TABLE `serviceprovider`
  MODIFY `s_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `u_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
