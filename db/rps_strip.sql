-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 02, 2022 at 02:39 AM
-- Server version: 5.7.36-cll-lve
-- PHP Version: 7.3.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rps_strip`
--

-- --------------------------------------------------------

--
-- Table structure for table `banking_details`
--

CREATE TABLE `banking_details` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL DEFAULT '0',
  `holder_name` varchar(255) DEFAULT NULL,
  `branch_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `Ifsc_code` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `billing_add`
--

CREATE TABLE `billing_add` (
  `billing_add_id` int(11) NOT NULL,
  `userid` int(11) NOT NULL DEFAULT '0',
  `billing_name` varchar(255) DEFAULT NULL,
  `billing_email` varchar(255) DEFAULT NULL,
  `billing_phone` varchar(255) DEFAULT NULL,
  `billing_state` varchar(255) DEFAULT NULL,
  `billing_city` varchar(255) DEFAULT NULL,
  `billing_country` varchar(255) DEFAULT NULL,
  `billing_zip` varchar(255) DEFAULT NULL,
  `billing_address` varchar(255) DEFAULT NULL,
  `added_on` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `billing_add`
--

INSERT INTO `billing_add` (`billing_add_id`, `userid`, `billing_name`, `billing_email`, `billing_phone`, `billing_state`, `billing_city`, `billing_country`, `billing_zip`, `billing_address`, `added_on`) VALUES
(1, 13, 'Ijaz Ahmed', 'ijazahmed00@gmail.com', '+919932305247', 'West Bengal', 'Kolkata', 'US', '700124', 'Jessore Road West', '2021-12-16 13:38:33'),
(2, 12, 'Strip Woman', 'kate@gmail.com', '0987682323', 'Lesotho', 'Durban', 'US', '700158', 'Durban, South Africa', '2022-01-10 10:32:54'),
(3, 25, 'Fredrick Sykes', 'Fsykes87@gmail.com', '6262600457', 'CA', 'West Covina', 'US', '91791', '542 N HOMEREST AVE, WEST COVINA, WEST COVINA, WEST COVINA, WEST COVINA\r\nWEST COVINA', '2022-01-28 19:40:35'),
(4, 26, 'Developer', 'ijaz.highflyer@gmail.com', '0000000000', 'Nigeria', 'Abuja', 'US', '000000', 'Abuja , Nigeria', '2022-02-02 09:31:47');

-- --------------------------------------------------------

--
-- Table structure for table `game`
--

CREATE TABLE `game` (
  `game_id` int(11) NOT NULL,
  `userid` int(11) NOT NULL DEFAULT '0',
  `game_rating` decimal(10,1) DEFAULT NULL,
  `game_title` varchar(255) DEFAULT NULL,
  `game_desc` longtext,
  `game_price` decimal(10,2) DEFAULT NULL,
  `game_feature_img` varchar(255) DEFAULT NULL,
  `rock_img` varchar(255) DEFAULT NULL,
  `paper_img` varchar(255) DEFAULT NULL,
  `scissors_img` varchar(255) DEFAULT NULL,
  `dressed_video` varchar(255) DEFAULT NULL,
  `remove_clothes_video` varchar(255) DEFAULT NULL,
  `topless_video` varchar(255) DEFAULT NULL,
  `braless_video` varchar(255) DEFAULT NULL,
  `skirtless_video` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `game`
--

INSERT INTO `game` (`game_id`, `userid`, `game_rating`, `game_title`, `game_desc`, `game_price`, `game_feature_img`, `rock_img`, `paper_img`, `scissors_img`, `dressed_video`, `remove_clothes_video`, `topless_video`, `braless_video`, `skirtless_video`) VALUES
(1, 1, 4.5, 'Game 1', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 50.00, '61dbf76ba11e5.jpg', NULL, NULL, NULL, '61dbf76ba12f3.mp4', '61dbf76ba1691.mp4', '61dbf76be1a4c.mp4', '61dbf76beefab.mp4', '61dbf76befca4.mp4'),
(2, 2, NULL, 'Game 2', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 60.00, '61dbf81ba7f16.jpg', NULL, NULL, NULL, '61dbf81ba7f99.mp4', '61dbf81c02b15.mp4', '61dbf81c03ac6.mp4', '61dbf81c04a09.mp4', '61dbf81c1113f.mp4'),
(3, 3, NULL, 'Game 3', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 45.00, '61dbf9279cbf1.jpg', NULL, NULL, NULL, '61dbf9279cc73.mp4', '61dbf9279cf78.mp4', '61dbf927e82aa.mp4', '61dbf927e9122.mp4', '61dbf927e9d7d.mp4'),
(4, 4, NULL, 'Game 4', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 55.00, '61dbf9ebd3cec.jpg', NULL, NULL, NULL, '61dbf9ebd3d66.mp4', '61dbf9ebd4077.mp4', '61dbf9ec0a903.mp4', '61dbf9ec4edd3.mp4', '61dbf9ec4fafd.mp4'),
(5, 5, NULL, 'Game 5', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 50.00, '61dc01b41cdce.jpg', NULL, NULL, NULL, '61dc01b41ce4b.mp4', '61dc01b41d15e.mp4', '61dc01b4670f0.mp4', '61dc01b475905.mp4', '61dc01b476631.mp4'),
(6, 6, NULL, 'Game 6', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 52.00, '61dc022df060c.jpg', NULL, NULL, NULL, '61dc022df06ad.mp4', '61dc022df09b2.mp4', '61dc022e2b38a.mp4', '61dc022e39ba5.mp4', '61dc022e475ae.mp4'),
(7, 7, NULL, 'Game 7', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 35.00, '61dc02f542bfa.jpg', NULL, NULL, NULL, '61dc02f542c72.mp4', '61dc02f542fd9.mp4', '61dc02f5659a0.mp4', '61dc02f57360a.mp4', '61dc02f5816b9.mp4'),
(8, 8, NULL, 'Game 8', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 45.00, '61dc03a43fe88.jpg', NULL, NULL, NULL, '61dc03a43ff25.mp4', '61dc03a440265.mp4', '61dc03a47f70e.mp4', '61dc03a48df9c.mp4', '61dc03a48ecd6.mp4'),
(9, 9, NULL, 'Game 9', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 60.00, '61dc0440e01ef.jpg', NULL, NULL, NULL, '61dc0440e0287.mp4', '61dc0440e060d.mp4', '61dc0441423e1.mp4', '61dc04415007b.mp4', '61dc044150d46.mp4'),
(10, 10, NULL, 'Game 10', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 67.00, '61dc0511c9716.jpg', NULL, NULL, NULL, '61dc0511c97a9.mp4', '61dc0511c9b60.mp4', '61dc05120dd88.mp4', '61dc05121cd37.mp4', '61dc05122a696.mp4'),
(11, 11, 3.5, 'Game 11', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 59.00, '61dc05cb610b0.jpg', NULL, NULL, NULL, '61dc05cb61157.mp4', '61dc05cb614dd.mp4', '61dc05cbc2864.mp4', '61dc05cbc3885.mp4', '61dc05cbc4536.mp4'),
(12, 12, 3.5, 'Game 12', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 38.00, '61dc0691024a4.jpg', NULL, NULL, NULL, '61dc06910257c.mp4', '61dc0691028cc.mp4', '61dc06914f713.mp4', '61dc069150644.mp4', '61dc0691515fc.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `money_request`
--

CREATE TABLE `money_request` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL DEFAULT '0',
  `withdrawal_method` int(11) NOT NULL DEFAULT '0',
  `request_amount` double(10,2) DEFAULT NULL,
  `date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `money_request`
--

INSERT INTO `money_request` (`id`, `userid`, `withdrawal_method`, `request_amount`, `date`) VALUES
(1, 1, 2, 1.00, '2022-01-17 17:49:01');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `price` float(10,2) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` int(11) NOT NULL DEFAULT '0',
  `user_id` int(11) NOT NULL,
  `added_by` int(11) NOT NULL DEFAULT '0',
  `order_id` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `totalprice` float(10,2) NOT NULL,
  `shipping_charge` float(10,2) NOT NULL,
  `shipping_status` int(11) NOT NULL DEFAULT '0',
  `promocode` varchar(255) NOT NULL,
  `discount` varchar(255) NOT NULL,
  `shipping_date` varchar(255) DEFAULT NULL,
  `delivery_date` varchar(255) DEFAULT NULL,
  `refund_status` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `product_id`, `price`, `date`, `status`, `user_id`, `added_by`, `order_id`, `qty`, `totalprice`, `shipping_charge`, `shipping_status`, `promocode`, `discount`, `shipping_date`, `delivery_date`, `refund_status`) VALUES
(1, 11, 59.00, '2022-01-10 11:04:58', 1, 12, 11, 'OR761095', '1', 59.00, 0.00, 0, '', '', NULL, NULL, 0),
(2, 10, 67.00, '2022-01-10 11:07:53', 1, 12, 10, 'OR413790', '1', 67.00, 0.00, 0, '', '', NULL, NULL, 0),
(3, 11, 59.00, '2022-01-29 08:10:35', 0, 25, 11, 'OR019835', '1', 59.00, 0.00, 0, '', '', NULL, NULL, 0),
(4, 1, 50.00, '2022-02-02 09:32:34', 1, 26, 1, 'OR364059', '1', 50.00, 0.00, 0, '', '', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `product_review`
--

CREATE TABLE `product_review` (
  `pr_id` int(11) NOT NULL,
  `pr_product_id` int(11) NOT NULL DEFAULT '0',
  `pr_name` varchar(255) DEFAULT NULL,
  `pr_email` varchar(255) DEFAULT NULL,
  `pr_review` longtext,
  `pr_rating` decimal(10,2) DEFAULT NULL,
  `pr_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product_review`
--

INSERT INTO `product_review` (`pr_id`, `pr_product_id`, `pr_name`, `pr_email`, `pr_review`, `pr_rating`, `pr_date`) VALUES
(1, 11, 'Strip Woman', 'kate@gmail.com', 'enjoying', 3.50, '2022-01-10 10:28:19'),
(2, 12, 'Strip Woman', 'kate@gmail.com', 'most valuable', 3.50, '2022-01-10 11:13:37'),
(3, 1, 'Dev', 'ijaz.sharika@gmail.com', 'good', 4.50, '2022-02-02 09:31:03');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `subscribed_by` int(11) NOT NULL DEFAULT '0',
  `subscribed_to` int(11) NOT NULL DEFAULT '0',
  `_date` datetime DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `subscribed_by`, `subscribed_to`, `_date`, `status`) VALUES
(1, 25, 14, '2022-01-29 01:12:33', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `usertype` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `loginstatus` int(11) NOT NULL,
  `paypal` varchar(255) NOT NULL,
  `added_by` int(11) NOT NULL DEFAULT '0',
  `admin_added_on` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `name`, `lastname`, `email`, `phone`, `img`, `password`, `usertype`, `status`, `loginstatus`, `paypal`, `added_by`, `admin_added_on`) VALUES
(1, 'Admin', 'Panel', 'admin@gmail.com', '9999999999', '61daf962099091.png', 'ecd00aa1acd325ba7575cb0f638b04a5', 1, 1, 1, 'paypal@gmail.com', 0, '2022-01-09 15:04:02'),
(2, 'Admin', 'One', 'admin1@gmail.com', '0987654321', '5bc47e2cb6d5c.jpg', 'd3c12aea46ff7a2639e10fed01da1551', 2, 0, 1, '', 0, '2020-06-06 14:30:29'),
(3, 'Test', 'User', 'user1@gmail.com', '0098765432', '5bc47e6bcd6aa.jpg', 'd3c12aea46ff7a2639e10fed01da1551', 3, 0, 1, '', 1, '2020-06-06 14:30:40'),
(4, 'Demo', 'User', 'user2@gmail.com', '099876543', '5bc47f4940dde.png', 'd3c12aea46ff7a2639e10fed01da1551', 3, 0, 0, '', 2, '2020-06-06 14:30:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `present_add` longtext,
  `permanent_add` longtext,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `fees` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `usertype` int(11) NOT NULL DEFAULT '0',
  `wallet_balance` double(10,2) DEFAULT NULL,
  `added_on` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `lastlogin` datetime DEFAULT NULL,
  `lastlogout` datetime DEFAULT NULL,
  `user_status` int(11) NOT NULL DEFAULT '1',
  `pin_code` varchar(255) DEFAULT NULL,
  `rating` float(10,2) DEFAULT NULL,
  `loginstatus` int(11) NOT NULL DEFAULT '1',
  `cover_img` varchar(255) DEFAULT NULL,
  `hide_subscribers` int(11) NOT NULL DEFAULT '0',
  `hide_dob` int(11) NOT NULL DEFAULT '0',
  `hide_country` int(11) NOT NULL DEFAULT '0',
  `hide_profile` int(11) NOT NULL DEFAULT '0',
  `hide_last_seen` int(11) NOT NULL DEFAULT '0',
  `paypal_email` varchar(255) DEFAULT NULL,
  `zelle_email` varchar(255) DEFAULT NULL,
  `payoneer_email` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `name`, `email`, `mobile`, `gender`, `dob`, `image`, `present_add`, `permanent_add`, `city`, `state`, `country`, `fees`, `payment_method`, `password`, `usertype`, `wallet_balance`, `added_on`, `lastlogin`, `lastlogout`, `user_status`, `pin_code`, `rating`, `loginstatus`, `cover_img`, `hide_subscribers`, `hide_dob`, `hide_country`, `hide_profile`, `hide_last_seen`, `paypal_email`, `zelle_email`, `payoneer_email`, `status`) VALUES
(1, 'silvia', 'Silvia', 'johnny@gmail.com', '0987682323', NULL, NULL, '61dbf5f969331.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, 54.00, '2022-02-02 09:32:34', '2022-02-02 14:37:24', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 1, NULL, NULL, NULL, 1),
(2, 'stripqueen', 'Strip Queen', 'john@gmail.com', '0332589123', NULL, NULL, '61dbf83938d5b.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, NULL, '2022-01-10 09:11:21', '2022-01-10 14:39:20', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(3, 'rpsaria', 'RPS Aria', 'harry@gmail.com', '0332589123', NULL, NULL, '61dbf894cdeb2.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, NULL, '2022-01-10 09:12:52', '2022-01-10 14:42:41', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(4, 'princessJasmine', 'Princess Jasmine', 'donald@gmail.com', '0332589123', NULL, NULL, '61dbfa033fee1.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, NULL, '2022-01-10 09:18:59', '2022-01-10 14:46:47', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(5, 'anglemolli', 'Angle Molli', 'denver@gmail.com', '0332589123', NULL, NULL, '61dc0088274cd.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, NULL, '2022-01-10 09:46:48', '2022-01-10 15:16:28', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(6, 'stripparadise', 'Strip Paradise', 'robert@gmail.com', '0332589123', NULL, NULL, '61dc0243ab6e3.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, NULL, '2022-01-10 09:54:11', '2022-01-10 15:22:34', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(7, 'the_cam_girl', 'The Cam Girl', 'tom@gmail.com', '0332589123', NULL, NULL, '61dc02a9c0fd3.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, NULL, '2022-01-10 09:55:53', '2022-01-10 15:25:09', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(8, 'strip_girl', 'Strip Girl', 'david@gmail.com', '0332589123', NULL, NULL, '61dc03c0530f9.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, NULL, '2022-01-10 10:00:32', '2022-01-10 15:28:00', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(9, 'rps_stripping', 'RPS Stripping', 'daniel@gmail.com', '0987682323', NULL, NULL, '61dc03ea3fe21.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, NULL, '2022-01-10 10:01:14', '2022-01-10 15:31:06', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(10, 'jas123', 'Stripping Jas', 'benjamin@gmail.com', '0332589123', NULL, NULL, '61dc052f301f1.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, 60.00, '2022-01-10 11:07:53', '2022-01-10 15:33:56', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(11, 'molliRPS', 'Molli RPS', 'steve@gmail.com', '0332589123', NULL, NULL, '61dc05754ca41.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, 53.00, '2022-01-10 11:04:58', '2022-01-10 15:37:41', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(12, 'stripWoman', 'Strip Woman', 'kate@gmail.com', '0987682323', NULL, NULL, '61dc06ae2705f.jpg', 'Durban, South Africa', NULL, 'Durban', 'Lesotho', 'South Africa', NULL, NULL, '202cb962ac59075b964b07152d234b70', 2, 301.00, '2022-01-13 08:02:54', '2022-01-13 13:32:54', NULL, 1, '700158', NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 1),
(13, 'ijaz00', 'Ijaz Ahmed', 'ijazahmed00@gmail.com', NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '202cb962ac59075b964b07152d234b70', 1, NULL, '2022-01-09 14:52:17', '2021-12-31 18:03:23', NULL, 1, NULL, NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(14, 'Tester1', 'Rick', 'test@test.com', NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '098f6bcd4621d373cade4e832627b4f6', 2, NULL, '2022-01-09 14:52:17', '2021-12-17 06:30:40', NULL, 1, NULL, NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(15, 'Snowden', 'Edward', 'tester1@test.com', NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '098f6bcd4621d373cade4e832627b4f6', 1, NULL, '2022-01-09 14:52:17', '2021-12-22 03:11:12', NULL, 1, NULL, NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(16, 'freddytest', 'Fredrick Sykes', 'fsykes87@gmail.com', NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '098f6bcd4621d373cade4e832627b4f6', 2, NULL, '2022-01-09 14:52:17', '2021-12-28 09:31:32', NULL, 1, NULL, NULL, 1, '', 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(17, 'Testing1', 'Test test', 'testing1@gmail.com', NULL, NULL, '1987-01-09', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '098f6bcd4621d373cade4e832627b4f6', 1, NULL, '2022-01-10 16:13:23', '2022-01-10 21:43:23', NULL, 1, NULL, NULL, 1, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL, 1),
(18, 'Rjames', 'Rick', 'rjames@gmail.com', NULL, NULL, '2022-01-12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '098f6bcd4621d373cade4e832627b4f6', 1, NULL, '2022-01-10 20:31:34', '2022-01-11 02:01:34', NULL, 1, NULL, NULL, 1, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL, 1),
(19, 'player01', 'Player', 'player01@gmail.com', NULL, NULL, '2022-01-16', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '202cb962ac59075b964b07152d234b70', 1, NULL, '2022-01-16 10:57:31', '2022-01-16 16:27:31', NULL, 1, NULL, NULL, 1, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL, 1),
(20, 'Fredyfoxx', 'Freddy', 'tester@test.com', NULL, NULL, '1987-01-09', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'd8b6e40b15c794f955f642d391f188c6', 1, NULL, '2022-01-24 00:53:24', '2022-01-24 06:23:24', NULL, 1, NULL, NULL, 1, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL, 1),
(24, 'ewhite', 'Erick white', 'ewhite@gmail.com', NULL, NULL, '1978-03-19', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '6b976b873a65261c2e5bda5635ae32fc', 2, NULL, '2022-01-28 19:36:06', NULL, NULL, 1, NULL, NULL, 1, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL, 0),
(25, 'fssykes', 'Fredrick Sykes', 'sugafr33@protonmail.com', NULL, NULL, '1978-03-19', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '6b976b873a65261c2e5bda5635ae32fc', 1, NULL, '2022-01-28 19:42:20', '2022-01-29 01:12:20', NULL, 1, NULL, NULL, 1, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL, 1),
(26, 'shar', 'Dev', 'ijaz.sharika@gmail.com', NULL, NULL, '2022-02-10', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '285e2b7982276f50f11861c3ca5799a7', 1, NULL, '2022-02-02 09:29:02', '2022-02-02 14:59:02', NULL, 1, NULL, NULL, 1, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banking_details`
--
ALTER TABLE `banking_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `billing_add`
--
ALTER TABLE `billing_add`
  ADD PRIMARY KEY (`billing_add_id`);

--
-- Indexes for table `game`
--
ALTER TABLE `game`
  ADD PRIMARY KEY (`game_id`);

--
-- Indexes for table `money_request`
--
ALTER TABLE `money_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_review`
--
ALTER TABLE `product_review`
  ADD PRIMARY KEY (`pr_id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banking_details`
--
ALTER TABLE `banking_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `billing_add`
--
ALTER TABLE `billing_add`
  MODIFY `billing_add_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `game`
--
ALTER TABLE `game`
  MODIFY `game_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `money_request`
--
ALTER TABLE `money_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product_review`
--
ALTER TABLE `product_review`
  MODIFY `pr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
