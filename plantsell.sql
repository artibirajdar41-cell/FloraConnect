-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Mar 12, 2025 at 08:59 PM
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

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`a_id`, `a_flag`, `a_name`, `a_email`, `a_pass`) VALUES
(1, 1, 'admin', 'admin@gmail.com', 'e10adc3949ba59abbe56e057f20f883e');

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

--
-- Dumping data for table `bid_his`
--

INSERT INTO `bid_his` (`bd_id`, `p_id`, `u_id`, `bd_price`, `bd_time`, `bd_flag`) VALUES
(1, 2, 2, 13000, '1551728955', 1),
(2, 2, 1, 13100, '1551728992', 1),
(3, 2, 2, 13990, '1551729018', 1);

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

--
-- Dumping data for table `brand`
--

INSERT INTO `brand` (`b_id`, `c_id`, `a_id`, `b_name`, `b_desc`) VALUES
(1, 1, 1, 'Mobile', 'test'),
(2, 1, 1, 'laptop', 'test'),
(3, 1, 1, 'Television', 'test'),
(4, 1, 1, 'Camera', 'test'),
(5, 2, 1, 'Refrigirator', 'test'),
(6, 2, 1, 'Air Condition', 'test'),
(7, 2, 1, 'Water Purifiler', 'test'),
(8, 3, 1, 'Men Clothing', 'test'),
(9, 3, 1, 'Men Footwear', 'test'),
(10, 3, 1, 'Smart Watchs', 'test'),
(11, 4, 1, 'Women Clothing', 'test'),
(12, 4, 1, 'Women Footwear', 'test'),
(13, 4, 1, 'Jewellery', 'test'),
(14, 4, 1, 'Beauty & Groomings', 'test'),
(15, 6, 1, 'four wheeler', 'test');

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

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cr_id`, `u_id`, `p_id`, `cr_flag`, `ca_dt`, `o_code`, `cr_qty`, `cr_tot`, `on_id`) VALUES
(1, 1, 2, 2, '1551992447', '2019ord-1', 1, '12990', 1),
(3, 1, 7, 2, '1551992638', '2019ord-2', 1, '9499', 2),
(5, 5, 2, 2, '1552045323', '2019ord-1', 1, '12990', 3),
(6, 5, 2, 2, '1552045420', '2019ord-2', 1, '12990', 4),
(7, 5, 7, 2, '1552045519', '2019ord-2', 1, '9499', 4),
(8, 5, 1, 2, '1552045629', '2019ord-3', 1, '4999', 5),
(9, 7, 2, 2, '1552057818', '2019ord-1', 2, '25980', 7),
(10, 5, 2, 2, '1552124233', '2019ord-4', 1, '12990', 8),
(11, 5, 2, 2, '1552229172', '2019ord-5', 1, '12990', 9),
(12, 8, 3, 2, '1552394865', '2019ord-1', 1, '6990', 10),
(14, 10, 2, 2, '1552550075', '2019ord-1', 1, '12990', 11),
(15, 10, 5, 2, '1552550414', '2019ord-2', 1, '1699', 12),
(16, 11, 5, 2, '1552651124', '2019ord-1', 2, '3398', 13),
(18, 12, 5, 2, '1552821419', '2019ord-1', 3, '5097', 14),
(19, 12, 7, 2, '1552821432', '2019ord-1', 1, '9499', 14),
(20, 12, 1, 2, '1552821507', '2019ord-1', 1, '4999', 14),
(21, 12, 15, 2, '1552822866', '2019ord-2', 2, '56398', 15),
(22, 1, 3, 2, '1553700263', '2019ord-3', 3, '20970', 16),
(23, 5, 34, 2, '1554299593', '2019ord-6', 1, '22999', 21),
(24, 5, 21, 2, '1554354988', '2019ord-7', 1, '100000', 26),
(25, 5, 29, 2, '1554355118', '2019ord-8', 1, '860', 28),
(26, 5, 37, 2, '1554355170', '2019ord-9', 1, '1999', 29),
(27, 10, 32, 2, '1554798297', '2019ord-3', 1, '1400', 30),
(29, 10, 34, 1, '1554798452', '2019ord-4', 1, '22999', 0),
(30, 12, 20, 2, '1554809813', '2019ord-3', 1, '599', 31),
(31, 12, 17, 2, '1554809838', '2019ord-3', 1, '399', 31),
(32, 12, 2, 2, '1554809991', '2019ord-4', 1, '12990', 32),
(33, 2, 38, 2, '1733513339', '2024ord-1', 1, '700', 33),
(34, 2, 39, 2, '1741717430', '2025ord-2', 1, '50', 34);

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

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`c_id`, `a_id`, `c_nm`, `c_desc`, `c_parent`) VALUES
(10, 0, 'Fruit Plant', 'fruits', 0),
(11, 0, 'Indoor flower plant', 'indoor', 0),
(12, 0, 'indoor bonsiue plant', 'indoor', 0),
(13, 0, 'outdoor plant', 'outdoor', 0);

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

--
-- Dumping data for table `dealer`
--

INSERT INTO `dealer` (`d_id`, `o_id`, `a_id`, `d_name`, `d_addr`, `d_contact`, `d_altcnt`, `d_protype`, `d_proid`, `d_email`, `d_pass`, `d_flag`) VALUES
(1, 0, 1, 'sell', 'solapur', 8007026979, 9823040456, '', '', 'sell@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 1),
(2, 0, 1, 'flipcart', 'solapur', 9876543211, 5453765432, '', '', 'flip@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 1);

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

--
-- Dumping data for table `obill`
--

INSERT INTO `obill` (`o_id`, `o_code`, `h_id`, `u_id`, `o_flag`, `o_tot`, `o_auth`, `o_addr`, `ob_dt`, `sts_flag`) VALUES
(1, '2019ord-1', '', 1, 1, '12990', 'ba34690066e95694b84f95bd459417d1', '296 A ekta nagar solapur', '1551992488', 0),
(2, '2019ord-2', '', 1, 1, '9499', '1e7b651c0263b25e9c90b844002b68ee', '296 A ekta nagar solapur', '1551992911', 0),
(3, '2019ord-1', '', 5, 1, '12990', '16da6da4f8c98908d53e87417f28d21e', '370,west mangalwar peth,solapur', '1552045338', 0),
(4, '2019ord-2', '', 5, 1, '22489', 'a5e00e78f623957a5bccef64694e39a8', '370,west mangalwar peth,solapur', '1552045530', 0),
(5, '2019ord-3', '', 5, 1, '4999', 'd227aded881ffdb75f2f729d125998b2', '370,west mangalwar peth,solapur', '1552045644', 0),
(6, '2019ord-1', '', 7, 1, '25980', '86f0926bbd40a16cc582ba58d9a08bd9', '177/A Ekta nagar,solapur', '1552058903', 0),
(7, '2019ord-1', '', 7, 1, '25980', '86f0926bbd40a16cc582ba58d9a08bd9', '177/A Ekta nagar,solapur', '1552058909', 0),
(8, '2019ord-4', '', 5, 1, '12990', '9a959b1a533d6eec76e11890ed9772b2', '370,west mangalwar peth,solapur', '1552124244', 0),
(9, '2019ord-5', '', 5, 1, '12990', '671148997584849cb1ca303b48201455', '370,west mangalwar peth,solapur', '1552229183', 0),
(10, '2019ord-1', '', 8, 1, '6990', '3ed0635d119de4c735013cbbbd7c23f2', 'Solapur', '1552394895', 0),
(11, '2019ord-1', '', 10, 1, '12990', '2a358d8707e6e428a191001cb34def22', 'A27, Shri shail nagar, solapur', '1552550112', 0),
(12, '2019ord-2', '', 10, 1, '1699', '94006fbfa9158c85fb0665984fc5872f', 'A27, Shri shail nagar, solapur', '1552550426', 0),
(13, '2019ord-1', '', 11, 1, '1699', 'b13a10b42d0546b3979f16e7cdd32bc2', 'Ekt solapur', '1552651154', 0),
(14, '2019ord-1', '', 12, 1, '16197', '376494c47c44fcfec12cb52f12efd231', 'Solapur', '1552821534', 0),
(15, '2019ord-2', '', 12, 1, '28199', 'e5f66c3758dfaa6670c484e226b0543b', 'Solapur', '1552822879', 0),
(16, '2019ord-3', '', 1, 1, '6990', '8311cbd1784ebfcd8c87348028641a2c', '296 A ekta nagar solapur', '1553700298', 0),
(17, '2019ord-6', '', 5, 1, '22999', '126442baaa0452ddffc8177356e67754', '370,west mangalwar peth,solapur', '1554299620', 0),
(18, '2019ord-6', '', 5, 1, '22999', '126442baaa0452ddffc8177356e67754', '370,west mangalwar peth,solapur', '1554299620', 0),
(19, '2019ord-6', '', 5, 1, '22999', '126442baaa0452ddffc8177356e67754', '370,west mangalwar peth,solapur', '1554299620', 0),
(20, '2019ord-6', '', 5, 1, '22999', '126442baaa0452ddffc8177356e67754', '370,west mangalwar peth,solapur', '1554299621', 0),
(21, '2019ord-6', '', 5, 1, '22999', '126442baaa0452ddffc8177356e67754', '370,west mangalwar peth,solapur', '1554299621', 0),
(22, '2019ord-7', '', 5, 1, '100000', 'ac67a3fa89ead7fc692c4b5128ba9205', '370,west mangalwar peth,solapur', '1554355003', 0),
(23, '2019ord-7', '', 5, 1, '100000', 'ac67a3fa89ead7fc692c4b5128ba9205', '370,west mangalwar peth,solapur', '1554355003', 0),
(24, '2019ord-7', '', 5, 1, '100000', 'ac67a3fa89ead7fc692c4b5128ba9205', '370,west mangalwar peth,solapur', '1554355004', 0),
(25, '2019ord-7', '', 5, 1, '100000', 'ac67a3fa89ead7fc692c4b5128ba9205', '370,west mangalwar peth,solapur', '1554355004', 0),
(26, '2019ord-7', '', 5, 1, '100000', 'ac67a3fa89ead7fc692c4b5128ba9205', '370,west mangalwar peth,solapur', '1554355005', 0),
(27, '2019ord-8', '', 5, 1, '860', '70ee6120356dde9ce5fbf3c15fdc6012', '370,west mangalwar peth,solapur', '1554355141', 0),
(28, '2019ord-8', '', 5, 1, '860', '70ee6120356dde9ce5fbf3c15fdc6012', '370,west mangalwar peth,solapur', '1554355141', 0),
(29, '2019ord-9', '', 5, 1, '1999', 'eb0bb6a18817272ab2679a979d38b5da', '370,west mangalwar peth,solapur', '1554355181', 0),
(30, '2019ord-3', '', 10, 1, '1400', '96174d230efda2a0d8cd0776d1e17915', 'A27, Shri shail nagar, solapur', '1554798315', 0),
(31, '2019ord-3', '', 12, 1, '998', '093e4c790dc21e3546e8ac47051cf020', 'Solapur', '1554809875', 0),
(32, '2019ord-4', '', 12, 1, '12990', 'ab511309d60ba22a1e041c5b32c6e528', 'Solapur', '1554810011', 0),
(33, '2024ord-1', '', 2, 1, '700', '859425823e25a860ef1f8312558e7a54', '296 A ekta nagar solapur', '1734284804', 0),
(34, '2025ord-2', '', 2, 1, '50', 'bf3f6a583f93c41fe898b5868c891151', '296 A ekta nagar solapur', '1741717438', 0);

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

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`p_id`, `b_id`, `c_id`, `a_id`, `u_id`, `p_name`, `p_price`, `up_price`, `p_brand`, `p_desc`, `p_proimg`, `p_title`, `p_link`, `token`, `p_time`, `p_flag`) VALUES
(38, 6, 12, 1, 0, 'mango', 700, 0, '', 'mango tree', '1733511267mango.jpg', 'gtitle', 'vG04baGgHxc', 'd995ea362dc5f84d5adc2b7142b5959d', '1733511267', 0),
(39, 0, 11, 1, 0, 'rose', 50, 0, '', 'rose flower', '1741716813rose.jpg', 'rose plant', 'kMgR_oPeQCI', '47068ec8640cd7c05ad88c28500461b6', '1741716813', 0);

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

--
-- Dumping data for table `providertype`
--

INSERT INTO `providertype` (`spt_id`, `c_id`, `a_id`, `o_id`, `spt_typeheading`, `spt_desc`, `spt_logo`) VALUES
(1, 2, 1, 1, 'Plumber', 'In this competitive world we all need an edge.', 'fa fa-home'),
(2, 2, 1, 1, ' Electronics & Appliances', 'Has your AC kaput! No need to fret and fume as help is just a click/call away.', 'fa fa-laptop'),
(3, 2, 1, 1, 'Car Repair & Services', 'Fly anywhere in the world or to any destination within the country in any airlines.', 'fa fa-car'),
(4, 2, 1, 1, 'Bike Repair & Services', 'Whatever your electronic equipment may be, whichever brand it may belong to there is no guarantee that one day when it will not stop working will not come.', 'fa fa-motorcycle'),
(5, 2, 1, 1, 'Pest Control Service', 'We have the power to lead a successful happy life in our hands.', 'fa fa-shield'),
(6, 2, 1, 1, 'Beauty salon Services', 'Beauty Treatment. Yes, it is something that everyone needs.', 'fa fa-asterisk'),
(7, 2, 1, 1, 'furniture Service', 'Stranded somewhere on the road!', 'fa fa-wheelchair'),
(8, 2, 1, 1, 'CCTV and Home Security', 'Want a new look for your home/office?', 'fa fa-gamepad'),
(9, 2, 1, 1, 'Newspeper and Magsines', 'It is better to be safe than sorry. From keeping an eye indoors (eg. Domestic helps at home and to enhance employeeâ€™s productivity at office)', 'fa fa-book'),
(10, 2, 1, 1, 'Pet Seller', 'Yes, a fan or a tube or a switchboard or any electrical appliance suddenly refusing to be switched on can get on your nerves.', 'fa fa-paw'),
(11, 2, 1, 1, 'Wedding Planner and House Party', 'From birthdays to reunions to weddings and anniversaries, these memorable occasions call for unforgettable planning.', 'fa fa-birthday-cake'),
(12, 2, 1, 1, 'Home Tution And Classes', 'we want our children to be the best. Itâ€™s a cut throat competition out there. The question is not just of the schooling and colleges but of professional studies as well.', 'fa fa-users');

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

--
-- Dumping data for table `serviceprovider`
--

INSERT INTO `serviceprovider` (`s_id`, `a_id`, `spt_id`, `s_name`, `s_address`, `s_contact`, `s_alternatecnt`, `s_email`, `s_desc`, `s_minvisit`, `s_landmark`, `reg_date`, `s_latlong`) VALUES
(1, 1, 2, 'Aishwarya', 'B/58,kadadi nagar, solapur', 9561798874, 9404043673, 'aish123@gmail.com', 'Electrician', 1000, 'Kinara Hotel', '2017-03-02', 1111),
(2, 1, 1, 'Pooja', 'plot 289,kumtha  naka ,solapur', 7768930209, 9689651233, 'pooja@gmail.com', 'Dress Designer', 1000, 'sai hospital', '2017-03-02', 237),
(3, 1, 1, 'Jagruti Mata', 'Nehru Nagar, Bijapur Road, Bijapur Road Sholapur, Solapur - 413002,', 8446478494, 8446434494, 'Jagruti@gmail.com', 'Your requirement is sent to the selected relevant businesses', 234, 'solapur', '2017-03-01', 0);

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
-- Dumping data for table `user`
--

INSERT INTO `user` (`u_id`, `u_name`, `u_addr`, `u_contact`, `u_email`, `u_pass`, `u_flag`, `pincode`) VALUES
(1, 'rajesh', '296 A ekta nagar solapur', 8007026979, 'r@g.c', 'e10adc3949ba59abbe56e057f20f883e', 1, 443223),
(2, 'amol katare', '296 A ekta nagar solapur', 9823040456, 'a@g.c', 'e10adc3949ba59abbe56e057f20f883e', 1, 413006),
(3, 'rekhakatare', 'solapur', 9923384529, 'rekhakatare@gmail.om', '25d55ad283aa400af464c76d713c07ad', 1, 413005),
(4, 'aishwarya', 'railway lines', 7765497542, 'aishwarya@gmail.com', '57ac36adc5258c1b8048a7d7bd966a73', 1, 413001),
(5, 'Ratnesh', '370,west mangalwar peth,solapur', 7588262027, 'ratneshladda2@gmail.com', '25d55ad283aa400af464c76d713c07ad', 1, 413002),
(6, '125e6', 'New pacvha peth', 0, 'gavaye@mail.com', '0659c7992e268962384eb17fafe88364', 1, 0),
(7, 'yash', '177/A Ekta nagar,solapur', 8855048478, 'yashwantg143143@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 1, 413006),
(8, 'Supriya', 'Solapur', 7588323354, 's@gmail.com', '25d55ad283aa400af464c76d713c07ad', 1, 413000),
(9, 'Supriya', 'Solapur', 7588323358, 's@gmail.com', '25d55ad283aa400af464c76d713c07ad', 1, 413000),
(10, 'Shruti Kshirsagar', 'A27, Shri shail nagar, solapur', 8390919912, 'shrutikshirsagar24@gmail.com', '25d55ad283aa400af464c76d713c07ad', 1, 413002),
(11, 'Amol', 'Ekt solapur', 1234567891, 'adk@gmail.com', '25d55ad283aa400af464c76d713c07ad', 1, 413004),
(12, 'Mahesh', 'Solapur', 8788292660, 'maheshmaccha@gmail.com', '25d55ad283aa400af464c76d713c07ad', 1, 413006),
(13, 'Farukh shaikh', '98,Kalyan Nagar-3,Aasra,Jule Solapur,Solapur', 9503478571, 'farukh19feb@gmail.com', '973ed546bb2f62dd29ebd727383ee173', 1, 413003),
(14, 'sak', 'abz 123', 7507404040, 'sak@gmail.com', 'ef73781effc5774100f87fe2f437a435', 1, 413002),
(15, 'Abhi', 'Solapur', 9156081298, 'abhirajchoudhari1999@gmail.c', 'f5f091a697cd91c4170cda38e81f4b1a', 1, 413006),
(16, 'Onkar Kshirsagar', 'Somwar peth solapur', 9049195335, '123@gmail.com', '161fbf47ada9d7f0336f6e9baf1b6b6e', 1, 413002);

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
  MODIFY `p_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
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
