-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 01, 2026 at 04:17 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `greendigital`
--

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

CREATE TABLE `content` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content_name` varchar(255) NOT NULL,
  `content_info` varchar(255) NOT NULL,
  `con_link` varchar(255) DEFAULT NULL,
  `con_img` varchar(255) NOT NULL,
  `point` int(11) NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `show_start` varchar(255) DEFAULT NULL,
  `show_end` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `content`
--

INSERT INTO `content` (`id`, `user_id`, `content_name`, `content_info`, `con_link`, `con_img`, `point`, `time`, `show_start`, `show_end`) VALUES
(2, 0, 'ขั้นตอนการใช้งานระบบ', 'adamdsvmaejrminaponrsva\r\n\r\n', 'pdf/pdf175643438268b10fce512f0.pdf', 'img/img175644961568b14b4f0f02f.png', 5, '2025-12-25 02:57:26', '2025-12-16 14:02', '2025-12-16 14:03'),
(4, 0, 'ขั้นตอนการใช้งาน', 'lorem', 'pdf/pdf175673194668b59a2a99144.pdf', 'img/img175673194668b59a2a98ee5.png', 5, '2025-12-25 02:57:29', '2025-11-06 22:34', NULL),
(8, 0, 'asasfc', 'ascasc', NULL, 'img/img1762228143690977af56fbc.png', 3, '2025-12-25 02:57:33', '2025-11-06 22:35', NULL),
(10, 1, 'ขั้นตอนการใช้งาน', 'ascsapsjdnvo;sajv', NULL, 'img/img1762441024690cb740f15f4.jpg', 2, '2025-12-25 02:57:36', '2025-11-06 22:40', '2025-11-06 22:50');

-- --------------------------------------------------------

--
-- Table structure for table `data_elec`
--

CREATE TABLE `data_elec` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `section` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `details` varchar(255) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `hours` varchar(255) DEFAULT NULL,
  `unit` varchar(255) NOT NULL,
  `sum_power` varchar(255) NOT NULL,
  `save` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_elec`
--

INSERT INTO `data_elec` (`id`, `user_id`, `section`, `type`, `date`, `details`, `quantity`, `hours`, `unit`, `sum_power`, `save`) VALUES
(32, 5, 'การใช้พลังงาน', 'ไฟฟ้า', '2025-12-25', 'asxasx', '500', '2', '3', '3', 0),
(33, 5, 'การใช้พลังงาน', 'ไฟฟ้า', '2025-12-25', 'asdasd', '500', '1', '3', '1.5', 2);

-- --------------------------------------------------------

--
-- Table structure for table `history_redeem`
--

CREATE TABLE `history_redeem` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reward_id` int(11) NOT NULL,
  `reward_name` varchar(255) NOT NULL,
  `point_used` int(11) NOT NULL,
  `date_redeem` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','completed') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history_redeem`
--

INSERT INTO `history_redeem` (`id`, `user_id`, `reward_id`, `reward_name`, `point_used`, `date_redeem`, `status`) VALUES
(1, 5, 1, 'ถุงผ้ารักษ์โลก', 50, '2025-12-24 10:14:13', 'completed'),
(2, 5, 1, 'ถุงผ้ารักษ์โลก', 50, '2025-12-24 14:07:04', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `created_at`, `is_read`) VALUES
(44, 5, 1, 'สวัสดี', '2025-09-15 13:13:07', 1),
(45, 1, 5, 'มีอะไรไห้ช่วยไหมครับ', '2025-09-15 13:15:55', 0),
(46, 5, 1, 'พอดีว่ามันเพิ่ม บันทึกมอบหมายงานไม่ได้ครับ', '2025-09-15 13:16:12', 1),
(47, 5, 1, 'admin', '2025-09-15 13:22:33', 1),
(48, 5, 1, 'aadwadawd', '2025-09-15 13:23:46', 1),
(49, 5, 1, 'asdfasdf', '2025-09-15 13:29:08', 1),
(50, 5, 1, 'adwadawd', '2025-09-15 13:30:25', 1),
(51, 5, 1, 'admin', '2025-09-15 13:41:01', 1),
(52, 5, 1, 'nanodsnova', '2025-09-15 13:41:08', 1),
(53, 5, 1, 'axscasc', '2025-09-15 16:43:19', 1),
(54, 7, 1, 'asdkam;dsc', '2025-09-15 16:43:59', 1),
(55, 5, 1, ';alsmcmakscasc', '2025-09-15 16:56:45', 1),
(56, 1, 7, 'ascascmmaslc', '2025-09-15 17:01:23', 0),
(57, 1, 5, 'saclanksjc', '2025-09-15 17:14:48', 0),
(58, 5, 1, 'ssdvasdv', '2025-09-16 06:04:20', 1),
(59, 5, 1, 'ajsdnlablsdv', '2025-09-16 06:04:44', 1),
(60, 1, 5, 'jkbacasas', '2025-09-16 06:04:48', 0),
(61, 1, 5, 'jansdkcbakd', '2025-09-16 06:09:39', 0),
(62, 5, 1, 'ijsdnvinicanisc', '2025-09-16 06:10:44', 1),
(63, 1, 5, 'amdin', '2025-09-16 06:10:49', 0),
(64, 5, 1, '1 \'or \' 1=1', '2025-09-16 06:13:24', 1),
(65, 1, 7, 'jkbkhjvjxjx', '2025-09-16 10:45:39', 0),
(66, 5, 1, 'akjslkjlasncac', '2025-09-16 11:05:25', 1),
(67, 5, 1, 'al;skcamsc', '2025-09-16 11:07:40', 1),
(68, 5, 1, 'asc', '2025-09-16 11:07:40', 1),
(69, 5, 1, 'asc', '2025-09-16 11:07:40', 1),
(70, 5, 1, 'asc', '2025-09-16 11:07:41', 1),
(71, 5, 1, 'ascascasc', '2025-09-16 11:07:42', 1),
(72, 5, 1, 'asc', '2025-09-16 11:07:42', 1),
(73, 5, 1, 'ascascasc', '2025-09-16 11:07:43', 1),
(74, 5, 1, 'asmcamksc', '2025-09-16 13:47:51', 1),
(75, 5, 1, 'ascascascas', '2025-09-16 13:50:40', 1),
(76, 5, 1, 'ajsibdvasbdv', '2025-09-16 13:52:20', 1),
(77, 5, 1, 'adsjagksjdga', '2025-09-16 13:58:25', 1),
(78, 5, 1, 'asidhvukhasdv', '2025-09-16 14:00:20', 1),
(79, 5, 1, 'kajsbcajsc', '2025-09-16 14:16:45', 1),
(80, 7, 1, 'pskvmasnvcpansv', '2025-09-17 05:08:39', 1),
(81, 1, 5, 'askljdaksd', '2025-09-17 05:41:46', 0),
(82, 1, 5, '.catch คืออะไร', '2025-09-17 05:42:44', 0),
(83, 1, 5, 'acsljnlcas', '2025-09-17 05:46:00', 0),
(84, 1, 5, 'aknjdawd', '2025-09-17 06:05:36', 0),
(85, 1, 5, 'awdawd', '2025-09-17 06:05:39', 0),
(86, 1, 5, 'awdawd', '2025-09-17 06:05:40', 0),
(87, 1, 5, 'awdawd', '2025-09-17 06:05:41', 0),
(88, 1, 5, 'adkmalkmwlmdawdaw', '2025-09-17 06:10:24', 0),
(89, 1, 7, 'm,n,,nnlknlkn', '2025-09-17 06:14:58', 0),
(90, 7, 1, 'j้เะก่พะก', '2025-09-18 11:05:22', 1),
(91, 1, 5, 'admin', '2025-09-19 17:46:48', 0),
(92, 5, 1, 'klnanslcasc', '2025-09-19 18:12:42', 1),
(93, 1, 5, 'amdinpkjnwadsv', '2025-09-19 18:15:59', 0),
(94, 1, 5, 'akjnscnasc', '2025-09-19 18:16:03', 0),
(95, 1, 5, 'lkanscacs', '2025-09-19 18:16:07', 0),
(96, 1, 5, 'ascasc', '2025-09-19 18:16:08', 0),
(97, 1, 5, 'ascasc', '2025-09-19 18:16:11', 0),
(98, 1, 5, 'iadbalobedbvaluoebyrvawelkvjoinaew', '2025-09-19 18:39:35', 0),
(99, 1, 7, 'kkkk', '2025-09-21 14:56:01', 0),
(100, 5, 1, 'alksmlcnasncasc', '2025-09-24 16:10:11', 1),
(101, 5, 1, 'lkaljsdljanf', '2025-09-24 16:14:37', 1),
(102, 5, 1, '่าฟหืแืฟหแ่ ฟนหแรินฟรยอินฟๆไ', '2025-09-24 16:21:31', 1),
(103, 5, 1, 'dmainjiodniasdv', '2025-09-26 09:45:33', 1),
(104, 5, 1, 'dca', '2025-09-26 09:45:33', 1),
(105, 5, 1, 'dc', '2025-09-26 09:45:33', 1),
(106, 5, 1, 'asd', '2025-09-26 09:45:33', 1),
(107, 5, 1, 'casd', '2025-09-26 09:45:34', 1),
(108, 5, 1, 'asd', '2025-09-26 09:45:34', 1),
(109, 5, 1, 'c', '2025-09-26 09:45:34', 1),
(110, 5, 1, 'a', '2025-09-26 09:45:34', 1),
(111, 5, 1, 'sdc', '2025-09-26 09:45:34', 1),
(112, 5, 1, 'a', '2025-09-26 09:45:35', 1),
(113, 5, 1, 'sd', '2025-09-26 09:45:35', 1),
(114, 5, 1, 'c', '2025-09-26 09:45:35', 1),
(115, 5, 1, 'a', '2025-09-26 09:45:35', 1),
(116, 5, 1, 'sd', '2025-09-26 09:45:35', 1),
(117, 5, 1, 'cdkanwdawd', '2025-09-26 15:13:39', 1),
(118, 5, 1, 'awd', '2025-09-26 15:13:39', 1),
(119, 5, 1, 'awda', '2025-09-26 15:13:40', 1),
(120, 5, 1, 'dw', '2025-09-26 15:13:40', 1),
(121, 5, 1, 'awd', '2025-09-26 15:13:40', 1),
(122, 5, 1, 'andasca', '2025-09-26 15:13:59', 1),
(123, 5, 1, 'c', '2025-09-26 15:14:00', 1),
(124, 5, 1, 'asc', '2025-09-26 15:14:00', 1),
(125, 5, 1, 'a', '2025-09-26 15:14:00', 1),
(126, 5, 1, 'c', '2025-09-26 15:14:00', 1),
(127, 5, 1, 'ac', '2025-09-26 15:14:00', 1),
(128, 5, 1, 'a', '2025-09-26 15:14:00', 1),
(129, 5, 1, 'sc', '2025-09-26 15:14:01', 1),
(130, 5, 1, 'dadawd', '2025-09-26 15:14:15', 1),
(131, 5, 1, 'awdawd', '2025-09-26 15:14:16', 1),
(132, 5, 1, 'awda', '2025-09-26 15:14:17', 1),
(133, 5, 1, 'wd', '2025-09-26 15:14:17', 1),
(134, 5, 1, 'awawdawd', '2025-09-26 15:14:21', 1),
(135, 5, 1, 'laskcnaknc', '2025-09-26 15:15:54', 1),
(136, 5, 1, 'askcnlasc', '2025-09-26 15:15:54', 1),
(137, 5, 1, 'acmaksc', '2025-09-26 15:15:55', 1),
(138, 5, 1, 'kjawpodpadwjo', '2025-09-27 10:08:19', 1),
(139, 5, 1, 'lkanpdawd', '2025-09-27 10:08:32', 1),
(140, 5, 1, 'awdawd', '2025-09-27 10:08:33', 1),
(141, 5, 1, 'awdawd', '2025-09-27 10:08:33', 1),
(142, 1, 5, 'al;mdnwifa', '2025-09-27 10:08:43', 0),
(143, 1, 5, 'adawdawd', '2025-09-27 10:08:44', 0),
(144, 1, 5, 'awdawdawd', '2025-09-27 10:08:45', 0),
(145, 1, 5, 'awd', '2025-09-27 10:08:46', 0),
(146, 1, 5, 'aw', '2025-09-27 10:08:46', 0),
(147, 1, 5, 'd', '2025-09-27 10:08:46', 0),
(148, 5, 1, 'dal;jwpidnawda', '2025-09-29 12:20:11', 1),
(149, 5, 1, 'w', '2025-09-29 12:20:11', 1),
(150, 5, 1, 'sdgfd', '2025-09-29 12:20:12', 1),
(151, 5, 1, 'gsd', '2025-09-29 12:20:12', 1),
(152, 5, 1, 'sdfa', '2025-09-29 12:20:12', 1),
(153, 5, 1, 'sf', '2025-09-29 12:20:12', 1),
(154, 5, 1, 'aswdawd', '2025-09-29 12:20:13', 1),
(155, 5, 1, 'awd', '2025-09-29 12:20:14', 1),
(156, 5, 1, 'awd', '2025-09-29 12:20:14', 1),
(157, 5, 1, 'adw', '2025-09-29 12:20:15', 1),
(158, 5, 1, 'daw', '2025-09-29 12:20:15', 1),
(159, 5, 1, 'dawda', '2025-09-29 12:20:16', 1),
(160, 5, 1, 'wdawdawd', '2025-09-29 12:20:17', 1),
(161, 5, 1, 'awd', '2025-09-29 12:20:17', 1),
(162, 5, 1, 'aw', '2025-09-29 12:20:17', 1),
(163, 5, 1, 'da', '2025-09-29 12:20:17', 1),
(164, 5, 1, 'wd', '2025-09-29 12:20:18', 1),
(165, 1, 5, 'admin', '2025-10-06 18:22:29', 0),
(166, 5, 1, 'laksldaksdlad', '2025-10-07 13:40:34', 1),
(167, 1, 5, 'admin manage from', '2025-10-07 20:22:03', 0),
(168, 5, 1, 'amdin', '2025-10-08 12:50:34', 1),
(169, 5, 1, 'khblasc', '2025-10-08 12:50:35', 1),
(170, 5, 1, 'd', '2025-10-08 12:50:35', 1),
(171, 5, 1, 'bvs', '2025-10-08 12:50:36', 1),
(172, 5, 1, 'asdasdasd', '2025-10-20 03:47:21', 1),
(173, 5, 1, 'akjscapscac', '2025-10-20 03:50:56', 1),
(174, 12, 1, 'าสฟห้นกรก', '2025-10-20 15:29:43', 1),
(175, 12, 1, 'าสฟห้นกรก', '2025-10-20 15:29:44', 1),
(176, 12, 1, 'าสฟห้นกรก', '2025-10-20 15:29:44', 1),
(177, 12, 1, 'าสฟห้นกรก', '2025-10-20 15:29:44', 1),
(178, 12, 1, 'าสฟห้นกรก', '2025-10-20 15:29:47', 1),
(179, 12, 1, 'าสฟห้นกรก', '2025-10-20 15:30:32', 1),
(180, 12, 1, 'ฟหแฟแ', '2025-10-20 15:30:37', 1),
(181, 12, 1, 'แฟหแฟหแ', '2025-10-20 15:30:38', 1),
(182, 5, 1, 'asdasd', '2025-10-21 06:50:51', 1),
(183, 5, 1, 'sadasd', '2025-10-21 06:50:53', 1),
(184, 5, 1, 'asdasd', '2025-10-21 06:50:53', 1),
(185, 5, 1, 'asda', '2025-10-21 06:50:54', 1),
(186, 5, 1, 'ddf', '2025-10-21 06:50:54', 1),
(187, 5, 1, 'df', '2025-10-21 06:50:55', 1),
(188, 5, 1, 'v', '2025-10-21 06:50:55', 1),
(189, 5, 1, 'sdv', '2025-10-21 06:50:56', 1),
(190, 5, 1, 'asads', '2025-10-21 06:57:54', 1),
(191, 5, 1, '5555', '2025-10-21 07:03:58', 1),
(192, 5, 1, 'asacasc', '2025-10-21 07:12:00', 1),
(193, 5, 1, 'สวัสดีครับ', '2025-10-21 07:38:23', 1),
(194, 1, 5, 'asxasc', '2025-10-21 07:41:28', 0),
(195, 5, 1, 'adasdads', '2025-10-21 08:31:58', 1),
(196, 5, 1, 'as', '2025-10-21 08:32:09', 1),
(197, 5, 1, '5555', '2025-10-21 08:32:27', 1),
(198, 5, 1, 'asdads', '2025-10-21 08:35:20', 1),
(199, 5, 1, 'asascasc', '2025-10-21 08:42:23', 1),
(200, 5, 1, 'ascacs', '2025-10-21 08:42:25', 1),
(201, 5, 1, 'asdasd', '2025-10-21 08:42:27', 1),
(202, 5, 1, 'asdasd', '2025-10-21 08:42:31', 1),
(203, 5, 1, 'asassa', '2025-10-21 08:42:38', 1),
(204, 5, 1, 'admin', '2025-10-21 08:43:30', 1),
(205, 5, 1, '.', '2025-10-21 08:44:45', 1),
(206, 5, 1, 'admin', '2025-10-21 08:56:42', 1),
(207, 5, 1, 'asasc', '2025-10-21 08:58:39', 1),
(208, 5, 1, 'asd', '2025-10-21 09:04:24', 1),
(209, 5, 1, 'asd', '2025-10-21 09:04:25', 1),
(210, 5, 1, 'asd', '2025-10-21 09:04:25', 1),
(211, 5, 1, 'asd', '2025-10-21 09:04:27', 1),
(212, 5, 1, 'l', '2025-10-21 11:59:50', 1),
(213, 1, 5, 'Good', '2025-10-21 12:21:17', 0),
(214, 5, 1, 'asdasda', '2025-11-04 10:40:04', 1),
(215, 5, 1, 'ฟหกฟหก', '2025-11-05 09:34:10', 1),
(216, 5, 1, 'ฟหกฟห', '2025-11-05 09:34:13', 1);

-- --------------------------------------------------------

--
-- Table structure for table `recycle`
--

CREATE TABLE `recycle` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `image` varchar(500) NOT NULL,
  `type` varchar(255) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `details` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `sum_recycle` varchar(255) NOT NULL,
  `sell` varchar(255) NOT NULL,
  `status` enum('wait','sell','sent','completed') NOT NULL,
  `points_earned` int(11) NOT NULL DEFAULT 0,
  `admin_slip` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recycle`
--

INSERT INTO `recycle` (`id`, `user_id`, `image`, `type`, `quantity`, `unit`, `details`, `date`, `sum_recycle`, `sell`, `status`, `points_earned`, `admin_slip`) VALUES
(2, 5, 'img/recycle1762334090690b158a0fba1.png', 'พลาสติก', '15', '5', 'amscasmpc', '2025-10-26', '50', '100', 'sell', 0, NULL),
(5, 5, 'img/recycle1762310264690ab878e64b4.png', 'กระดาษ', '12', '5', 'adavcsdcgvsd', '2025-11-05', '60', '200', 'sell', 0, NULL),
(6, 5, 'img/recycle1762392507690bf9bb414a1.png', 'พลาสติก', '12', '5', '757752', '2025-11-06', '60', '50', 'sent', 0, NULL),
(7, 5, 'img/recycle1762392708690bfa84991c0.png', 'แก้ว', '20', '5', 'adawdawd', '2025-11-06', '100', '90', 'sell', 0, NULL),
(9, 5, 'img/recycle1762398943690c12df17312.png', 'แก้ว', '10', '10', 'dfsfhsdhf', '2025-11-06', '110', '80', 'sent', 0, NULL),
(10, 5, 'img/recycle1762408492690c382c92c51.png', 'แก้ว', '10', '10', 'amscasmpc', '2025-11-06', '110', '100', 'wait', 0, NULL),
(11, 5, 'img/recycle1762417213690c5a3d9fde9.png', 'กระดาษ', '20', '20', 'amscasmpc', '2025-11-06', '420', '400', 'wait', 0, NULL),
(12, 5, 'img/recycle1762417277690c5a7d0bc71.png', 'กระดาษ', '10', '20', 'asdqafwqf', '2025-11-06', '220', '200', 'wait', 0, NULL),
(13, 5, 'img/recycle1762417379690c5ae3ba094.png', 'กระดาษ', '9', '20', 'adavcsdcgvsd', '2025-11-06', '180', '180', 'wait', 0, NULL),
(14, 5, 'img/recycle1762417576690c5ba8d4fee.png', 'แก้ว', '10', '30', 'sdfsdgfsfd', '2025-11-06', '330', '300', 'wait', 0, NULL),
(15, 5, 'img/recycle1762417615690c5bcf439ad.png', 'แก้ว', '10', '30', 'adavcsdcgvsd', '2025-11-06', '330', '440', 'wait', 0, NULL),
(16, 5, 'img/recycle176406210169257395efae7.png', 'กระดาษ', '10', '20', 'amscasmpc', '2025-11-25', '220', '275', 'wait', 0, NULL),
(17, 5, 'img/recycle1765527903693bd15f78171.png', 'กระดาษ', '25', '20', 'klasdflkjasdflkhjasldfkjalkjsdhflasdhflkalhsjd', '2025-12-12', '520', '650', 'wait', 0, NULL),
(18, 5, 'img/recycle1766545735694b59472a56c.png', 'กระดาษ', '21', '20', 'wdawd', '2025-12-24', '440', '550', 'wait', 21, NULL),
(19, 5, 'img/recycle1766545969694b5a31e03fe.png', 'พลาสติก', '10', '25', 'sadqsa', '2025-12-24', '275', '330', 'sent', 10, NULL),
(20, 5, 'img/recycle1766546008694b5a580c0d1.png', 'กระดาษ', '20', '20', 'adwdaadw', '2025-12-24', '420', '525', 'completed', 20, 'img/slip_1766558227_694b8a1352ec8.png'),
(21, 5, 'img/recycle1766547161694b5ed926b33.png', 'กระดาษ', '10', '20', 'asdawd', '2025-12-24', '220', '275', 'completed', 10, 'img/slip_1766548885_694b6595bf51e.png');

-- --------------------------------------------------------

--
-- Table structure for table `register_content`
--

CREATE TABLE `register_content` (
  `id` int(11) NOT NULL,
  `content_id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `phone_number` varchar(50) NOT NULL,
  `note` text NOT NULL,
  `register_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `register_content`
--

INSERT INTO `register_content` (`id`, `content_id`, `fullname`, `address`, `phone_number`, `note`, `register_date`) VALUES
(32, 8, 'วัชรพล ศรีโชค', 'dadw', 'awdw', 'daw', '2025-12-25 10:29:56');

-- --------------------------------------------------------

--
-- Table structure for table `rewards`
--

CREATE TABLE `rewards` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `point_cost` int(11) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rewards`
--

INSERT INTO `rewards` (`id`, `name`, `description`, `image`, `point_cost`, `stock`) VALUES
(1, 'ถุงผ้ารักษ์โลก', 'ถุงผ้าแคนวาสอย่างดี ลดโลกร้อน', 'https://via.placeholder.com/300?text=Bag', 50, 8),
(2, 'กระบอกน้ำเก็บความเย็น', 'เก็บความเย็นได้ 12 ชม.', 'https://via.placeholder.com/300?text=Bottle', 120, 5),
(3, 'คูปองส่วนลด 50 บาท', 'ใช้กับร้านค้าสวัสดิการ', 'https://via.placeholder.com/300?text=Coupon', 200, 20);

-- --------------------------------------------------------

--
-- Table structure for table `type_recycle`
--

CREATE TABLE `type_recycle` (
  `id` int(11) NOT NULL,
  `type` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `sell` varchar(255) NOT NULL,
  `promotion` varchar(255) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `point_per_kg` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `type_recycle`
--

INSERT INTO `type_recycle` (`id`, `type`, `price`, `sell`, `promotion`, `quantity`, `point_per_kg`) VALUES
(9, 'กระดาษ', '20', '25', '1', '10', 1),
(10, 'พลาสติก', '25', '30', '1', '10', 1),
(12, 'แก้ว', '30', '40', '1', '10', 1),
(13, 'กระดาษ', '20', '25', '1', '10', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL,
  `status` enum('allow','notallowed') NOT NULL,
  `profile` varchar(500) NOT NULL,
  `id_card` varchar(255) NOT NULL,
  `alert_newuser` enum('alert','no') NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `points` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `role`, `status`, `profile`, `id_card`, `alert_newuser`, `create_at`, `points`) VALUES
(1, 'admin', '$2y$10$XPrKicoNIvMGooLYKQIOU.pSOxjNXUVyted6SmgV0yRyr13XdLNWK', 'วัชรพล ศรีโชค (admin)', 'admin1@gmail.com', 'admin', 'allow', 'profile/profile175740173568bfd28760ee3.png', '0', 'no', '2025-11-25 06:38:51', 0),
(5, 'non_ws24', '$2y$10$8hg5v82/wPmgdhVBOHEUyeph9siQfY399B3Ha5CBtywzgjyvWc.qW', 'วัชรพล ศรีโชค', 'nonnon24092548@gmail.com', 'user', 'allow', 'profile/profile175803257968c972c3e917b.png', '1848100043591', 'no', '2025-12-25 03:29:56', 72),
(7, 'employee', '$2y$10$6qM9l0JE/r4r9T5gmQacXO25oApzXUUo/xAEgXjhvyaq944T8W.Ca', 'employee', 'employee@gmail.com', 'user', 'allow', 'profile/profile175803246568c97251ba5a7.png', '0', 'no', '2025-11-25 06:38:51', 0),
(11, 'noname', '$2y$10$Bzx0MYTOYBToFhUEOzuX1Owf1l7XEnLrLUXrZsxU39k1lnAunBvgy', 'noname', 'noname@gmail.com', 'user', 'allow', 'profile/profile175740148768bfd18f539ee.png', '0', 'no', '2025-11-25 06:38:51', 0),
(12, 'anonymus', '$2y$10$UWit74YAsR1dLuqTsEQw/eaBfunWyU3Q36H6sUeOF8IP2aidtNnzi', 'anonymus', 'anonymus@anonymus.com', 'user', 'allow', 'profile/profile176094304568f5dbc5a9bef.png', '1800500096577', 'no', '2025-11-25 06:38:51', 0),
(13, 'anonymus2', '$2y$10$cFDZD9fE1UHuoz6LeUVivusS8o1zjMuE1heGipjuCkyCUwOgip3pm', 'anonymus', 'rrrr@rrrrr.com', 'user', 'allow', 'profile/profile176103397468f73ef6a836a.png', '0192039710273', 'no', '2025-11-25 06:38:51', 0),
(14, 'user_007', '$2y$10$DY1GM6vbEDIlqGTefWCU8ehUPogbWpSgQvpVeBRGvSyHDjqQosjKC', 'non non', 'non007@gmail.com', 'user', 'allow', 'profile/profile176405289569254f9fd77d8.jpeg', '1203910231293', 'no', '2025-11-25 07:37:43', 0);

-- --------------------------------------------------------

--
-- Table structure for table `utility`
--

CREATE TABLE `utility` (
  `id` int(11) NOT NULL,
  `date` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `elec_usage` decimal(10,2) NOT NULL,
  `elec_cost` decimal(10,2) NOT NULL,
  `water_usage` decimal(10,2) NOT NULL,
  `water_cost` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utility`
--

INSERT INTO `utility` (`id`, `date`, `user_id`, `elec_usage`, `elec_cost`, `water_usage`, `water_cost`) VALUES
(6, '2025-09-10', 5, 10.50, 100.50, 10.50, 100.50),
(7, '2025-09-10', 5, 10.50, 100.50, 10.50, 100.50),
(8, '2025-09-10', 5, 9.00, 90.00, 9.00, 90.00);

-- --------------------------------------------------------

--
-- Table structure for table `view`
--

CREATE TABLE `view` (
  `id` int(11) NOT NULL,
  `view` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `view`
--

INSERT INTO `view` (`id`, `view`) VALUES
(1, 6513);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `content`
--
ALTER TABLE `content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `data_elec`
--
ALTER TABLE `data_elec`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history_redeem`
--
ALTER TABLE `history_redeem`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recycle`
--
ALTER TABLE `recycle`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register_content`
--
ALTER TABLE `register_content`
  ADD PRIMARY KEY (`id`),
  ADD KEY `content_relation` (`content_id`);

--
-- Indexes for table `rewards`
--
ALTER TABLE `rewards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `type_recycle`
--
ALTER TABLE `type_recycle`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `utility`
--
ALTER TABLE `utility`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `view`
--
ALTER TABLE `view`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `content`
--
ALTER TABLE `content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `data_elec`
--
ALTER TABLE `data_elec`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `history_redeem`
--
ALTER TABLE `history_redeem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=217;

--
-- AUTO_INCREMENT for table `recycle`
--
ALTER TABLE `recycle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `register_content`
--
ALTER TABLE `register_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `rewards`
--
ALTER TABLE `rewards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `type_recycle`
--
ALTER TABLE `type_recycle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `utility`
--
ALTER TABLE `utility`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `view`
--
ALTER TABLE `view`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `register_content`
--
ALTER TABLE `register_content`
  ADD CONSTRAINT `content_relation` FOREIGN KEY (`content_id`) REFERENCES `content` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
