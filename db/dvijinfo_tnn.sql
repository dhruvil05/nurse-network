-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 26, 2024 at 09:03 AM
-- Server version: 8.0.40
-- PHP Version: 8.3.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dvijinfo_tnn`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int DEFAULT NULL,
  `user_name` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_read` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `user_name`, `message`, `description`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-19 16:39:56', '2024-07-28 01:12:28'),
(2, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-19 16:54:12', '2024-07-28 01:12:28'),
(3, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-19 16:55:30', '2024-07-28 01:12:28'),
(4, 120, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 1, '2024-06-19 16:56:31', '2024-07-28 01:12:28'),
(5, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-19 17:05:38', '2024-07-28 01:12:28'),
(6, 120, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 1, '2024-06-19 17:06:04', '2024-07-28 01:12:28'),
(7, 120, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 1, '2024-06-19 17:06:44', '2024-07-28 01:12:28'),
(8, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-19 17:11:14', '2024-07-28 01:12:28'),
(9, 120, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 1, '2024-06-19 17:11:33', '2024-07-28 01:12:28'),
(10, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-19 17:13:20', '2024-07-28 01:12:28'),
(11, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-19 17:28:16', '2024-07-28 01:12:28'),
(12, 120, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 1, '2024-06-19 17:30:23', '2024-07-28 01:12:28'),
(13, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-20 17:35:54', '2024-07-28 01:12:28'),
(14, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-20 21:15:04', '2024-07-28 01:12:28'),
(15, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-20 21:20:10', '2024-07-28 01:12:28'),
(16, 120, 'TNN Admin', 'TNN Admin has added client Blair Test', '{\"user_id\":121,\"licence_no\":null,\"client_registration_no\":null,\"taxation_id\":null,\"contractual_agreements_no\":null,\"location\":\"West Des Moines\",\"professional_certifications\":null,\"healthcare_registration_no\":null,\"facility_certifications_no\":null,\"radiation_safety_licenses\":null,\"week_begin_day\":null,\"week_begin_time\":null,\"week_end_day\":null,\"week_end_time\":null,\"weekend_begin_day\":null,\"weekend_begin_time\":null,\"weekend_end_day\":null,\"weekend_end_time\":null,\"overtime_pay\":null,\"overtime_bill\":null,\"holiday_pay\":null,\"holiday_bill\":null,\"stat_pay\":null,\"stat_bill\":null,\"lunch_time\":\"30\",\"cancellation_hour\":null,\"cancellation_rate\":null,\"updated_at\":\"2024-06-20T15:52:18.000000Z\",\"created_at\":\"2024-06-20T15:52:18.000000Z\",\"id\":1}', 1, '2024-06-20 21:22:18', '2024-07-28 01:12:28'),
(17, 120, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 1, '2024-06-20 21:24:44', '2024-07-28 01:12:28'),
(18, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-20 21:25:08', '2024-07-28 01:12:28'),
(19, 120, 'TNN Admin', 'TNN Admin has added client Bethesda Nursing & Rehab', '{\"user_id\":122,\"licence_no\":null,\"client_registration_no\":null,\"taxation_id\":null,\"contractual_agreements_no\":null,\"location\":\"Chicago\",\"professional_certifications\":null,\"healthcare_registration_no\":null,\"facility_certifications_no\":null,\"radiation_safety_licenses\":null,\"week_begin_day\":null,\"week_begin_time\":null,\"week_end_day\":null,\"week_end_time\":null,\"weekend_begin_day\":null,\"weekend_begin_time\":null,\"weekend_end_day\":null,\"weekend_end_time\":null,\"overtime_pay\":\"1.25\",\"overtime_bill\":\"1.5\",\"holiday_pay\":null,\"holiday_bill\":null,\"stat_pay\":\"1.25\",\"stat_bill\":\"1.5\",\"lunch_time\":\"30\",\"cancellation_hour\":\"24 hour\",\"cancellation_rate\":\"Pay Regular Rate\",\"updated_at\":\"2024-06-20T15:55:30.000000Z\",\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"id\":2}', 1, '2024-06-20 21:25:30', '2024-07-28 01:12:28'),
(20, 120, 'TNN Admin', 'TNN Admin has updated Bethesda Nursing & Rehab', '{\"user\":{\"id\":122,\"name\":\"Bethesda Nursing & Rehab\",\"user_id\":\"KH_0003\",\"email\":\"bpecaro@tn-networks.com\",\"gender\":\"Male\",\"date_of_birth\":\"01-01-2000\",\"join_date\":\"19-06-2024\",\"last_login\":null,\"phone_number\":\"+1(312) 399-6649\",\"status\":\"Pending\",\"is_deleted\":0,\"role_name\":\"Client\",\"avatar\":\"images\\/client_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"updated_at\":\"2024-06-20T15:55:30.000000Z\",\"role_id\":2},\"client\":{\"id\":2,\"user_id\":122,\"licence_no\":null,\"client_registration_no\":null,\"taxation_id\":null,\"contractual_agreements_no\":null,\"location\":\"Chicago\",\"professional_certifications\":null,\"healthcare_registration_no\":null,\"facility_certifications_no\":null,\"radiation_safety_licenses\":null,\"week_begin_day\":null,\"week_begin_time\":null,\"week_end_day\":null,\"week_end_time\":null,\"weekend_begin_day\":null,\"weekend_begin_time\":null,\"weekend_end_day\":null,\"weekend_end_time\":null,\"overtime_pay\":\"1.25\",\"overtime_pay_ratio\":null,\"overtime_bill\":\"1.5\",\"overtime_bill_ratio\":null,\"holiday_pay\":null,\"holiday_pay_ratio\":null,\"holiday_bill\":null,\"holiday_bill_ratio\":null,\"stat_pay\":\"1.25\",\"stat_bill\":\"1.5\",\"lunch_time\":\"30\",\"cancellation_hour\":\"24 hour\",\"cancellation_rate\":\"Pay Regular Rate\",\"holidays\":null,\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"updated_at\":\"2024-06-20T15:55:30.000000Z\"}}', 1, '2024-06-20 21:26:54', '2024-07-28 01:12:28'),
(21, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-20 23:40:27', '2024-07-28 01:12:28'),
(22, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-20 23:53:56', '2024-07-28 01:12:28'),
(23, 120, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 1, '2024-06-20 23:54:42', '2024-07-28 01:12:28'),
(24, 121, 'Blair Test', 'Blair Test has Logged in', '{\"username\":\"blair.kerkhoff@freedommedia.com\",\"password\":\"admin@123\"}', 1, '2024-06-20 23:54:51', '2024-07-28 01:12:28'),
(25, 121, 'Blair Test', 'Blair Test has been Logged out', 'null', 1, '2024-06-20 23:54:57', '2024-07-28 01:12:28'),
(26, 120, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 1, '2024-06-20 23:57:39', '2024-07-28 01:12:28'),
(27, 121, 'Blair Test', 'Blair Test has Logged in', '{\"username\":\"blair.kerkhoff@freedommedia.com\",\"password\":\"admin@123\"}', 1, '2024-06-20 23:57:50', '2024-07-28 01:12:28'),
(28, 121, 'Blair Test', 'Blair Test has been Logged out', 'null', 1, '2024-06-20 23:58:36', '2024-07-28 01:12:28'),
(29, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-20 23:58:47', '2024-07-28 01:12:28'),
(30, 120, 'TNN Admin', 'TNN Admin has created nurse position RN', 'true', 1, '2024-06-20 23:59:33', '2024-07-28 01:12:28'),
(31, 120, 'TNN Admin', 'TNN Admin has created nurse position LPN', 'true', 1, '2024-06-20 23:59:40', '2024-07-28 01:12:28'),
(32, 120, 'TNN Admin', 'TNN Admin has created nurse position CNA', 'true', 1, '2024-06-20 23:59:49', '2024-07-28 01:12:28'),
(33, 120, 'TNN Admin', 'TNN Admin has added shift AM', '{\"client_id\":\"121\",\"shift_type\":\"AM\",\"start_time\":\"07:00 am\",\"end_time\":\"03:00 pm\",\"break_time\":null,\"updated_at\":\"2024-06-20T18:33:12.000000Z\",\"created_at\":\"2024-06-20T18:33:12.000000Z\",\"id\":19}', 1, '2024-06-21 00:03:12', '2024-07-28 01:12:28'),
(34, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-21 00:06:35', '2024-07-28 01:12:28'),
(35, 120, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 1, '2024-06-21 00:11:01', '2024-07-28 01:12:28'),
(36, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-21 00:11:09', '2024-07-28 01:12:28'),
(37, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-21 01:49:13', '2024-07-28 01:12:28'),
(38, 120, 'TNN Admin', 'TNN Admin has added holiday for July 3th NOC for 2024-07-02', '{\"client_id\":\"1\",\"name_holiday\":\"July 3th NOC\",\"start_holiday\":\"2024-07-02\",\"end_holiday\":\"2024-07-02\",\"shift_name\":\"NOC\",\"updated_at\":\"2024-06-20T20:22:51.000000Z\",\"created_at\":\"2024-06-20T20:22:51.000000Z\",\"id\":1}', 1, '2024-06-21 01:52:51', '2024-07-28 01:12:28'),
(39, 120, 'TNN Admin', 'TNN Admin has added holiday for July 4th for 2024-07-03', '{\"client_id\":\"1\",\"name_holiday\":\"July 4th\",\"start_holiday\":\"2024-07-03\",\"end_holiday\":\"2024-07-03\",\"shift_name\":\"AM,PM,NOC\",\"updated_at\":\"2024-06-20T20:23:16.000000Z\",\"created_at\":\"2024-06-20T20:23:16.000000Z\",\"id\":2}', 1, '2024-06-21 01:53:16', '2024-07-28 01:12:28'),
(40, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-21 09:16:01', '2024-07-28 01:12:28'),
(41, 120, 'TNN Admin', 'TNN Admin has added shift test', '{\"client_id\":\"122\",\"shift_type\":\"test\",\"start_time\":\"09:16 am\",\"end_time\":\"09:16 am\",\"break_time\":null,\"updated_at\":\"2024-06-21T03:47:06.000000Z\",\"created_at\":\"2024-06-21T03:47:06.000000Z\",\"id\":20}', 1, '2024-06-21 09:17:06', '2024-07-28 01:12:28'),
(42, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-21 09:24:51', '2024-07-28 01:12:28'),
(43, 120, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 1, '2024-06-21 09:36:11', '2024-07-28 01:12:28'),
(44, 120, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 1, '2024-06-21 09:36:18', '2024-07-28 01:12:28'),
(45, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-06-21 10:05:40', '2024-06-21 10:05:40'),
(46, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-06-21 10:06:53', '2024-06-21 10:06:53'),
(47, 1, 'TNN Admin', 'TNN Admin has added client test client', '{\"user_id\":123,\"licence_no\":\"2211\",\"client_registration_no\":\"123\",\"taxation_id\":\"123\",\"contractual_agreements_no\":\"123\",\"location\":\"test\",\"professional_certifications\":\"123\",\"healthcare_registration_no\":\"123\",\"facility_certifications_no\":\"123\",\"radiation_safety_licenses\":\"123\",\"week_begin_day\":null,\"week_begin_time\":null,\"week_end_day\":null,\"week_end_time\":null,\"weekend_begin_day\":null,\"weekend_begin_time\":null,\"weekend_end_day\":null,\"weekend_end_time\":null,\"overtime_pay\":\"1\",\"overtime_bill\":\"1\",\"holiday_pay\":\"1\",\"holiday_bill\":\"1\",\"stat_pay\":\"1\",\"stat_bill\":\"1\",\"lunch_time\":\"1\",\"cancellation_hour\":\"24 hour\",\"cancellation_rate\":\"Pay Wk\\/Day Rate\",\"updated_at\":\"2024-06-21T04:39:06.000000Z\",\"created_at\":\"2024-06-21T04:39:06.000000Z\",\"id\":3}', 0, '2024-06-21 10:09:06', '2024-06-21 10:09:06'),
(48, 1, '', 'Password has been Updated for test.client@yopmail.com', '\"test.client@yopmail.com\"', 0, '2024-06-21 10:11:15', '2024-06-21 10:11:15'),
(49, 1, 'TNN Admin', 'TNN Admin has added shift test shift', '{\"client_id\":\"1\",\"shift_type\":\"test shift\",\"start_time\":\"10:24 am\",\"end_time\":\"10:24 pm\",\"break_time\":null,\"updated_at\":\"2024-06-21T04:55:04.000000Z\",\"created_at\":\"2024-06-21T04:55:04.000000Z\",\"id\":39}', 0, '2024-06-21 10:25:04', '2024-06-21 10:25:04'),
(50, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-06-21 12:13:14', '2024-06-21 12:13:14'),
(51, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-06-22 00:16:41', '2024-06-22 00:16:41'),
(52, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-06-22 00:18:07', '2024-06-22 00:18:07'),
(53, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-06-22 00:18:33', '2024-06-22 00:18:33'),
(54, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-06-22 00:23:43', '2024-06-22 00:23:43'),
(55, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-06-22 00:24:00', '2024-06-22 00:24:00'),
(56, NULL, '', 'Forgot password requested from bpecaro@tn-networks.com', '\"bpecaro@tn-networks.com\"', 0, '2024-06-22 00:24:17', '2024-06-22 00:24:17'),
(57, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-06-22 00:26:53', '2024-06-22 00:26:53'),
(58, 1, 'TNN Admin', 'TNN Admin has set status of test client to Inactive', '{\"id\":123,\"name\":\"test client\",\"user_id\":\"KH_0004\",\"email\":\"test.client@yopmail.com\",\"gender\":\"Male\",\"date_of_birth\":\"09-04-1998\",\"join_date\":\"21-06-2024\",\"last_login\":null,\"phone_number\":\"+1(115) 154-5454\",\"status\":\"Inactive\",\"is_deleted\":0,\"role_name\":\"Client\",\"avatar\":\"images\\/client_profile\\/1718944746.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-06-21T04:39:06.000000Z\",\"updated_at\":\"2024-06-21T19:05:02.000000Z\",\"role_id\":2}', 0, '2024-06-22 00:35:02', '2024-06-22 00:35:02'),
(59, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-06-22 00:46:01', '2024-06-22 00:46:01'),
(60, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-06-22 00:48:17', '2024-06-22 00:48:17'),
(61, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 1, '2024-06-22 00:48:37', '2024-07-28 01:12:28'),
(62, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has been Logged out', 'null', 1, '2024-06-22 00:48:54', '2024-07-28 01:12:28'),
(63, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 1, '2024-06-22 00:51:12', '2024-07-28 01:12:28'),
(64, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has been Logged out', 'null', 1, '2024-06-22 00:55:37', '2024-07-28 01:12:28'),
(65, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-06-22 00:55:45', '2024-06-22 00:55:45'),
(66, 1, 'TNN Admin', 'TNN Admin has updated shift AM', '{\"id\":1,\"client_id\":1,\"shift_type\":\"AM\",\"nurse_position\":\"1\",\"shift_date\":null,\"start_time\":\"07:00 am\",\"end_time\":\"03:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:52:18.000000Z\",\"updated_at\":\"2024-06-21T19:26:24.000000Z\"}', 0, '2024-06-22 00:56:24', '2024-06-22 00:56:24'),
(67, 1, 'TNN Admin', 'TNN Admin has updated shift PM', '{\"id\":2,\"client_id\":1,\"shift_type\":\"PM\",\"nurse_position\":\"1\",\"shift_date\":null,\"start_time\":\"03:00 pm\",\"end_time\":\"11:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:52:18.000000Z\",\"updated_at\":\"2024-06-21T19:26:41.000000Z\"}', 0, '2024-06-22 00:56:41', '2024-06-22 00:56:41'),
(68, 1, 'TNN Admin', 'TNN Admin has updated shift NOC', '{\"id\":3,\"client_id\":1,\"shift_type\":\"NOC\",\"nurse_position\":\"1\",\"shift_date\":null,\"start_time\":\"11:00 pm\",\"end_time\":\"07:00 am\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:52:18.000000Z\",\"updated_at\":\"2024-06-21T19:27:00.000000Z\"}', 0, '2024-06-22 00:57:00', '2024-06-22 00:57:00'),
(69, 1, 'TNN Admin', 'TNN Admin has updated shift AM', '{\"id\":4,\"client_id\":1,\"shift_type\":\"AM\",\"nurse_position\":\"2\",\"shift_date\":null,\"start_time\":\"07:00 am\",\"end_time\":\"03:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:52:18.000000Z\",\"updated_at\":\"2024-06-21T19:27:28.000000Z\"}', 0, '2024-06-22 00:57:28', '2024-06-22 00:57:28'),
(70, 1, 'TNN Admin', 'TNN Admin has updated shift PM', '{\"id\":5,\"client_id\":1,\"shift_type\":\"PM\",\"nurse_position\":\"2\",\"shift_date\":null,\"start_time\":\"03:00 pm\",\"end_time\":\"11:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:52:18.000000Z\",\"updated_at\":\"2024-06-21T19:27:40.000000Z\"}', 0, '2024-06-22 00:57:40', '2024-06-22 00:57:40'),
(71, 1, 'TNN Admin', 'TNN Admin has updated shift NOC', '{\"id\":6,\"client_id\":1,\"shift_type\":\"NOC\",\"nurse_position\":\"2\",\"shift_date\":null,\"start_time\":\"11:00 am\",\"end_time\":\"07:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:52:18.000000Z\",\"updated_at\":\"2024-06-21T19:27:52.000000Z\"}', 0, '2024-06-22 00:57:52', '2024-06-22 00:57:52'),
(72, 1, 'TNN Admin', 'TNN Admin has updated shift AM', '{\"id\":7,\"client_id\":1,\"shift_type\":\"AM\",\"nurse_position\":\"3\",\"shift_date\":null,\"start_time\":\"07:00 am\",\"end_time\":\"03:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:52:18.000000Z\",\"updated_at\":\"2024-06-21T19:28:15.000000Z\"}', 0, '2024-06-22 00:58:15', '2024-06-22 00:58:15'),
(73, 1, 'TNN Admin', 'TNN Admin has updated shift PM', '{\"id\":8,\"client_id\":1,\"shift_type\":\"PM\",\"nurse_position\":\"3\",\"shift_date\":null,\"start_time\":\"03:00 pm\",\"end_time\":\"11:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:52:18.000000Z\",\"updated_at\":\"2024-06-21T19:28:30.000000Z\"}', 0, '2024-06-22 00:58:30', '2024-06-22 00:58:30'),
(74, 1, 'TNN Admin', 'TNN Admin has updated shift NOC', '{\"id\":9,\"client_id\":1,\"shift_type\":\"NOC\",\"nurse_position\":\"3\",\"shift_date\":null,\"start_time\":\"11:00 am\",\"end_time\":\"07:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:52:18.000000Z\",\"updated_at\":\"2024-06-21T19:28:41.000000Z\"}', 0, '2024-06-22 00:58:41', '2024-06-22 00:58:41'),
(75, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-06-22 01:04:09', '2024-06-22 01:04:09'),
(76, 1, 'TNN Admin', 'TNN Admin has updated shift AM', '{\"id\":10,\"client_id\":122,\"shift_type\":\"AM\",\"nurse_position\":\"1\",\"shift_date\":null,\"start_time\":\"07:00 am\",\"end_time\":\"03:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"updated_at\":\"2024-06-21T19:35:27.000000Z\"}', 0, '2024-06-22 01:05:27', '2024-06-22 01:05:27'),
(77, 1, 'TNN Admin', 'TNN Admin has updated shift PM', '{\"id\":11,\"client_id\":122,\"shift_type\":\"PM\",\"nurse_position\":\"1\",\"shift_date\":null,\"start_time\":\"03:00 pm\",\"end_time\":\"11:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"updated_at\":\"2024-06-21T19:35:47.000000Z\"}', 0, '2024-06-22 01:05:47', '2024-06-22 01:05:47'),
(78, 1, 'TNN Admin', 'TNN Admin has updated shift NOC', '{\"id\":12,\"client_id\":122,\"shift_type\":\"NOC\",\"nurse_position\":\"1\",\"shift_date\":null,\"start_time\":\"11:00 pm\",\"end_time\":\"07:00 am\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"updated_at\":\"2024-06-21T19:36:05.000000Z\"}', 0, '2024-06-22 01:06:05', '2024-06-22 01:06:05'),
(79, 1, 'TNN Admin', 'TNN Admin has updated shift AM', '{\"id\":13,\"client_id\":122,\"shift_type\":\"AM\",\"nurse_position\":\"2\",\"shift_date\":null,\"start_time\":\"07:00 am\",\"end_time\":\"03:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"updated_at\":\"2024-06-21T19:37:01.000000Z\"}', 0, '2024-06-22 01:07:01', '2024-06-22 01:07:01'),
(80, 1, 'TNN Admin', 'TNN Admin has updated shift PM', '{\"id\":14,\"client_id\":122,\"shift_type\":\"PM\",\"nurse_position\":\"2\",\"shift_date\":null,\"start_time\":\"03:00 pm\",\"end_time\":\"11:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"updated_at\":\"2024-06-21T19:37:14.000000Z\"}', 0, '2024-06-22 01:07:14', '2024-06-22 01:07:14'),
(81, 1, 'TNN Admin', 'TNN Admin has updated shift NOC', '{\"id\":15,\"client_id\":122,\"shift_type\":\"NOC\",\"nurse_position\":\"2\",\"shift_date\":null,\"start_time\":\"11:00 pm\",\"end_time\":\"07:00 am\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"updated_at\":\"2024-06-21T19:37:35.000000Z\"}', 0, '2024-06-22 01:07:35', '2024-06-22 01:07:35'),
(82, 1, 'TNN Admin', 'TNN Admin has updated shift AM', '{\"id\":16,\"client_id\":122,\"shift_type\":\"AM\",\"nurse_position\":\"3\",\"shift_date\":null,\"start_time\":\"07:00 am\",\"end_time\":\"03:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"updated_at\":\"2024-06-21T19:43:01.000000Z\"}', 0, '2024-06-22 01:13:01', '2024-06-22 01:13:01'),
(83, 1, 'TNN Admin', 'TNN Admin has updated shift PM', '{\"id\":17,\"client_id\":122,\"shift_type\":\"PM\",\"nurse_position\":\"3\",\"shift_date\":null,\"start_time\":\"03:00 pm\",\"end_time\":\"11:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"updated_at\":\"2024-06-21T19:43:19.000000Z\"}', 0, '2024-06-22 01:13:19', '2024-06-22 01:13:19'),
(84, 1, 'TNN Admin', 'TNN Admin has updated shift NOC', '{\"id\":18,\"client_id\":122,\"shift_type\":\"NOC\",\"nurse_position\":\"3\",\"shift_date\":null,\"start_time\":\"11:00 pm\",\"end_time\":\"07:00 am\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-06-20T15:55:30.000000Z\",\"updated_at\":\"2024-06-21T19:43:36.000000Z\"}', 0, '2024-06-22 01:13:36', '2024-06-22 01:13:36'),
(85, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-06-24 09:55:42', '2024-06-24 09:55:42'),
(86, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-06-24 09:58:21', '2024-06-24 09:58:21'),
(87, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-06-24 14:57:49', '2024-06-24 14:57:49'),
(88, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-06-24 15:15:50', '2024-06-24 15:15:50'),
(89, 121, 'Blair Test', 'Blair Test has Logged in', '{\"username\":\"blair.kerkhoff@freedommedia.com\",\"password\":\"admin@123\"}', 1, '2024-07-02 19:02:43', '2024-07-28 01:12:28'),
(90, 121, 'Blair Test', 'Blair Test has been Logged out', 'null', 1, '2024-07-02 19:05:56', '2024-07-28 01:12:28'),
(91, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-02 19:07:00', '2024-07-02 19:07:00'),
(92, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 1, '2024-07-02 19:10:34', '2024-07-28 01:12:28'),
(93, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has requested late call for 2024-07-02', '1', 1, '2024-07-02 19:40:35', '2024-07-28 01:12:28'),
(94, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has created new cindy robbins', '{\"user\":{\"name\":\"cindy robbins\",\"email\":\"Cindy@tn-networks.com\",\"phone_number\":\"+1(131) 123-4456\",\"join_date\":\"01-07-2024\",\"gender\":\"Female\",\"date_of_birth\":\"02-07-2009\",\"role_name\":\"Client\",\"role_id\":2,\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"status\":\"Pending\",\"user_id\":\"KH_0005\",\"updated_at\":\"2024-07-02T14:29:53.000000Z\",\"created_at\":\"2024-07-02T14:29:53.000000Z\",\"id\":124},\"client_user\":{\"user_id\":124,\"client_id\":122,\"location\":\"Corp\",\"user_status\":1,\"updated_at\":\"2024-07-02T14:29:53.000000Z\",\"created_at\":\"2024-07-02T14:29:53.000000Z\",\"id\":1}}', 1, '2024-07-02 19:59:53', '2024-07-28 01:12:28'),
(95, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated cindy robbins', '{\"user\":{\"id\":124,\"name\":\"cindy robbins\",\"user_id\":\"KH_0005\",\"email\":\"Cindy@tn-networks.com\",\"gender\":\"Female\",\"date_of_birth\":\"02-07-2009\",\"join_date\":\"01-07-2024\",\"last_login\":null,\"phone_number\":\"+1(131) 123-4456\",\"status\":\"Pending\",\"is_deleted\":0,\"role_name\":\"Client\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-02T14:29:53.000000Z\",\"updated_at\":\"2024-07-02T14:29:53.000000Z\",\"role_id\":2},\"client_user\":{\"id\":1,\"location\":\"Corp\",\"is_deleted\":0,\"user_id\":124,\"client_id\":122,\"user_status\":1,\"created_at\":\"2024-07-02T14:29:53.000000Z\",\"updated_at\":\"2024-07-02T14:29:53.000000Z\"}}', 1, '2024-07-02 20:00:44', '2024-07-28 01:12:28'),
(96, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated cindy robbins', '{\"user\":{\"id\":124,\"name\":\"cindy robbins\",\"user_id\":\"KH_0005\",\"email\":\"Cindy@tn-networks.com\",\"gender\":\"Female\",\"date_of_birth\":\"02-07-2009\",\"join_date\":\"01-07-2024\",\"last_login\":null,\"phone_number\":\"+1(131) 123-4456\",\"status\":\"Pending\",\"is_deleted\":0,\"role_name\":\"Client\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-02T14:29:53.000000Z\",\"updated_at\":\"2024-07-02T14:29:53.000000Z\",\"role_id\":2},\"client_user\":{\"id\":1,\"location\":\"Corp\",\"is_deleted\":0,\"user_id\":124,\"client_id\":122,\"user_status\":1,\"created_at\":\"2024-07-02T14:29:53.000000Z\",\"updated_at\":\"2024-07-02T14:29:53.000000Z\"}}', 1, '2024-07-02 20:01:30', '2024-07-28 01:12:28'),
(97, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-02 20:09:16', '2024-07-02 20:09:16'),
(98, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-02 20:09:25', '2024-07-02 20:09:25'),
(99, 1, 'TNN Admin', 'TNN Admin has added New nurse test', '{\"user\":{\"name\":\"test\",\"email\":\"fff@gmail.com\",\"phone_number\":\"+1(123) 456-4444\",\"join_date\":\"02-07-2024\",\"gender\":\"Male\",\"date_of_birth\":\"02-07-2009\",\"role_name\":\"Nurse\",\"role_id\":3,\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"status\":\"Pending\",\"user_id\":\"KH_0006\",\"updated_at\":\"2024-07-02T14:42:05.000000Z\",\"created_at\":\"2024-07-02T14:42:05.000000Z\",\"id\":125},\"nurse\":{\"user_id\":125,\"client_id\":\"1\",\"position_id\":\"3\",\"insurance_policy_number\":null,\"agreement\":null,\"location\":\"ffff\",\"certificates_from_nursing_schools\":null,\"professional_certification_document\":null,\"nursing_license_certification\":null,\"driving_licence\":null,\"passport\":null,\"immunization_records\":null,\"work_contract_aggrement\":null,\"updated_at\":\"2024-07-02T14:42:05.000000Z\",\"created_at\":\"2024-07-02T14:42:05.000000Z\",\"id\":1}}', 0, '2024-07-02 20:12:05', '2024-07-02 20:12:05'),
(100, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 1 for 2024-07-02 20:19:30', 'true', 1, '2024-07-02 20:19:30', '2024-07-28 01:12:28'),
(101, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 1 for 2024-07-02 20:19:39', 'true', 1, '2024-07-02 20:19:39', '2024-07-28 01:12:28'),
(102, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 1 for 2024-07-02 20:19:49', 'true', 1, '2024-07-02 20:19:49', '2024-07-28 01:12:28'),
(103, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-03', '[{\"id\":3,\"client_id\":122,\"shift_date\":\"2024-07-03\",\"shift_type\":\"PM\",\"nurse_position\":1,\"no_of_nurse\":1,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-02 20:19:49\",\"updated_at\":\"2024-07-02 14:49:49\"}]', 1, '2024-07-02 20:19:50', '2024-07-28 01:12:28'),
(104, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 1 for 2024-07-02 20:19:50', '1', 1, '2024-07-02 20:19:50', '2024-07-28 01:12:28'),
(105, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 3 for 2024-07-02 20:19:58', 'true', 1, '2024-07-02 20:19:58', '2024-07-28 01:12:28'),
(106, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-03', '[{\"id\":1,\"client_id\":122,\"shift_date\":\"2024-07-03\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":1,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-02 20:19:30\",\"updated_at\":\"2024-07-02 14:49:30\"}]', 1, '2024-07-02 20:20:36', '2024-07-28 01:12:28'),
(107, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 1 for 2024-07-02 20:20:36', '1', 1, '2024-07-02 20:20:36', '2024-07-28 01:12:28'),
(108, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-04', '[{\"id\":4,\"client_id\":122,\"shift_date\":\"2024-07-04\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":3,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-02 20:19:58\",\"updated_at\":\"2024-07-02 14:49:58\"}]', 1, '2024-07-02 20:21:07', '2024-07-28 01:12:28'),
(109, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 3 for 2024-07-02 20:21:07', '1', 1, '2024-07-02 20:21:07', '2024-07-28 01:12:28'),
(110, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 2 for 2024-07-02 20:22:22', 'true', 1, '2024-07-02 20:22:22', '2024-07-28 01:12:28'),
(111, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-04', '[{\"id\":4,\"client_id\":122,\"shift_date\":\"2024-07-04\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":3,\"cancel_no_of_nurse\":3,\"created_at\":\"2024-07-02 20:19:58\",\"updated_at\":\"2024-07-02 20:21:07\"}]', 1, '2024-07-02 20:22:57', '2024-07-28 01:12:28'),
(112, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-04', '[{\"id\":4,\"client_id\":122,\"shift_date\":\"2024-07-04\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":3,\"cancel_no_of_nurse\":3,\"created_at\":\"2024-07-02 20:19:58\",\"updated_at\":\"2024-07-02 20:21:07\"}]', 1, '2024-07-02 20:23:16', '2024-07-28 01:12:28'),
(113, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-03', '[{\"id\":1,\"client_id\":122,\"shift_date\":\"2024-07-03\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":1,\"cancel_no_of_nurse\":1,\"created_at\":\"2024-07-02 20:19:30\",\"updated_at\":\"2024-07-02 20:20:36\"}]', 1, '2024-07-02 20:24:28', '2024-07-28 01:12:28'),
(114, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 2 for 2024-07-02 20:24:40', 'true', 1, '2024-07-02 20:24:40', '2024-07-28 01:12:28'),
(115, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 2 for 2024-07-02 20:25:20', 'true', 1, '2024-07-02 20:25:20', '2024-07-28 01:12:28'),
(116, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 2 for 2024-07-02 20:26:10', 'true', 1, '2024-07-02 20:26:10', '2024-07-28 01:12:28'),
(117, 1, 'TNN Admin', 'TNN Admin has added New nurse blair nurse', '{\"user\":{\"name\":\"blair nurse\",\"email\":\"bakerkhoff@gmail.com\",\"phone_number\":\"+1(712) 304-4316\",\"join_date\":\"02-07-2024\",\"gender\":\"Male\",\"date_of_birth\":\"02-07-2009\",\"role_name\":\"Nurse\",\"role_id\":3,\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"status\":\"Pending\",\"user_id\":\"KH_0007\",\"updated_at\":\"2024-07-02T14:58:50.000000Z\",\"created_at\":\"2024-07-02T14:58:50.000000Z\",\"id\":126},\"nurse\":{\"user_id\":126,\"client_id\":\"122\",\"position_id\":\"1\",\"insurance_policy_number\":null,\"agreement\":null,\"location\":\"iowa\",\"certificates_from_nursing_schools\":null,\"professional_certification_document\":null,\"nursing_license_certification\":null,\"driving_licence\":null,\"passport\":null,\"immunization_records\":null,\"work_contract_aggrement\":null,\"updated_at\":\"2024-07-02T14:58:50.000000Z\",\"created_at\":\"2024-07-02T14:58:50.000000Z\",\"id\":2}}', 0, '2024-07-02 20:28:50', '2024-07-02 20:28:50'),
(118, NULL, '', 'Password has been Updated for bakerkhoff@gmail.com', '\"bakerkhoff@gmail.com\"', 0, '2024-07-02 20:30:35', '2024-07-02 20:30:35'),
(119, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-03 11:21:36', '2024-07-03 11:21:36'),
(120, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-04 14:15:17', '2024-07-04 14:15:17'),
(121, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-04 14:31:01', '2024-07-04 14:31:01'),
(122, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-05 18:52:12', '2024-07-05 18:52:12'),
(123, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-05 18:53:31', '2024-07-05 18:53:31'),
(124, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-05 18:53:35', '2024-07-05 18:53:35'),
(125, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-05 18:55:19', '2024-07-05 18:55:19'),
(126, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-05 18:55:34', '2024-07-05 18:55:34'),
(127, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-05 18:57:38', '2024-07-05 18:57:38'),
(128, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-08 09:22:56', '2024-07-08 09:22:56'),
(129, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-08 09:23:44', '2024-07-08 09:23:44'),
(130, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-08 09:24:14', '2024-07-08 09:24:14'),
(131, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-08 09:24:34', '2024-07-08 09:24:34'),
(132, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-09 21:21:12', '2024-07-09 21:21:12'),
(133, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-10 10:19:36', '2024-07-10 10:19:36'),
(134, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-12 09:36:21', '2024-07-12 09:36:21'),
(135, 121, 'Blair Test', 'Blair Test has Logged in', '{\"username\":\"blair.kerkhoff@freedommedia.com\",\"password\":\"admin@123\"}', 1, '2024-07-16 23:05:41', '2024-07-28 01:12:28'),
(136, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-19 19:08:07', '2024-07-19 19:08:07'),
(137, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-22 17:58:28', '2024-07-22 17:58:28'),
(138, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-22 17:59:11', '2024-07-22 17:59:11'),
(139, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-22 17:59:25', '2024-07-22 17:59:25'),
(140, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-23 10:00:27', '2024-07-23 10:00:27'),
(141, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 1, '2024-07-26 02:48:09', '2024-07-28 01:12:28'),
(142, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-26', '[{\"id\":9,\"client_id\":122,\"shift_date\":\"2024-07-26\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":0,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-26 02:49:54\",\"updated_at\":\"2024-07-25 21:19:54\"}]', 1, '2024-07-26 02:49:57', '2024-07-28 01:12:28'),
(143, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 02:49:57', '1', 1, '2024-07-26 02:49:57', '2024-07-28 01:12:28'),
(144, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 02:49:54', 'true', 1, '2024-07-26 02:49:58', '2024-07-28 01:12:28'),
(145, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 02:51:19', 'true', 1, '2024-07-26 02:51:22', '2024-07-28 01:12:28'),
(146, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 02:53:13', 'true', 1, '2024-07-26 02:53:16', '2024-07-28 01:12:28'),
(147, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 2 nurses for 2024-07-26 02:55:58', 'true', 1, '2024-07-26 02:55:58', '2024-07-28 01:12:28'),
(148, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-26 09:33:47', '2024-07-26 09:33:47'),
(149, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-26 09:34:33', '2024-07-26 09:34:33'),
(150, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-26 09:34:58', '2024-07-26 09:34:58'),
(151, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-26 09:35:38', '2024-07-26 09:35:38'),
(152, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-26 09:38:50', '2024-07-26 09:38:50'),
(153, 121, 'Blair Test', 'Blair Test has Logged in', '{\"username\":\"blair.kerkhoff@freedommedia.com\",\"password\":\"admin@123\"}', 1, '2024-07-26 09:40:18', '2024-07-28 01:12:28'),
(154, 121, 'Blair Test', 'Blair Test has been Logged out', 'null', 1, '2024-07-26 09:40:28', '2024-07-28 01:12:28'),
(155, 1, 'TNN Admin', 'TNN Admin has added client Test Client', '{\"user_id\":127,\"licence_no\":null,\"client_registration_no\":null,\"taxation_id\":null,\"contractual_agreements_no\":null,\"location\":\"Surat\",\"professional_certifications\":null,\"healthcare_registration_no\":null,\"facility_certifications_no\":null,\"radiation_safety_licenses\":null,\"week_begin_day\":null,\"week_begin_time\":null,\"week_end_day\":null,\"week_end_time\":null,\"weekend_begin_day\":null,\"weekend_begin_time\":null,\"weekend_end_day\":null,\"weekend_end_time\":null,\"overtime_pay\":null,\"overtime_bill\":null,\"holiday_pay\":null,\"holiday_bill\":null,\"stat_pay\":null,\"stat_bill\":null,\"lunch_time\":\"30\",\"cancellation_hour\":null,\"cancellation_rate\":null,\"updated_at\":\"2024-07-26T04:11:29.000000Z\",\"created_at\":\"2024-07-26T04:11:29.000000Z\",\"id\":4}', 0, '2024-07-26 09:41:29', '2024-07-26 09:41:29'),
(156, 1, 'TNN Admin', 'TNN Admin has added client Client', '{\"user_id\":128,\"licence_no\":null,\"client_registration_no\":null,\"taxation_id\":null,\"contractual_agreements_no\":null,\"location\":\"NY\",\"professional_certifications\":null,\"healthcare_registration_no\":null,\"facility_certifications_no\":null,\"radiation_safety_licenses\":null,\"week_begin_day\":null,\"week_begin_time\":null,\"week_end_day\":null,\"week_end_time\":null,\"weekend_begin_day\":null,\"weekend_begin_time\":null,\"weekend_end_day\":null,\"weekend_end_time\":null,\"overtime_pay\":null,\"overtime_bill\":null,\"holiday_pay\":null,\"holiday_bill\":null,\"stat_pay\":null,\"stat_bill\":null,\"lunch_time\":\"30\",\"cancellation_hour\":null,\"cancellation_rate\":null,\"updated_at\":\"2024-07-26T04:13:30.000000Z\",\"created_at\":\"2024-07-26T04:13:30.000000Z\",\"id\":5}', 0, '2024-07-26 09:43:30', '2024-07-26 09:43:30'),
(157, 1, '', 'Password has been Updated for client@yopmail.com', '\"client@yopmail.com\"', 0, '2024-07-26 09:44:03', '2024-07-26 09:44:03'),
(158, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-26 09:44:16', '2024-07-26 09:44:16'),
(159, 128, 'Client', 'Client has Logged in', '{\"username\":\"client@yopmail.com\",\"password\":\"admin@123\"}', 1, '2024-07-26 09:44:24', '2024-07-28 01:12:28'),
(160, 128, 'Client', 'Client has been Logged out', 'null', 1, '2024-07-26 09:45:33', '2024-07-28 01:12:28'),
(161, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-26 09:47:17', '2024-07-26 09:47:17'),
(162, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-26 09:50:20', '2024-07-26 09:50:20'),
(163, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-26 09:51:14', '2024-07-26 09:51:14'),
(164, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-26 10:03:57', '2024-07-26 10:03:57'),
(165, 128, 'Client', 'Client has Logged in', '{\"username\":\"client@yopmail.com\",\"password\":\"admin@123\"}', 1, '2024-07-26 10:04:18', '2024-07-28 01:12:28'),
(166, 128, 'Client', 'Client has been Logged out', 'null', 1, '2024-07-26 10:05:16', '2024-07-28 01:12:28'),
(167, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-26 10:07:19', '2024-07-26 10:07:19'),
(168, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 1, '2024-07-26 22:13:48', '2024-07-28 01:12:28'),
(169, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has been Logged out', 'null', 1, '2024-07-26 22:43:22', '2024-07-28 01:12:28'),
(170, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-26 22:43:44', '2024-07-26 22:43:44'),
(171, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-26 22:44:17', '2024-07-26 22:44:17'),
(172, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-26 22:46:16', '2024-07-26 22:46:16'),
(173, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 1, '2024-07-26 22:49:15', '2024-07-28 01:12:28'),
(174, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-27', '[{\"id\":10,\"client_id\":122,\"shift_date\":\"2024-07-27\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":0,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-26 02:51:19\",\"updated_at\":\"2024-07-25 21:21:19\"}]', 1, '2024-07-26 23:24:46', '2024-07-28 01:12:28'),
(175, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 23:24:46', '1', 1, '2024-07-26 23:24:46', '2024-07-28 01:12:28'),
(176, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has created new first and last name', '{\"user\":{\"name\":\"first and last name\",\"email\":\"test@test.com\",\"phone_number\":\"+1(321) 231-2233\",\"join_date\":\"26-07-2024\",\"gender\":\"Male\",\"date_of_birth\":\"12-02-1991\",\"role_name\":\"Admin\",\"role_id\":1,\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"status\":\"Pending\",\"user_id\":\"KH_0010\",\"updated_at\":\"2024-07-26T18:17:54.000000Z\",\"created_at\":\"2024-07-26T18:17:54.000000Z\",\"id\":129},\"client_user\":{\"user_id\":129,\"client_id\":122,\"location\":\"abc ave\",\"user_status\":1,\"updated_at\":\"2024-07-26T18:17:54.000000Z\",\"created_at\":\"2024-07-26T18:17:54.000000Z\",\"id\":2}}', 1, '2024-07-26 23:47:57', '2024-07-28 01:12:28'),
(177, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-27', '[{\"id\":10,\"client_id\":122,\"shift_date\":\"2024-07-27\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":0,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-26 02:51:19\",\"updated_at\":\"2024-07-26 23:24:46\"}]', 1, '2024-07-26 23:51:14', '2024-07-28 01:12:28'),
(178, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 23:51:14', '1', 1, '2024-07-26 23:51:14', '2024-07-28 01:12:28'),
(179, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-27', '[{\"id\":10,\"client_id\":122,\"shift_date\":\"2024-07-27\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":0,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-26 02:51:19\",\"updated_at\":\"2024-07-26 23:51:14\"}]', 1, '2024-07-26 23:52:00', '2024-07-28 01:12:28'),
(180, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 23:52:00', '1', 1, '2024-07-26 23:52:00', '2024-07-28 01:12:28'),
(181, 1, 'TNN Admin', 'TNN Admin has scheduled shift for 2024-07-27', '[]', 0, '2024-07-26 23:52:23', '2024-07-26 23:52:23'),
(182, 1, 'TNN Admin', 'TNN Admin has scheduled shift for 2024-07-27', '[]', 0, '2024-07-26 23:52:26', '2024-07-26 23:52:26'),
(183, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 23:52:43', 'true', 1, '2024-07-26 23:52:46', '2024-07-28 01:12:28'),
(184, 1, 'TNN Admin', 'TNN Admin has scheduled shift for 2024-07-27', '[{\"name\":\"blair nurse\",\"email\":\"bakerkhoff@gmail.com\",\"phone_number\":\"+1(712) 304-4316\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"id\":2}]', 0, '2024-07-26 23:52:55', '2024-07-26 23:52:55'),
(185, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 23:53:26', 'true', 1, '2024-07-26 23:53:28', '2024-07-28 01:12:28'),
(186, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-27', '[{\"id\":14,\"client_id\":122,\"shift_date\":\"2024-07-27\",\"shift_type\":\"NOC\",\"nurse_position\":1,\"no_of_nurse\":0,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-26 23:53:26\",\"updated_at\":\"2024-07-26 18:23:26\"}]', 1, '2024-07-26 23:54:08', '2024-07-28 01:12:28'),
(187, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 23:54:08', '1', 1, '2024-07-26 23:54:08', '2024-07-28 01:12:28'),
(188, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-27', '[{\"id\":10,\"client_id\":122,\"shift_date\":\"2024-07-27\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":0,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-26 02:51:19\",\"updated_at\":\"2024-07-26 23:52:00\"}]', 1, '2024-07-26 23:54:26', '2024-07-28 01:12:28'),
(189, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 23:54:26', '1', 1, '2024-07-26 23:54:26', '2024-07-28 01:12:28'),
(190, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-28', '[{\"id\":15,\"client_id\":122,\"shift_date\":\"2024-07-28\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":0,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-26 23:55:42\",\"updated_at\":\"2024-07-26 18:25:42\"}]', 1, '2024-07-26 23:55:44', '2024-07-28 01:12:28'),
(191, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 23:55:44', '1', 1, '2024-07-26 23:55:44', '2024-07-28 01:12:28'),
(192, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 23:55:42', 'true', 1, '2024-07-26 23:55:44', '2024-07-28 01:12:28'),
(193, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-26 23:55:53', '2024-07-26 23:55:53'),
(194, 121, 'Blair Test', 'Blair Test has Logged in', '{\"username\":\"blair.kerkhoff@freedommedia.com\",\"password\":\"admin@123\"}', 1, '2024-07-26 23:56:02', '2024-07-28 01:12:28'),
(195, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-26 23:56:11', 'true', 1, '2024-07-26 23:56:14', '2024-07-28 01:12:28'),
(196, 121, 'Blair Test', 'Blair Test has added shift request for  for 2024-07-26 23:58:01', 'true', 1, '2024-07-26 23:58:05', '2024-07-28 01:12:28'),
(197, 121, 'Blair Test', 'Blair Test has been Logged out', 'null', 1, '2024-07-26 23:59:33', '2024-07-28 01:12:28'),
(198, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-26 23:59:42', '2024-07-26 23:59:42'),
(199, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has requested late call for 2024-07-26', '1', 1, '2024-07-27 00:08:27', '2024-07-28 01:12:28');
INSERT INTO `activity_logs` (`id`, `user_id`, `user_name`, `message`, `description`, `is_read`, `created_at`, `updated_at`) VALUES
(200, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has requested late call for 2024-07-27', '1', 1, '2024-07-27 00:09:24', '2024-07-28 01:12:28'),
(201, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-27', '[{\"id\":11,\"client_id\":122,\"shift_date\":\"2024-07-27\",\"shift_type\":\"PM\",\"nurse_position\":2,\"no_of_nurse\":0,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-26 02:53:13\",\"updated_at\":\"2024-07-25 21:23:13\"}]', 1, '2024-07-27 00:10:39', '2024-07-28 01:12:28'),
(202, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-27 00:10:39', '1', 1, '2024-07-27 00:10:39', '2024-07-28 01:12:28'),
(203, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-27 00:13:44', '2024-07-27 00:13:44'),
(204, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has requested late call for 2024-07-27', '1', 1, '2024-07-27 00:13:46', '2024-07-28 01:12:28'),
(205, 121, 'Blair Test', 'Blair Test has Logged in', '{\"username\":\"blair.kerkhoff@freedommedia.com\",\"password\":\"admin@123\"}', 1, '2024-07-27 00:14:23', '2024-07-28 01:12:28'),
(206, 121, 'Blair Test', 'Blair Test has been Logged out', 'null', 1, '2024-07-27 00:15:59', '2024-07-28 01:12:28'),
(207, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-27 00:16:07', '2024-07-27 00:16:07'),
(208, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has been Logged out', 'null', 1, '2024-07-27 01:33:50', '2024-07-28 01:12:28'),
(209, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 1, '2024-07-27 18:30:12', '2024-07-28 01:12:28'),
(210, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 1, '2024-07-28 00:54:20', '2024-07-28 01:12:28'),
(211, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-29', '[{\"id\":18,\"client_id\":122,\"shift_date\":\"2024-07-29\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":0,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-28 00:55:17\",\"updated_at\":\"2024-07-27 19:25:17\"}]', 1, '2024-07-28 00:55:19', '2024-07-28 01:12:28'),
(212, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-28 00:55:19', '1', 1, '2024-07-28 00:55:19', '2024-07-28 01:12:28'),
(213, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-28 00:55:17', 'true', 1, '2024-07-28 00:55:20', '2024-07-28 01:12:28'),
(214, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-28 00:56:43', 'true', 1, '2024-07-28 00:56:46', '2024-07-28 01:12:28'),
(215, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-28 00:59:57', 'true', 1, '2024-07-28 01:00:00', '2024-07-28 01:12:28'),
(216, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has been Logged out', 'null', 1, '2024-07-28 01:04:01', '2024-07-28 01:12:28'),
(217, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-28 01:04:29', '2024-07-28 01:04:29'),
(218, 1, 'TNN Admin', 'TNN Admin has added holiday for Christmas Eve for 2024-12-23', '{\"client_id\":\"122\",\"name_holiday\":\"Christmas Eve\",\"start_holiday\":\"2024-12-23\",\"end_holiday\":\"2024-12-23\",\"shift_name\":\"NOC\",\"updated_at\":\"2024-07-27T19:44:29.000000Z\",\"created_at\":\"2024-07-27T19:44:29.000000Z\",\"id\":3}', 0, '2024-07-28 01:14:29', '2024-07-28 01:14:29'),
(219, 1, 'TNN Admin', 'TNN Admin has added holiday for Christmas Day for 2024-12-24', '{\"client_id\":\"122\",\"name_holiday\":\"Christmas Day\",\"start_holiday\":\"2024-12-24\",\"end_holiday\":\"2024-12-24\",\"shift_name\":\"AM,PM,NOC\",\"updated_at\":\"2024-07-27T19:45:09.000000Z\",\"created_at\":\"2024-07-27T19:45:09.000000Z\",\"id\":4}', 0, '2024-07-28 01:15:09', '2024-07-28 01:15:09'),
(220, 1, 'TNN Admin', 'TNN Admin has added holiday for Labor Day for 2024-08-31', '{\"client_id\":\"122\",\"name_holiday\":\"Labor Day\",\"start_holiday\":\"2024-08-31\",\"end_holiday\":\"2024-08-31\",\"shift_name\":\"AM,PM,NOC\",\"updated_at\":\"2024-07-27T19:46:21.000000Z\",\"created_at\":\"2024-07-27T19:46:21.000000Z\",\"id\":5}', 0, '2024-07-28 01:16:21', '2024-07-28 01:16:21'),
(221, 1, 'TNN Admin', 'TNN Admin has added holiday for thanksgiving for 2024-11-27', '{\"client_id\":\"122\",\"name_holiday\":\"thanksgiving\",\"start_holiday\":\"2024-11-27\",\"end_holiday\":\"2024-11-27\",\"shift_name\":\"AM,PM,NOC\",\"updated_at\":\"2024-07-27T19:47:27.000000Z\",\"created_at\":\"2024-07-27T19:47:27.000000Z\",\"id\":6}', 0, '2024-07-28 01:17:27', '2024-07-28 01:17:27'),
(222, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-28 01:36:18', '2024-07-28 01:36:18'),
(223, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 0, '2024-07-28 01:36:26', '2024-07-28 01:36:26'),
(224, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has changed status of first and last name to Inactive', '{\"user\":{\"id\":129,\"name\":\"first and last name\",\"user_id\":\"KH_0010\",\"email\":\"test@test.com\",\"gender\":\"Male\",\"date_of_birth\":\"12-02-1991\",\"join_date\":\"26-07-2024\",\"last_login\":null,\"phone_number\":\"+1(321) 231-2233\",\"status\":\"Inactive\",\"is_deleted\":0,\"role_name\":\"Admin\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-26T18:17:54.000000Z\",\"updated_at\":\"2024-07-27T20:07:42.000000Z\",\"role_id\":1,\"is_parent\":0,\"parent_id\":0},\"clientUser\":{\"id\":2,\"location\":\"abc ave\",\"is_deleted\":0,\"user_id\":129,\"client_id\":122,\"user_status\":0,\"created_at\":\"2024-07-26T18:17:54.000000Z\",\"updated_at\":\"2024-07-27T20:07:42.000000Z\"}}', 0, '2024-07-28 01:37:42', '2024-07-28 01:37:42'),
(225, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has changed status of first and last name to Active', '{\"user\":{\"id\":129,\"name\":\"first and last name\",\"user_id\":\"KH_0010\",\"email\":\"test@test.com\",\"gender\":\"Male\",\"date_of_birth\":\"12-02-1991\",\"join_date\":\"26-07-2024\",\"last_login\":null,\"phone_number\":\"+1(321) 231-2233\",\"status\":\"Active\",\"is_deleted\":0,\"role_name\":\"Admin\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-26T18:17:54.000000Z\",\"updated_at\":\"2024-07-27T20:07:49.000000Z\",\"role_id\":1,\"is_parent\":0,\"parent_id\":0},\"clientUser\":{\"id\":2,\"location\":\"abc ave\",\"is_deleted\":0,\"user_id\":129,\"client_id\":122,\"user_status\":1,\"created_at\":\"2024-07-26T18:17:54.000000Z\",\"updated_at\":\"2024-07-27T20:07:49.000000Z\"}}', 0, '2024-07-28 01:37:49', '2024-07-28 01:37:49'),
(226, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 0, '2024-07-29 00:32:55', '2024-07-29 00:32:55'),
(227, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has requested late call for 2024-07-29', '1', 0, '2024-07-29 00:33:27', '2024-07-29 00:33:27'),
(228, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-07-29', '[{\"id\":18,\"client_id\":122,\"shift_date\":\"2024-07-29\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":0,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-28 00:55:17\",\"updated_at\":\"2024-07-28 00:55:19\"}]', 0, '2024-07-29 00:33:59', '2024-07-29 00:33:59'),
(229, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-29 00:33:59', '1', 0, '2024-07-29 00:33:59', '2024-07-29 00:33:59'),
(230, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for  for 2024-07-29 00:34:20', 'true', 0, '2024-07-29 00:34:23', '2024-07-29 00:34:23'),
(231, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-29 13:12:21', '2024-07-29 13:12:21'),
(232, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-29 14:20:27', '2024-07-29 14:20:27'),
(233, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-29 14:21:51', '2024-07-29 14:21:51'),
(234, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-29 18:19:11', '2024-07-29 18:19:11'),
(235, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-29 18:19:42', '2024-07-29 18:19:42'),
(236, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-29 18:20:15', '2024-07-29 18:20:15'),
(237, 1, 'TNN Admin', 'TNN Admin has added client developer client', '{\"user_id\":130,\"licence_no\":null,\"client_registration_no\":null,\"taxation_id\":null,\"contractual_agreements_no\":null,\"location\":\"NYC\",\"professional_certifications\":null,\"healthcare_registration_no\":null,\"facility_certifications_no\":null,\"radiation_safety_licenses\":null,\"week_begin_day\":null,\"week_begin_time\":null,\"week_end_day\":null,\"week_end_time\":null,\"weekend_begin_day\":null,\"weekend_begin_time\":null,\"weekend_end_day\":null,\"weekend_end_time\":null,\"overtime_pay\":null,\"overtime_bill\":null,\"holiday_pay\":null,\"holiday_bill\":null,\"stat_pay\":null,\"stat_bill\":null,\"lunch_time\":\"30\",\"cancellation_hour\":null,\"cancellation_rate\":null,\"updated_at\":\"2024-07-29T12:50:32.000000Z\",\"created_at\":\"2024-07-29T12:50:32.000000Z\",\"id\":6}', 0, '2024-07-29 18:20:32', '2024-07-29 18:20:32'),
(238, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-29 18:20:42', '2024-07-29 18:20:42'),
(239, 1, '', 'Password has been Updated for dev.client@yopmail.com', '\"dev.client@yopmail.com\"', 0, '2024-07-29 18:21:04', '2024-07-29 18:21:04'),
(240, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-29 18:21:14', '2024-07-29 18:21:14'),
(241, 130, 'developer client', 'developer client has Logged in', '{\"username\":\"dev.client@yopmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-29 18:21:22', '2024-07-29 18:21:22'),
(242, 130, 'developer client', 'developer client has added shift request for  for 2024-07-29 18:21:38', 'true', 0, '2024-07-29 18:21:41', '2024-07-29 18:21:41'),
(243, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-29 18:22:20', '2024-07-29 18:22:20'),
(244, 130, 'developer client', 'developer client has added shift request for  for 2024-07-29 18:26:08', 'true', 0, '2024-07-29 18:26:11', '2024-07-29 18:26:11'),
(245, 130, 'developer client', 'developer client has added shift request for 3 for 2024-07-29 18:46:41', 'true', 0, '2024-07-29 18:46:50', '2024-07-29 18:46:50'),
(246, 130, 'developer client', 'developer client has added shift request for 3 for 2024-07-29 18:49:28', 'true', 0, '2024-07-29 18:49:31', '2024-07-29 18:49:31'),
(247, 1, 'TNN Admin', 'TNN Admin has scheduled shift for 2024-08-04', '[]', 0, '2024-07-29 18:50:34', '2024-07-29 18:50:34'),
(248, 1, 'TNN Admin', 'TNN Admin has confirmed shift for 2024-08-04', 'null', 0, '2024-07-29 18:51:25', '2024-07-29 18:51:25'),
(249, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-29 22:48:36', '2024-07-29 22:48:36'),
(250, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 10:06:29', '2024-07-30 10:06:29'),
(251, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 11:25:19', '2024-07-30 11:25:19'),
(252, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 21:15:49', '2024-07-30 21:15:49'),
(253, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 4 nurses for 2024-07-30 21:19:20', 'true', 0, '2024-07-30 21:19:20', '2024-07-30 21:19:20'),
(254, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has been Logged out', 'null', 0, '2024-07-30 21:22:02', '2024-07-30 21:22:02'),
(255, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 21:22:09', '2024-07-30 21:22:09'),
(256, 1, 'TNN Admin', 'TNN Admin has added client Bears Rehab', '{\"user_id\":131,\"licence_no\":null,\"client_registration_no\":null,\"taxation_id\":null,\"contractual_agreements_no\":null,\"location\":\"Chicago\",\"professional_certifications\":null,\"healthcare_registration_no\":null,\"facility_certifications_no\":null,\"radiation_safety_licenses\":null,\"week_begin_day\":null,\"week_begin_time\":null,\"week_end_day\":null,\"week_end_time\":null,\"weekend_begin_day\":\"Monday\",\"weekend_begin_time\":\"07:00:am\",\"weekend_end_day\":\"Monday\",\"weekend_end_time\":\"06:59:am\",\"overtime_pay\":\"1.5\",\"overtime_bill\":\"1.5\",\"holiday_pay\":\"1.5\",\"holiday_bill\":\"1.5\",\"stat_pay\":\"25\",\"stat_bill\":\"50\",\"lunch_time\":\"30\",\"cancellation_hour\":\"24 hour\",\"cancellation_rate\":\"Pay Regular Rate\",\"updated_at\":\"2024-07-30T15:58:59.000000Z\",\"created_at\":\"2024-07-30T15:58:59.000000Z\",\"id\":7}', 0, '2024-07-30 21:28:59', '2024-07-30 21:28:59'),
(257, 1, 'TNN Admin', 'TNN Admin has set status of Bears Rehab to Active', '{\"id\":131,\"name\":\"Bears Rehab\",\"first_name\":null,\"last_name\":null,\"user_id\":\"KH_0012\",\"email\":\"bpecaro@totalnursesnetwork.com\",\"gender\":null,\"date_of_birth\":\"30-07-2024\",\"join_date\":\"30-07-2024\",\"job_title\":null,\"last_login\":null,\"phone_number\":\"+1(312) 399-6649\",\"cell_number\":\"+1(312) 399-6649\",\"status\":\"Active\",\"is_deleted\":0,\"role_name\":\"Client\",\"avatar\":\"images\\/client_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-30T15:58:59.000000Z\",\"updated_at\":\"2024-07-30T15:59:25.000000Z\",\"role_id\":2,\"is_parent\":0,\"parent_id\":0}', 0, '2024-07-30 21:29:25', '2024-07-30 21:29:25'),
(258, 1, 'TNN Admin', 'TNN Admin has updated Bears Rehab', '{\"user\":{\"id\":131,\"name\":\"Bears Rehab\",\"first_name\":null,\"last_name\":null,\"user_id\":\"KH_0012\",\"email\":\"bpecaro@totalnursesnetwork.com\",\"gender\":null,\"date_of_birth\":\"30-07-2024\",\"join_date\":\"30-07-2024\",\"job_title\":null,\"last_login\":null,\"phone_number\":\"+1(312) 399-6649\",\"cell_number\":\"+1(312) 399-6649\",\"status\":\"Active\",\"is_deleted\":0,\"role_name\":\"Client\",\"avatar\":\"images\\/client_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-30T15:58:59.000000Z\",\"updated_at\":\"2024-07-30T15:59:25.000000Z\",\"role_id\":2,\"is_parent\":0,\"parent_id\":0},\"client\":{\"id\":7,\"user_id\":131,\"licence_no\":null,\"client_registration_no\":null,\"taxation_id\":null,\"contractual_agreements_no\":null,\"location\":\"Chicago\",\"professional_certifications\":null,\"healthcare_registration_no\":null,\"facility_certifications_no\":null,\"radiation_safety_licenses\":null,\"week_begin_day\":null,\"week_begin_time\":null,\"week_end_day\":null,\"week_end_time\":null,\"weekend_begin_day\":\"Monday\",\"weekend_begin_time\":null,\"weekend_end_day\":\"Monday\",\"weekend_end_time\":null,\"overtime_pay\":\"1.5\",\"overtime_pay_ratio\":null,\"overtime_bill\":\"1.5\",\"overtime_bill_ratio\":null,\"holiday_pay\":\"1.5\",\"holiday_pay_ratio\":null,\"holiday_bill\":\"1.5\",\"holiday_bill_ratio\":null,\"stat_pay\":\"25\",\"stat_bill\":\"50\",\"lunch_time\":\"30\",\"cancellation_hour\":\"24 hour\",\"cancellation_rate\":\"Pay Regular Rate\",\"holidays\":null,\"created_at\":\"2024-07-30T15:58:59.000000Z\",\"updated_at\":\"2024-07-30T16:00:50.000000Z\"}}', 0, '2024-07-30 21:30:50', '2024-07-30 21:30:50'),
(259, 1, 'TNN Admin', 'TNN Admin has reset password of Bears Rehab', '{\"id\":131,\"name\":\"Bears Rehab\",\"first_name\":null,\"last_name\":null,\"user_id\":\"KH_0012\",\"email\":\"bpecaro@totalnursesnetwork.com\",\"gender\":null,\"date_of_birth\":\"30-07-2024\",\"join_date\":\"30-07-2024\",\"job_title\":null,\"last_login\":null,\"phone_number\":\"+1(312) 399-6649\",\"cell_number\":\"+1(312) 399-6649\",\"status\":\"Active\",\"is_deleted\":0,\"role_name\":\"Client\",\"avatar\":\"images\\/client_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-30T15:58:59.000000Z\",\"updated_at\":\"2024-07-30T16:01:37.000000Z\",\"role_id\":2,\"is_parent\":0,\"parent_id\":0}', 0, '2024-07-30 21:31:37', '2024-07-30 21:31:37'),
(260, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-30 21:32:56', '2024-07-30 21:32:56'),
(261, 131, 'Bears Rehab', 'Bears Rehab has Logged in', '{\"username\":\"bpecaro@totalnursesnetwork.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 21:33:12', '2024-07-30 21:33:12'),
(262, 131, 'Bears Rehab', 'Bears Rehab has been Logged out', 'null', 0, '2024-07-30 21:34:32', '2024-07-30 21:34:32'),
(263, 131, 'Bears Rehab', 'Bears Rehab has Logged in', '{\"username\":\"bpecaro@totalnursesnetwork.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 21:34:41', '2024-07-30 21:34:41'),
(264, 131, 'Bears Rehab', 'Bears Rehab has been Logged out', 'null', 0, '2024-07-30 21:34:49', '2024-07-30 21:34:49'),
(265, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 21:35:00', '2024-07-30 21:35:00'),
(266, 1, 'TNN Admin', 'TNN Admin has updated shift AM', '{\"id\":85,\"client_id\":131,\"shift_type\":\"AM\",\"nurse_position\":\"1\",\"shift_date\":null,\"start_time\":\"07:00 am\",\"end_time\":\"03:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-07-30T15:58:59.000000Z\",\"updated_at\":\"2024-07-30T16:07:18.000000Z\"}', 0, '2024-07-30 21:37:18', '2024-07-30 21:37:18'),
(267, 1, 'TNN Admin', 'TNN Admin has updated shift PM', '{\"id\":86,\"client_id\":131,\"shift_type\":\"PM\",\"nurse_position\":\"1\",\"shift_date\":null,\"start_time\":\"03:00 pm\",\"end_time\":\"11:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-07-30T15:58:59.000000Z\",\"updated_at\":\"2024-07-30T16:07:32.000000Z\"}', 0, '2024-07-30 21:37:32', '2024-07-30 21:37:32'),
(268, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-30 21:40:39', '2024-07-30 21:40:39'),
(269, 131, 'Bears Rehab', 'Bears Rehab has Logged in', '{\"username\":\"bpecaro@totalnursesnetwork.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 21:40:46', '2024-07-30 21:40:46'),
(270, 131, 'Bears Rehab', 'Bears Rehab has added shift request for 2 nurses for 2024-07-30 21:42:18', 'true', 0, '2024-07-30 21:42:18', '2024-07-30 21:42:18'),
(271, 131, 'Bears Rehab', 'Bears Rehab has updated shift request for 2024-08-01', '[{\"id\":29,\"client_id\":131,\"shift_date\":\"2024-08-01\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":0,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-07-30 21:42:18\",\"updated_at\":\"2024-07-30 16:12:18\"}]', 0, '2024-07-30 21:42:39', '2024-07-30 21:42:39'),
(272, 131, 'Bears Rehab', 'Bears Rehab has added shift request for 2 for 2024-07-30 21:42:39', '1', 0, '2024-07-30 21:42:42', '2024-07-30 21:42:42'),
(273, 131, 'Bears Rehab', 'Bears Rehab has been Logged out', 'null', 0, '2024-07-30 21:47:32', '2024-07-30 21:47:32'),
(274, 131, 'Bears Rehab', 'Bears Rehab has Logged in', '{\"username\":\"bpecaro@totalnursesnetwork.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 21:48:17', '2024-07-30 21:48:17'),
(275, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 23:02:06', '2024-07-30 23:02:06'),
(276, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-30 23:17:58', '2024-07-30 23:17:58'),
(277, 121, 'Blair Test', 'Blair Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 23:19:52', '2024-07-30 23:19:52'),
(278, 121, 'TNN Test', 'TNN Test has updated profile of Blair Test', '{\"id\":121,\"name\":\"Blair Test\",\"first_name\":\"0\",\"last_name\":null,\"user_id\":\"KH_0002\",\"email\":\"tnn_client@gmail.com\",\"gender\":\"Male\",\"date_of_birth\":\"14-02-1994\",\"join_date\":\"20-06-2024\",\"job_title\":null,\"last_login\":\"Tue, Jul 30, 2024 11:19 PM\",\"phone_number\":\"+1(712) 304-4316\",\"cell_number\":null,\"status\":\"Active\",\"is_deleted\":0,\"role_name\":\"Client\",\"avatar\":\"images\\/client_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-06-20T15:52:18.000000Z\",\"updated_at\":\"2024-07-30T17:49:52.000000Z\",\"role_id\":2,\"is_parent\":0,\"parent_id\":0}', 0, '2024-07-30 23:20:12', '2024-07-30 23:20:12'),
(279, 121, 'TNN Test', 'TNN Test has been Logged out', 'null', 0, '2024-07-30 23:20:27', '2024-07-30 23:20:27'),
(280, 121, 'TNN Test', 'TNN Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-30 23:20:43', '2024-07-30 23:20:43'),
(281, 121, 'TNN Test', 'TNN Test has been Logged out', 'null', 0, '2024-07-30 23:21:03', '2024-07-30 23:21:03'),
(282, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 11:45:15', '2024-07-31 11:45:15'),
(283, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 12:13:34', '2024-07-31 12:13:34'),
(284, 1, 'TNN Admin', 'TNN Admin has set status of test to Active', '{\"id\":125,\"name\":\"test\",\"first_name\":\"0\",\"last_name\":null,\"user_id\":\"KH_0006\",\"email\":\"fff@gmail.com\",\"gender\":\"Male\",\"date_of_birth\":\"02-07-2009\",\"join_date\":\"02-07-2024\",\"job_title\":null,\"last_login\":null,\"phone_number\":\"+1(123) 456-4444\",\"cell_number\":null,\"status\":\"Active\",\"is_deleted\":0,\"role_name\":\"Nurse\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-02T14:42:05.000000Z\",\"updated_at\":\"2024-07-31T07:05:01.000000Z\",\"role_id\":3,\"is_parent\":0,\"parent_id\":0}', 0, '2024-07-31 12:35:01', '2024-07-31 12:35:01'),
(285, 1, 'TNN Admin', 'TNN Admin has upated nurse test', '{\"user\":{\"id\":125,\"name\":\"test\",\"first_name\":\"0\",\"last_name\":null,\"user_id\":\"KH_0006\",\"email\":\"fff@gmail.com\",\"gender\":\"Male\",\"date_of_birth\":\"02-07-2009\",\"join_date\":\"02-07-2024\",\"job_title\":null,\"last_login\":null,\"phone_number\":\"+1(123) 456-4444\",\"cell_number\":null,\"status\":\"Active\",\"is_deleted\":0,\"role_name\":\"Nurse\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-02T14:42:05.000000Z\",\"updated_at\":\"2024-07-31T07:05:01.000000Z\",\"role_id\":3,\"is_parent\":0,\"parent_id\":0},\"nurse\":{\"id\":1,\"user_id\":125,\"Client_id\":1,\"position_id\":\"3\",\"location\":\"NY\",\"insurance_policy_number\":null,\"agreement\":null,\"certificates_from_nursing_schools\":null,\"professional_certification_document\":null,\"nursing_license_certification\":null,\"driving_licence\":null,\"passport\":null,\"immunization_records\":null,\"work_contract_aggrement\":null,\"created_at\":\"2024-07-02T14:42:05.000000Z\",\"updated_at\":\"2024-07-31T07:05:20.000000Z\",\"user\":{\"id\":125,\"name\":\"test\",\"first_name\":\"0\",\"last_name\":null,\"user_id\":\"KH_0006\",\"email\":\"fff@gmail.com\",\"gender\":\"Male\",\"date_of_birth\":\"02-07-2009\",\"join_date\":\"02-07-2024\",\"job_title\":null,\"last_login\":null,\"phone_number\":\"+1(123) 456-4444\",\"cell_number\":null,\"status\":\"Active\",\"is_deleted\":0,\"role_name\":\"Nurse\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-02T14:42:05.000000Z\",\"updated_at\":\"2024-07-31T07:05:01.000000Z\",\"role_id\":3,\"is_parent\":0,\"parent_id\":0}}}', 0, '2024-07-31 12:35:20', '2024-07-31 12:35:20'),
(286, 1, 'TNN Admin', 'TNN Admin has created nurse position TEST', 'true', 0, '2024-07-31 12:36:28', '2024-07-31 12:36:28'),
(287, 130, 'developer client', 'developer client has Logged in', '{\"username\":\"dev.client@yopmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 12:38:11', '2024-07-31 12:38:11'),
(288, 1, 'TNN Admin', 'TNN Admin has updated Nurse position to TEST1', '1', 0, '2024-07-31 12:38:51', '2024-07-31 12:38:51'),
(289, 1, 'TNN Admin', 'TNN Admin has deleted Nurse position', '1', 0, '2024-07-31 12:39:40', '2024-07-31 12:39:40'),
(290, 130, 'developer client', 'developer client has Logged in', '{\"username\":\"dev.client@yopmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 12:42:03', '2024-07-31 12:42:03'),
(291, 130, 'developer client', 'developer client has requested late call for 2024-07-31', '1', 0, '2024-07-31 12:48:53', '2024-07-31 12:48:53'),
(292, 1, 'TNN Admin', 'TNN Admin has added New nurse Dev Nurse', '{\"user\":{\"name\":\"Dev Nurse\",\"email\":\"dev.nurse@yopmail.com\",\"phone_number\":\"+1(342) 433-2424\",\"join_date\":\"31-07-2024\",\"role_name\":\"Nurse\",\"role_id\":3,\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"status\":\"Pending\",\"user_id\":\"KH_0013\",\"updated_at\":\"2024-07-31T07:20:49.000000Z\",\"created_at\":\"2024-07-31T07:20:49.000000Z\",\"id\":132},\"nurse\":{\"user_id\":132,\"client_id\":\"130\",\"position_id\":\"2\",\"insurance_policy_number\":null,\"agreement\":null,\"location\":\"NY\",\"certificates_from_nursing_schools\":null,\"professional_certification_document\":null,\"nursing_license_certification\":null,\"driving_licence\":null,\"passport\":null,\"immunization_records\":null,\"work_contract_aggrement\":null,\"updated_at\":\"2024-07-31T07:20:49.000000Z\",\"created_at\":\"2024-07-31T07:20:49.000000Z\",\"id\":3}}', 0, '2024-07-31 12:50:49', '2024-07-31 12:50:49'),
(293, 1, 'TNN Admin', 'TNN Admin has scheduled shift for 2024-07-31', '[]', 0, '2024-07-31 12:51:02', '2024-07-31 12:51:02'),
(294, 1, '', 'Password has been Updated for dev.nurse@yopmail.com', '\"dev.nurse@yopmail.com\"', 0, '2024-07-31 12:51:27', '2024-07-31 12:51:27'),
(295, 132, 'Dev Nurse', 'Dev Nurse has Logged in', '{\"username\":\"dev.nurse@yopmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 12:53:37', '2024-07-31 12:53:37'),
(296, 1, 'TNN Admin', 'TNN Admin has confirmed shift for 2024-07-31', 'null', 0, '2024-07-31 12:54:43', '2024-07-31 12:54:43'),
(297, 130, 'developer client', 'developer client has added shift request for 2 for 2024-07-31 12:55:33', 'true', 0, '2024-07-31 12:55:37', '2024-07-31 12:55:37'),
(298, 1, 'TNN Admin', 'TNN Admin has scheduled shift for 2024-07-31', '[{\"name\":\"Dev Nurse\",\"email\":\"dev.nurse@yopmail.com\",\"phone_number\":\"+1(342) 433-2424\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"id\":3}]', 0, '2024-07-31 12:56:06', '2024-07-31 12:56:06'),
(299, 1, 'TNN Admin', 'TNN Admin has confirmed shift for 2024-07-31', 'null', 0, '2024-07-31 12:56:45', '2024-07-31 12:56:45'),
(300, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-31 13:58:51', '2024-07-31 13:58:51'),
(301, 132, 'Dev Nurse', 'Dev Nurse has been Logged out', 'null', 0, '2024-07-31 13:59:58', '2024-07-31 13:59:58'),
(302, 130, 'developer client', 'developer client has been Logged out', 'null', 0, '2024-07-31 14:00:21', '2024-07-31 14:00:21'),
(303, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 17:07:23', '2024-07-31 17:07:23'),
(304, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-31 17:09:12', '2024-07-31 17:09:12'),
(305, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 17:09:40', '2024-07-31 17:09:40'),
(306, 130, 'developer client', 'developer client has Logged in', '{\"username\":\"dev.client@yopmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 17:10:23', '2024-07-31 17:10:23'),
(307, 132, 'Dev Nurse', 'Dev Nurse has Logged in', '{\"username\":\"dev.nurse@yopmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 17:12:24', '2024-07-31 17:12:24'),
(308, 130, 'developer client', 'developer client has added shift request for 2 for 2024-07-31 17:13:16', 'true', 0, '2024-07-31 17:13:19', '2024-07-31 17:13:19'),
(309, 1, 'TNN Admin', 'TNN Admin has scheduled shift for 2024-08-01', '[{\"name\":\"Dev Nurse\",\"email\":\"dev.nurse@yopmail.com\",\"phone_number\":\"+1(342) 433-2424\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"id\":3}]', 0, '2024-07-31 17:13:59', '2024-07-31 17:13:59'),
(310, 1, 'TNN Admin', 'TNN Admin has confirmed shift for 2024-08-01', 'null', 0, '2024-07-31 17:15:11', '2024-07-31 17:15:11'),
(311, 130, 'developer client', 'developer client has created new User Devclient', '{\"user\":{\"name\":\"User Devclient\",\"first_name\":\"User\",\"last_name\":\"Devclient\",\"email\":\"user.devclient@yopmail.com\",\"phone_number\":\"+1(753) 457-9357\",\"job_title\":\"Employee\",\"join_date\":\"31-07-2024\",\"gender\":null,\"date_of_birth\":\"31-07-2024\",\"role_name\":\"Admin\",\"role_id\":1,\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"status\":\"Pending\",\"user_id\":\"KH_0014\",\"updated_at\":\"2024-07-31T11:53:12.000000Z\",\"created_at\":\"2024-07-31T11:53:12.000000Z\",\"id\":133},\"client_user\":{\"user_id\":133,\"client_id\":130,\"location\":\"NYC\",\"user_status\":1,\"updated_at\":\"2024-07-31T11:53:12.000000Z\",\"created_at\":\"2024-07-31T11:53:12.000000Z\",\"id\":3}}', 0, '2024-07-31 17:23:15', '2024-07-31 17:23:15'),
(312, 130, 'developer client', 'developer client has updated User update Devclient', '{\"user\":{\"id\":133,\"name\":\"User update Devclient\",\"first_name\":\"User update\",\"last_name\":\"Devclient\",\"user_id\":\"KH_0014\",\"email\":\"user.devclient@yopmail.com\",\"gender\":null,\"date_of_birth\":\"31-07-2024\",\"join_date\":\"31-07-2024\",\"job_title\":\"Employee\",\"last_login\":null,\"phone_number\":\"+1(753) 457-9357\",\"cell_number\":null,\"status\":\"Pending\",\"is_deleted\":0,\"role_name\":\"Admin\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-31T11:53:12.000000Z\",\"updated_at\":\"2024-07-31T11:53:34.000000Z\",\"role_id\":1,\"is_parent\":0,\"parent_id\":0},\"client_user\":{\"id\":3,\"location\":\"NYC\",\"is_deleted\":0,\"user_id\":133,\"client_id\":130,\"user_status\":1,\"created_at\":\"2024-07-31T11:53:12.000000Z\",\"updated_at\":\"2024-07-31T11:53:12.000000Z\"}}', 0, '2024-07-31 17:23:37', '2024-07-31 17:23:37'),
(313, 130, 'developer client', 'developer client has updated User Devclient', '{\"user\":{\"id\":133,\"name\":\"User Devclient\",\"first_name\":\"User\",\"last_name\":\"Devclient\",\"user_id\":\"KH_0014\",\"email\":\"user.devclient@yopmail.com\",\"gender\":null,\"date_of_birth\":\"31-07-2024\",\"join_date\":\"31-07-2024\",\"job_title\":\"Employee\",\"last_login\":null,\"phone_number\":\"+1(753) 457-9357\",\"cell_number\":null,\"status\":\"Pending\",\"is_deleted\":0,\"role_name\":\"Admin\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-31T11:53:12.000000Z\",\"updated_at\":\"2024-07-31T11:53:57.000000Z\",\"role_id\":1,\"is_parent\":0,\"parent_id\":0},\"client_user\":{\"id\":3,\"location\":\"NYC\",\"is_deleted\":0,\"user_id\":133,\"client_id\":130,\"user_status\":1,\"created_at\":\"2024-07-31T11:53:12.000000Z\",\"updated_at\":\"2024-07-31T11:53:12.000000Z\"}}', 0, '2024-07-31 17:24:01', '2024-07-31 17:24:01'),
(314, 130, 'developer client', 'developer client has reset password of User Devclient', '{\"id\":133,\"name\":\"User Devclient\",\"first_name\":\"User\",\"last_name\":\"Devclient\",\"user_id\":\"KH_0014\",\"email\":\"user.devclient@yopmail.com\",\"gender\":null,\"date_of_birth\":\"31-07-2024\",\"join_date\":\"31-07-2024\",\"job_title\":\"Employee\",\"last_login\":null,\"phone_number\":\"+1(753) 457-9357\",\"cell_number\":null,\"status\":\"Pending\",\"is_deleted\":0,\"role_name\":\"Admin\",\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"position\":null,\"department\":null,\"email_verified_at\":null,\"created_at\":\"2024-07-31T11:53:12.000000Z\",\"updated_at\":\"2024-07-31T11:54:33.000000Z\",\"role_id\":1,\"is_parent\":0,\"parent_id\":0}', 0, '2024-07-31 17:24:33', '2024-07-31 17:24:33'),
(315, 132, 'Dev Nurse', 'Dev Nurse has been Logged out', 'null', 0, '2024-07-31 17:25:02', '2024-07-31 17:25:02'),
(316, 1, '', 'Password has been Updated for user.devclient@yopmail.com', '\"user.devclient@yopmail.com\"', 0, '2024-07-31 17:26:03', '2024-07-31 17:26:03'),
(317, 133, 'User Devclient', 'User Devclient has Logged in', '{\"username\":\"user.devclient@yopmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 17:26:25', '2024-07-31 17:26:25'),
(318, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-07-31 17:30:27', '2024-07-31 17:30:27'),
(319, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 17:30:54', '2024-07-31 17:30:54'),
(320, 130, 'developer client', 'developer client has Logged in', '{\"username\":\"dev.client@yopmail.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 17:32:44', '2024-07-31 17:32:44'),
(321, 130, 'developer client', 'developer client has created new User Newuser', '{\"user\":{\"name\":\"User Newuser\",\"first_name\":\"User\",\"last_name\":\"Newuser\",\"email\":\"user.newuser@yopmail.com\",\"phone_number\":\"+1(435) 633-8738\",\"job_title\":\"Employee\",\"join_date\":\"31-07-2024\",\"gender\":null,\"date_of_birth\":\"31-07-2024\",\"role_name\":\"Client\",\"role_id\":2,\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"status\":\"Pending\",\"user_id\":\"KH_0015\",\"updated_at\":\"2024-07-31T12:24:34.000000Z\",\"created_at\":\"2024-07-31T12:24:34.000000Z\",\"id\":134},\"client_user\":{\"user_id\":134,\"client_id\":130,\"location\":\"AHM\",\"user_status\":1,\"updated_at\":\"2024-07-31T12:24:34.000000Z\",\"created_at\":\"2024-07-31T12:24:34.000000Z\",\"id\":4}}', 0, '2024-07-31 17:54:37', '2024-07-31 17:54:37'),
(322, 1, 'TNN Admin', 'TNN Admin has created new New Adminuser', '{\"user\":{\"name\":\"New Adminuser\",\"first_name\":\"New\",\"last_name\":\"Adminuser\",\"email\":\"new.adminuser@yopmail.com\",\"phone_number\":\"+1(587) 395-7397\",\"job_title\":\"Employee\",\"join_date\":\"31-07-2024\",\"gender\":null,\"date_of_birth\":\"31-07-2024\",\"role_name\":\"Admin\",\"role_id\":1,\"avatar\":\"images\\/nurse_profile\\/photo_defaults.jpg\",\"status\":\"Pending\",\"user_id\":\"KH_0016\",\"updated_at\":\"2024-07-31T12:26:43.000000Z\",\"created_at\":\"2024-07-31T12:26:43.000000Z\",\"id\":135},\"client_user\":{\"user_id\":135,\"client_id\":1,\"location\":\"AHM\",\"user_status\":1,\"updated_at\":\"2024-07-31T12:26:43.000000Z\",\"created_at\":\"2024-07-31T12:26:43.000000Z\",\"id\":5}}', 0, '2024-07-31 17:56:47', '2024-07-31 17:56:47'),
(323, 131, 'Bears Rehab', 'Bears Rehab has Logged in', '{\"username\":\"bpecaro@totalnursesnetwork.com\",\"password\":\"admin@123\"}', 0, '2024-07-31 19:18:06', '2024-07-31 19:18:06'),
(324, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-01 10:55:41', '2024-08-01 10:55:41'),
(325, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-01 18:31:37', '2024-08-01 18:31:37'),
(326, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-02 10:07:19', '2024-08-02 10:07:19'),
(327, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-02 12:18:05', '2024-08-02 12:18:05'),
(328, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-03 01:56:10', '2024-08-03 01:56:10'),
(329, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-08-03 01:56:35', '2024-08-03 01:56:35'),
(330, 121, 'TNN Test', 'TNN Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-03 01:56:57', '2024-08-03 01:56:57'),
(331, 121, 'TNN Test', 'TNN Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-03 02:01:23', '2024-08-03 02:01:23'),
(332, 121, 'TNN Test', 'TNN Test has been Logged out', 'null', 0, '2024-08-03 02:33:25', '2024-08-03 02:33:25'),
(333, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 0, '2024-08-03 02:33:49', '2024-08-03 02:33:49'),
(334, 121, 'TNN Test', 'TNN Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-03 02:35:25', '2024-08-03 02:35:25'),
(335, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-08-03', '[{\"id\":33,\"client_id\":122,\"shift_date\":\"2024-08-03\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":2,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-08-03 02:37:32\",\"updated_at\":\"2024-08-02 21:07:32\"}]', 0, '2024-08-03 02:37:35', '2024-08-03 02:37:35'),
(336, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 2 for 2024-08-03 02:37:32', 'true', 0, '2024-08-03 02:37:36', '2024-08-03 02:37:36'),
(337, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-08-03', '[{\"id\":33,\"client_id\":122,\"shift_date\":\"2024-08-03\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":2,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-08-03 02:37:32\",\"updated_at\":\"2024-08-03 02:37:35\"}]', 0, '2024-08-03 02:37:36', '2024-08-03 02:37:36'),
(338, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 2 for 2024-08-03 02:37:35', '1', 0, '2024-08-03 02:37:38', '2024-08-03 02:37:38'),
(339, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-08-03', '[{\"id\":33,\"client_id\":122,\"shift_date\":\"2024-08-03\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":2,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-08-03 02:37:32\",\"updated_at\":\"2024-08-03 02:37:36\"}]', 0, '2024-08-03 02:37:38', '2024-08-03 02:37:38'),
(340, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 2 for 2024-08-03 02:37:36', '1', 0, '2024-08-03 02:37:39', '2024-08-03 02:37:39'),
(341, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 2 for 2024-08-03 02:37:38', '1', 0, '2024-08-03 02:37:41', '2024-08-03 02:37:41'),
(342, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 2 for 2024-08-03 02:37:58', 'true', 0, '2024-08-03 02:38:01', '2024-08-03 02:38:01'),
(343, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 1 nurses for 2024-08-03 02:47:50', 'true', 0, '2024-08-03 02:47:50', '2024-08-03 02:47:50'),
(344, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has been Logged out', 'null', 0, '2024-08-03 02:56:12', '2024-08-03 02:56:12'),
(345, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 0, '2024-08-03 02:56:48', '2024-08-03 02:56:48'),
(346, 121, 'TNN Test', 'TNN Test has been Logged out', 'null', 0, '2024-08-03 02:57:15', '2024-08-03 02:57:15'),
(347, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-03 02:57:37', '2024-08-03 02:57:37'),
(348, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has been Logged out', 'null', 0, '2024-08-03 02:57:47', '2024-08-03 02:57:47'),
(349, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-03 02:58:02', '2024-08-03 02:58:02'),
(350, 1, 'TNN Admin', 'TNN Admin has updated shift AM', '{\"id\":88,\"client_id\":131,\"shift_type\":\"AM\",\"nurse_position\":\"2\",\"shift_date\":null,\"start_time\":\"07:00 am\",\"end_time\":\"03:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-07-30T15:58:59.000000Z\",\"updated_at\":\"2024-08-02T21:36:53.000000Z\"}', 0, '2024-08-03 03:06:53', '2024-08-03 03:06:53'),
(351, 1, 'TNN Admin', 'TNN Admin has updated shift AM', '{\"id\":88,\"client_id\":131,\"shift_type\":\"AM\",\"nurse_position\":\"2\",\"shift_date\":null,\"start_time\":\"07:00 am\",\"end_time\":\"03:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-07-30T15:58:59.000000Z\",\"updated_at\":\"2024-08-02T21:36:53.000000Z\"}', 0, '2024-08-03 03:06:53', '2024-08-03 03:06:53'),
(352, 1, 'TNN Admin', 'TNN Admin has updated shift PM', '{\"id\":89,\"client_id\":131,\"shift_type\":\"PM\",\"nurse_position\":\"2\",\"shift_date\":null,\"start_time\":\"03:00 pm\",\"end_time\":\"11:00 pm\",\"break_time\":null,\"shift_location\":null,\"status\":\"Active\",\"is_deleted\":0,\"created_at\":\"2024-07-30T15:58:59.000000Z\",\"updated_at\":\"2024-08-02T21:37:28.000000Z\"}', 0, '2024-08-03 03:07:28', '2024-08-03 03:07:28'),
(353, 1, 'TNN Admin', 'TNN Admin has created nurse position CMT', 'true', 0, '2024-08-03 03:12:34', '2024-08-03 03:12:34'),
(354, 1, 'TNN Admin', 'TNN Admin has deleted Nurse position', '1', 0, '2024-08-03 03:14:17', '2024-08-03 03:14:17'),
(355, 1, 'TNN Admin', 'user has Deleted Holiday', '1', 0, '2024-08-03 03:15:27', '2024-08-03 03:15:27'),
(356, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-08-03 03:20:37', '2024-08-03 03:20:37'),
(357, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 0, '2024-08-03 03:23:39', '2024-08-03 03:23:39'),
(358, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has updated shift request for 2024-08-03', '[{\"id\":33,\"client_id\":122,\"shift_date\":\"2024-08-03\",\"shift_type\":\"AM\",\"nurse_position\":1,\"no_of_nurse\":2,\"cancel_no_of_nurse\":0,\"created_at\":\"2024-08-03 02:37:32\",\"updated_at\":\"2024-08-03 02:37:38\"}]', 0, '2024-08-03 03:26:59', '2024-08-03 03:26:59'),
(359, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has added shift request for 6 for 2024-08-03 03:26:58', '1', 0, '2024-08-03 03:27:02', '2024-08-03 03:27:02'),
(360, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has been Logged out', 'null', 0, '2024-08-03 03:30:23', '2024-08-03 03:30:23'),
(361, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-03 03:30:49', '2024-08-03 03:30:49'),
(362, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-08-03 03:32:56', '2024-08-03 03:32:56'),
(363, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-05 10:10:21', '2024-08-05 10:10:21'),
(364, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-05 13:16:29', '2024-08-05 13:16:29'),
(365, 132, 'Dev Nurse', 'Dev Nurse has Logged in', '{\"username\":\"dev.nurse@yopmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-05 21:19:24', '2024-08-05 21:19:24'),
(366, 132, 'Dev Nurse', 'Dev Nurse has been Logged out', 'null', 0, '2024-08-05 21:20:07', '2024-08-05 21:20:07'),
(367, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-06 09:58:59', '2024-08-06 09:58:59'),
(368, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-07 10:31:30', '2024-08-07 10:31:30'),
(369, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-07 22:28:34', '2024-08-07 22:28:34'),
(370, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-08-07 22:31:18', '2024-08-07 22:31:18'),
(371, 121, 'TNN Test', 'TNN Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-07 22:31:24', '2024-08-07 22:31:24'),
(372, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-07 22:34:34', '2024-08-07 22:34:34'),
(373, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-08-08 00:10:50', '2024-08-08 00:10:50'),
(374, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-08 00:10:57', '2024-08-08 00:10:57'),
(375, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-08 10:08:29', '2024-08-08 10:08:29'),
(376, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 0, '2024-08-08 20:54:51', '2024-08-08 20:54:51'),
(377, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-09 10:09:20', '2024-08-09 10:09:20'),
(378, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-10 00:09:23', '2024-08-10 00:09:23'),
(379, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 0, '2024-08-12 20:49:36', '2024-08-12 20:49:36'),
(380, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-12 21:39:13', '2024-08-12 21:39:13'),
(381, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-13 00:26:50', '2024-08-13 00:26:50'),
(382, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-13 15:16:35', '2024-08-13 15:16:35'),
(383, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-08-13 15:30:44', '2024-08-13 15:30:44'),
(384, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-13 18:38:07', '2024-08-13 18:38:07'),
(385, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-16 09:59:54', '2024-08-16 09:59:54'),
(386, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-20 10:16:03', '2024-08-20 10:16:03'),
(387, 121, 'TNN Test', 'TNN Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-20 22:33:42', '2024-08-20 22:33:42'),
(388, 121, 'TNN Test', 'TNN Test has been Logged out', 'null', 0, '2024-08-20 22:35:16', '2024-08-20 22:35:16'),
(389, 121, 'TNN Test', 'TNN Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-20 22:39:16', '2024-08-20 22:39:16'),
(390, 122, 'Bethesda Nursing & Rehab', 'Bethesda Nursing & Rehab has Logged in', '{\"username\":\"bpecaro@tn-networks.com\",\"password\":\"admin@123\"}', 0, '2024-08-20 22:42:22', '2024-08-20 22:42:22'),
(391, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-21 12:04:32', '2024-08-21 12:04:32'),
(392, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-22 09:51:35', '2024-08-22 09:51:35'),
(393, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-08-22 09:51:55', '2024-08-22 09:51:55'),
(394, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-22 16:14:34', '2024-08-22 16:14:34'),
(395, 132, 'Dev Nurse', 'Dev Nurse has Logged in', '{\"username\":\"dev.nurse@yopmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-22 22:21:38', '2024-08-22 22:21:38'),
(396, 132, 'Dev Nurse', 'Dev Nurse has been Logged out', 'null', 0, '2024-08-22 22:21:45', '2024-08-22 22:21:45'),
(397, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-22 22:22:34', '2024-08-22 22:22:34'),
(398, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-08-22 22:22:52', '2024-08-22 22:22:52'),
(399, 121, 'TNN Test', 'TNN Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-22 22:23:14', '2024-08-22 22:23:14'),
(400, 121, 'TNN Test', 'TNN Test has added shift request for 1 for 2024-08-22 22:23:39', 'true', 0, '2024-08-22 22:23:42', '2024-08-22 22:23:42'),
(401, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-23 10:15:29', '2024-08-23 10:15:29');
INSERT INTO `activity_logs` (`id`, `user_id`, `user_name`, `message`, `description`, `is_read`, `created_at`, `updated_at`) VALUES
(402, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-23 10:31:15', '2024-08-23 10:31:15'),
(403, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-27 12:10:48', '2024-08-27 12:10:48'),
(404, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-27 15:36:35', '2024-08-27 15:36:35'),
(405, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-08-31 22:52:01', '2024-08-31 22:52:01'),
(406, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-09-03 22:28:00', '2024-09-03 22:28:00'),
(407, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-09-25 11:56:45', '2024-09-25 11:56:45'),
(408, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-10-01 17:13:52', '2024-10-01 17:13:52'),
(409, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-10-03 10:26:44', '2024-10-03 10:26:44'),
(410, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-10-17 21:32:51', '2024-10-17 21:32:51'),
(411, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-10-17 21:35:14', '2024-10-17 21:35:14'),
(412, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-10-25 15:53:34', '2024-10-25 15:53:34'),
(413, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-10-31 22:35:45', '2024-10-31 22:35:45'),
(414, 1, 'TNN Admin', 'TNN Admin has been Logged out', 'null', 0, '2024-10-31 22:36:22', '2024-10-31 22:36:22'),
(415, 121, 'TNN Test', 'TNN Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-10-31 22:36:46', '2024-10-31 22:36:46'),
(416, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-11-09 02:08:22', '2024-11-09 02:08:22'),
(417, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-11-11 16:08:28', '2024-11-11 16:08:28'),
(418, 121, 'TNN Test', 'TNN Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-11-11 23:07:55', '2024-11-11 23:07:55'),
(419, 121, 'TNN Test', 'TNN Test has Logged in', '{\"username\":\"tnn_client@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-11-26 03:55:02', '2024-11-26 03:55:02'),
(420, 1, 'TNN Admin', 'TNN Admin has Logged in', '{\"username\":\"admin@gmail.com\",\"password\":\"admin@123\"}', 0, '2024-11-26 14:06:55', '2024-11-26 14:06:55');

-- --------------------------------------------------------

--
-- Table structure for table `add_jobs`
--

CREATE TABLE `add_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `job_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_of_vacancies` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `experience` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `age` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `salary_from` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `salary_to` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expired_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `count` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` bigint UNSIGNED NOT NULL,
  `answer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `apply_for_jobs`
--

CREATE TABLE `apply_for_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `job_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cv_upload` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bank_information`
--

CREATE TABLE `bank_information` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ifsc_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pan_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `licence_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_registration_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `taxation_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contractual_agreements_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `professional_certifications` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `healthcare_registration_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facility_certifications_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `radiation_safety_licenses` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `week_begin_day` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `week_begin_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `week_end_day` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `week_end_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weekend_begin_day` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weekend_begin_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weekend_end_day` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weekend_end_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overtime_pay` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overtime_pay_ratio` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overtime_bill` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overtime_bill_ratio` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `holiday_pay` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `holiday_pay_ratio` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `holiday_bill` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `holiday_bill_ratio` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat_pay` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat_bill` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lunch_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancellation_hour` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancellation_rate` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `holidays` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `user_id`, `licence_no`, `client_registration_no`, `taxation_id`, `contractual_agreements_no`, `location`, `professional_certifications`, `healthcare_registration_no`, `facility_certifications_no`, `radiation_safety_licenses`, `week_begin_day`, `week_begin_time`, `week_end_day`, `week_end_time`, `weekend_begin_day`, `weekend_begin_time`, `weekend_end_day`, `weekend_end_time`, `overtime_pay`, `overtime_pay_ratio`, `overtime_bill`, `overtime_bill_ratio`, `holiday_pay`, `holiday_pay_ratio`, `holiday_bill`, `holiday_bill_ratio`, `stat_pay`, `stat_bill`, `lunch_time`, `cancellation_hour`, `cancellation_rate`, `holidays`, `created_at`, `updated_at`) VALUES
(1, 121, NULL, NULL, NULL, NULL, 'West Des Moines', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '30', NULL, NULL, NULL, '2024-06-20 21:22:18', '2024-06-20 21:22:18'),
(2, 122, NULL, NULL, NULL, NULL, 'Chicago', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1.25', NULL, '1.5', NULL, NULL, NULL, NULL, NULL, '1.25', '1.5', '30', '24 hour', 'Pay Regular Rate', NULL, '2024-06-20 21:25:30', '2024-06-20 21:25:30'),
(3, 123, '2211', '123', '123', '123', 'test', '123', '123', '123', '123', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '1', NULL, '1', NULL, '1', NULL, '1', '1', '1', '24 hour', 'Pay Wk/Day Rate', NULL, '2024-06-21 10:09:06', '2024-06-21 10:09:06'),
(4, 127, NULL, NULL, NULL, NULL, 'Surat', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '30', NULL, NULL, NULL, '2024-07-26 09:41:29', '2024-07-26 09:41:29'),
(5, 128, NULL, NULL, NULL, NULL, 'NY', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '30', NULL, NULL, NULL, '2024-07-26 09:43:30', '2024-07-26 09:43:30'),
(6, 130, NULL, NULL, NULL, NULL, 'NYC', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '30', NULL, NULL, NULL, '2024-07-29 18:20:32', '2024-07-29 18:20:32'),
(7, 131, NULL, NULL, NULL, NULL, 'Chicago', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Monday', NULL, 'Monday', NULL, '1.5', NULL, '1.5', NULL, '1.5', NULL, '1.5', NULL, '25', '50', '30', '24 hour', 'Pay Regular Rate', NULL, '2024-07-30 21:28:59', '2024-07-30 21:30:50');

-- --------------------------------------------------------

--
-- Table structure for table `client_nurse_request`
--

CREATE TABLE `client_nurse_request` (
  `id` int NOT NULL,
  `client_id` int NOT NULL,
  `shift_date` date DEFAULT NULL,
  `shift_type` varchar(20) NOT NULL,
  `nurse_position` int NOT NULL,
  `no_of_nurse` int NOT NULL,
  `cancel_no_of_nurse` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `client_nurse_request`
--

INSERT INTO `client_nurse_request` (`id`, `client_id`, `shift_date`, `shift_type`, `nurse_position`, `no_of_nurse`, `cancel_no_of_nurse`, `created_at`, `updated_at`) VALUES
(1, 122, '2024-07-03', 'AM', 1, 1, 1, '2024-07-02 20:19:30', '2024-07-02 20:20:36'),
(2, 122, '2024-07-03', 'AM', 2, 1, 0, '2024-07-02 20:19:39', '2024-07-02 14:49:39'),
(3, 122, '2024-07-03', 'PM', 1, 1, 0, '2024-07-02 20:19:49', '2024-07-02 20:19:50'),
(4, 122, '2024-07-04', 'AM', 1, 3, 3, '2024-07-02 20:19:58', '2024-07-02 20:21:07'),
(5, 122, '2024-07-03', 'NOC', 1, 2, 0, '2024-07-02 20:22:22', '2024-07-02 14:52:22'),
(6, 122, '2024-07-04', 'PM', 1, 2, 0, '2024-07-02 20:24:40', '2024-07-02 14:54:40'),
(7, 122, '2024-07-04', 'NOC', 1, 2, 0, '2024-07-02 20:25:20', '2024-07-02 14:55:20'),
(8, 122, '2024-07-05', 'AM', 1, 2, 0, '2024-07-02 20:26:10', '2024-07-02 14:56:10'),
(9, 122, '2024-07-26', 'AM', 1, 0, 0, '2024-07-26 02:49:54', '2024-07-26 02:49:57'),
(10, 122, '2024-07-27', 'AM', 1, 0, 0, '2024-07-26 02:51:19', '2024-07-26 23:54:26'),
(11, 122, '2024-07-27', 'PM', 2, 0, 0, '2024-07-26 02:53:13', '2024-07-27 00:10:39'),
(12, 122, '2024-07-26', 'AM', 3, 2, 0, '2024-07-26 02:55:58', '2024-07-25 21:25:58'),
(13, 122, '2024-07-27', 'PM', 1, 0, 0, '2024-07-26 23:52:43', '2024-07-26 18:22:43'),
(14, 122, '2024-07-27', 'NOC', 1, 0, 0, '2024-07-26 23:53:26', '2024-07-26 23:54:08'),
(15, 122, '2024-07-28', 'AM', 1, 0, 0, '2024-07-26 23:55:42', '2024-07-26 23:55:44'),
(16, 122, '2024-07-28', 'PM', 1, 0, 0, '2024-07-26 23:56:11', '2024-07-26 18:26:11'),
(17, 121, '2024-07-27', 'AM', 1, 0, 0, '2024-07-26 23:58:01', '2024-07-26 18:28:01'),
(18, 122, '2024-07-29', 'AM', 1, 0, 0, '2024-07-28 00:55:17', '2024-07-29 00:33:59'),
(19, 122, '2024-08-01', 'AM', 1, 0, 0, '2024-07-28 00:56:43', '2024-07-27 19:26:43'),
(20, 122, '2024-07-29', 'AM', 2, 0, 0, '2024-07-28 00:59:57', '2024-07-27 19:29:57'),
(21, 122, '2024-07-30', 'AM', 1, 0, 0, '2024-07-29 00:34:20', '2024-07-28 19:04:20'),
(24, 130, '2024-07-30', 'AM', 2, 3, 0, '2024-07-29 18:46:41', '2024-07-29 13:16:42'),
(25, 130, '2024-08-04', 'AM', 1, 3, 0, '2024-07-29 18:49:28', '2024-07-29 13:19:28'),
(26, 122, '2024-07-30', 'PM', 2, 4, 0, '2024-07-30 21:19:20', '2024-07-30 15:49:20'),
(27, 122, '2024-07-31', 'PM', 2, 4, 0, '2024-07-30 21:19:20', '2024-07-30 15:49:20'),
(28, 131, '2024-07-31', 'AM', 1, 2, 0, '2024-07-30 21:42:18', '2024-07-30 16:12:18'),
(29, 131, '2024-08-01', 'AM', 1, 2, 0, '2024-07-30 21:42:18', '2024-07-30 21:42:39'),
(30, 131, '2024-08-29', 'AM', 1, 2, 0, '2024-07-30 21:42:18', '2024-07-30 16:12:18'),
(31, 130, '2024-07-31', 'NOC', 2, 2, 0, '2024-07-31 12:55:33', '2024-07-31 07:25:33'),
(32, 130, '2024-08-01', 'AM', 2, 2, 0, '2024-07-31 17:13:16', '2024-07-31 11:43:16'),
(33, 122, '2024-08-03', 'AM', 1, 6, 0, '2024-08-03 02:37:32', '2024-08-03 03:26:58'),
(34, 122, '2024-08-03', 'AM', 2, 2, 0, '2024-08-03 02:37:58', '2024-08-02 21:07:58'),
(35, 122, '2024-08-06', 'AM', 1, 1, 0, '2024-08-03 02:47:50', '2024-08-02 21:17:50'),
(36, 122, '2024-08-07', 'AM', 1, 1, 0, '2024-08-03 02:47:50', '2024-08-02 21:17:50'),
(37, 122, '2024-08-08', 'AM', 1, 1, 0, '2024-08-03 02:47:50', '2024-08-02 21:17:50'),
(38, 122, '2024-08-09', 'AM', 1, 1, 0, '2024-08-03 02:47:50', '2024-08-02 21:17:50'),
(39, 122, '2024-08-10', 'AM', 1, 1, 0, '2024-08-03 02:47:50', '2024-08-02 21:17:50'),
(40, 122, '2024-08-11', 'AM', 1, 1, 0, '2024-08-03 02:47:50', '2024-08-02 21:17:50'),
(41, 122, '2024-08-12', 'AM', 1, 1, 0, '2024-08-03 02:47:50', '2024-08-02 21:17:50'),
(42, 121, '2024-08-25', 'AM', 1, 1, 0, '2024-08-22 22:23:39', '2024-08-22 16:53:39');

-- --------------------------------------------------------

--
-- Table structure for table `client_users`
--

CREATE TABLE `client_users` (
  `id` bigint UNSIGNED NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_deleted` int NOT NULL DEFAULT '0',
  `user_id` int NOT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `user_status` int DEFAULT '0' COMMENT '0-Inctive, 1-Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `client_users`
--

INSERT INTO `client_users` (`id`, `location`, `is_deleted`, `user_id`, `client_id`, `user_status`, `created_at`, `updated_at`) VALUES
(1, 'Corp', 0, 124, 122, 1, '2024-07-02 19:59:53', '2024-07-02 19:59:53'),
(2, 'abc ave', 0, 129, 122, 1, '2024-07-26 23:47:54', '2024-07-28 01:37:49'),
(3, 'NYC', 0, 133, 130, 1, '2024-07-31 17:23:12', '2024-07-31 17:23:12'),
(4, 'AHM', 0, 134, 130, 1, '2024-07-31 17:54:34', '2024-07-31 17:54:34'),
(5, 'AHM', 0, 135, 1, 1, '2024-07-31 17:56:43', '2024-07-31 17:56:43');

-- --------------------------------------------------------

--
-- Table structure for table `client_users_rules`
--

CREATE TABLE `client_users_rules` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `view` varchar(255) DEFAULT NULL,
  `edit` varchar(255) DEFAULT NULL,
  `visibility` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `client_users_rules`
--

INSERT INTO `client_users_rules` (`id`, `user_id`, `view`, `edit`, `visibility`, `created_at`, `updated_at`) VALUES
(1, 129, NULL, NULL, 'a:17:{i:0;s:19:\"show_shift_schedule\";i:1;s:18:\"add_shift_schedule\";i:2;s:19:\"edit_shift_schedule\";i:3;s:14:\"show_late_call\";i:4;s:13:\"add_late_call\";i:5;s:14:\"show_timesheet\";i:6;s:13:\"add_timesheet\";i:7;s:24:\"approve_status_timesheet\";i:8;s:24:\"decline_status_timesheet\";i:9;s:17:\"show_client_users\";i:10;s:16:\"add_client_users\";i:11;s:17:\"edit_client_users\";i:12;s:13:\"status_change\";i:13;s:12:\"show_holiday\";i:14;s:15:\"approve_holiday\";i:15;s:15:\"pending_holiday\";i:16;s:15:\"show_shift_type\";}', '2024-07-26 23:47:54', '2024-07-26 18:17:54'),
(2, 133, NULL, NULL, 'a:17:{i:0;s:19:\"show_shift_schedule\";i:1;s:18:\"add_shift_schedule\";i:2;s:19:\"edit_shift_schedule\";i:3;s:14:\"show_late_call\";i:4;s:13:\"add_late_call\";i:5;s:14:\"show_timesheet\";i:6;s:13:\"add_timesheet\";i:7;s:24:\"approve_status_timesheet\";i:8;s:24:\"decline_status_timesheet\";i:9;s:17:\"show_client_users\";i:10;s:16:\"add_client_users\";i:11;s:17:\"edit_client_users\";i:12;s:13:\"status_change\";i:13;s:12:\"show_holiday\";i:14;s:15:\"approve_holiday\";i:15;s:15:\"pending_holiday\";i:16;s:15:\"show_shift_type\";}', '2024-07-31 17:23:12', '2024-07-31 17:23:57'),
(3, 134, NULL, NULL, 'a:17:{i:0;s:19:\"show_shift_schedule\";i:1;s:18:\"add_shift_schedule\";i:2;s:19:\"edit_shift_schedule\";i:3;s:14:\"show_late_call\";i:4;s:13:\"add_late_call\";i:5;s:14:\"show_timesheet\";i:6;s:13:\"add_timesheet\";i:7;s:24:\"approve_status_timesheet\";i:8;s:24:\"decline_status_timesheet\";i:9;s:17:\"show_client_users\";i:10;s:16:\"add_client_users\";i:11;s:17:\"edit_client_users\";i:12;s:13:\"status_change\";i:13;s:12:\"show_holiday\";i:14;s:15:\"approve_holiday\";i:15;s:15:\"pending_holiday\";i:16;s:15:\"show_shift_type\";}', '2024-07-31 17:54:34', '2024-07-31 12:24:34'),
(4, 135, NULL, NULL, 'a:41:{i:0;s:11:\"show_client\";i:1;s:10:\"add_client\";i:2;s:11:\"edit_client\";i:3;s:20:\"update_client_status\";i:4;s:23:\"show_admin_client_users\";i:5;s:22:\"add_admin_client_users\";i:6;s:23:\"edit_admin_client_users\";i:7;s:26:\"update_admin_client_status\";i:8;s:10:\"show_nurse\";i:9;s:9:\"add_nurse\";i:10;s:10:\"edit_nurse\";i:11;s:12:\"delete_nurse\";i:12;s:19:\"update_nurse_status\";i:13;s:19:\"show_nurse_position\";i:14;s:18:\"add_nurse_position\";i:15;s:19:\"edit_nurse_position\";i:16;s:21:\"delete_nurse_position\";i:17;s:19:\"show_shift_schedule\";i:18;s:19:\"edit_shift_schedule\";i:19;s:18:\"show_shift_request\";i:20;s:21:\"approve_shift_request\";i:21;s:21:\"decline_shift_request\";i:22;s:14:\"show_late_call\";i:23;s:13:\"add_late_call\";i:24;s:16:\"assign_late_call\";i:25;s:14:\"show_timesheet\";i:26;s:13:\"add_timesheet\";i:27;s:14:\"edit_timesheet\";i:28;s:24:\"approve_status_timesheet\";i:29;s:24:\"decline_status_timesheet\";i:30;s:16:\"show_admin_users\";i:31;s:15:\"add_admin_users\";i:32;s:16:\"edit_admin_users\";i:33;s:19:\"update_admin_status\";i:34;s:19:\"show_admin_holidays\";i:35;s:18:\"add_admin_holidays\";i:36;s:19:\"edit_admin_holidays\";i:37;s:21:\"delete_admin_holidays\";i:38;s:15:\"show_shift_type\";i:39;s:14:\"add_shift_type\";i:40;s:15:\"edit_shift_type\";}', '2024-07-31 17:56:43', '2024-07-31 12:26:43');

-- --------------------------------------------------------

--
-- Table structure for table `company_settings`
--

CREATE TABLE `company_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `company_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_person` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_province` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fax` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint UNSIGNED NOT NULL,
  `department` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employee_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `estimates`
--

CREATE TABLE `estimates` (
  `id` bigint UNSIGNED NOT NULL,
  `estimate_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `client` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estimate_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expiry_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grand_total` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_information` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `estimates_adds`
--

CREATE TABLE `estimates_adds` (
  `id` bigint UNSIGNED NOT NULL,
  `estimate_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `item` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit_cost` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint UNSIGNED NOT NULL,
  `item_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_from` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchased_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachments` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `holidays`
--

CREATE TABLE `holidays` (
  `id` bigint UNSIGNED NOT NULL,
  `client_id` int NOT NULL,
  `name_holiday` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_holiday` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `holiday_startTime` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_holiday` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `holiday_endTime` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shift_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approved_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `decline_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_deleted` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `holidays`
--

INSERT INTO `holidays` (`id`, `client_id`, `name_holiday`, `start_holiday`, `holiday_startTime`, `end_holiday`, `holiday_endTime`, `shift_name`, `approved_by`, `decline_by`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 1, 'July 3th NOC', '2024-07-02', NULL, '2024-07-02', NULL, 'NOC', NULL, NULL, 1, '2024-06-21 01:52:51', '2024-06-21 01:52:51'),
(2, 1, 'July 4th', '2024-07-03', NULL, '2024-07-03', NULL, 'AM,PM,NOC', NULL, NULL, 0, '2024-06-21 01:53:16', '2024-06-21 01:53:16'),
(3, 122, 'Christmas Eve', '2024-12-23', NULL, '2024-12-23', NULL, 'NOC', NULL, NULL, 0, '2024-07-28 01:14:29', '2024-07-28 01:14:29'),
(4, 122, 'Christmas Day', '2024-12-24', NULL, '2024-12-24', NULL, 'AM,PM,NOC', NULL, NULL, 0, '2024-07-28 01:15:09', '2024-07-28 01:15:09'),
(5, 122, 'Labor Day', '2024-08-31', NULL, '2024-08-31', NULL, 'AM,PM,NOC', NULL, NULL, 0, '2024-07-28 01:16:21', '2024-07-28 01:16:21'),
(6, 122, 'thanksgiving', '2024-11-27', NULL, '2024-11-27', NULL, 'AM,PM,NOC', NULL, NULL, 0, '2024-07-28 01:17:27', '2024-07-28 01:17:27');

-- --------------------------------------------------------

--
-- Table structure for table `leaves_admins`
--

CREATE TABLE `leaves_admins` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `leave_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `day` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `leave_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2021_05_03_061844_create_user_types_table', 1),
(7, '2021_05_03_061918_create_role_type_users_table', 1),
(8, '2021_07_03_161410_create_position_types_table', 1),
(9, '2021_07_03_171244_create_departments_table', 1),
(10, '2021_07_14_054840_create_employees_table', 1),
(11, '2021_07_16_143215_create_module_permissions_table', 1),
(12, '2021_07_27_053429_create_holidays_table', 1),
(13, '2021_08_01_052433_create_permission_lists_table', 1),
(14, '2021_08_08_054847_create_roles_permissions_table', 1),
(15, '2021_08_13_054414_create_profile_information_table', 1),
(16, '2021_08_23_053914_create_leaves_admins_table', 1),
(17, '2021_09_21_054658_create_staff_salaries_table', 1),
(18, '2021_11_06_201850_create_performance_indicator_lists_table', 1),
(19, '2021_11_09_070649_create_performance_indicators_table', 1),
(20, '2021_11_18_055032_create_performance_appraisals_table', 1),
(21, '2021_12_04_055348_create_trainings_table', 1),
(22, '2022_01_07_060821_create_trainers_table', 1),
(23, '2022_02_02_060242_create_training_types_table', 1),
(24, '2022_04_23_223952_create_estimates_table', 1),
(25, '2022_04_25_222644_create_estimates_adds_table', 1),
(26, '2022_06_22_051203_create_expenses_table', 1),
(27, '2022_09_04_182928_create_personal_information_table', 1),
(28, '2022_09_16_190428_create_type_jobs_table', 1),
(29, '2022_09_21_053939_create_add_jobs_table', 1),
(30, '2022_10_08_052414_create_apply_for_jobs_table', 1),
(31, '2022_12_18_175400_create_categories_table', 1),
(32, '2022_12_24_180155_create_answers_table', 1),
(33, '2022_12_24_182824_create_questions_table', 1),
(34, '2023_03_29_183134_create_user_emergency_contacts_table', 1),
(35, '2023_04_06_060111_create_company_settings_table', 1),
(36, '2024_03_11_185526_create_bank_information_table', 1),
(37, '2024_05_04_185554_create_clients_table', 2),
(38, '2024_05_06_112208_alter_add_role_id_to_user_table', 3),
(39, '2024_05_06_140057_create_nurses_table', 4),
(40, '2024_05_06_140221_alter_add_column_to_clients_table', 4),
(41, '2024_05_06_160233_create_clients_table', 5),
(42, '2024_05_07_155818_create_shifts_table', 6),
(45, '2024_05_11_140554_create_client_users_table', 7),
(50, '2024_05_13_155243_create_nurse_timer_table', 8),
(51, '2024_05_20_142422_create_activity_logs_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `module_permissions`
--

CREATE TABLE `module_permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `employee_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `module_permission` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_count` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `read` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `write` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `create` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delete` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `import` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `export` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nurses`
--

CREATE TABLE `nurses` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `Client_id` int NOT NULL,
  `position_id` int DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `insurance_policy_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agreement` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `certificates_from_nursing_schools` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `professional_certification_document` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nursing_license_certification` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `driving_licence` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `immunization_records` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `work_contract_aggrement` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nurses`
--

INSERT INTO `nurses` (`id`, `user_id`, `Client_id`, `position_id`, `location`, `insurance_policy_number`, `agreement`, `certificates_from_nursing_schools`, `professional_certification_document`, `nursing_license_certification`, `driving_licence`, `passport`, `immunization_records`, `work_contract_aggrement`, `created_at`, `updated_at`) VALUES
(1, 125, 1, 3, 'NY', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-02 20:12:05', '2024-07-31 12:35:20'),
(2, 126, 122, 1, 'iowa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-02 20:28:50', '2024-07-02 20:28:50'),
(3, 132, 130, 2, 'NY', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-31 12:50:49', '2024-07-31 12:50:49');

-- --------------------------------------------------------

--
-- Table structure for table `nurses_position`
--

CREATE TABLE `nurses_position` (
  `id` int NOT NULL,
  `client_id` int NOT NULL DEFAULT '1',
  `position_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_delete` int DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nurses_position`
--

INSERT INTO `nurses_position` (`id`, `client_id`, `position_name`, `is_delete`, `created_at`, `updated_at`) VALUES
(1, 1, 'RN', 0, '2024-06-20 23:59:33', '2024-06-20 18:29:33'),
(2, 1, 'LPN', 0, '2024-06-20 23:59:40', '2024-06-20 18:29:40'),
(3, 1, 'CNA', 0, '2024-06-20 23:59:49', '2024-06-20 18:29:49'),
(4, 1, 'TEST1', 1, '2024-07-31 12:36:28', '2024-07-31 07:09:40'),
(5, 1, 'CMT', 1, '2024-08-03 03:12:34', '2024-08-02 21:44:17');

-- --------------------------------------------------------

--
-- Table structure for table `nurse_timer`
--

CREATE TABLE `nurse_timer` (
  `id` bigint UNSIGNED NOT NULL,
  `nurse_id` bigint UNSIGNED NOT NULL,
  `client_id` bigint NOT NULL,
  `position_id` bigint NOT NULL,
  `shift_id` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `clock_in` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clock_out` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comments` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ontime_status` int NOT NULL DEFAULT '0',
  `break_status` int NOT NULL DEFAULT '0',
  `timer_status` int DEFAULT NULL COMMENT '1=check_in, 2=break_start, 3=break_end, 4=check_out',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_deleted` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nurse_timer`
--

INSERT INTO `nurse_timer` (`id`, `nurse_id`, `client_id`, `position_id`, `shift_id`, `date`, `clock_in`, `clock_out`, `comments`, `ontime_status`, `break_status`, `timer_status`, `status`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 132, 130, 2, 'NOC', '31-07-2024', '12:16 pm', '07:16 pm', NULL, 1, 0, 4, 'Approve', 0, '2024-07-31 13:02:50', '2024-07-31 13:05:31');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('blair.kerkhoff@freedommedia.com', 'd4hx4Qpc8FCj6FxCrfppZJskMWUXlIdjs1JaiLYOFDYuD4PfkoL7WouI6Owe', '2024-06-20 21:22:18'),
('bpecaro@tn-networks.com', 'dWD8kY0gb5Uytwvex2BDBOU1eKa0pHi1eQcTvSciCr6jKeahyH8DcZsoT076', '2024-06-20 21:25:30'),
('bpecaro@tn-networks.com', 'ejcqiRnUl2W6IllUkcJwbkXKIwpb57MC4AFVdsG8YArcPzaRRQ5soZvKA33z', '2024-06-22 00:24:14'),
('Cindy@tn-networks.com', 'bCdWPGsWRiuauzFKymutuES8OrF1ziNYVnCNEv1zNEXmVzTiSPafiRST1pND', '2024-07-02 19:59:53'),
('fff@gmail.com', 'cZuX4uRCWYXsTsS7OwGVbBe5KqjchLUBfQ4OXJBHDjPTIWDVocLrx1Se1oE7', '2024-07-02 20:12:05'),
('client@gmail.com', 'WZs4wUEdUFs6Hw7fX68GQI6mm7f0LaeFLEH3rhX6sotE4u59w0stXfdeeFbm', '2024-07-26 09:41:29'),
('test@test.com', 'FcV0rb9ZdfpujSyoSzR0UfzLSTqFe0hSCc5Bh9Zczqdk2NV1K27tI7Wi69em', '2024-07-26 23:47:57'),
('bpecaro@totalnursesnetwork.com', 'hYeGu8e7ase27G1FHmtFr4RZeH3x3b2My0s1h60l5NMuFo8e9W5QcOcSqp9n', '2024-07-30 21:28:59'),
('user.newuser@yopmail.com', 'sMXzE4mPxsyq5x6EShULz7Fk7MP1gQLswNGGnPgaxMlD1jQrfLljrMjcBQCb', '2024-07-31 17:54:37'),
('new.adminuser@yopmail.com', '1rXJJTboLHGgb0Gc0sJAmCVMsc6AnlXHnmBkmiLb86e5iUz9ZLbaQskR9HHL', '2024-07-31 17:56:47');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `performance_appraisals`
--

CREATE TABLE `performance_appraisals` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_experience` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marketing` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `management` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `administration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `presentation_skill` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quality_of_Work` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `efficiency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `integrity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `professionalism` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team_work` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `critical_thinking` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `conflict_management` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attendance` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ability_to_meet_deadline` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `performance_indicators`
--

CREATE TABLE `performance_indicators` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_eperience` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marketing` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `management` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `administration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `presentation_skill` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quality_of_Work` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `efficiency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `integrity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `professionalism` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team_work` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `critical_thinking` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `conflict_management` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attendance` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ability_to_meet_deadline` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `performance_indicator_lists`
--

CREATE TABLE `performance_indicator_lists` (
  `id` bigint UNSIGNED NOT NULL,
  `per_name_list` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permission_lists`
--

CREATE TABLE `permission_lists` (
  `id` bigint UNSIGNED NOT NULL,
  `permission_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `read` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `write` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `create` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delete` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `import` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `export` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_lists`
--

INSERT INTO `permission_lists` (`id`, `permission_name`, `read`, `write`, `create`, `delete`, `import`, `export`) VALUES
(1, 'Holidays', 'Y', 'Y', 'Y', 'Y', 'Y', 'N'),
(2, 'Leaves', 'Y', 'Y', 'Y', 'N', 'N', 'N'),
(3, 'Clients', 'Y', 'Y', 'Y', 'N', 'N', 'N'),
(4, 'Projects', 'Y', 'N', 'Y', 'N', 'N', 'N'),
(5, 'Tasks', 'Y', 'Y', 'Y', 'Y', 'N', 'N'),
(6, 'Chats', 'Y', 'Y', 'Y', 'Y', 'N', 'N'),
(7, 'Assets', 'Y', 'Y', 'Y', 'Y', 'N', 'N'),
(8, 'Timing Sheets', 'Y', 'Y', 'Y', 'Y', 'N', 'N');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_information`
--

CREATE TABLE `personal_information` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `passport_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `passport_expiry_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tel` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `religion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marital_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employment_of_spouse` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `children` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `position_types`
--

CREATE TABLE `position_types` (
  `id` bigint UNSIGNED NOT NULL,
  `position` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `position_types`
--

INSERT INTO `position_types` (`id`, `position`, `created_at`, `updated_at`) VALUES
(1, 'CEO', NULL, NULL),
(2, 'CFO', NULL, NULL),
(3, 'Manager', NULL, NULL),
(4, 'Web Designer', NULL, NULL),
(5, 'Web Developer', NULL, NULL),
(6, 'Android Developer', NULL, NULL),
(7, 'IOS Developer', NULL, NULL),
(8, 'Team Leader', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `profile_information`
--

CREATE TABLE `profile_information` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pin_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reports_to` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint UNSIGNED NOT NULL,
  `category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `questions` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `option_a` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `option_b` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `option_c` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `option_d` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code_snippets` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_explanation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_to_question` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles_permissions`
--

CREATE TABLE `roles_permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `permissions_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles_permissions`
--

INSERT INTO `roles_permissions` (`id`, `permissions_name`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', NULL, NULL),
(2, 'CEO', NULL, NULL),
(3, 'Manager', NULL, NULL),
(4, 'Team Leader', NULL, NULL),
(5, 'Accountant', NULL, NULL),
(6, 'Web Developer', NULL, NULL),
(7, 'Web Designer', NULL, NULL),
(8, 'HR', NULL, NULL),
(9, 'UI/UX Developer', NULL, NULL),
(10, 'SEO Analyst', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_type_users`
--

CREATE TABLE `role_type_users` (
  `id` bigint UNSIGNED NOT NULL,
  `role_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_type_users`
--

INSERT INTO `role_type_users` (`id`, `role_type`, `created_at`, `updated_at`) VALUES
(1, 'Admin', NULL, NULL),
(2, 'Client', NULL, NULL),
(3, 'Nurse', NULL, NULL),
(4, 'Role3', NULL, NULL),
(5, 'Role4', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `scheduled_shift_data`
--

CREATE TABLE `scheduled_shift_data` (
  `id` int NOT NULL,
  `client_id` int NOT NULL,
  `nurse_id` int NOT NULL,
  `asignee_user_id` int DEFAULT NULL,
  `position_id` int DEFAULT NULL,
  `shift_id` varchar(11) NOT NULL,
  `shift_date` date NOT NULL,
  `new_arrive_time` time DEFAULT NULL,
  `is_late_call` int NOT NULL DEFAULT '0',
  `late_call_by` int DEFAULT NULL,
  `status` tinyint DEFAULT '2' COMMENT '0 = Open Shift\r\n1 = Confirmed Shift\r\n2 = Not Confirmed\r\n3 = In progress\r\n4 = Cancel',
  `cancel_reason` varchar(255) DEFAULT NULL,
  `is_deleted` int NOT NULL DEFAULT '0',
  `added_date` datetime DEFAULT NULL,
  `modified_date` datetime DEFAULT NULL,
  `cancel_by` int DEFAULT NULL,
  `confirm_by` int DEFAULT NULL,
  `added_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `id_shift` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `scheduled_shift_data`
--

INSERT INTO `scheduled_shift_data` (`id`, `client_id`, `nurse_id`, `asignee_user_id`, `position_id`, `shift_id`, `shift_date`, `new_arrive_time`, `is_late_call`, `late_call_by`, `status`, `cancel_reason`, `is_deleted`, `added_date`, `modified_date`, `cancel_by`, `confirm_by`, `added_by`, `updated_by`, `id_shift`) VALUES
(1, 122, 1, 1, 3, 'AM', '2024-07-27', NULL, 0, NULL, 2, NULL, 0, '2024-07-26 23:52:20', '2024-07-26 23:52:20', NULL, NULL, NULL, NULL, 0),
(2, 122, 1, 1, 3, 'AM', '2024-07-27', NULL, 0, NULL, 2, NULL, 0, '2024-07-26 23:52:23', '2024-07-26 23:52:23', NULL, NULL, NULL, NULL, 0),
(3, 122, 2, 1, 1, 'AM', '2024-07-27', NULL, 0, NULL, 2, NULL, 0, '2024-07-26 23:52:52', '2024-07-26 23:52:52', NULL, NULL, NULL, NULL, 0),
(4, 130, 2, 1, 1, 'AM', '2024-08-04', NULL, 0, NULL, 1, NULL, 0, '2024-07-29 18:50:31', '2024-07-29 18:51:20', NULL, 130, NULL, NULL, 0),
(5, 130, 1, 1, 3, 'NOC', '2024-07-31', NULL, 0, NULL, 1, NULL, 0, '2024-07-31 12:50:59', '2024-07-31 12:54:40', NULL, 130, NULL, NULL, 0),
(6, 130, 3, 1, 2, 'NOC', '2024-07-31', NULL, 0, NULL, 1, NULL, 0, '2024-07-31 12:56:01', '2024-07-31 12:56:42', NULL, 130, NULL, NULL, 0),
(7, 130, 3, 1, 2, 'AM', '2024-08-01', NULL, 0, NULL, 1, NULL, 0, '2024-07-31 17:13:56', '2024-07-31 17:15:08', NULL, 130, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `shifts`
--

CREATE TABLE `shifts` (
  `id` bigint UNSIGNED NOT NULL,
  `client_id` int NOT NULL,
  `shift_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nurse_position` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shift_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `break_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'In Minutes',
  `shift_location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Active',
  `is_deleted` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shifts`
--

INSERT INTO `shifts` (`id`, `client_id`, `shift_type`, `nurse_position`, `shift_date`, `start_time`, `end_time`, `break_time`, `shift_location`, `status`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 1, 'AM', '1', NULL, '07:00 am', '03:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', '2024-06-22 00:56:24'),
(2, 1, 'PM', '1', NULL, '03:00 pm', '11:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', '2024-06-22 00:56:41'),
(3, 1, 'NOC', '1', NULL, '11:00 pm', '07:00 am', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', '2024-06-22 00:57:00'),
(4, 1, 'AM', '2', NULL, '07:00 am', '03:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', '2024-06-22 00:57:28'),
(5, 1, 'PM', '2', NULL, '03:00 pm', '11:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', '2024-06-22 00:57:40'),
(6, 1, 'NOC', '2', NULL, '11:00 am', '07:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', '2024-06-22 00:57:52'),
(7, 1, 'AM', '3', NULL, '07:00 am', '03:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', '2024-06-22 00:58:15'),
(8, 1, 'PM', '3', NULL, '03:00 pm', '11:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', '2024-06-22 00:58:30'),
(9, 1, 'NOC', '3', NULL, '11:00 am', '07:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', '2024-06-22 00:58:41'),
(10, 122, 'AM', '1', NULL, '07:00 am', '03:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:25:30', '2024-06-22 01:05:27'),
(11, 122, 'PM', '1', NULL, '03:00 pm', '11:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:25:30', '2024-06-22 01:05:47'),
(12, 122, 'NOC', '1', NULL, '11:00 pm', '07:00 am', NULL, NULL, 'Active', 0, '2024-06-20 21:25:30', '2024-06-22 01:06:05'),
(13, 122, 'AM', '2', NULL, '07:00 am', '03:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:25:30', '2024-06-22 01:07:01'),
(14, 122, 'PM', '2', NULL, '03:00 pm', '11:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:25:30', '2024-06-22 01:07:14'),
(15, 122, 'NOC', '2', NULL, '11:00 pm', '07:00 am', NULL, NULL, 'Active', 0, '2024-06-20 21:25:30', '2024-06-22 01:07:35'),
(16, 122, 'AM', '3', NULL, '07:00 am', '03:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:25:30', '2024-06-22 01:13:01'),
(17, 122, 'PM', '3', NULL, '03:00 pm', '11:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:25:30', '2024-06-22 01:13:19'),
(18, 122, 'NOC', '3', NULL, '11:00 pm', '07:00 am', NULL, NULL, 'Active', 0, '2024-06-20 21:25:30', '2024-06-22 01:13:36'),
(19, 121, 'AM', NULL, NULL, '07:00 am', '03:00 pm', NULL, NULL, 'Active', 0, '2024-06-21 00:03:12', '2024-06-21 00:03:12'),
(21, 123, 'AM', '1', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-06-21 10:09:06', NULL),
(22, 123, 'PM', '1', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-06-21 10:09:06', NULL),
(23, 123, 'NOC', '1', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-06-21 10:09:06', NULL),
(24, 123, 'AM', '2', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-06-21 10:09:06', NULL),
(25, 123, 'PM', '2', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-06-21 10:09:06', NULL),
(26, 123, 'NOC', '2', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-06-21 10:09:06', NULL),
(27, 123, 'AM', '3', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-06-21 10:09:06', NULL),
(28, 123, 'PM', '3', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-06-21 10:09:06', NULL),
(29, 123, 'NOC', '3', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-06-21 10:09:06', NULL),
(30, 121, 'AM', '1', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', NULL),
(31, 121, 'PM', '1', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', NULL),
(32, 121, 'NOC', '1', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', NULL),
(33, 121, 'AM', '2', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', NULL),
(34, 121, 'PM', '2', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', NULL),
(35, 121, 'NOC', '2', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', NULL),
(36, 121, 'AM', '3', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', NULL),
(37, 121, 'PM', '3', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', NULL),
(38, 121, 'NOC', '3', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-06-20 21:22:18', NULL),
(39, 1, 'test shift', NULL, NULL, '10:24 am', '10:24 pm', NULL, NULL, 'Active', 0, '2024-06-21 10:25:04', '2024-06-21 10:25:04'),
(40, 124, 'AM', '1', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-02 19:59:53', NULL),
(41, 124, 'PM', '1', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-02 19:59:53', NULL),
(42, 124, 'NOC', '1', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-02 19:59:53', NULL),
(43, 124, 'AM', '2', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-02 19:59:53', NULL),
(44, 124, 'PM', '2', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-02 19:59:53', NULL),
(45, 124, 'NOC', '2', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-02 19:59:53', NULL),
(46, 124, 'AM', '3', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-02 19:59:53', NULL),
(47, 124, 'PM', '3', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-02 19:59:53', NULL),
(48, 124, 'NOC', '3', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-02 19:59:53', NULL),
(49, 127, 'AM', '1', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-26 09:41:29', NULL),
(50, 127, 'PM', '1', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:41:29', NULL),
(51, 127, 'NOC', '1', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:41:29', NULL),
(52, 127, 'AM', '2', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-26 09:41:29', NULL),
(53, 127, 'PM', '2', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:41:29', NULL),
(54, 127, 'NOC', '2', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:41:29', NULL),
(55, 127, 'AM', '3', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-26 09:41:29', NULL),
(56, 127, 'PM', '3', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:41:29', NULL),
(57, 127, 'NOC', '3', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:41:29', NULL),
(58, 128, 'AM', '1', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-26 09:43:30', NULL),
(59, 128, 'PM', '1', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:43:30', NULL),
(60, 128, 'NOC', '1', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:43:30', NULL),
(61, 128, 'AM', '2', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-26 09:43:30', NULL),
(62, 128, 'PM', '2', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:43:30', NULL),
(63, 128, 'NOC', '2', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:43:30', NULL),
(64, 128, 'AM', '3', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-26 09:43:30', NULL),
(65, 128, 'PM', '3', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:43:30', NULL),
(66, 128, 'NOC', '3', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-26 09:43:30', NULL),
(67, 129, 'AM', '1', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-26 23:47:54', NULL),
(68, 129, 'PM', '1', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-26 23:47:54', NULL),
(69, 129, 'NOC', '1', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-26 23:47:54', NULL),
(70, 129, 'AM', '2', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-26 23:47:54', NULL),
(71, 129, 'PM', '2', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-26 23:47:54', NULL),
(72, 129, 'NOC', '2', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-26 23:47:54', NULL),
(73, 129, 'AM', '3', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-26 23:47:54', NULL),
(74, 129, 'PM', '3', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-26 23:47:54', NULL),
(75, 129, 'NOC', '3', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-26 23:47:54', NULL),
(76, 130, 'AM', '1', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-29 18:20:32', NULL),
(77, 130, 'PM', '1', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-29 18:20:32', NULL),
(78, 130, 'NOC', '1', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-29 18:20:32', NULL),
(79, 130, 'AM', '2', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-29 18:20:32', NULL),
(80, 130, 'PM', '2', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-29 18:20:32', NULL),
(81, 130, 'NOC', '2', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-29 18:20:32', NULL),
(82, 130, 'AM', '3', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-29 18:20:32', NULL),
(83, 130, 'PM', '3', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-29 18:20:32', NULL),
(84, 130, 'NOC', '3', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-29 18:20:32', NULL),
(85, 131, 'AM', '1', NULL, '07:00 am', '03:00 pm', NULL, NULL, 'Active', 0, '2024-07-30 21:28:59', '2024-07-30 21:37:18'),
(86, 131, 'PM', '1', NULL, '03:00 pm', '11:00 pm', NULL, NULL, 'Active', 0, '2024-07-30 21:28:59', '2024-07-30 21:37:32'),
(87, 131, 'NOC', '1', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-30 21:28:59', NULL),
(88, 131, 'AM', '2', NULL, '07:00 am', '03:00 pm', NULL, NULL, 'Active', 0, '2024-07-30 21:28:59', '2024-08-03 03:06:53'),
(89, 131, 'PM', '2', NULL, '03:00 pm', '11:00 pm', NULL, NULL, 'Active', 0, '2024-07-30 21:28:59', '2024-08-03 03:07:28'),
(90, 131, 'NOC', '2', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-30 21:28:59', NULL),
(91, 131, 'AM', '3', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-30 21:28:59', NULL),
(92, 131, 'PM', '3', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-30 21:28:59', NULL),
(93, 131, 'NOC', '3', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-30 21:28:59', NULL),
(94, 133, 'AM', '1', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-31 17:23:12', NULL),
(95, 133, 'PM', '1', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:23:12', NULL),
(96, 133, 'NOC', '1', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:23:12', NULL),
(97, 133, 'AM', '2', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-31 17:23:12', NULL),
(98, 133, 'PM', '2', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:23:12', NULL),
(99, 133, 'NOC', '2', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:23:12', NULL),
(100, 133, 'AM', '3', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-31 17:23:12', NULL),
(101, 133, 'PM', '3', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:23:12', NULL),
(102, 133, 'NOC', '3', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:23:12', NULL),
(103, 134, 'AM', '1', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-31 17:54:34', NULL),
(104, 134, 'PM', '1', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:54:34', NULL),
(105, 134, 'NOC', '1', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:54:34', NULL),
(106, 134, 'AM', '2', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-31 17:54:34', NULL),
(107, 134, 'PM', '2', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:54:34', NULL),
(108, 134, 'NOC', '2', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:54:34', NULL),
(109, 134, 'AM', '3', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-31 17:54:34', NULL),
(110, 134, 'PM', '3', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:54:34', NULL),
(111, 134, 'NOC', '3', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:54:34', NULL),
(112, 135, 'AM', '1', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-31 17:56:43', NULL),
(113, 135, 'PM', '1', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:56:43', NULL),
(114, 135, 'NOC', '1', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:56:43', NULL),
(115, 135, 'AM', '2', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-31 17:56:43', NULL),
(116, 135, 'PM', '2', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:56:43', NULL),
(117, 135, 'NOC', '2', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:56:43', NULL),
(118, 135, 'AM', '3', NULL, '06:00 am', '12:00 am', NULL, NULL, 'Active', 0, '2024-07-31 17:56:43', NULL),
(119, 135, 'PM', '3', NULL, '12:00 pm', '06:00 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:56:43', NULL),
(120, 135, 'NOC', '3', NULL, '12:16 pm', '07:16 pm', NULL, NULL, 'Active', 0, '2024-07-31 17:56:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `shift_late_call`
--

CREATE TABLE `shift_late_call` (
  `id` int NOT NULL,
  `client_id` int DEFAULT NULL,
  `shift_type` varchar(255) DEFAULT NULL,
  `no_of_nurses` int NOT NULL DEFAULT '0',
  `assigned_nurses` int NOT NULL DEFAULT '0',
  `assigned_at` datetime DEFAULT NULL,
  `position_id` int DEFAULT NULL,
  `status` int DEFAULT NULL,
  `shift_date` date DEFAULT NULL,
  `arrival_time` varchar(50) DEFAULT NULL,
  `stat_pay` varchar(100) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `shift_late_call`
--

INSERT INTO `shift_late_call` (`id`, `client_id`, `shift_type`, `no_of_nurses`, `assigned_nurses`, `assigned_at`, `position_id`, `status`, `shift_date`, `arrival_time`, `stat_pay`, `created_on`) VALUES
(1, 122, 'NOC', 1, 0, NULL, 1, 2, '2024-07-02', '01:08', NULL, '2024-07-02 19:40:35'),
(2, 122, 'PM', 2, 0, NULL, 1, 2, '2024-07-26', '3:30 Hours', 'Stat Pay', '2024-07-27 00:08:24'),
(3, 122, 'PM', 1, 0, NULL, 1, 2, '2024-07-27', '2 Hours', 'Bonus Pay', '2024-07-27 00:09:21'),
(4, 122, 'PM', 2, 0, NULL, 2, 2, '2024-07-27', '3:30 Hours', 'Stat Pay', '2024-07-27 00:13:43'),
(5, 122, 'PM', 2, 0, NULL, 1, 2, '2024-07-29', '1 Hours', 'Stat Pay', '2024-07-29 00:33:24'),
(6, 130, 'NOC', 5, 1, '2024-07-31 12:51:03', 3, 2, '2024-07-31', '6:00 PM', '', '2024-07-31 12:48:50');

-- --------------------------------------------------------

--
-- Table structure for table `staff_salaries`
--

CREATE TABLE `staff_salaries` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `salary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `basic` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `da` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hra` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `conveyance` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `allowance` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `medical_allowance` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tds` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `esi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pf` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `leave` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prof_tax` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `labour_welfare` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trainers`
--

CREATE TABLE `trainers` (
  `id` bigint UNSIGNED NOT NULL,
  `full_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trainer_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trainings`
--

CREATE TABLE `trainings` (
  `id` bigint UNSIGNED NOT NULL,
  `trainer_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employees_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `training_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trainer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employees` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `training_cost` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_types`
--

CREATE TABLE `training_types` (
  `id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `type_jobs`
--

CREATE TABLE `type_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `name_type_job` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('Male','Female') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `join_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cell_number` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_deleted` int NOT NULL DEFAULT '0',
  `role_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `is_parent` int NOT NULL DEFAULT '0',
  `parent_id` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `first_name`, `last_name`, `user_id`, `email`, `gender`, `date_of_birth`, `join_date`, `job_title`, `last_login`, `phone_number`, `cell_number`, `status`, `is_deleted`, `role_name`, `avatar`, `position`, `department`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `is_parent`, `parent_id`) VALUES
(1, 'TNN Admin', '0', NULL, 'KH_0001', 'admin@gmail.com', 'Male', '2009-06-01', 'Fri, May 3, 2024 4:22 PM', NULL, 'Tue, Nov 26, 2024 2:06 PM', '+1(234) 567-8900', NULL, 'Active', 0, 'Admin', 'images/admin_profile/1717417519images_1.png', NULL, NULL, NULL, '$2y$10$XSkIfJm2xw7D9ZeAccT6WexoAWxqXXsV7ty8tujBELaBsyGfQFozO', NULL, '2024-05-03 16:22:49', '2024-11-26 14:06:55', 1, 0, 0),
(121, 'TNN Test', '0', NULL, 'KH_0002', 'tnn_client@gmail.com', 'Male', '14-02-1994', '20-06-2024', NULL, 'Tue, Nov 26, 2024 3:55 AM', '+1(712) 304-4316', NULL, 'Active', 0, 'Client', 'images/client_profile/photo_defaults.jpg', NULL, NULL, NULL, '$2y$10$XSkIfJm2xw7D9ZeAccT6WexoAWxqXXsV7ty8tujBELaBsyGfQFozO', NULL, '2024-06-20 21:22:18', '2024-11-26 03:55:02', 2, 0, 0),
(122, 'Bethesda Nursing & Rehab', '0', NULL, 'KH_0003', 'bpecaro@tn-networks.com', 'Male', '01-01-2000', '19-06-2024', NULL, 'Tue, Aug 20, 2024 10:42 PM', '+1(312) 399-6649', NULL, 'Active', 0, 'Client', 'images/client_profile/photo_defaults.jpg', NULL, NULL, NULL, '$2y$10$XSkIfJm2xw7D9ZeAccT6WexoAWxqXXsV7ty8tujBELaBsyGfQFozO', NULL, '2024-06-20 21:25:30', '2024-08-20 22:42:22', 2, 0, 0),
(123, 'test client', '0', NULL, 'KH_0004', 'test.client@yopmail.com', 'Male', '09-04-1998', '21-06-2024', NULL, NULL, '+1(115) 154-5454', NULL, 'Inactive', 0, 'Client', 'images/client_profile/1718944746.jpg', NULL, NULL, NULL, '$2y$10$eHCTX7gnzO2E9gMK0wEe2uHj6zjH0ZWiXGSfmH11taQ.dBXG2oafG', NULL, '2024-06-21 10:09:06', '2024-06-22 00:35:02', 2, 0, 0),
(124, 'cindy robbins', '0', NULL, 'KH_0005', 'Cindy@tn-networks.com', 'Female', '02-07-2009', '01-07-2024', NULL, NULL, '+1(131) 123-4456', NULL, 'Pending', 0, 'Client', 'images/nurse_profile/photo_defaults.jpg', NULL, NULL, NULL, NULL, NULL, '2024-07-02 19:59:53', '2024-07-02 19:59:53', 2, 0, 0),
(125, 'test', '0', NULL, 'KH_0006', 'fff@gmail.com', 'Male', '02-07-2009', '02-07-2024', NULL, NULL, '+1(123) 456-4444', NULL, 'Active', 0, 'Nurse', 'images/nurse_profile/photo_defaults.jpg', NULL, NULL, NULL, NULL, NULL, '2024-07-02 20:12:05', '2024-07-31 12:35:01', 3, 0, 0),
(126, 'blair nurse', '0', NULL, 'KH_0007', 'bakerkhoff@gmail.com', 'Male', '02-07-2009', '02-07-2024', NULL, NULL, '+1(712) 304-4316', NULL, 'Active', 0, 'Nurse', 'images/nurse_profile/photo_defaults.jpg', NULL, NULL, NULL, '$2y$10$4ZuVSbxQrtpKI4pgFB3nxu2aRXuDTfdlxQ4CbHG5P/3rb2cW8V4Ae', NULL, '2024-07-02 20:28:50', '2024-07-02 20:30:35', 3, 0, 0),
(127, 'Test Client', '0', NULL, 'KH_0008', 'client@gmail.com', NULL, '26-07-2024', '26-07-2024', NULL, NULL, '+1(675) 357-6567', NULL, 'Pending', 0, 'Client', 'images/client_profile/1721967089.png', NULL, NULL, NULL, NULL, NULL, '2024-07-26 09:41:29', '2024-07-26 09:41:29', 2, 0, 0),
(128, 'Client', '0', NULL, 'KH_0009', 'client@yopmail.com', NULL, '26-07-2024', '26-07-2024', NULL, 'Fri, Jul 26, 2024 10:04 AM', '+1(743) 897-3957', NULL, 'Active', 0, 'Client', 'images/client_profile/1721967210.png', NULL, NULL, NULL, '$2y$10$bp1t7BJIF36i51cethNF..AbHGAc6fLI79Nhc0Lq8nF8SxxK..HQW', NULL, '2024-07-26 09:43:30', '2024-07-26 10:04:18', 2, 0, 0),
(129, 'first and last name', '0', NULL, 'KH_0010', 'test@test.com', 'Male', '12-02-1991', '26-07-2024', NULL, NULL, '+1(321) 231-2233', NULL, 'Active', 0, 'Admin', 'images/nurse_profile/photo_defaults.jpg', NULL, NULL, NULL, NULL, NULL, '2024-07-26 23:47:54', '2024-07-28 01:37:49', 1, 0, 0),
(130, 'developer client', '0', NULL, 'KH_0011', 'dev.client@yopmail.com', NULL, '29-07-2024', '29-07-2024', NULL, 'Wed, Jul 31, 2024 5:32 PM', '+1(563) 463-8462', NULL, 'Active', 0, 'Client', 'images/client_profile/photo_defaults.jpg', NULL, NULL, NULL, '$2y$10$Q1lvHPYmAGNiVuBm13w8LuSk0yXQt85Hn580ubZGDRWNZ5vTVzknC', NULL, '2024-07-29 18:20:32', '2024-07-31 17:32:44', 2, 0, 0),
(131, 'Bears Rehab', NULL, NULL, 'KH_0012', 'bpecaro@totalnursesnetwork.com', NULL, '30-07-2024', '30-07-2024', NULL, 'Wed, Jul 31, 2024 7:18 PM', '+1(312) 399-6649', '+1(312) 399-6649', 'Active', 0, 'Client', 'images/client_profile/photo_defaults.jpg', NULL, NULL, NULL, '$2y$10$H7u9O3D97Dn.1SaCkxMgH.IjGbUEatY6wkR6kabDGaFAP3Kx3xy4C', NULL, '2024-07-30 21:28:59', '2024-07-31 19:18:06', 2, 0, 0),
(132, 'Dev Nurse', NULL, NULL, 'KH_0013', 'dev.nurse@yopmail.com', NULL, NULL, '31-07-2024', NULL, 'Thu, Aug 22, 2024 10:21 PM', '+1(342) 433-2424', NULL, 'Active', 0, 'Nurse', 'images/nurse_profile/photo_defaults.jpg', NULL, NULL, NULL, '$2y$10$FUnt5eNr7iQ/K4nQpBKu.OSpnWhgiMKguoyiHazbGJa8CWHDQZAvO', NULL, '2024-07-31 12:50:49', '2024-08-22 22:21:38', 3, 0, 0),
(133, 'User Devclient', 'User', 'Devclient', 'KH_0014', 'user.devclient@yopmail.com', NULL, '31-07-2024', '31-07-2024', 'Employee', 'Wed, Jul 31, 2024 5:26 PM', '+1(753) 457-9357', NULL, 'Active', 0, 'Client', 'images/nurse_profile/photo_defaults.jpg', NULL, NULL, NULL, '$2y$10$kFs0DuvJuZvxwFBXOhs5.O23d1L3JsEkHh4V/HFz1EU/BZbUkBmte', NULL, '2024-07-31 17:23:12', '2024-07-31 17:26:25', 2, 0, 0),
(134, 'User Newuser', 'User', 'Newuser', 'KH_0015', 'user.newuser@yopmail.com', NULL, '31-07-2024', '31-07-2024', 'Employee', NULL, '+1(435) 633-8738', NULL, 'Pending', 0, 'Client', 'images/nurse_profile/photo_defaults.jpg', NULL, NULL, NULL, NULL, NULL, '2024-07-31 17:54:34', '2024-07-31 17:54:34', 2, 0, 0),
(135, 'New Adminuser', 'New', 'Adminuser', 'KH_0016', 'new.adminuser@yopmail.com', NULL, '31-07-2024', '31-07-2024', 'Employee', NULL, '+1(587) 395-7397', NULL, 'Pending', 0, 'Admin', 'images/nurse_profile/photo_defaults.jpg', NULL, NULL, NULL, NULL, NULL, '2024-07-31 17:56:43', '2024-07-31 17:56:43', 1, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_emergency_contacts`
--

CREATE TABLE `user_emergency_contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_primary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `relationship_primary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_primary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_2_primary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_secondary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `relationship_secondary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_secondary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_2_secondary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_types`
--

CREATE TABLE `user_types` (
  `id` bigint UNSIGNED NOT NULL,
  `type_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_types`
--

INSERT INTO `user_types` (`id`, `type_name`, `created_at`, `updated_at`) VALUES
(1, 'Active', NULL, NULL),
(2, 'Inactive', NULL, NULL),
(3, 'Disable', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `add_jobs`
--
ALTER TABLE `add_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `apply_for_jobs`
--
ALTER TABLE `apply_for_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bank_information`
--
ALTER TABLE `bank_information`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clients_user_id_foreign` (`user_id`);

--
-- Indexes for table `client_nurse_request`
--
ALTER TABLE `client_nurse_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_users`
--
ALTER TABLE `client_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_users_rules`
--
ALTER TABLE `client_users_rules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `company_settings`
--
ALTER TABLE `company_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `estimates`
--
ALTER TABLE `estimates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `estimates_adds`
--
ALTER TABLE `estimates_adds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `holidays`
--
ALTER TABLE `holidays`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leaves_admins`
--
ALTER TABLE `leaves_admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `module_permissions`
--
ALTER TABLE `module_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nurses`
--
ALTER TABLE `nurses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nurses_user_id_foreign` (`user_id`);

--
-- Indexes for table `nurses_position`
--
ALTER TABLE `nurses_position`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nurse_timer`
--
ALTER TABLE `nurse_timer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `performance_appraisals`
--
ALTER TABLE `performance_appraisals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `performance_indicators`
--
ALTER TABLE `performance_indicators`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `performance_indicator_lists`
--
ALTER TABLE `performance_indicator_lists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permission_lists`
--
ALTER TABLE `permission_lists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `personal_information`
--
ALTER TABLE `personal_information`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `position_types`
--
ALTER TABLE `position_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profile_information`
--
ALTER TABLE `profile_information`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles_permissions`
--
ALTER TABLE `roles_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_type_users`
--
ALTER TABLE `role_type_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scheduled_shift_data`
--
ALTER TABLE `scheduled_shift_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shift_late_call`
--
ALTER TABLE `shift_late_call`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_salaries`
--
ALTER TABLE `staff_salaries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trainings`
--
ALTER TABLE `trainings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_types`
--
ALTER TABLE `training_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `type_jobs`
--
ALTER TABLE `type_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_emergency_contacts`
--
ALTER TABLE `user_emergency_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_types`
--
ALTER TABLE `user_types`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=421;

--
-- AUTO_INCREMENT for table `add_jobs`
--
ALTER TABLE `add_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `apply_for_jobs`
--
ALTER TABLE `apply_for_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bank_information`
--
ALTER TABLE `bank_information`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `client_nurse_request`
--
ALTER TABLE `client_nurse_request`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `client_users`
--
ALTER TABLE `client_users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `client_users_rules`
--
ALTER TABLE `client_users_rules`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `company_settings`
--
ALTER TABLE `company_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `estimates`
--
ALTER TABLE `estimates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `estimates_adds`
--
ALTER TABLE `estimates_adds`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `holidays`
--
ALTER TABLE `holidays`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `leaves_admins`
--
ALTER TABLE `leaves_admins`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `module_permissions`
--
ALTER TABLE `module_permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nurses`
--
ALTER TABLE `nurses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `nurses_position`
--
ALTER TABLE `nurses_position`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `nurse_timer`
--
ALTER TABLE `nurse_timer`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `performance_appraisals`
--
ALTER TABLE `performance_appraisals`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `performance_indicators`
--
ALTER TABLE `performance_indicators`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `performance_indicator_lists`
--
ALTER TABLE `performance_indicator_lists`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permission_lists`
--
ALTER TABLE `permission_lists`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_information`
--
ALTER TABLE `personal_information`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `position_types`
--
ALTER TABLE `position_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `profile_information`
--
ALTER TABLE `profile_information`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles_permissions`
--
ALTER TABLE `roles_permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `role_type_users`
--
ALTER TABLE `role_type_users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `scheduled_shift_data`
--
ALTER TABLE `scheduled_shift_data`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `shift_late_call`
--
ALTER TABLE `shift_late_call`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `staff_salaries`
--
ALTER TABLE `staff_salaries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trainings`
--
ALTER TABLE `trainings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_types`
--
ALTER TABLE `training_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `type_jobs`
--
ALTER TABLE `type_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `user_emergency_contacts`
--
ALTER TABLE `user_emergency_contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_types`
--
ALTER TABLE `user_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `nurses`
--
ALTER TABLE `nurses`
  ADD CONSTRAINT `nurses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
