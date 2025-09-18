-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 18, 2025 at 09:18 AM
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
-- Database: `attendance_checker`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `timein` datetime DEFAULT NULL,
  `timeout` datetime DEFAULT NULL,
  `status_id` int(11) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `attachments` text DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `user_id`, `event_id`, `timein`, `timeout`, `status_id`, `remarks`, `attachments`, `recorded_by`) VALUES
(17, 20230604, 17, NULL, NULL, 4, ',gfr;kfnmreomfperolf', '[\"uploads\\/excuses\\/1758090393_4dfee05b78a6d09eb196.pdf\"]', 20230604),
(18, 20230511, 17, '2025-09-17 07:24:23', NULL, 3, NULL, NULL, 20211503),
(19, 20230042, 17, '2025-09-17 07:26:54', NULL, 3, NULL, NULL, 20211503),
(20, 20250877, 17, NULL, NULL, 4, 'mvodskfmvo\'sr', '[\"uploads\\/excuses\\/1758099208_ed8f2ba2a7d761d9de65.pdf\"]', 6969);

-- --------------------------------------------------------

--
-- Table structure for table `audience`
--

CREATE TABLE `audience` (
  `id` int(11) NOT NULL,
  `target` varchar(30) NOT NULL,
  `type` enum('year_level','program','organization') NOT NULL,
  `organization_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audience`
--

INSERT INTO `audience` (`id`, `target`, `type`, `organization_id`) VALUES
(1, '1', 'year_level', 1),
(2, '2', 'year_level', 1),
(3, '3', 'year_level', 1),
(4, '4', 'year_level', 1),
(5, 'BSIT', 'program', 1),
(6, 'BSCS', 'program', 1),
(7, 'CCS', 'organization', 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `organization_id`) VALUES
(1, 'School', 1),
(2, 'Department', 1),
(3, 'Organization', 1),
(4, 'Outside ', 1);

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `importance_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `location`, `start_date`, `end_date`, `start_time`, `end_time`, `category_id`, `created_by`, `organization_id`, `importance_id`) VALUES
(17, ';ldfsml;g\';sdlmfg', 'g;\'kdsmf\'glkmsdfg', ';\'kdsfmng\'pdkspfg', '2025-09-17', '2025-09-17', '14:25:00', '16:25:00', 1, 6969, 1, 20),
(18, 'Calendar click (edit)', 'ffefdv', 'rsfdf', '2025-09-17', '2025-09-17', '19:41:00', '21:41:00', 2, 6969, 1, 19);

-- --------------------------------------------------------

--
-- Table structure for table `event_audience`
--

CREATE TABLE `event_audience` (
  `event_id` int(11) NOT NULL,
  `audience_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_audience`
--

INSERT INTO `event_audience` (`event_id`, `audience_id`) VALUES
(17, 1),
(17, 2),
(17, 5),
(17, 7),
(18, 4),
(18, 5),
(18, 7);

-- --------------------------------------------------------

--
-- Table structure for table `event_excuses`
--

CREATE TABLE `event_excuses` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(30) NOT NULL,
  `reason` text NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_excuses`
--

INSERT INTO `event_excuses` (`id`, `event_id`, `user_id`, `title`, `reason`, `file_path`, `status`, `created_at`) VALUES
(21, 17, 20230604, 'g;ldmg;ldrg1232132', ',gfr;kfnmreomfperolf', '[\"uploads\\/excuses\\/1758090393_4dfee05b78a6d09eb196.pdf\"]', 'approved', '2025-09-16 22:26:33'),
(22, 17, 20250877, '\'fmvlsd\'kmvdsf', 'mvodskfmvo\'sr', '[\"uploads\\/excuses\\/1758099208_ed8f2ba2a7d761d9de65.pdf\"]', 'approved', '2025-09-17 00:53:28');

-- --------------------------------------------------------

--
-- Table structure for table `event_importances`
--

CREATE TABLE `event_importances` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `organization_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_importances`
--

INSERT INTO `event_importances` (`id`, `name`, `organization_id`) VALUES
(6, 'Major ', 5),
(19, 'Major', 1),
(20, 'Minor', 1),
(21, 'Major', 4),
(22, 'Minor', 4),
(23, 'Minor', 5),
(24, 'Neutral', 5),
(25, 'Required', 7),
(26, 'Optional', 7);

-- --------------------------------------------------------

--
-- Table structure for table `legends`
--

CREATE TABLE `legends` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `value` varchar(50) DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `legends`
--

INSERT INTO `legends` (`id`, `name`, `value`, `organization_id`) VALUES
(1, 'Present', 'P', 1),
(2, 'Absent', 'A', 1),
(3, 'Late', 'L', 1),
(4, 'Excused ', 'E', 1),
(5, 'Present', 'P', 2),
(6, 'Absent', 'A', 2),
(7, 'Late', 'L', 2),
(8, 'Excused', 'E', 2),
(9, 'Present', 'P', 3),
(10, 'Absent', 'A', 3),
(11, 'Late', 'L', 3),
(12, 'Excused', 'E', 3),
(13, 'Present', 'P', 4),
(14, 'Absent', 'A', 4),
(15, 'Late', 'L', 4),
(16, 'Excused', 'E', 4),
(17, 'Present', 'P', 7),
(18, 'Absent', 'A', 7),
(19, 'Late', 'L', 7),
(20, 'Excused', 'E', 7);

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `log_description` text DEFAULT NULL,
  `log_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `type` enum('clearance','event','attendance') DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_recipients`
--

CREATE TABLE `notification_recipients` (
  `id` int(11) NOT NULL,
  `notification_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `is_read` tinyint(4) DEFAULT 0,
  `read_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organizations`
--

CREATE TABLE `organizations` (
  `id` int(11) NOT NULL,
  `organization_name` varchar(50) DEFAULT NULL,
  `description` varchar(150) DEFAULT NULL,
  `image_path` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organizations`
--

INSERT INTO `organizations` (`id`, `organization_name`, `description`, `image_path`) VALUES
(1, 'CCS', 'College of Computer Studies ', NULL),
(2, 'CCS_IT ', 'Information Technology', NULL),
(3, 'CCS_CS', 'Computer Studies', NULL),
(4, 'Outsider ', 'Non student of FU ', NULL),
(5, 'DAFA', 'Department of Architecture and Fine Arts', NULL),
(6, 'FA', 'Fine Arts', NULL),
(7, 'FU', 'Foundation University', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role` varchar(50) DEFAULT NULL,
  `add_permission` tinyint(4) DEFAULT 0,
  `view_permission` tinyint(4) DEFAULT 0,
  `edit_permission` tinyint(4) DEFAULT 0,
  `delete_permission` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role`, `add_permission`, `view_permission`, `edit_permission`, `delete_permission`) VALUES
(1, 'Student', 0, 1, 0, 0),
(2, 'Student Officer', 1, 1, 0, 0),
(3, 'Faculty', 1, 1, 0, 0),
(4, 'Faculty - Adviser', 1, 1, 1, 1),
(5, 'Admin ', 1, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `year_level` int(11) NOT NULL,
  `program` varchar(10) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `face_embedding_vector` text DEFAULT NULL,
  `image_metadata` text DEFAULT NULL,
  `organization_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `year_level`, `program`, `role_id`, `face_embedding_vector`, `image_metadata`, `organization_id`) VALUES
(6969, 'faculty01@test.com', 'e10adc3949ba59abbe56e057f20f883e', 0, '', 4, NULL, NULL, 1),
(20041955, 'krishacleiremarei.torres@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 2, NULL, NULL, 1),
(20042164, 'jumellejohn.sanchez@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 2, NULL, NULL, 1),
(20090936, 'ianchristian.maranga@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20110973, 'cameronrobert.baray@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20111032, 'jagandrei.sala@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20130823, 'junekharl.suzon@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20130829, 'alfonzjassek.artus@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20151440, 'edgarnikkolouis.capino@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20152161, 'seanneadrian.losbanos@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20161982, 'pabliojonky.bato@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20171770, 'khentaaron.minel@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20180263, 'jonathanjr.eleco@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20180480, 'el.gom-os@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20180724, 'deanlouie.araula@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20181449, 'ylfreljohn.recososa@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20181474, 'christianray.epan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSCS', 1, NULL, NULL, 1),
(20181534, 'aeonkyle.abequibel@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20181574, 'johnxyriel.turtor@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20181705, 'hannrhey.retardo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20190244, 'andrei.datuin@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20190412, 'hogarthcyfer.catipay@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20190561, 'juanantonio.manalo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20200084, 'justinlloyd.jabel@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20200169, 'michangela.pinili@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20200173, 'felixconstantinojr.cata-al@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20200305, 'kianlee.calumba@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20200346, 'craigmikhael.absin@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20210058, 'mannhart.tery@foundationu.com', '6aac82e758f79a6cd4c4a2d020441dabe97519cd', 3, 'BSIT', 5, 'NoText123', 'NoMetaData', 1),
(20210141, 'chadreyjay.mora@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20210256, 'zaira.salvoro@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20210681, 'mikeexequiel.abing@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20210831, 'niNojames.paNa@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20210967, 'gerald.gumahad@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 2, NULL, NULL, 1),
(20211002, 'denzel.diputado@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20211034, 'karylanne.kabristante@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20211165, 'dwain.macalua@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20211323, 'ezra.buling@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20211373, 'joshuaanthony.pino@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20211387, 'stephaniekhylle.alcoriza@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20211389, 'fathima.amdad@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20211414, 'samanthabless.daragosa@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20211503, 'kennyjay.amorgiente@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 2, NULL, NULL, 1),
(20211506, 'kennydee.amorgiente@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20211537, 'ej.bantayanon@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20211670, 'rainer.dizon@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20211684, 'carissamae.ozoa@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20211735, 'maisietherese.tigmo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20211746, 'renzrue.dingal@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20211914, 'nathaniel.betonio@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20212027, 'iara.jamandron@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20212030, 'thristan.salatan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20212157, 'edrian.santayo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20212205, 'kieannejames.paco@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20212250, 'allengabrielle.villas@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20212295, 'gabrieldan.delamin@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20220010, 'axieljay.alejado@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20220049, 'charlesallen.solis@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20220065, 'johnnyxavier.obar@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20220083, 'andreilenz.mina@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20220099, 'koby.fernando@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20220120, 'jhonhurtz.daug@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20220144, 'alejandro.amosin@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20220234, 'johnalexis.duran@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 2, NULL, NULL, 1),
(20220235, 'fritzangelo.cadungog@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20220305, 'theodorearnold.mananquil@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20220359, 'leilahjane.ostria@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 4, 'BSIT', 1, NULL, NULL, 1),
(20220713, 'ashiejoice.miras@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20220744, 'jorell.carcueva@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20220751, 'princedale.baculad@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 2, NULL, NULL, 1),
(20220780, 'danangelo.miras@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20220796, 'jhemuellloyd.dulla@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20220877, 'johnzion.maribao@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20220990, 'rayervin.escaNo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20221016, 'josephanthony.renacia@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20221070, 'tom.bangalando@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20221117, 'jcmae.lipana@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20230015, 'keneth.geraldino@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230027, 'neilallen.faburada@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230042, 'janmichael.lanciso@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230069, 'althea.quisel@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230078, 'paul.decipolo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230107, 'carlmcthets.patula@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230137, 'jeriahmargarette.narvas@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230146, 'johashmiguel.libosada@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230170, 'dannnicole.orencia@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20230182, 'markjoseph.fernandez@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230222, 'kyleheinrick.consing@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20230250, 'carlwilson.ricafort@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230251, 'kenchie.terante@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 2, NULL, NULL, 1),
(20230295, 'chrisdavid.constancio@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20230316, 'williamlee.schmucker@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20230349, 'keith.tumbiga@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230361, 'justindavid.pino@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20230407, 'sherina.banosong@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230466, 'dave.ilagan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230477, 'jason.benabente@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230486, 'jancencail.gutang@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20230506, 'janzenjay.jumawan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230511, 'earljohn.estandarte@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 5, 'NoText123', 'NoMetaData', 1),
(20230527, 'jessamae.sumanoy@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230574, 'ryleanthony.gabotero@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 5, NULL, NULL, 1),
(20230604, 'aj.alcaide@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230724, 'jandale.kitane@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230744, 'olsennathaniel.cafino@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20230877, 'rafael.udtohan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 5, NULL, NULL, 1),
(20230910, 'gabrielle.pollente@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 2, NULL, NULL, 1),
(20230922, 'eNicojob.baguio@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20230955, 'dreyian.napigkit@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20231053, 'ruth.tanque@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20231055, 'aslanie.tahir@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20231096, 'ireen.barquilla@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20231097, 'amilejones.tuballa@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20231232, 'mebelyn.bajardo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20231241, 'markystanleymartin.mandigal@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20231247, 'vicangelo.altaya@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSCS', 1, NULL, NULL, 1),
(20231265, 'jackylouise.silot@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240095, 'nicashayne.villegas@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240133, 'axlmarcchristian.puntual@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240347, 'lawrence.cataylo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSCS', 1, NULL, NULL, 1),
(20240705, 'nancyjane.torres@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 2, NULL, NULL, 1),
(20240755, 'johnprincecarl.villamil@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240777, 'lujilleanne.palomera@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240829, 'shiercanebrent.albaran@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 2, NULL, NULL, 1),
(20240842, 'yojlexus.genoguin@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240846, 'anaishavictoria.diocadis@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240847, 'jameskenneth.salmago@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240907, 'avegail.lopez@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240911, 'lukemaxwell.argote@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240951, 'roningabriel.gabales@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20240960, 'xyverdix.gagaa@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240962, 'janelleandrea.sohitado@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240984, 'johnlemuel.acabal@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20240992, 'emmanueldonn.mayono@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSCS', 1, NULL, NULL, 1),
(20241037, 'markvincent.moquia@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241115, 'alemarjohn.paira@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241143, 'joemerson.fabi@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241165, 'angelmaxine.ting@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 2, NULL, NULL, 1),
(20241169, 'sherwin.obaNana@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241218, 'mikhailgabriel.alcala@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20241221, 'amy.tinguha@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241246, 'ravengraciella.regencia@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 2, NULL, NULL, 1),
(20241263, 'johnedward.torres@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241267, 'johntimothy.ricarte@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241302, 'jackjarried.amasa@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241329, 'chrisjan.ganhinhin@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241337, 'jade.meNosa@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241341, 'justine.lim@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 2, NULL, NULL, 1),
(20241410, 'hezekiahkennethlouis.patagoc@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 2, NULL, NULL, 1),
(20241426, 'juneabby.girasol@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20241431, 'josephanthony.jumalon@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241432, 'crismatthew.pao@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241440, 'joshua.lopez@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20241492, 'nathalytrish.matan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241508, 'maerskdenver.engreso@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241514, 'jerickfernan.aseNas@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241587, 'alexa.laspiNas@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241588, 'ianrhey.doroin@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241593, 'psalmmelzar.peral@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241594, 'johnvincent.mira@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241605, 'brianpaul.delrosario@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241608, 'tommy.cafifge@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241633, 'johnmichael.padayhag@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20241645, 'kirkjerone.montegrejo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241651, 'jubeljhench.quitong@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241655, 'aldrincarl.varquez@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20241686, 'karlandrei.panday@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'BSIT', 1, NULL, NULL, 1),
(20241690, 'timothy.eraham@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20241698, 'gerhoachelles.altaras@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20241729, 'ruzieljohn.macias@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20241736, 'markstephengabriel.maturan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241741, 'kashmir.bilocura@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241756, 'jay.mores@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20241872, 'leo.manlupig@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20241920, 'kiaragwynne.vendiola@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 2, NULL, NULL, 1),
(20241923, 'rexuzvon.villamor@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20241930, 'zsofiapaulene.jizdeortega@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20241933, 'gilbeylynn.corporal@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20241939, 'khylerhymond.divinagracia@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20241942, 'johnmichael.sosmeNa@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20241982, 'johnashley.guzman@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242044, 'frenzdyn.jumawan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242108, 'jemueljr.abueva@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242109, 'charlito.ulatjr@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242112, 'mike.soriao@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242300, 'marlheisonn.babor@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20242327, 'markchristian.altabarino@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20242328, 'charlie.aba@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242366, 'elkiahzyse.lisondra@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242367, 'rinze.lirazan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242457, 'kennexjohn.jacob@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242481, 'artcherjr.jamandron@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242550, 'horacelander.somoza@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242562, 'erichstefhannie.juradas@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242601, 'leihashley.bueza@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242660, 'jameboy.guara@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242709, 'joshuaoliver.ortega@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242715, 'anicaniNa.amor@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242717, 'marcjosef.rocamora@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242722, 'mikeranjie.locsin@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20242736, 'adrianxaviery.cervas@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20242761, 'jonbenedict.sonjaco@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250010, 'gabriele.bacsarpa@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250061, 'jay.dominaro@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250095, 'jaydrick.rodriguez@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20250169, 'kenthandrie.maquinta@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250171, 'giannecarlo.villanueva@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20250172, 'crisandrei.dizon@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20250178, 'kaizergemrochebeau.teves@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250203, 'fionz.ho@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250213, 'johnwestenrey.dasig@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSCS', 1, NULL, NULL, 1),
(20250214, 'stacy.buquiran@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20250226, 'joshalexandrus.torrefranca@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250242, 'brentjustin.borromeo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20250251, 'markeverett.inhog@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20250263, 'jackbenit.mariano@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250330, 'ramfredcien.amper@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSCS', 1, NULL, NULL, 1),
(20250333, 'maryroseantonette.tolop@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20250335, 'zechariahmenahem.alindayo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250349, 'samwalter.sammara@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250355, 'johnjezhrell.acha@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250375, 'ricoram.olasiman@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250405, 'mharc.besario@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250443, 'straxxy.lachica@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250447, 'jhonmyco.acocoro@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSIT', 1, NULL, NULL, 1),
(20250463, 'jeanralph.ramirez@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250505, 'mariedelanne.rodriguez@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250508, 'elijah.dejesus@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250524, 'caesaralex.sumanoy@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20250546, 'junemark.tinio@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250553, 'kenji.hayo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250577, 'lawrence.torres@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250578, 'gerald.catacutan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250579, 'marlbert.lim@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20250582, 'zyrah.yarde@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250623, 'charmilleann.dilao@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250634, 'nathaniel.enabe@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250635, 'alcher.sorio@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250654, 'giannabeatrice.silagpo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250704, 'briannavenise.trinidad@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250709, 'genekeene.casas@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250809, 'kirkpatrickmcmilan.fabillar@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250829, 'chavakeisha.duran@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSCS', 1, NULL, NULL, 1),
(20250833, 'kenjescy.dimaya@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250835, 'kheyrsalwayne.vensuelo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250851, 'johnlloyd.perong@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20250854, 'ellianmike.devero@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250869, 'shainacharise.supat@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250877, 'joross.lauron@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250880, 'jerah.largo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20250892, 'galemethvin.tecson@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250922, 'kristine.turno@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20250923, 'andrei.grapa@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250971, 'clark.ellema@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250980, 'pnicu.clemenia@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250987, 'melissamitch.baguio@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20250993, 'william.blair@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20250998, 'joevencechristian.kinikito@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251004, 'anthoniamae.catequista@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251013, 'nikki.singgit@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251027, 'dolreichjr.matan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251031, 'michelle.catubig@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251042, 'jeno.tropezado@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251048, 'berwyn.zafra@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20251049, 'rovicroyce.quisel@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251055, 'kiancurt.comila@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251096, 'irahpearl.namo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251097, 'fiance.ambag@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251123, 'matthewglenn.bangcal@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251136, 'vincemark.ido@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251139, 'jerryiii.saldia@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20251149, 'jennmark.romano@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251157, 'jerryjohn.mocorro@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251160, 'jadonbryle.sienes@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'BSCS', 1, NULL, NULL, 1),
(20251166, 'ximhierswienn.bolo@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251192, 'mecailacazandra.futalan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251199, 'shenmae.paera@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251204, 'kyle.delalina@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSCS', 1, NULL, NULL, 1),
(20251258, 'jomari.jabonete@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251284, 'yurifreidrich.cordova@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251286, 'catherine.layao@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251309, 'dominic.indona@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251321, 'alexhanderruebert.noblefranca@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251323, 'dona.guardario@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1),
(20251332, 'charlesderick.gadingan@foundationu.com', 'e10adc3949ba59abbe56e057f20f883e', 1, 'BSIT', 1, NULL, NULL, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `status_id` (`status_id`),
  ADD KEY `recorded_by` (`recorded_by`);

--
-- Indexes for table `audience`
--
ALTER TABLE `audience`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_audience_organization` (`organization_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_categories_organization` (`organization_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `event_category` (`organization_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `event_category_2` (`organization_id`),
  ADD KEY `event_category_3` (`organization_id`);

--
-- Indexes for table `event_audience`
--
ALTER TABLE `event_audience`
  ADD PRIMARY KEY (`event_id`,`audience_id`),
  ADD KEY `audience_id` (`audience_id`);

--
-- Indexes for table `event_excuses`
--
ALTER TABLE `event_excuses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `event_importances`
--
ALTER TABLE `event_importances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `organization_id` (`organization_id`);

--
-- Indexes for table `legends`
--
ALTER TABLE `legends`
  ADD PRIMARY KEY (`id`),
  ADD KEY `organization_id` (`organization_id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_recipients`
--
ALTER TABLE `notification_recipients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notification_id` (`notification_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `organizations`
--
ALTER TABLE `organizations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `fk_users_organization` (`organization_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `audience`
--
ALTER TABLE `audience`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `event_excuses`
--
ALTER TABLE `event_excuses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `event_importances`
--
ALTER TABLE `event_importances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `legends`
--
ALTER TABLE `legends`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notification_recipients`
--
ALTER TABLE `notification_recipients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organizations`
--
ALTER TABLE `organizations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20251333;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `attendances_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`),
  ADD CONSTRAINT `attendances_ibfk_3` FOREIGN KEY (`status_id`) REFERENCES `legends` (`id`),
  ADD CONSTRAINT `attendances_ibfk_4` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `audience`
--
ALTER TABLE `audience`
  ADD CONSTRAINT `fk_audience_organization` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_categories_organization` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`);

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_4` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_events_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `event_audience`
--
ALTER TABLE `event_audience`
  ADD CONSTRAINT `event_audience_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_audience_ibfk_2` FOREIGN KEY (`audience_id`) REFERENCES `audience` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_excuses`
--
ALTER TABLE `event_excuses`
  ADD CONSTRAINT `event_excuses_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_excuses_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_importances`
--
ALTER TABLE `event_importances`
  ADD CONSTRAINT `event_importances_ibfk_1` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`);

--
-- Constraints for table `legends`
--
ALTER TABLE `legends`
  ADD CONSTRAINT `legends_ibfk_1` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`);

--
-- Constraints for table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `notification_recipients`
--
ALTER TABLE `notification_recipients`
  ADD CONSTRAINT `notification_recipients_ibfk_1` FOREIGN KEY (`notification_id`) REFERENCES `notifications` (`id`),
  ADD CONSTRAINT `notification_recipients_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_organization` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`),
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
