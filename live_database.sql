-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 19, 2026 at 01:12 AM
-- Server version: 8.0.39-cll-lve
-- PHP Version: 8.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `karunaen_gttp`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_years`
--

CREATE TABLE `academic_years` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `user_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `event`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Superadmin', 'created', 'App\\Models\\User', 1, NULL, '{\"id\": 1, \"name\": \"SuperAdmin\", \"email\": \"arpitshah@efsouls.com\", \"password\": \"$2y$12$lfNPG56FzdNHl6D6XkBme.oR14xevMcCOQxI0rByKdzmmZ85TvwCu\", \"is_active\": true, \"created_at\": \"2026-05-21 05:54:10\", \"updated_at\": \"2026-05-21 05:54:10\"}', '127.0.0.1', 'Symfony', '2026-05-21 09:54:10', '2026-05-21 09:54:10'),
(2, NULL, 'Superadmin', 'created', 'App\\Models\\User', 2, NULL, '{\"id\": 2, \"name\": \"SuperAdmin 2\", \"email\": \"muffadalbodgam@efsouls.com\", \"password\": \"$2y$12$jj3mR2eQkmaSUqWmlILkU.IAs8ZukpLAAT.SsWkGEDzt7QEhs/Q/2\", \"is_active\": true, \"created_at\": \"2026-05-21 05:54:10\", \"updated_at\": \"2026-05-21 05:54:10\"}', '127.0.0.1', 'Symfony', '2026-05-21 09:54:10', '2026-05-21 09:54:10'),
(3, 1, 'SuperAdmin', 'created', 'App\\Models\\User', 3, NULL, '{\"id\": 3, \"name\": \"Rutu Bhatt\", \"email\": \"testing.efsouls@gmail.com\", \"phone\": \"7584265422\", \"avatar\": null, \"password\": \"$2y$12$HkcGsQLsc2YpKtZLf6NnN.TIqXUHAAhQsFcVgsYaaoKQT.OAjO/a.\", \"is_active\": true, \"created_at\": \"2026-05-21 06:00:33\", \"updated_at\": \"2026-05-21 06:00:33\", \"passport_expiry\": null, \"passport_number\": null}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:00:33', '2026-05-21 10:00:33'),
(4, 3, 'Rutu Bhatt', 'created', 'App\\Models\\School', 1, NULL, '{\"id\": 1, \"code\": \"001\", \"logo\": null, \"name\": \"School1\", \"email\": \"school1@gmail.com\", \"phone\": \"4578327848\", \"address\": \"surat, gujarat\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-05-21 06:02:28\", \"updated_at\": \"2026-05-21 06:02:28\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:02:28', '2026-05-21 10:02:28'),
(5, 3, 'Rutu Bhatt', 'created', 'App\\Models\\School', 2, NULL, '{\"id\": 2, \"code\": \"002\", \"logo\": null, \"name\": \"School2\", \"email\": \"school2@gmail.com\", \"phone\": \"7483827563\", \"address\": \"surat, gujarat\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-05-21 06:02:56\", \"updated_at\": \"2026-05-21 06:02:56\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:02:56', '2026-05-21 10:02:56'),
(6, 3, 'Rutu Bhatt', 'created', 'App\\Models\\School', 3, NULL, '{\"id\": 3, \"logo\": null, \"name\": \"college1\", \"email\": \"college1@gmail.com\", \"phone\": \"7483827564\", \"address\": \"surat, gujarat\", \"institute\": \"college\", \"is_active\": true, \"created_at\": \"2026-05-21 06:03:55\", \"updated_at\": \"2026-05-21 06:03:55\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:03:55', '2026-05-21 10:03:55'),
(7, 3, 'Rutu Bhatt', 'created', 'App\\Models\\School', 4, NULL, '{\"id\": 4, \"logo\": null, \"name\": \"college2\", \"email\": \"college2@gmail.com\", \"phone\": \"7483827565\", \"address\": \"surat, gujarat\", \"institute\": \"college\", \"is_active\": true, \"created_at\": \"2026-05-21 06:04:21\", \"updated_at\": \"2026-05-21 06:04:21\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:04:21', '2026-05-21 10:04:21'),
(8, 3, 'Rutu Bhatt', 'created', 'App\\Models\\SchoolClass', 1, NULL, '{\"id\": 1, \"name\": \"Class1\", \"section\": \"A\", \"institute\": \"school\", \"school_id\": 1, \"created_at\": \"2026-05-21 06:04:55\", \"updated_at\": \"2026-05-21 06:04:55\", \"academic_year\": \"2026-2027\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:04:55', '2026-05-21 10:04:55'),
(9, 3, 'Rutu Bhatt', 'created', 'App\\Models\\SchoolClass', 2, NULL, '{\"id\": 2, \"name\": \"Class2\", \"section\": \"B\", \"institute\": \"school\", \"school_id\": 2, \"created_at\": \"2026-05-21 06:05:20\", \"updated_at\": \"2026-05-21 06:05:20\", \"academic_year\": \"2026-2027\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:05:20', '2026-05-21 10:05:20'),
(10, 3, 'Rutu Bhatt', 'created', 'App\\Models\\SchoolClass', 3, NULL, '{\"id\": 3, \"program\": \"B. Tech\", \"semester\": \"first semester\", \"institute\": \"college\", \"school_id\": 3, \"created_at\": \"2026-05-21 06:05:43\", \"department\": \"Information Technology\", \"updated_at\": \"2026-05-21 06:05:43\", \"academic_year\": \"2026-2027\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:05:43', '2026-05-21 10:05:43'),
(11, 3, 'Rutu Bhatt', 'created', 'App\\Models\\SchoolClass', 4, NULL, '{\"id\": 4, \"program\": \"B. Tech\", \"semester\": \"first semester\", \"institute\": \"college\", \"school_id\": 4, \"created_at\": \"2026-05-21 06:06:07\", \"department\": \"Information Technology\", \"updated_at\": \"2026-05-21 06:06:07\", \"academic_year\": \"2026-2027\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:06:07', '2026-05-21 10:06:07'),
(12, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 4, NULL, '{\"id\": 4, \"name\": \"scl stu1\", \"email\": \"sclstu1@gmail.com\", \"password\": \"$2y$12$HiZEScGtspTe46D8UDMd5.Kci/KLsPSXBsO4QzuWjTCEFOqIeDefq\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 1, \"created_at\": \"2026-05-21 06:07:51\", \"updated_at\": \"2026-05-21 06:07:51\", \"passport_expiry\": null, \"passport_number\": \"A1234567\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:07:51', '2026-05-21 10:07:51'),
(13, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Student', 1, NULL, '{\"id\": 1, \"city\": \"surat\", \"image\": null, \"state\": \"gujarat\", \"gender\": \"male\", \"section\": \"A\", \"user_id\": 4, \"class_id\": 1, \"institute\": \"school\", \"is_active\": true, \"school_id\": 1, \"created_at\": \"2026-05-21 06:07:51\", \"updated_at\": \"2026-05-21 06:07:51\", \"blood_group\": \"A+\", \"parent_name\": \"Parent1\", \"roll_number\": \"01\", \"date_of_birth\": \"2010-02-21 00:00:00\", \"parent_mobile\": \"0987654234\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:07:51', '2026-05-21 10:07:51'),
(14, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 5, NULL, '{\"id\": 5, \"name\": \"clg stu1\", \"email\": \"clgstu1@gmail.com\", \"password\": \"$2y$12$CPlXe3ia5/elGrhsl2f1wujE8KhVGk1PqLNiHp3g1UeehniNs9M1.\", \"institute\": \"college\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 3, \"created_at\": \"2026-05-21 06:09:01\", \"updated_at\": \"2026-05-21 06:09:01\", \"passport_expiry\": null, \"passport_number\": \"A1234569\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:09:01', '2026-05-21 10:09:01'),
(15, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Student', 2, NULL, '{\"id\": 2, \"city\": \"surat\", \"image\": null, \"state\": null, \"gender\": \"female\", \"program\": \"B. Tech\", \"user_id\": 5, \"semester\": \"first semester\", \"institute\": \"college\", \"is_active\": true, \"school_id\": 3, \"created_at\": \"2026-05-21 06:09:01\", \"department\": \"Information Technology\", \"updated_at\": \"2026-05-21 06:09:01\", \"blood_group\": \"B+\", \"parent_name\": \"Parent2\", \"roll_number\": \"230843116001\", \"date_of_birth\": \"2003-02-22 00:00:00\", \"parent_mobile\": null}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:09:01', '2026-05-21 10:09:01'),
(16, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 6, NULL, '{\"id\": 6, \"name\": \"fac1\", \"email\": \"fac1@gmail.com\", \"password\": \"$2y$12$iymwHsPeVyaLpr5mLBAmSuPYmGQgwc1kvFgKjlOZk9DtIiCzMeXFy\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 1, \"created_at\": \"2026-05-21 06:10:31\", \"updated_at\": \"2026-05-21 06:10:31\", \"passport_expiry\": null, \"passport_number\": \"A1234568\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:10:31', '2026-05-21 10:10:31'),
(17, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Faculty', 1, NULL, '{\"id\": 1, \"city\": \"surat\", \"image\": null, \"state\": \"gujarat\", \"gender\": \"female\", \"address\": null, \"section\": \"[\\\"A\\\",\\\"B\\\"]\", \"user_id\": 6, \"class_id\": \"[1,2]\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 1, \"created_at\": \"2026-05-21 06:10:31\", \"updated_at\": \"2026-05-21 06:10:31\", \"blood_group\": \"AB-\", \"roll_number\": null, \"academic_year\": \"2026-2027\", \"date_of_birth\": \"1985-06-06 00:00:00\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:10:31', '2026-05-21 10:10:31'),
(18, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 7, NULL, '{\"id\": 7, \"name\": \"fac2\", \"email\": \"fac2@gmail.com\", \"password\": \"$2y$12$seyWQ1Q1eBlPVH3y/XQbMOwDPzG.9Vxwhw.XH4CQWmjxH1yBGrhii\", \"institute\": \"college\", \"is_active\": true, \"school_id\": 3, \"created_at\": \"2026-05-21 06:11:45\", \"updated_at\": \"2026-05-21 06:11:45\", \"passport_expiry\": null, \"passport_number\": \"A1234579\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:11:45', '2026-05-21 10:11:45'),
(19, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Faculty', 2, NULL, '{\"id\": 2, \"city\": \"surat\", \"image\": null, \"state\": \"gujarat\", \"gender\": \"male\", \"address\": null, \"program\": \"[\\\"B. Tech\\\"]\", \"user_id\": 7, \"semester\": \"[\\\"first semester\\\"]\", \"institute\": \"college\", \"is_active\": true, \"school_id\": 3, \"created_at\": \"2026-05-21 06:11:45\", \"department\": \"[\\\"Information Technology\\\"]\", \"updated_at\": \"2026-05-21 06:11:45\", \"blood_group\": null, \"roll_number\": null, \"academic_year\": \"2026-2027\", \"date_of_birth\": \"1990-09-04 00:00:00\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:11:45', '2026-05-21 10:11:45'),
(20, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Course', 1, NULL, '{\"id\": 1, \"title\": \"TRAVEL & TOURISM INDUSTRY STRUCTURE \", \"status\": \"published\", \"end_date\": \"2026-05-24\", \"created_at\": \"2026-05-21 06:17:12\", \"start_date\": \"2026-05-21\", \"updated_at\": \"2026-05-21 06:17:12\", \"cover_image\": null, \"description\": \"<p>The <strong>Travel &amp; Tourism Industry Structure</strong> is the organization of different sectors that work together to provide travel services. It includes:</p><ul><li><p><strong>Service providers</strong> like airlines, hotels, restaurants, and tourist attractions</p></li><li><p><strong>Intermediaries</strong> such as travel agents and online booking platforms</p></li><li><p><strong>Supporting services</strong> like insurance, visa services, and currency exchange</p></li><li><p><strong>Government bodies</strong> that regulate and promote tourism</p></li><li><p><strong>Tourists</strong>, who are the customers</p></li></ul><p>All these parts work together to plan, manage, and deliver travel experiences.</p>\", \"enrollment_type\": \"open\", \"course_details_pdf\": null}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:17:12', '2026-05-21 10:17:12'),
(21, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Module', 1, NULL, '{\"id\": 1, \"type\": \"video\", \"order\": 1, \"title\": \"Defining Travellers\", \"course_id\": 1, \"created_at\": \"2026-05-21 06:17:12\", \"updated_at\": \"2026-05-21 06:17:12\", \"mcq_enabled\": false, \"mcq_shuffle\": false, \"external_url\": \"https://youtu.be/KqNrZMX49F0?si=GLuEicOsWuyRu5ZC\", \"is_sequential\": true, \"duration_hours\": null, \"mcq_max_attempts\": null, \"mcq_pass_percent\": null, \"mcq_show_answers\": \"after_attempts\", \"reminder_days_before\": 3, \"mcq_time_limit_minutes\": null, \"certificate_issue_condition\": \"immediate\", \"provide_completion_certificate\": false, \"provide_participation_certificate\": true}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:17:12', '2026-05-21 10:17:12'),
(22, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Event', 1, NULL, '{\"id\": 1, \"image\": \"[\\\"events\\\\/01KS4JZ90MDYM20T5WZTHAXAQJ.jpg\\\",\\\"events\\\\/01KS4JZ90R6CR95NREJJY6KQM5.jpg\\\"]\", \"title\": \"Visit\", \"created_at\": \"2026-05-21 06:18:39\", \"updated_at\": \"2026-05-21 06:18:39\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:18:39', '2026-05-21 10:18:39'),
(23, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Notice', 1, NULL, '{\"id\": 1, \"body\": \"This is to inform all concerned that a visit event has been scheduled on [date] at [venue]. The event will begin at [time] and aims to provide valuable exposure and learning experience to all participants.\\n\\nAll attendees are requested to report on time and follow the instructions given by the organizers. Proper discipline and adherence to guidelines are expected throughout the visit.\\n\\nFor any queries or further information, please contact [name/designation/contact].\\n\\nWe look forward to your active participation.\", \"type\": \"event\", \"title\": \"Visit\", \"institute\": \"school\", \"send_push\": false, \"created_at\": \"2026-05-21 06:20:46\", \"created_by\": 3, \"expires_at\": null, \"publish_at\": \"2026-05-21 12:30:00\", \"school_ids\": \"[1,2]\", \"updated_at\": \"2026-05-21 06:20:46\", \"target_class\": \"Class1\", \"target_section\": \"A\", \"target_audience\": \"all\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:20:46', '2026-05-21 10:20:46'),
(24, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Notice', 2, NULL, '{\"id\": 2, \"body\": \"This is to inform all concerned that a visit event has been scheduled on [date] at [venue]. The event will begin at [time] and aims to provide valuable exposure and learning experience to all participants.\\n\\nAll attendees are requested to report on time and follow the instructions given by the organizers. Proper discipline and adherence to guidelines are expected throughout the visit.\\n\\nFor any queries or further information, please contact [name/designation/contact].\\n\\nWe look forward to your active participation.\", \"type\": \"event\", \"title\": \"Event\", \"institute\": \"college\", \"send_push\": true, \"created_at\": \"2026-05-21 06:22:35\", \"created_by\": 3, \"expires_at\": null, \"publish_at\": \"2026-05-21 12:45:00\", \"school_ids\": \"[3,4]\", \"updated_at\": \"2026-05-21 06:22:35\", \"target_program\": \"B. Tech\", \"target_audience\": \"all\", \"target_semester\": \"first semester\", \"target_department\": \"Information Technology\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:22:35', '2026-05-21 10:22:35'),
(25, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 1, '{\"name\": \"SuperAdmin\", \"phone\": null}', '{\"name\": \"Admin\", \"phone\": \"1236547892\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:23:35', '2026-05-21 10:23:35'),
(26, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 8, NULL, '{\"id\": 8, \"name\": \"Shweta Mishra\", \"email\": \"Shwetamishra82@gmail.com\", \"phone\": \"4578327848\", \"avatar\": null, \"password\": \"$2y$12$I.Re11/usk.kAhY33CuW8.QTwMYCsVSWh894d6n/Z2rLlfsF2evrW\", \"is_active\": true, \"created_at\": \"2026-05-21 06:27:08\", \"updated_at\": \"2026-05-21 06:27:08\", \"passport_expiry\": null, \"passport_number\": null}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:27:08', '2026-05-21 10:27:08'),
(27, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 9, NULL, '{\"id\": 9, \"name\": \"Sanjay Mehta\", \"email\": \"sanjaycom2000@gmail.com\", \"phone\": \"7483827564\", \"avatar\": null, \"password\": \"$2y$12$VLEMH8ZiL3vQD9Wf4iZ7Du16fzO4gcWEo6kmunH/wrB9XLvlYB9t2\", \"is_active\": true, \"created_at\": \"2026-05-21 06:28:02\", \"updated_at\": \"2026-05-21 06:28:02\", \"passport_expiry\": null, \"passport_number\": null}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:28:02', '2026-05-21 10:28:02'),
(28, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 10, NULL, '{\"id\": 10, \"name\": \"Shreyansh Vasava\", \"email\": \"shreyanshvasava@efsouls.com\", \"phone\": \"7483827565\", \"avatar\": null, \"password\": \"$2y$12$OOF61ux0jXwytwN2n410Q.6di1070tlVMD3J/EkNx34b3gWRInIK6\", \"is_active\": true, \"created_at\": \"2026-05-21 06:30:25\", \"updated_at\": \"2026-05-21 06:30:25\", \"passport_expiry\": null, \"passport_number\": null}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:30:25', '2026-05-21 10:30:25'),
(29, 1, 'Admin', 'created', 'App\\Models\\School', 5, NULL, '{\"id\": 5, \"code\": \"65\", \"logo\": null, \"name\": \"school4\", \"email\": null, \"phone\": \"9887965462\", \"address\": \"surat\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-05-21 06:46:24\", \"updated_at\": \"2026-05-21 06:46:24\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:46:24', '2026-05-21 10:46:24'),
(30, 1, 'Admin', 'created', 'App\\Models\\User', 11, NULL, '{\"id\": 11, \"name\": \"Vishal\", \"email\": \"vishal@gmqail.com\", \"phone\": \"5465465123\", \"avatar\": null, \"password\": \"$2y$12$f8p2h4.6RbceSV.8ZRWode9H5UzU9MGATZrZ.qpNKthwfByU6vWcS\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-05-21 06:47:59\", \"updated_at\": \"2026-05-21 06:47:59\", \"passport_expiry\": null, \"passport_number\": null}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:47:59', '2026-05-21 10:47:59'),
(31, 1, 'Admin', 'created', 'App\\Models\\User', 12, NULL, '{\"id\": 12, \"name\": \"Mr. Raju\", \"email\": \"raju@gmail.com\", \"phone\": \"5441165544\", \"avatar\": null, \"password\": \"$2y$12$kf64aPu2LL1rS3GXcW2yd.5D3uh8OEx2V7AZMOMQ4fKQLFRzE244C\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 5, \"created_at\": \"2026-05-21 06:48:55\", \"updated_at\": \"2026-05-21 06:48:55\", \"passport_expiry\": null, \"passport_number\": null}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 10:48:55', '2026-05-21 10:48:55'),
(32, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 13, NULL, '{\"id\": 13, \"name\": \"Ayush Prajapati\", \"email\": \"ayushprajapati@efsouls.com\", \"phone\": \"8763453453\", \"avatar\": null, \"password\": \"$2y$12$TqohjZRFZNGzYcL.B1pvzOOID3ZaknyEcC3QFW.uWakK0yjyQdFn6\", \"is_active\": true, \"created_at\": \"2026-05-21 10:02:58\", \"updated_at\": \"2026-05-21 10:02:58\", \"passport_expiry\": null, \"passport_number\": null}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 14:02:58', '2026-05-21 14:02:58'),
(33, NULL, 'Ayush Prajapati', 'created', 'App\\Models\\School', 6, NULL, '{\"id\": 6, \"code\": \"084\", \"logo\": null, \"name\": \"rngpit\", \"email\": null, \"phone\": \"1236547789\", \"address\": \"tajpore\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-05-21 10:19:38\", \"updated_at\": \"2026-05-21 10:19:38\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-21 14:19:38', '2026-05-21 14:19:38'),
(34, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 13, '{\"institute\": \"school\"}', '{\"institute\": \"both\"}', '117.98.153.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 14:26:15', '2026-05-21 14:26:15'),
(35, NULL, 'SuperAdmin 2', 'created', 'App\\Models\\User', 14, NULL, '{\"id\": 14, \"name\": \"Jajnan\", \"email\": \"vayine1613@marineso.com\", \"phone\": \"6666666666\", \"avatar\": null, \"password\": \"$2y$12$xOZcV9PraMvZbAp6Bbaf7Od5LQUIu4L2eN0lWwOra86.tbYh55QGu\", \"is_active\": true, \"created_at\": \"2026-05-21 11:04:48\", \"updated_at\": \"2026-05-21 11:04:48\", \"passport_expiry\": null, \"passport_number\": null}', '152.58.25.187', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Mobile Safari/537.36', '2026-05-21 15:04:48', '2026-05-21 15:04:48'),
(36, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\User', 15, NULL, '{\"id\": 15, \"name\": \"test faculty \", \"email\": \"kalilinux78610@gmail.com\", \"phone\": \"7418529634\", \"avatar\": null, \"password\": \"$2y$12$2fRndvIoFzXXJKWOaGYXgejKCe3LIsSruERRfI5PDUM.69zjii7gy\", \"institute\": \"college\", \"is_active\": true, \"school_id\": 3, \"created_at\": \"2026-05-23 03:58:18\", \"updated_at\": \"2026-05-23 03:58:18\", \"passport_expiry\": null, \"passport_number\": null}', '152.59.0.161', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-23 07:58:18', '2026-05-23 07:58:18'),
(37, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\User', 16, NULL, '{\"id\": 16, \"name\": \"admin test \", \"email\": \"sngpp72@gmail.com\", \"phone\": \"7894561233\", \"avatar\": null, \"password\": \"$2y$12$nSzpprgOPjXx7X8A.e5.WeCpOmHBhONskm9.Ye8uFq2rVypT8fmtW\", \"is_active\": true, \"created_at\": \"2026-05-23 05:36:45\", \"updated_at\": \"2026-05-23 05:36:45\", \"passport_expiry\": null, \"passport_number\": null}', '152.59.0.131', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-23 09:36:45', '2026-05-23 09:36:45'),
(38, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\Module', 1, '{\"mcq_enabled\": \"0\", \"mcq_shuffle\": \"0\", \"is_sequential\": \"1\", \"provide_completion_certificate\": \"0\", \"provide_participation_certificate\": \"1\"}', '{\"mcq_enabled\": false, \"mcq_shuffle\": false, \"is_sequential\": true, \"provide_completion_certificate\": false, \"provide_participation_certificate\": true}', '152.59.0.131', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-23 09:44:09', '2026-05-23 09:44:09'),
(39, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\Module', 2, NULL, '{\"id\": 2, \"type\": \"report_upload\", \"order\": 1, \"title\": \"Capture Picture \", \"course_id\": 1, \"created_at\": \"2026-05-23 05:44:09\", \"updated_at\": \"2026-05-23 05:44:09\", \"mcq_enabled\": false, \"mcq_shuffle\": false, \"is_sequential\": true, \"duration_hours\": null, \"mcq_max_attempts\": null, \"mcq_pass_percent\": null, \"mcq_show_answers\": \"after_attempts\", \"reminder_days_before\": 3, \"mcq_time_limit_minutes\": null, \"provide_completion_certificate\": false}', '152.59.0.131', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-23 09:44:09', '2026-05-23 09:44:09'),
(40, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\Course', 1, '{\"cover_image\": null, \"course_details_pdf\": null}', '{\"cover_image\": \"courses/01KS9NSHE6CK3WP8K5H7WC3XDH.jpg\", \"course_details_pdf\": \"courses/details/01KS9NSHE3S85G49NCPP48GY4X.pdf\"}', '152.59.0.131', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-23 09:44:09', '2026-05-23 09:44:09'),
(41, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\Notice', 3, NULL, '{\"id\": 3, \"body\": \"Join us for the GTTP India Annual Conference on Tourism & Heritage. Registration closes on April 15th. All coordinators and faculty must attend.\", \"type\": \"event\", \"title\": \"Annual Conference 2024\", \"institute\": \"college\", \"send_push\": false, \"created_at\": \"2026-05-23 06:05:04\", \"created_by\": 10, \"expires_at\": \"2026-05-30 13:36:56\", \"publish_at\": \"2026-05-23 11:34:49\", \"school_ids\": \"[3,4]\", \"updated_at\": \"2026-05-23 06:05:04\", \"target_program\": \"B. Tech\", \"target_audience\": \"all\", \"target_semester\": null, \"target_department\": \"Information Technology\"}', '152.59.0.131', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-23 10:05:04', '2026-05-23 10:05:04'),
(42, 8, 'Shweta Mishra', 'updated', 'App\\Models\\User', 8, '{\"email\": \"Shwetamishra82@gmail.com\", \"phone\": \"4578327848\", \"institute\": \"school\"}', '{\"email\": \"shwetamishra82@gmail.com\", \"phone\": \"9998968451\", \"institute\": \"both\"}', '171.61.162.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-23 13:59:35', '2026-05-23 13:59:35'),
(43, 8, 'Shweta Mishra', 'updated', 'App\\Models\\User', 9, '{\"phone\": \"7483827564\"}', '{\"phone\": \"9824344920\"}', '171.61.162.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-23 14:00:22', '2026-05-23 14:00:22'),
(44, 8, 'Shweta Mishra', 'created', 'App\\Models\\School', 7, NULL, '{\"id\": 7, \"code\": \"1416\", \"logo\": \"school-logos/01KSA5APG0571DZD2A1VS88EY0.jpg\", \"name\": \"COUNTRYSIDE INTERNATIONAL SCHOOL\", \"email\": \"ciscompdept@gmail.com\", \"phone\": \"7096670000\", \"address\": \"Near Bhesan Railway Crossing, CIS Barbodhan Road, Opp. Segvachhama Bus Stop, SURAT - 395005 - GUJARAT - INDIA\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-05-23 10:15:40\", \"updated_at\": \"2026-05-23 10:15:40\"}', '171.61.162.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-23 14:15:40', '2026-05-23 14:15:40'),
(45, 8, 'Shweta Mishra', 'created', 'App\\Models\\User', 17, NULL, '{\"id\": 17, \"name\": \"Sheetal Mukherji\", \"email\": \"ciseducatorshwetamishra@gmail.com\", \"phone\": \"7016112379\", \"avatar\": null, \"password\": \"$2y$12$4dqJ92L1sfVn9AgSgyuiUexxax23I4.BnmQYWg6I2R6pLIkb2IRfy\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 7, \"created_at\": \"2026-05-23 10:21:31\", \"updated_at\": \"2026-05-23 10:21:31\", \"passport_expiry\": null, \"passport_number\": null}', '171.61.162.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-23 14:21:31', '2026-05-23 14:21:31'),
(46, 8, 'Shweta Mishra', 'created', 'App\\Models\\User', 18, NULL, '{\"id\": 18, \"name\": \"Zubin Master\", \"email\": \"zubinrmaster@gmail.com\", \"phone\": \"9898178781\", \"avatar\": null, \"password\": \"$2y$12$I/5FMw3EdZeRH7sxV85yLu44wTBcL7L6cJ44DZqbL.WoQ0EOGM1c2\", \"institute\": \"both\", \"is_active\": true, \"created_at\": \"2026-05-23 10:22:51\", \"updated_at\": \"2026-05-23 10:22:51\", \"passport_expiry\": null, \"passport_number\": null}', '171.61.162.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-23 14:22:51', '2026-05-23 14:22:51'),
(47, 8, 'Shweta Mishra', 'created', 'App\\Models\\User', 19, NULL, '{\"id\": 19, \"name\": \"Dr. Manisha Vyas\", \"email\": \"Iamdrmanisha.vyas@gmail.com\", \"phone\": \"9879011399\", \"avatar\": null, \"password\": \"$2y$12$37.Y4P3aJrPZPrJDwhRGBOGonphl1xaNB/dwAWw51yBvv2h8UXZMC\", \"institute\": \"both\", \"is_active\": true, \"created_at\": \"2026-05-23 10:28:27\", \"updated_at\": \"2026-05-23 10:28:27\", \"passport_expiry\": null, \"passport_number\": null}', '171.61.162.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-23 14:28:27', '2026-05-23 14:28:27'),
(48, 8, 'Shweta Mishra', 'updated', 'App\\Models\\User', 18, '{\"name\": \"Zubin Master\"}', '{\"name\": \"Dr. Zubin Master\"}', '171.61.162.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-23 14:29:35', '2026-05-23 14:29:35'),
(49, 8, 'Shweta Mishra', 'created', 'App\\Models\\Notice', 4, NULL, '{\"id\": 4, \"body\": \"testing push notification\", \"type\": \"announcement\", \"title\": \"Test1\", \"institute\": \"school\", \"send_push\": true, \"created_at\": \"2026-05-23 10:35:55\", \"created_by\": 8, \"expires_at\": \"2026-05-23 16:04:15\", \"publish_at\": null, \"school_ids\": \"[7]\", \"updated_at\": \"2026-05-23 10:35:55\", \"target_class\": null, \"target_section\": null, \"target_audience\": \"all\"}', '171.61.162.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-23 14:35:55', '2026-05-23 14:35:55'),
(50, 8, 'Shweta Mishra', 'updated', 'App\\Models\\Notice', 4, '{\"send_push\": true, \"expires_at\": \"2026-05-23T16:04:15.000000Z\", \"publish_at\": null}', '{\"send_push\": false, \"expires_at\": \"2026-05-23 16:04:30\", \"publish_at\": \"2026-05-23 16:04:07\"}', '171.61.162.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-23 14:37:37', '2026-05-23 14:37:37'),
(51, NULL, 'SuperAdmin 2', 'updated', 'App\\Models\\User', 2, '{\"phone\": null}', '{\"phone\": \"3333333333\"}', '182.76.147.114', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Mobile Safari/537.36', '2026-05-23 16:30:11', '2026-05-23 16:30:11'),
(52, NULL, 'SuperAdmin 2', 'created', 'App\\Models\\School', 8, NULL, '{\"id\": 8, \"code\": \"00\", \"logo\": null, \"name\": \"Jajnan\", \"email\": null, \"phone\": \"6666666666\", \"address\": \"Surat\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-05-23 12:32:30\", \"updated_at\": \"2026-05-23 12:32:30\"}', '182.76.147.114', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Mobile Safari/537.36', '2026-05-23 16:32:30', '2026-05-23 16:32:30'),
(53, NULL, 'SuperAdmin 2', 'deleted', 'App\\Models\\User', 2, '{\"id\": \"2\", \"name\": \"SuperAdmin 2\", \"email\": \"muffadalbodgam@efsouls.com\", \"phone\": \"3333333333\", \"avatar\": null, \"password\": \"$2y$12$jj3mR2eQkmaSUqWmlILkU.IAs8ZukpLAAT.SsWkGEDzt7QEhs/Q/2\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": null, \"created_at\": \"2026-05-21 05:54:10\", \"deleted_at\": \"2026-05-23 12:36:12\", \"role_level\": \"0\", \"updated_at\": \"2026-05-23 12:36:12\", \"remember_token\": null, \"passport_expiry\": null, \"passport_number\": null, \"email_verified_at\": null}', NULL, '182.76.147.114', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Mobile Safari/537.36', '2026-05-23 16:36:12', '2026-05-23 16:36:12'),
(54, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\User', 20, NULL, '{\"id\": 20, \"name\": \"Muffadalbodgam\", \"email\": \"mbodgam53@gmail.com\", \"phone\": \"0000000000\", \"avatar\": null, \"password\": \"$2y$12$4.LEOV722b5PZfiahYbPHeLg14yfok6sZeEi.IJL6dGJfWYxTc0DG\", \"is_active\": true, \"created_at\": \"2026-05-23 13:28:10\", \"updated_at\": \"2026-05-23 13:28:10\", \"passport_expiry\": null, \"passport_number\": null}', '152.59.3.35', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_5_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/145.0.7632.55 Mobile/15E148 Safari/604.1', '2026-05-23 17:28:10', '2026-05-23 17:28:10'),
(55, NULL, 'Superadmin', 'updated', 'App\\Models\\User', 10, '{\"password\": \"$2y$12$OOF61ux0jXwytwN2n410Q.6di1070tlVMD3J/EkNx34b3gWRInIK6\"}', '{\"password\": \"$2y$12$7Ac6Qy5MYcewFrz8fOH1T.0lxBUk9qLpEI8UamakBnoDW87WLDpd6\"}', '152.59.2.84', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-24 07:29:23', '2026-05-24 07:29:23'),
(56, NULL, 'Superadmin', 'updated', 'App\\Models\\User', 20, '{\"password\": \"$2y$12$4.LEOV722b5PZfiahYbPHeLg14yfok6sZeEi.IJL6dGJfWYxTc0DG\", \"remember_token\": null}', '{\"password\": \"$2y$12$6q.Ao/FolOsSNn/5332lt.em0Ce0vs76V283NYvkX67yEfUkvQHFW\", \"remember_token\": \"3W3Y63lAHQQvYHRggnmSP9nKyHVAWkyptxgAivarOF6pLFBSfY1U23Rf5SEp\"}', '152.59.0.31', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Mobile Safari/537.36', '2026-05-25 04:23:01', '2026-05-25 04:23:01'),
(57, 20, 'Muffadalbodgam', 'deleted', 'App\\Models\\User', 4, '{\"id\": \"4\", \"name\": \"scl stu1\", \"email\": \"sclstu1@gmail.com\", \"phone\": null, \"avatar\": null, \"password\": \"$2y$12$HiZEScGtspTe46D8UDMd5.Kci/KLsPSXBsO4QzuWjTCEFOqIeDefq\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"1\", \"created_at\": \"2026-05-21 06:07:51\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-21 06:07:51\", \"remember_token\": null, \"passport_expiry\": null, \"passport_number\": \"A1234567\", \"email_verified_at\": null}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-27 11:09:00', '2026-05-27 11:09:00'),
(58, 20, 'Muffadalbodgam', 'deleted', 'App\\Models\\User', 5, '{\"id\": \"5\", \"name\": \"clg stu1\", \"email\": \"clgstu1@gmail.com\", \"phone\": null, \"avatar\": null, \"password\": \"$2y$12$CPlXe3ia5/elGrhsl2f1wujE8KhVGk1PqLNiHp3g1UeehniNs9M1.\", \"institute\": \"college\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"3\", \"created_at\": \"2026-05-21 06:09:01\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-21 06:09:01\", \"remember_token\": null, \"passport_expiry\": null, \"passport_number\": \"A1234569\", \"email_verified_at\": null}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-27 11:09:05', '2026-05-27 11:09:05'),
(59, NULL, 'Ayush Prajapati', 'deleted', 'App\\Models\\User', 24, '{\"id\": \"24\", \"name\": \"RB\", \"email\": \"it.230843116001@gmail.com\", \"phone\": null, \"avatar\": null, \"password\": \"$2y$12$gk/gDAHt0s8RD32dPNOx.ua2H5hTYofoZZCQadycXW1oyIJjEpqa2\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"2\", \"created_at\": \"2026-05-27 06:49:21\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-27 06:49:21\", \"remember_token\": null, \"passport_expiry\": null, \"passport_number\": \"456123789654123322222222222222\", \"email_verified_at\": null}', NULL, '49.43.33.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-05-27 11:30:25', '2026-05-27 11:30:25'),
(60, NULL, 'Ayush Prajapati', 'deleted', 'App\\Models\\User', 23, '{\"id\": \"23\", \"name\": \"AP\", \"email\": \"it.230843116013@gmail.com\", \"phone\": null, \"avatar\": null, \"password\": \"$2y$12$sMmrdL.XMTVRs9XqoDGhNeKy9tPLftlaXjwhw1iwp2ZkPjsY0V11K\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"2\", \"created_at\": \"2026-05-27 06:41:48\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-27 06:41:48\", \"remember_token\": null, \"passport_expiry\": \"2026-05-27\", \"passport_number\": \"777777777777777777777777777777\", \"email_verified_at\": null}', NULL, '49.43.33.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-05-27 11:30:31', '2026-05-27 11:30:31'),
(61, NULL, 'Ayush Prajapati', 'deleted', 'App\\Models\\User', 22, '{\"id\": \"22\", \"name\": \"Ayush Prajapati\", \"email\": \"designer.efsouls@gmail.com\", \"phone\": null, \"avatar\": null, \"password\": \"$2y$12$LDVVaPirZMQogNQqbw22guwYC6IgWYQoY818AMt9uMNCCEdP22DGy\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"2\", \"created_at\": \"2026-05-27 06:37:12\", \"deleted_at\": \"2026-05-27 06:39:23\", \"role_level\": \"0\", \"updated_at\": \"2026-05-27 06:39:23\", \"remember_token\": null, \"passport_expiry\": \"2026-08-27\", \"passport_number\": \"A1234555\", \"email_verified_at\": null}', NULL, '49.43.33.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-05-27 11:30:38', '2026-05-27 11:30:38'),
(62, NULL, 'Ayush Prajapati', 'created', 'App\\Models\\User', 25, NULL, '{\"id\": 25, \"name\": \"Ayush admin\", \"email\": \"designer.efsouls@gmail.com\", \"phone\": \"7896542585\", \"avatar\": null, \"password\": \"$2y$12$VBO5ziqzz/.dqswM552dpOQfSCNsKE3FabOTCTZluOU3nBb9rd5O6\", \"is_active\": true, \"created_at\": \"2026-05-27 07:31:03\", \"updated_at\": \"2026-05-27 07:31:03\", \"passport_expiry\": null, \"passport_number\": null}', '49.43.33.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-05-27 11:31:03', '2026-05-27 11:31:03'),
(63, 20, 'Muffadalbodgam', 'created', 'App\\Models\\User', 26, NULL, '{\"id\": 26, \"name\": \"rahul\", \"email\": \"rahdul@gmail.com\", \"password\": \"$2y$12$0QkzjxL1oleH1AhcSw8TbubvCZoIwf9CrWxgL2F4.ZuoYiSyymx3.\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 2, \"created_at\": \"2026-05-27 07:45:45\", \"updated_at\": \"2026-05-27 07:45:45\", \"passport_expiry\": null, \"passport_number\": \"22\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-27 11:45:45', '2026-05-27 11:45:45'),
(64, 20, 'Muffadalbodgam', 'deleted', 'App\\Models\\User', 21, '{\"id\": \"21\", \"name\": \"rahul\", \"email\": \"rahul@gmail.com\", \"phone\": null, \"avatar\": null, \"password\": \"$2y$12$yBoOScozXFuV1l4fVk0XweQzJubaum7OGBSCfd90dXzAgWgQoSgU.\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"2\", \"created_at\": \"2026-05-27 06:22:54\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-27 06:22:54\", \"remember_token\": null, \"passport_expiry\": null, \"passport_number\": \"5222\", \"email_verified_at\": null}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-27 11:46:09', '2026-05-27 11:46:09'),
(65, NULL, 'Ayush Prajapati', 'deleted', 'App\\Models\\User', 25, '{\"id\": \"25\", \"name\": \"Ayush admin\", \"email\": \"designer.efsouls@gmail.com\", \"phone\": \"7896542585\", \"avatar\": null, \"password\": \"$2y$12$VBO5ziqzz/.dqswM552dpOQfSCNsKE3FabOTCTZluOU3nBb9rd5O6\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": null, \"created_at\": \"2026-05-27 07:31:03\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-27 07:31:03\", \"remember_token\": null, \"passport_expiry\": null, \"passport_number\": null, \"email_verified_at\": null}', NULL, '49.43.33.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-05-27 12:35:37', '2026-05-27 12:35:37'),
(66, 8, 'Shweta Mishra', 'created', 'App\\Models\\User', 27, NULL, '{\"id\": 27, \"name\": \"Dr. Sanjay Mehta\", \"email\": \"sanjaykom2000@gmail.com\", \"phone\": \"9824344920\", \"avatar\": null, \"password\": \"$2y$12$hID8hGZg2skLAiYeBPFFNu0f7UZV1rl2vfa4WISkb9md.LE/uYv/q\", \"is_active\": true, \"created_at\": \"2026-05-27 15:23:19\", \"updated_at\": \"2026-05-27 15:23:19\", \"passport_expiry\": null, \"passport_number\": null}', '171.61.161.47', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-27 19:23:20', '2026-05-27 19:23:20'),
(67, 8, 'Shweta Mishra', 'created', 'App\\Models\\User', 28, NULL, '{\"id\": 28, \"name\": \"Ms. Sheela Menon\", \"email\": \"menonsheelajp@gmail.com\", \"phone\": \"9825138755\", \"avatar\": null, \"password\": \"$2y$12$dYFdUvQAuQlTp4tKrk1jYOgCohAHGmfhZmWtEY7JxjCCwA73N1di2\", \"institute\": \"both\", \"is_active\": true, \"created_at\": \"2026-05-27 15:26:37\", \"updated_at\": \"2026-05-27 15:26:37\", \"passport_expiry\": null, \"passport_number\": null}', '171.61.161.47', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-27 19:26:37', '2026-05-27 19:26:37'),
(68, 8, 'Shweta Mishra', 'created', 'App\\Models\\User', 29, NULL, '{\"id\": 29, \"name\": \"Ms. Priti Desai\", \"email\": \"priti.b.desai14@gmail.com\", \"phone\": \"9898598765\", \"avatar\": null, \"password\": \"$2y$12$sOiH8e38/ShJ0x0UjiKyeO0dlgKRtjyh6lpu4lHjOheOKXbr3TDRm\", \"institute\": \"both\", \"is_active\": true, \"created_at\": \"2026-05-27 15:28:06\", \"updated_at\": \"2026-05-27 15:28:06\", \"passport_expiry\": null, \"passport_number\": null}', '171.61.161.47', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-27 19:28:06', '2026-05-27 19:28:06'),
(69, 8, 'Shweta Mishra', 'created', 'App\\Models\\User', 30, NULL, '{\"id\": 30, \"name\": \"SM\", \"email\": \"shweta_ynr2003@yahoo.co.in\", \"password\": \"$2y$12$csuo0HwN.X3kLCp3p7FnreHUTbnDDdySSnUDZyYJONXpUp.pBXf/K\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 7, \"created_at\": \"2026-05-27 15:37:24\", \"updated_at\": \"2026-05-27 15:37:24\", \"passport_expiry\": null, \"passport_number\": \"12345678\"}', '171.61.161.47', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-27 19:37:24', '2026-05-27 19:37:24'),
(70, NULL, 'Ayush Prajapati', 'created', 'App\\Models\\User', 31, NULL, '{\"id\": 31, \"name\": \"EFSOULS\", \"email\": \"designer.efsouls@gmail.com\", \"phone\": \"8567458596\", \"avatar\": null, \"password\": \"$2y$12$l6NjMhyqLwejFqai9EVRwOfiE9DMl5vyXIp/0u.hR5NkAPiEulVf6\", \"is_active\": true, \"created_at\": \"2026-05-28 03:28:56\", \"updated_at\": \"2026-05-28 03:28:56\", \"passport_expiry\": null, \"passport_number\": null}', '49.43.33.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-05-28 07:28:56', '2026-05-28 07:28:56'),
(72, 20, 'Muffadalbodgam', 'deleted', 'App\\Models\\User', 7, '{\"id\": \"7\", \"name\": \"fac2\", \"email\": \"fac2@gmail.com\", \"phone\": null, \"avatar\": null, \"password\": \"$2y$12$seyWQ1Q1eBlPVH3y/XQbMOwDPzG.9Vxwhw.XH4CQWmjxH1yBGrhii\", \"institute\": \"college\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"3\", \"created_at\": \"2026-05-21 06:11:45\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-21 06:11:45\", \"remember_token\": null, \"passport_expiry\": null, \"passport_number\": \"A1234579\", \"email_verified_at\": null}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-28 08:02:13', '2026-05-28 08:02:13'),
(73, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 32, NULL, '{\"id\": 32, \"name\": \"stu1\", \"email\": \"stu1@gmail.com\", \"password\": \"$2y$12$PrirP1q/WUg6B.znUV0W9uXp4YqWCBi0vmDx4iaWx2L5uU6dmizxW\", \"institute\": \"college\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 3, \"created_at\": \"2026-05-28 05:54:46\", \"updated_at\": \"2026-05-28 05:54:46\", \"passport_expiry\": \"2060-09-09 00:00:00\", \"passport_number\": \"987654321011111111111111111111\"}', '49.36.124.81', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-28 09:54:46', '2026-05-28 09:54:46'),
(74, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 29, '{\"institute\": \"both\"}', '{\"institute\": \"school\"}', '49.36.124.81', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-28 10:21:18', '2026-05-28 10:21:18'),
(75, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 33, NULL, '{\"id\": 33, \"name\": \"stu5\", \"email\": \"stu5@gmail.com\", \"password\": \"$2y$12$RsMHIy4iul8v6TxUjhulHewVNrS.sWSDzzU63XoquVErMMvl5L3H2\", \"institute\": \"college\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 14, \"created_at\": \"2026-05-28 06:33:35\", \"updated_at\": \"2026-05-28 06:33:35\", \"passport_expiry\": \"2060-09-09 00:00:00\", \"passport_number\": \"passportnum\"}', '49.36.124.81', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-28 10:33:35', '2026-05-28 10:33:35'),
(76, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 32, '{\"school_id\": \"3\", \"passport_number\": \"987654321011111111111111111111\"}', '{\"school_id\": 14, \"passport_number\": \"-9876543210111111111111111111\"}', '49.36.124.81', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-28 10:35:04', '2026-05-28 10:35:04'),
(77, NULL, NULL, 'updated', 'App\\Models\\User', 15, '{\"password\": \"$2y$12$2fRndvIoFzXXJKWOaGYXgejKCe3LIsSruERRfI5PDUM.69zjii7gy\"}', '{\"password\": \"$2y$12$g2SZGld.AwQvtAOZwrlqEe67GHRaWzIlWjDl9gMUWNwhHjm0ntQSK\"}', '152.59.4.223', 'Dart/3.12 (dart:io)', '2026-05-28 11:04:32', '2026-05-28 11:04:32'),
(78, 20, 'Muffadalbodgam', 'deleted', 'App\\Models\\User', 26, '{\"id\": \"26\", \"name\": \"rahul\", \"email\": \"rahdul@gmail.com\", \"phone\": null, \"avatar\": null, \"password\": \"$2y$12$0QkzjxL1oleH1AhcSw8TbubvCZoIwf9CrWxgL2F4.ZuoYiSyymx3.\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"2\", \"created_at\": \"2026-05-27 07:45:45\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-27 07:45:45\", \"remember_token\": null, \"passport_expiry\": null, \"passport_number\": \"22\", \"email_verified_at\": null}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-28 13:31:44', '2026-05-28 13:31:44'),
(79, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\User', 34, NULL, '{\"id\": 34, \"name\": \"Vasava Shreyansh\", \"email\": \"vasavashreyansh999@gmail.com\", \"password\": \"$2y$12$Q16GzKCEDiYS4mZlWEzVpe1tLpg5nHnbdJ4ypTKadxiuANjlx7gBS\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 7, \"created_at\": \"2026-05-29 08:04:04\", \"updated_at\": \"2026-05-29 08:04:04\", \"passport_expiry\": \"2026-07-11 00:00:00\", \"passport_number\": \"7845192\"}', '152.59.2.113', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-29 12:04:04', '2026-05-29 12:04:04'),
(80, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 35, NULL, '{\"id\": 35, \"name\": \"NC1\", \"email\": \"NC1@gmail.com\", \"phone\": \"1236547890\", \"avatar\": null, \"password\": \"$2y$12$P9SxC/fmeX/V7wRt8rF8NOQCSgSW2d.arMzPTd/9NEBIYmyAK6QSC\", \"institute\": \"both\", \"is_active\": true, \"created_at\": \"2026-05-30 02:57:55\", \"updated_at\": \"2026-05-30 02:57:55\", \"passport_expiry\": null, \"passport_number\": null}', '49.36.124.85', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 06:57:55', '2026-05-30 06:57:55'),
(81, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 36, NULL, '{\"id\": 36, \"name\": \"Testing\", \"email\": \"rutubhatt@efsouls.com\", \"phone\": \"2348765901\", \"avatar\": null, \"password\": \"$2y$12$k9KnLU6pZ6W3FTlx5TYsAOmncJgQHV5E57n/Bi12uX4Zp2ys0NVwy\", \"is_active\": true, \"created_at\": \"2026-05-30 03:37:35\", \"updated_at\": \"2026-05-30 03:37:35\", \"passport_expiry\": null, \"passport_number\": null}', '49.36.124.85', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 07:37:35', '2026-05-30 07:37:35');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `event`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(82, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 3, '{\"avatar\": null}', '{\"avatar\": \"user-avatars/01KSVFBWS3KJHT2X5DSWYKJ0F5.png\"}', '49.36.124.85', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 07:38:10', '2026-05-30 07:38:10'),
(83, NULL, NULL, 'updated', 'App\\Models\\User', 34, '{\"password\": \"$2y$12$Q16GzKCEDiYS4mZlWEzVpe1tLpg5nHnbdJ4ypTKadxiuANjlx7gBS\"}', '{\"password\": \"$2y$12$Z5wPTgtw7mQxQ49vjpImduhTw.2Bbb4qErd1pumYSP4w2KS9A6yhe\"}', '152.59.3.90', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 08:09:53', '2026-05-30 08:09:53'),
(84, 36, 'Testing', 'deleted', 'App\\Models\\User', 13, '{\"id\": \"13\", \"name\": \"Ayush Prajapati\", \"email\": \"ayushprajapati@efsouls.com\", \"phone\": \"8763453453\", \"avatar\": null, \"password\": \"$2y$12$TqohjZRFZNGzYcL.B1pvzOOID3ZaknyEcC3QFW.uWakK0yjyQdFn6\", \"institute\": \"both\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": null, \"created_at\": \"2026-05-21 10:02:58\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-21 10:26:15\", \"remember_token\": null, \"passport_expiry\": null, \"passport_number\": null, \"email_verified_at\": null}', NULL, '49.36.124.85', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:43:41', '2026-05-30 09:43:41'),
(85, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 37, NULL, '{\"id\": 37, \"name\": \"Ayush Prajapati\", \"email\": \"ayushprajapati@efsouls.com\", \"phone\": \"9876234510\", \"avatar\": null, \"password\": \"$2y$12$VD46YDh0uU7tW9aGb/cw2.rXyx0v6QVKUpSOChCQE7xVyWbWIX0iC\", \"is_active\": true, \"created_at\": \"2026-05-30 05:44:23\", \"updated_at\": \"2026-05-30 05:44:23\", \"passport_expiry\": null, \"passport_number\": null}', '49.36.124.85', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:44:23', '2026-05-30 09:44:23'),
(86, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\SchoolClass', 5, '{\"name\": \"IT\", \"section\": \"A\", \"semester\": \"2nd\", \"school_id\": \"3\"}', '{\"name\": null, \"section\": null, \"semester\": 2, \"school_id\": 14}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 17:19:38', '2026-05-30 17:19:38'),
(87, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\User', 6, '{\"school_id\": \"1\"}', '{\"school_id\": 2}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 17:20:17', '2026-05-30 17:20:17'),
(88, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\Faculty', 1, '{\"section\": [\"A\", \"B\"], \"class_id\": [1, 2], \"school_id\": \"1\"}', '{\"section\": \"[\\\"B\\\"]\", \"class_id\": \"[2]\", \"school_id\": 2}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 17:20:17', '2026-05-30 17:20:17'),
(89, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\User', 34, '{\"phone\": null}', '{\"phone\": \"8320635489\"}', '152.59.3.49', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 17:55:16', '2026-05-30 17:55:16'),
(90, 20, 'Muffadalbodgam', 'created', 'App\\Models\\Course', 5, NULL, '{\"id\": 5, \"title\": \"Class 10 Mathematics\", \"status\": \"draft\", \"end_date\": \"2026-05-31\", \"created_at\": \"2026-05-30 14:06:29\", \"start_date\": \"2026-05-30\", \"updated_at\": \"2026-05-30 14:06:29\", \"cover_image\": null, \"description\": \"<p></p>\", \"enrollment_type\": \"open\", \"course_details_pdf\": null}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 18:06:29', '2026-05-30 18:06:29'),
(91, 20, 'Muffadalbodgam', 'deleted', 'App\\Models\\Course', 5, '{\"id\": \"5\", \"title\": \"Class 10 Mathematics\", \"status\": \"draft\", \"end_date\": \"2026-05-31\", \"school_id\": null, \"created_at\": \"2026-05-30 14:06:29\", \"deleted_at\": \"2026-05-30 14:06:41\", \"start_date\": \"2026-05-30\", \"updated_at\": \"2026-05-30 14:06:41\", \"cover_image\": null, \"description\": \"<p></p>\", \"total_hours\": null, \"enrollment_type\": \"open\", \"pass_percentage\": \"70\", \"course_details_pdf\": null}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 18:06:41', '2026-05-30 18:06:41'),
(92, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\User', 34, '{\"email\": \"vasavashreyansh999@gmail.com\"}', '{\"email\": \"vasavashreyansh1999@gmail.com\"}', '152.59.3.49', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 18:20:50', '2026-05-30 18:20:50'),
(93, 10, 'Shreyansh Vasava', 'deleted', 'App\\Models\\User', 34, '{\"id\": \"34\", \"name\": \"Vasava Shreyansh\", \"email\": \"vasavashreyansh1999@gmail.com\", \"phone\": \"8320635489\", \"avatar\": null, \"password\": \"$2y$12$Z5wPTgtw7mQxQ49vjpImduhTw.2Bbb4qErd1pumYSP4w2KS9A6yhe\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"7\", \"created_at\": \"2026-05-29 08:04:04\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-30 14:20:50\", \"remember_token\": null, \"passport_expiry\": \"2026-07-11\", \"passport_number\": \"7845192\", \"email_verified_at\": null}', NULL, '152.59.3.49', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 18:22:11', '2026-05-30 18:22:11'),
(94, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\User', 38, NULL, '{\"id\": 38, \"name\": \"TEST\", \"email\": \"vasavashreyansh999@gmail.com\", \"phone\": \"8320635489\", \"avatar\": null, \"password\": \"$2y$12$b7age42wvL5uWajiTOl9len3/LqiPp/z6tpfRT3oq34.x1qAorf/C\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 7, \"created_at\": \"2026-05-30 14:23:35\", \"updated_at\": \"2026-05-30 14:23:35\", \"passport_expiry\": \"2026-06-06 00:00:00\", \"passport_number\": \"1234567865\"}', '152.59.3.49', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 18:23:35', '2026-05-30 18:23:35'),
(95, NULL, NULL, 'updated', 'App\\Models\\User', 38, '{\"password\": \"$2y$12$b7age42wvL5uWajiTOl9len3/LqiPp/z6tpfRT3oq34.x1qAorf/C\"}', '{\"password\": \"$2y$12$cUqYOICQpsPl2TYqFn3euu6KKUM.N1VaZvD.k7S9xKGTRTc.pmV.G\"}', '152.59.1.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 11:56:24', '2026-05-31 11:56:24'),
(96, 10, 'Shreyansh Vasava', 'deleted', 'App\\Models\\User', 15, '{\"id\": \"15\", \"name\": \"test faculty \", \"email\": \"kalilinux78610@gmail.com\", \"phone\": \"7418529634\", \"avatar\": null, \"password\": \"$2y$12$g2SZGld.AwQvtAOZwrlqEe67GHRaWzIlWjDl9gMUWNwhHjm0ntQSK\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"7\", \"created_at\": \"2026-05-23 03:58:18\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-28 07:04:32\", \"remember_token\": null, \"passport_expiry\": null, \"passport_number\": null, \"email_verified_at\": null}', NULL, '152.59.1.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 12:03:11', '2026-05-31 12:03:11'),
(97, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\User', 39, NULL, '{\"id\": 39, \"name\": \"Vasava Shreyansh\", \"email\": \"kalilinux78610@gmail.com\", \"password\": \"$2y$12$SstPk3X6IfTijrIkwpVt5usi8zfiWKbqvaw3yBbWtySxRJlVLndJK\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 7, \"created_at\": \"2026-05-31 08:04:10\", \"updated_at\": \"2026-05-31 08:04:10\", \"passport_expiry\": \"2026-06-29 00:00:00\", \"passport_number\": \"5364165\"}', '152.59.1.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 12:04:10', '2026-05-31 12:04:10'),
(98, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\Student', 9, NULL, '{\"id\": 9, \"city\": \"Selamba\", \"image\": null, \"state\": \"Gujarat\", \"gender\": \"male\", \"section\": \"A\", \"user_id\": 39, \"class_id\": 8, \"institute\": \"school\", \"is_active\": true, \"school_id\": 7, \"created_at\": \"2026-05-31 08:04:10\", \"updated_at\": \"2026-05-31 08:04:10\", \"blood_group\": \"B+\", \"parent_name\": \"pratapbhai\", \"roll_number\": \"39\", \"date_of_birth\": \"2026-02-15 00:00:00\", \"parent_mobile\": \"08320635489\"}', '152.59.1.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 12:04:10', '2026-05-31 12:04:10'),
(99, 10, 'Shreyansh Vasava', 'deleted', 'App\\Models\\Student', 9, '{\"id\": \"9\", \"city\": \"Selamba\", \"image\": null, \"state\": \"Gujarat\", \"gender\": \"male\", \"address\": null, \"program\": null, \"section\": \"A\", \"user_id\": \"39\", \"class_id\": \"8\", \"semester\": null, \"institute\": \"school\", \"is_active\": \"1\", \"school_id\": \"7\", \"created_at\": \"2026-05-31 08:04:10\", \"department\": null, \"state_code\": null, \"updated_at\": \"2026-05-31 08:04:10\", \"blood_group\": \"B+\", \"parent_name\": \"pratapbhai\", \"roll_number\": \"39\", \"academic_year\": null, \"date_of_birth\": \"2026-02-15\", \"parent_mobile\": \"08320635489\", \"parent_user_id\": null}', NULL, '152.59.2.92', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 15:06:29', '2026-05-31 15:06:29'),
(100, 10, 'Shreyansh Vasava', 'deleted', 'App\\Models\\User', 39, '{\"id\": \"39\", \"name\": \"Vasava Shreyansh\", \"email\": \"kalilinux78610@gmail.com\", \"phone\": null, \"avatar\": null, \"password\": \"$2y$12$SstPk3X6IfTijrIkwpVt5usi8zfiWKbqvaw3yBbWtySxRJlVLndJK\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"7\", \"created_at\": \"2026-05-31 08:04:10\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-31 08:04:10\", \"remember_token\": null, \"passport_expiry\": \"2026-06-29\", \"passport_number\": \"5364165\", \"email_verified_at\": null}', NULL, '152.59.2.92', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 15:08:15', '2026-05-31 15:08:15'),
(101, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\User', 40, NULL, '{\"id\": 40, \"name\": \"Vasava Shreyansh\", \"email\": \"kalilinux78610@gmail.com\", \"password\": \"$2y$12$eAUghxVA4Jl1u4ZwHYmsXO2te8nscJTsCALcN6YONlRTRU7GhXjXG\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 7, \"created_at\": \"2026-05-31 11:09:19\", \"updated_at\": \"2026-05-31 11:09:19\", \"passport_expiry\": null, \"passport_number\": \"879465\"}', '152.59.2.92', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 15:09:19', '2026-05-31 15:09:19'),
(102, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\Faculty', 3, NULL, '{\"id\": 3, \"city\": \"Selamba\", \"image\": null, \"state\": \"Gujarat\", \"gender\": \"male\", \"address\": \"Gujarat\", \"section\": \"[\\\"A\\\"]\", \"user_id\": 40, \"class_id\": \"[8]\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 7, \"created_at\": \"2026-05-31 11:09:19\", \"updated_at\": \"2026-05-31 11:09:19\", \"blood_group\": \"AB+\", \"roll_number\": \"7894561230\", \"date_of_birth\": \"2026-03-01 00:00:00\"}', '152.59.2.92', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 15:09:19', '2026-05-31 15:09:19'),
(103, 3, 'Rutu Bhatt', 'deleted', 'App\\Models\\School', 4, '{\"id\": \"4\", \"code\": \"-3000\", \"logo\": null, \"name\": \"scl1\", \"email\": \"college2@gmail.com\", \"phone\": \"7483827565\", \"address\": \"surat, gujarat\", \"institute\": \"school\", \"is_active\": \"1\", \"created_at\": \"2026-05-21 06:04:21\", \"deleted_at\": \"2026-06-02 09:42:26\", \"updated_at\": \"2026-06-02 09:42:26\", \"national_coordinator_id\": \"35\"}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 13:42:26', '2026-06-02 13:42:26'),
(104, 3, 'Rutu Bhatt', 'created', 'App\\Models\\School', 15, NULL, '{\"id\": 15, \"code\": \"1\", \"logo\": null, \"name\": \"scl1\", \"email\": null, \"phone\": \"0192837475\", \"address\": \"Gujarat \", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-06-02 09:43:13\", \"updated_at\": \"2026-06-02 09:43:13\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 13:43:13', '2026-06-02 13:43:13'),
(105, 3, 'Rutu Bhatt', 'deleted', 'App\\Models\\School', 15, '{\"id\": \"15\", \"code\": \"1\", \"logo\": null, \"name\": \"scl1\", \"email\": null, \"phone\": \"0192837475\", \"address\": \"Gujarat \", \"institute\": \"school\", \"is_active\": \"1\", \"created_at\": \"2026-06-02 09:43:13\", \"deleted_at\": \"2026-06-02 09:43:33\", \"updated_at\": \"2026-06-02 09:43:33\", \"national_coordinator_id\": null}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 13:43:33', '2026-06-02 13:43:33'),
(106, 3, 'Rutu Bhatt', 'created', 'App\\Models\\SchoolClass', 10, NULL, '{\"id\": 10, \"name\": \"Class2\", \"program\": null, \"section\": \"B\", \"semester\": null, \"institute\": \"school\", \"school_id\": 2, \"created_at\": \"2026-06-02 10:32:52\", \"department\": null, \"updated_at\": \"2026-06-02 10:32:52\", \"academic_year\": \"2026-2027\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 14:32:52', '2026-06-02 14:32:52'),
(107, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 32, '{\"passport_number\": \"-9876543210111111111111111111\"}', '{\"passport_number\": \"9876543210111111111111111111\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 14:40:38', '2026-06-02 14:40:38'),
(108, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\Student', 6, '{\"roll_number\": \"-500\"}', '{\"roll_number\": \"5\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 14:40:38', '2026-06-02 14:40:38'),
(109, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 41, NULL, '{\"id\": 41, \"name\": \"stu1\", \"email\": \"stu2@gmail.com\", \"password\": \"$2y$12$HmWAMcih1LyxmWjTxUp1H.mtc3yWNHALst6D35ske23u3QaRkmIaS\", \"institute\": \"college\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 14, \"created_at\": \"2026-06-02 10:43:05\", \"updated_at\": \"2026-06-02 10:43:05\", \"passport_expiry\": null, \"passport_number\": null}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 14:43:05', '2026-06-02 14:43:05'),
(110, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Student', 10, NULL, '{\"id\": 10, \"city\": \"surat\", \"image\": null, \"state\": null, \"gender\": \"other\", \"program\": \"B. Tech\", \"user_id\": 41, \"semester\": \"1st\", \"institute\": \"college\", \"is_active\": true, \"school_id\": 14, \"created_at\": \"2026-06-02 10:43:05\", \"department\": \"Information Technology\", \"updated_at\": \"2026-06-02 10:43:05\", \"blood_group\": \"O-\", \"parent_name\": null, \"roll_number\": \"5\", \"date_of_birth\": \"2026-05-28 00:00:00\", \"parent_mobile\": null}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 14:43:05', '2026-06-02 14:43:05'),
(111, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 42, NULL, '{\"id\": 42, \"name\": \"fac1\", \"email\": \"fac2@gmail.com\", \"password\": \"$2y$12$3eHvSZkrHH0EX2oe.vszieXdQZiwRr.EqJkoZiYmJHTvZQ9m9YzYe\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 2, \"created_at\": \"2026-06-02 11:11:42\", \"updated_at\": \"2026-06-02 11:11:42\", \"passport_expiry\": null, \"passport_number\": null}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 15:11:42', '2026-06-02 15:11:42'),
(112, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Faculty', 4, NULL, '{\"id\": 4, \"city\": \"surat\", \"image\": null, \"state\": null, \"gender\": \"female\", \"address\": null, \"section\": \"[\\\"B\\\"]\", \"user_id\": 42, \"class_id\": \"[2]\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 2, \"created_at\": \"2026-06-02 11:11:42\", \"updated_at\": \"2026-06-02 11:11:42\", \"blood_group\": null, \"roll_number\": null, \"date_of_birth\": \"1985-06-05 00:00:00\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 15:11:42', '2026-06-02 15:11:42'),
(113, 20, 'Muffadalbodgam', 'deleted', 'App\\Models\\School', 10, '{\"id\": \"10\", \"code\": \"05\", \"logo\": null, \"name\": \"Building a highly scalable cloud application requires a deep understanding of microservices architecture, a robust continuous integration pipeline, secure data encryption protocols, and a reliable monitoring system to ensure maximum uptime for users.\", \"email\": null, \"phone\": \"0987654321\", \"address\": \"asdf\", \"institute\": \"school\", \"is_active\": \"1\", \"created_at\": \"2026-05-25 10:28:15\", \"deleted_at\": \"2026-05-25 10:28:31\", \"updated_at\": \"2026-05-25 10:28:31\", \"national_coordinator_id\": null}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 16:02:44', '2026-06-02 16:02:44'),
(114, 3, 'Rutu Bhatt', 'created', 'App\\Models\\School', 16, NULL, '{\"id\": 16, \"code\": \"2\", \"logo\": null, \"name\": \"clg2\", \"email\": null, \"phone\": \"0000000000\", \"address\": \"surat, gujarat\", \"institute\": \"college\", \"is_active\": true, \"created_at\": \"2026-06-02 14:25:00\", \"updated_at\": \"2026-06-02 14:25:00\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 18:25:00', '2026-06-02 18:25:00'),
(115, 3, 'Rutu Bhatt', 'deleted', 'App\\Models\\School', 16, '{\"id\": \"16\", \"code\": \"2\", \"logo\": null, \"name\": \"clg2\", \"email\": null, \"phone\": \"0000000000\", \"address\": \"surat, gujarat\", \"institute\": \"college\", \"is_active\": \"1\", \"created_at\": \"2026-06-02 14:25:00\", \"deleted_at\": null, \"updated_at\": \"2026-06-02 14:25:00\", \"national_coordinator_id\": null}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 18:25:11', '2026-06-02 18:25:11'),
(116, 3, 'Rutu Bhatt', 'created', 'App\\Models\\School', 17, NULL, '{\"id\": 17, \"code\": \"2\", \"logo\": null, \"name\": \"clg2\", \"email\": null, \"phone\": \"0000000000\", \"address\": \"surat, gujarat\", \"institute\": \"college\", \"is_active\": true, \"created_at\": \"2026-06-02 14:25:41\", \"updated_at\": \"2026-06-02 14:25:41\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 18:25:41', '2026-06-02 18:25:41'),
(117, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\School', 17, '{\"logo\": null}', '{\"logo\": \"school-logos/01KT3RRXPFBRTK7Z61SF8DZ9ED.jpg\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 18:26:30', '2026-06-02 18:26:30'),
(118, 3, 'Rutu Bhatt', 'deleted', 'App\\Models\\School', 17, '{\"id\": \"17\", \"code\": \"2\", \"logo\": \"school-logos/01KT3RRXPFBRTK7Z61SF8DZ9ED.jpg\", \"name\": \"clg2\", \"email\": null, \"phone\": \"0000000000\", \"address\": \"surat, gujarat\", \"institute\": \"college\", \"is_active\": \"1\", \"created_at\": \"2026-06-02 14:25:41\", \"deleted_at\": null, \"updated_at\": \"2026-06-02 14:26:30\", \"national_coordinator_id\": null}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 18:27:11', '2026-06-02 18:27:11'),
(119, 3, 'Rutu Bhatt', 'created', 'App\\Models\\SchoolClass', 11, NULL, '{\"id\": 11, \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": 1, \"institute\": \"college\", \"school_id\": 13, \"created_at\": \"2026-06-02 15:12:38\", \"department\": \"Information Technology\", \"updated_at\": \"2026-06-02 15:12:38\", \"academic_year\": \"2026-2027\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 19:12:38', '2026-06-02 19:12:38'),
(120, 3, 'Rutu Bhatt', 'created', 'App\\Models\\SchoolClass', 12, NULL, '{\"id\": 12, \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": 8, \"institute\": \"college\", \"school_id\": 13, \"created_at\": \"2026-06-02 15:27:07\", \"department\": \"Information Technology\", \"updated_at\": \"2026-06-02 15:27:07\", \"academic_year\": \"2026-2027\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 19:27:07', '2026-06-02 19:27:07'),
(121, 3, 'Rutu Bhatt', 'deleted', 'App\\Models\\SchoolClass', 12, '{\"id\": \"12\", \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": \"8\", \"institute\": \"college\", \"school_id\": \"13\", \"created_at\": \"2026-06-02 15:27:07\", \"department\": \"Information Technology\", \"updated_at\": \"2026-06-02 15:27:07\", \"academic_year\": \"2026-2027\"}', NULL, '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 19:27:45', '2026-06-02 19:27:45'),
(122, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\Student', 7, '{\"blood_group\": \"+1\", \"roll_number\": \"-500\", \"date_of_birth\": \"2060-09-08T18:30:00.000000Z\"}', '{\"blood_group\": \"A+\", \"roll_number\": \"50000000000000000000000000000000000000000000000000000000000000000000000\", \"date_of_birth\": \"2026-04-02 00:00:00\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 20:29:49', '2026-06-02 20:29:49'),
(123, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\Student', 7, '{\"roll_number\": \"50000000000000000000000000000000000000000000000000000000000000000000000\"}', '{\"roll_number\": \"50\"}', '122.161.0.68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 20:30:06', '2026-06-02 20:30:06'),
(124, 10, 'Shreyansh Vasava', 'deleted', 'App\\Models\\User', 38, '{\"id\": \"38\", \"name\": \"TEST\", \"email\": \"vasavashreyansh999@gmail.com\", \"phone\": \"8320635489\", \"avatar\": null, \"password\": \"$2y$12$cUqYOICQpsPl2TYqFn3euu6KKUM.N1VaZvD.k7S9xKGTRTc.pmV.G\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": \"7\", \"created_at\": \"2026-05-30 14:23:35\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-05-31 07:56:24\", \"remember_token\": null, \"passport_expiry\": \"2026-06-06\", \"passport_number\": \"1234567865\", \"email_verified_at\": null}', NULL, '152.59.3.175', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 20:44:02', '2026-06-02 20:44:02'),
(125, 10, 'Shreyansh Vasava', 'deleted', 'App\\Models\\Faculty', 3, '{\"id\": \"3\", \"city\": \"Selamba\", \"image\": null, \"state\": \"Gujarat\", \"gender\": \"male\", \"address\": \"Gujarat\", \"program\": null, \"section\": \"[\\\"A\\\"]\", \"user_id\": \"40\", \"class_id\": \"[8]\", \"semester\": null, \"institute\": \"school\", \"is_active\": \"1\", \"school_id\": \"7\", \"created_at\": \"2026-05-31 11:09:19\", \"department\": null, \"state_code\": null, \"updated_at\": \"2026-05-31 11:09:19\", \"blood_group\": \"AB+\", \"roll_number\": \"7894561230\", \"academic_year\": null, \"date_of_birth\": \"2026-03-01\", \"passport_expiry\": null, \"passport_number\": null}', NULL, '152.59.3.175', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 20:49:22', '2026-06-02 20:49:22'),
(126, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\User', 43, NULL, '{\"id\": 43, \"name\": \"Vasava Shreyansh\", \"email\": \"vasavashreyansh999@gmail.com\", \"password\": \"$2y$12$4vC2BXWF0BifFCNtHW1ZIuEELttYQq9lLFwFv5bYDOdlw/sN94DnG\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 7, \"created_at\": \"2026-06-02 16:50:22\", \"updated_at\": \"2026-06-02 16:50:22\", \"passport_expiry\": \"2026-06-09 00:00:00\", \"passport_number\": \"7845135\"}', '152.59.3.175', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 20:50:22', '2026-06-02 20:50:22'),
(127, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\Student', 11, NULL, '{\"id\": 11, \"city\": \"Selamba\", \"image\": null, \"state\": \"Gujarat\", \"gender\": \"male\", \"section\": \"A\", \"user_id\": 43, \"class_id\": 8, \"institute\": \"school\", \"is_active\": true, \"school_id\": 7, \"created_at\": \"2026-06-02 16:50:22\", \"updated_at\": \"2026-06-02 16:50:22\", \"blood_group\": \"B-\", \"parent_name\": \"pratapbhai\", \"roll_number\": null, \"date_of_birth\": \"2026-01-13 00:00:00\", \"parent_mobile\": \"08320635489\"}', '152.59.3.175', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-02 20:50:22', '2026-06-02 20:50:22'),
(128, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 44, NULL, '{\"id\": 44, \"name\": \"fac3\", \"email\": \"fac3@gmail.com\", \"password\": \"$2y$12$G53WHWZNrPxRH2wzWVFZa.JFqct66O12uFBdGwN0aBHU4LOcfiJZi\", \"institute\": \"college\", \"is_active\": true, \"school_id\": 13, \"created_at\": \"2026-06-03 11:02:41\", \"updated_at\": \"2026-06-03 11:02:41\", \"passport_expiry\": \"1111-11-11 00:00:00\", \"passport_number\": \"passportnum1\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-03 15:02:42', '2026-06-03 15:02:42'),
(129, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Faculty', 5, NULL, '{\"id\": 5, \"city\": \"surat\", \"image\": null, \"state\": null, \"gender\": \"male\", \"address\": null, \"program\": \"[\\\"B. Tech\\\"]\", \"user_id\": 44, \"semester\": \"[1]\", \"institute\": \"college\", \"is_active\": true, \"school_id\": 13, \"created_at\": \"2026-06-03 11:02:42\", \"department\": \"[\\\"Information Technology\\\"]\", \"updated_at\": \"2026-06-03 11:02:42\", \"blood_group\": null, \"roll_number\": \"-500\", \"date_of_birth\": \"1111-11-11 00:00:00\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-03 15:02:42', '2026-06-03 15:02:42'),
(130, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 44, '{\"passport_expiry\": \"1111-11-10T18:06:32.000000Z\"}', '{\"passport_expiry\": \"2027-06-03 00:00:00\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-03 15:08:31', '2026-06-03 15:08:31'),
(131, 3, 'Rutu Bhatt', 'deleted', 'App\\Models\\Course', 3, '{\"id\": \"3\", \"title\": \"Introduction to Travel & Tourism Passport to the World\", \"status\": \"published\", \"end_date\": \"2026-07-01\", \"created_at\": \"2026-05-27 16:07:02\", \"deleted_at\": \"2026-06-03 11:32:09\", \"start_date\": \"2026-05-27\", \"updated_at\": \"2026-06-03 11:32:09\", \"cover_image\": null, \"description\": \"<p></p>\", \"total_hours\": null, \"enrollment_type\": \"open\", \"pass_percentage\": \"70\", \"course_details_pdf\": null}', NULL, '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-03 15:32:09', '2026-06-03 15:32:09'),
(132, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Course', 6, NULL, '{\"id\": 6, \"title\": \"Introduction to the Travel & Tourism Industry: Passport to the World\", \"status\": \"draft\", \"end_date\": \"2027-02-22 00:00:00\", \"created_at\": \"2026-06-03 11:57:01\", \"start_date\": \"2026-06-10 00:00:00\", \"updated_at\": \"2026-06-03 11:57:01\", \"cover_image\": \"courses/01KT62KXZRTQ7AZSK4SGDHXBY7.jpg\", \"description\": \"<h2><strong>Understand the key points of the customer journey in travel</strong></h2><p>The travel and tourism sector contributes hundreds of millions of jobs to the global economy each year, and it’s likely to continue increasing.</p><p>On this eight-week course, you’ll explore the customer journey through the eight stages of travel. Each week you’ll focus on a new stage, looking at the various aspects involved from both a customer and business perspective, as well as the trends and possible careers in each industry sector.</p><h2><strong>Develop your understanding of the pre-travel sectors of the tourism industry</strong></h2><p>Not every trip or experience will require the traveller to go through each stage of travel, but when going to a new destination, it’s likely they will use all eight stages.</p><p>You’ll start by delving into finding a destination and making reservations. Alongside discussing the jobs and careers within each stage, you’ll look at how social media and reviews influence decision making and the research around how destinations can better ‘cope with success’.</p><h2><strong>Explore the accommodation and food sectors of the industry</strong></h2><p>The internet has reshaped the travel and tourism industry, especially accommodation. With sites like <a href=\\\"http://Booking.com\\\">Booking.com</a> and AirBnB, there is ample opportunity (and competition) for businesses.</p><p>You’ll learn about the different types of hotels, from independent to luxury, as well as the competition from non-hotels. Then you’ll delve into the food sector, exploring the best menus to offer tourists and why it’s difficult to find authentic meals.</p><h2><strong>Discover how travellers share their experiences and feedback in the modern world</strong></h2><p>Towards the end of this course, you’ll delve into the post-travel stages of the tourism industry. This section will guide you through how social media, blogs, and review sites like TripAdvisor have changed the way people share their experiences.</p>\", \"enrollment_type\": \"open\", \"course_details_pdf\": \"courses/details/01KT62KXZMBRZTKFZ2NCDHTP6W.pdf\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-03 15:57:01', '2026-06-03 15:57:01'),
(133, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\Student', 10, '{\"image\": null, \"roll_number\": \"5\"}', '{\"image\": \"temp-uploads/01KT649TR8DTQRP96E7XXF39EM.png\", \"roll_number\": \"55\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-03 16:26:27', '2026-06-03 16:26:27'),
(134, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 37, '{\"avatar\": null}', '{\"avatar\": \"user-avatars/01KT6DPCXQ4C50RCK8Q3C7JN9Z.png\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-03 19:10:36', '2026-06-03 19:10:36'),
(135, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\School', 14, '{\"code\": null}', '{\"code\": \"5\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-03 19:13:08', '2026-06-03 19:13:08'),
(136, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\Student', 6, '{\"image\": null}', '{\"image\": \"\\\"temp-uploads\\\\/01KT6M2WWMYRMPN7CDHM2F57VR.png\\\"\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-03 21:02:17', '2026-06-03 21:02:17'),
(137, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\Course', 6, '{\"status\": \"draft\"}', '{\"status\": \"published\"}', '152.59.1.117', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_5_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/145.0.7632.55 Mobile/15E148 Safari/604.1', '2026-06-03 23:37:39', '2026-06-03 23:37:39'),
(138, 3, 'Rutu Bhatt', 'deleted', 'App\\Models\\School', 11, '{\"id\": \"11\", \"code\": \"4\", \"logo\": null, \"name\": \"St. John\'s & Mary-School!\", \"email\": null, \"phone\": \"0987654322\", \"address\": \"v\", \"institute\": \"school\", \"is_active\": \"1\", \"created_at\": \"2026-05-25 10:29:59\", \"deleted_at\": \"2026-05-25 10:30:08\", \"updated_at\": \"2026-05-25 10:30:08\", \"national_coordinator_id\": null}', NULL, '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 13:13:38', '2026-06-04 13:13:38'),
(139, 3, 'Rutu Bhatt', 'created', 'App\\Models\\School', 18, NULL, '{\"id\": 18, \"code\": \"v\", \"logo\": null, \"name\": \"scl5\", \"email\": null, \"phone\": \"1243567890\", \"address\": \"surat, gujarat\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-06-04 09:14:30\", \"updated_at\": \"2026-06-04 09:14:30\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 13:14:30', '2026-06-04 13:14:30'),
(140, 3, 'Rutu Bhatt', 'created', 'App\\Models\\SchoolClass', 13, NULL, '{\"id\": 13, \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": 2, \"institute\": \"college\", \"school_id\": 14, \"created_at\": \"2026-06-04 09:16:03\", \"department\": \"Information Technology\", \"updated_at\": \"2026-06-04 09:16:03\", \"academic_year\": \"2026-2027\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 13:16:03', '2026-06-04 13:16:03'),
(141, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\SchoolClass', 13, '{\"academic_year\": \"2026-2027\"}', '{\"academic_year\": \"2025-2026\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 13:16:36', '2026-06-04 13:16:36'),
(142, 20, 'Muffadalbodgam', 'created', 'App\\Models\\User', 45, NULL, '{\"id\": 45, \"name\": \"rahkesh\", \"email\": \"rahkesh@gmail.com\", \"password\": \"$2y$12$vQvkZHvhLEgA3RH.3GUnPOrPiLckyWMUiBkt3aV2U3EdzBecuZEUq\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 1, \"created_at\": \"2026-06-04 10:05:53\", \"updated_at\": \"2026-06-04 10:05:53\", \"passport_expiry\": \"2026-06-18 00:00:00\", \"passport_number\": \"1212121212121212121\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 14:05:53', '2026-06-04 14:05:53'),
(143, 20, 'Muffadalbodgam', 'created', 'App\\Models\\Student', 12, NULL, '{\"id\": 12, \"city\": \"rrr\", \"image\": null, \"state\": null, \"gender\": \"male\", \"section\": \"A\", \"user_id\": 45, \"class_id\": 1, \"institute\": \"school\", \"is_active\": true, \"school_id\": 1, \"created_at\": \"2026-06-04 10:05:53\", \"updated_at\": \"2026-06-04 10:05:53\", \"blood_group\": \"A+\", \"father_name\": null, \"parent_name\": null, \"roll_number\": \"35\", \"date_of_birth\": \"2026-06-04 00:00:00\", \"mobile_number\": null, \"parent_mobile\": null, \"father_contact_number\": null, \"alternative_mobile_number\": null}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 14:05:53', '2026-06-04 14:05:53'),
(144, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 46, NULL, '{\"id\": 46, \"name\": \"stu\", \"email\": \"stu7@gmail.com\", \"password\": \"$2y$12$VnfbFpa/LhjYyqRP1ptZIeA0r1xapxBx5svI9kNT68nlyO24fzRzO\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 1, \"created_at\": \"2026-06-04 10:12:17\", \"updated_at\": \"2026-06-04 10:12:17\", \"passport_expiry\": \"2026-06-11 00:00:00\", \"passport_number\": \"PASSPORTNUM3\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 14:12:17', '2026-06-04 14:12:17'),
(145, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Student', 13, NULL, '{\"id\": 13, \"city\": \"surat\", \"image\": null, \"state\": null, \"gender\": \"female\", \"section\": \"A\", \"user_id\": 46, \"class_id\": 1, \"institute\": \"school\", \"is_active\": true, \"school_id\": 1, \"created_at\": \"2026-06-04 10:12:17\", \"updated_at\": \"2026-06-04 10:12:17\", \"blood_group\": null, \"father_name\": null, \"parent_name\": null, \"roll_number\": \"7\", \"date_of_birth\": \"1950-11-11 00:00:00\", \"mobile_number\": null, \"parent_mobile\": null, \"father_contact_number\": null, \"alternative_mobile_number\": null}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 14:12:17', '2026-06-04 14:12:17'),
(146, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\Faculty', 4, '{\"date_of_birth\": \"1985-06-04T18:30:00.000000Z\"}', '{\"date_of_birth\": \"1920-06-05 00:00:00\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 14:13:09', '2026-06-04 14:13:09'),
(147, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\Faculty', 4, '{\"date_of_birth\": \"1920-06-04T18:30:00.000000Z\"}', '{\"date_of_birth\": \"1910-06-05 00:00:00\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 14:13:25', '2026-06-04 14:13:25'),
(148, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 47, NULL, '{\"id\": 47, \"name\": \"fac\", \"email\": \"fac5@gmail.com\", \"password\": \"$2y$12$fwt8IjSxxgwnWPWR2JpegelOpwuBrb4cZyxIbOAklH06JlbqFc2R.\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 1, \"created_at\": \"2026-06-04 10:14:42\", \"updated_at\": \"2026-06-04 10:14:42\", \"passport_expiry\": null, \"passport_number\": \"PASSPORTNUM4\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 14:14:42', '2026-06-04 14:14:42'),
(149, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Faculty', 6, NULL, '{\"id\": 6, \"city\": \"city\", \"image\": null, \"state\": null, \"gender\": \"male\", \"address\": null, \"section\": \"[\\\"A\\\"]\", \"user_id\": 47, \"class_id\": \"[1]\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 1, \"created_at\": \"2026-06-04 10:14:42\", \"updated_at\": \"2026-06-04 10:14:42\", \"blood_group\": null, \"roll_number\": null, \"date_of_birth\": \"1910-11-11 00:00:00\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 14:14:42', '2026-06-04 14:14:42'),
(150, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\Faculty', 6, '{\"image\": null}', '{\"image\": \"temp-uploads/01KT8F76GDJ5WARZ883Y3CX2VT.png\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 14:15:44', '2026-06-04 14:15:44'),
(151, 20, 'Muffadalbodgam', 'created', 'App\\Models\\SchoolClass', 14, NULL, '{\"id\": 14, \"name\": \"class2\", \"program\": null, \"section\": \"4\", \"semester\": null, \"institute\": \"school\", \"school_id\": 2, \"created_at\": \"2026-06-04 10:48:15\", \"department\": null, \"updated_at\": \"2026-06-04 10:48:15\", \"academic_year\": \"2025-2026\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 14:48:15', '2026-06-04 14:48:15'),
(152, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\SchoolClass', 14, '{\"section\": \"4\"}', '{\"section\": \"B\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 14:49:22', '2026-06-04 14:49:22'),
(153, NULL, NULL, 'updated', 'App\\Models\\User', 37, '{\"password\": \"$2y$12$VD46YDh0uU7tW9aGb/cw2.rXyx0v6QVKUpSOChCQE7xVyWbWIX0iC\", \"remember_token\": null}', '{\"password\": \"$2y$12$T8qR5Q6nF1rg4.RsHSxR4Oc3zDUIl1H19fcwbNqIkE65gA9V0dZ0m\", \"remember_token\": \"EDGiY6LgfoE9XkpSNrJURwT7DJogMypdzzHMQlntqM1P6ie57m3xt1IWqCWh\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-06-04 16:23:59', '2026-06-04 16:23:59'),
(154, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\User', 20, '{\"remember_token\": \"3W3Y63lAHQQvYHRggnmSP9nKyHVAWkyptxgAivarOF6pLFBSfY1U23Rf5SEp\"}', '{\"remember_token\": \"zHXn7nZwn0Jq0yF1aRlvGWHaMAu9rUiIjpK0LzIc2aOWK5PILbCJ6M1fd7qT\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 17:47:57', '2026-06-04 17:47:57'),
(155, NULL, NULL, 'updated', 'App\\Models\\User', 37, '{\"password\": \"$2y$12$T8qR5Q6nF1rg4.RsHSxR4Oc3zDUIl1H19fcwbNqIkE65gA9V0dZ0m\", \"remember_token\": \"EDGiY6LgfoE9XkpSNrJURwT7DJogMypdzzHMQlntqM1P6ie57m3xt1IWqCWh\"}', '{\"password\": \"$2y$12$I6nrkBjR4UgB2G/uGzGAt.WE3GxqRwn2QK/ttorig/C3xNIMVuZyy\", \"remember_token\": \"FqlIIb6QSw51JmCv0hdI093mDtXYdiMh4ZV8UZrCMXnYPtckfOHoAKzm2SVR\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-06-04 18:13:21', '2026-06-04 18:13:21'),
(156, NULL, NULL, 'updated', 'App\\Models\\User', 37, '{\"password\": \"$2y$12$I6nrkBjR4UgB2G/uGzGAt.WE3GxqRwn2QK/ttorig/C3xNIMVuZyy\", \"remember_token\": \"FqlIIb6QSw51JmCv0hdI093mDtXYdiMh4ZV8UZrCMXnYPtckfOHoAKzm2SVR\"}', '{\"password\": \"$2y$12$oeqgdcuD2q/eKz7u9ZuISui7fQrf.lBcxVqySePXMvVUZ/dmjOtoG\", \"remember_token\": \"TbC4MmBssp3e13YWjE1kjcu4f0TbT5oBb489j3zH61na0tFWMIamVpXHWYSq\"}', '106.215.37.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-06-04 18:17:58', '2026-06-04 18:17:58'),
(157, NULL, NULL, 'updated', 'App\\Models\\User', 36, '{\"password\": \"$2y$12$k9KnLU6pZ6W3FTlx5TYsAOmncJgQHV5E57n/Bi12uX4Zp2ys0NVwy\", \"remember_token\": null}', '{\"password\": \"$2y$12$SjsZWmbw1Ufsu.MXuo24B.fckjzxxY6dxS3ICfKi1KA1rSRCYcSQC\", \"remember_token\": \"KdmDoCVIAOvluG3qd6C2MVIDzfXWqvedUDjfpWenlDoxTO2NZkGJeFLFOP3Z\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:24:26', '2026-06-05 13:24:26'),
(158, 36, 'Testing', 'created', 'App\\Models\\School', 19, NULL, '{\"id\": 19, \"code\": \"demoscl001\", \"logo\": null, \"name\": \"demo school\", \"email\": null, \"phone\": \"9999999999\", \"address\": \"navsari\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-06-05 09:43:05\", \"updated_at\": \"2026-06-05 09:43:05\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:43:05', '2026-06-05 13:43:05'),
(159, 36, 'Testing', 'created', 'App\\Models\\School', 20, NULL, '{\"id\": 20, \"code\": \"democlg001\", \"logo\": null, \"name\": \"demo college\", \"email\": null, \"phone\": \"2222222222\", \"address\": \"navsari\", \"institute\": \"college\", \"is_active\": true, \"created_at\": \"2026-06-05 09:44:15\", \"updated_at\": \"2026-06-05 09:44:15\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:44:15', '2026-06-05 13:44:15'),
(160, 36, 'Testing', 'deleted', 'App\\Models\\School', 19, '{\"id\": \"19\", \"code\": \"demoscl001\", \"logo\": null, \"name\": \"demo school\", \"email\": null, \"phone\": \"9999999999\", \"address\": \"navsari\", \"institute\": \"school\", \"is_active\": \"1\", \"created_at\": \"2026-06-05 09:43:05\", \"deleted_at\": null, \"updated_at\": \"2026-06-05 09:43:05\", \"national_coordinator_id\": null}', NULL, '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:44:32', '2026-06-05 13:44:32'),
(161, 36, 'Testing', 'created', 'App\\Models\\School', 21, NULL, '{\"id\": 21, \"code\": \"demoscl001\", \"logo\": null, \"name\": \"demo school\", \"email\": null, \"phone\": \"9999999999\", \"address\": \"navsari\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-06-05 09:45:02\", \"updated_at\": \"2026-06-05 09:45:02\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:45:02', '2026-06-05 13:45:02'),
(162, 36, 'Testing', 'updated', 'App\\Models\\School', 20, '{\"email\": null}', '{\"email\": \"demoscl1@example.com\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:45:27', '2026-06-05 13:45:27'),
(163, 36, 'Testing', 'created', 'App\\Models\\SchoolClass', 15, NULL, '{\"id\": 15, \"name\": \"Grade 11 Science\", \"program\": null, \"section\": \"A\", \"semester\": null, \"institute\": \"school\", \"school_id\": 21, \"created_at\": \"2026-06-05 09:57:03\", \"department\": null, \"updated_at\": \"2026-06-05 09:57:03\", \"academic_year\": \"2026-2027\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:57:03', '2026-06-05 13:57:03'),
(164, 36, 'Testing', 'created', 'App\\Models\\SchoolClass', 16, NULL, '{\"id\": 16, \"name\": \"Grade 11 Science\", \"program\": null, \"section\": \"A\", \"semester\": null, \"institute\": \"school\", \"school_id\": 21, \"created_at\": \"2026-06-05 09:57:28\", \"department\": null, \"updated_at\": \"2026-06-05 09:57:28\", \"academic_year\": \"2025-2026\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:57:28', '2026-06-05 13:57:28'),
(165, 36, 'Testing', 'created', 'App\\Models\\SchoolClass', 17, NULL, '{\"id\": 17, \"name\": \"Grade 11 Science\", \"program\": null, \"section\": \"B\", \"semester\": null, \"institute\": \"school\", \"school_id\": 21, \"created_at\": \"2026-06-05 09:58:15\", \"department\": null, \"updated_at\": \"2026-06-05 09:58:15\", \"academic_year\": \"2026-2027\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:58:15', '2026-06-05 13:58:15'),
(166, 36, 'Testing', 'deleted', 'App\\Models\\SchoolClass', 10, '{\"id\": \"10\", \"name\": \"Class2\", \"program\": null, \"section\": \"B\", \"semester\": null, \"institute\": \"school\", \"school_id\": \"2\", \"created_at\": \"2026-06-02 10:32:52\", \"department\": null, \"updated_at\": \"2026-06-02 10:32:52\", \"academic_year\": \"2026-2027\"}', NULL, '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:59:16', '2026-06-05 13:59:16'),
(167, 36, 'Testing', 'deleted', 'App\\Models\\SchoolClass', 14, '{\"id\": \"14\", \"name\": \"class2\", \"program\": null, \"section\": \"B\", \"semester\": null, \"institute\": \"school\", \"school_id\": \"2\", \"created_at\": \"2026-06-04 10:48:15\", \"department\": null, \"updated_at\": \"2026-06-04 10:49:22\", \"academic_year\": \"2025-2026\"}', NULL, '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:59:16', '2026-06-05 13:59:16'),
(168, 36, 'Testing', 'deleted', 'App\\Models\\SchoolClass', 3, '{\"id\": \"3\", \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": \"1st\", \"institute\": \"college\", \"school_id\": \"14\", \"created_at\": \"2026-05-21 06:05:43\", \"department\": \"Information Technology\", \"updated_at\": \"2026-05-28 06:31:23\", \"academic_year\": \"2026-2027\"}', NULL, '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:59:42', '2026-06-05 13:59:42');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `event`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(169, 36, 'Testing', 'deleted', 'App\\Models\\SchoolClass', 4, '{\"id\": \"4\", \"name\": null, \"program\": \" B. Tech \", \"section\": null, \"semester\": \"first semester\", \"institute\": \"college\", \"school_id\": \"4\", \"created_at\": \"2026-05-21 06:06:07\", \"department\": \"Information Technology\", \"updated_at\": \"2026-05-26 09:00:43\", \"academic_year\": \"2026-2027\"}', NULL, '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:59:42', '2026-06-05 13:59:42'),
(170, 36, 'Testing', 'deleted', 'App\\Models\\SchoolClass', 5, '{\"id\": \"5\", \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": \"2\", \"institute\": \"college\", \"school_id\": \"14\", \"created_at\": \"2026-05-25 06:07:34\", \"department\": \"Information Technology\", \"updated_at\": \"2026-05-30 13:19:38\", \"academic_year\": \"2025-2026\"}', NULL, '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:59:42', '2026-06-05 13:59:42'),
(171, 36, 'Testing', 'deleted', 'App\\Models\\SchoolClass', 11, '{\"id\": \"11\", \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": \"1\", \"institute\": \"college\", \"school_id\": \"13\", \"created_at\": \"2026-06-02 15:12:38\", \"department\": \"Information Technology\", \"updated_at\": \"2026-06-02 15:12:38\", \"academic_year\": \"2026-2027\"}', NULL, '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:59:42', '2026-06-05 13:59:42'),
(172, 36, 'Testing', 'deleted', 'App\\Models\\SchoolClass', 13, '{\"id\": \"13\", \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": \"2\", \"institute\": \"college\", \"school_id\": \"14\", \"created_at\": \"2026-06-04 09:16:03\", \"department\": \"Information Technology\", \"updated_at\": \"2026-06-04 09:16:36\", \"academic_year\": \"2025-2026\"}', NULL, '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:59:42', '2026-06-05 13:59:42'),
(173, 36, 'Testing', 'created', 'App\\Models\\SchoolClass', 18, NULL, '{\"id\": 18, \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": 1, \"institute\": \"college\", \"school_id\": 20, \"created_at\": \"2026-06-05 10:00:12\", \"department\": \"Information Technology\", \"updated_at\": \"2026-06-05 10:00:12\", \"academic_year\": \"2026-2027\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 14:00:12', '2026-06-05 14:00:12'),
(174, 36, 'Testing', 'created', 'App\\Models\\SchoolClass', 19, NULL, '{\"id\": 19, \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": 1, \"institute\": \"college\", \"school_id\": 20, \"created_at\": \"2026-06-05 10:01:44\", \"department\": \"Computer Science\", \"updated_at\": \"2026-06-05 10:01:44\", \"academic_year\": \"2026-2027\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 14:01:44', '2026-06-05 14:01:44'),
(175, 36, 'Testing', 'created', 'App\\Models\\SchoolClass', 20, NULL, '{\"id\": 20, \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": 1, \"institute\": \"college\", \"school_id\": 20, \"created_at\": \"2026-06-05 10:02:09\", \"department\": \"Information Technology\", \"updated_at\": \"2026-06-05 10:02:09\", \"academic_year\": \"2026-2027\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 14:02:09', '2026-06-05 14:02:09'),
(176, 36, 'Testing', 'updated', 'App\\Models\\SchoolClass', 2, '{\"name\": \"Class2\"}', '{\"name\": \"Class1\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 14:27:30', '2026-06-05 14:27:30'),
(177, 36, 'Testing', 'created', 'App\\Models\\User', 48, NULL, '{\"id\": 48, \"name\": \"abc\", \"email\": \"abc@example.com\", \"password\": \"$2y$12$2R3uQlN1iStyBqrEXU.IVuKe3U8gPTpRd1Rgzh5KhWRzOi2TC5ZHq\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 21, \"created_at\": \"2026-06-05 11:28:34\", \"updated_at\": \"2026-06-05 11:28:34\", \"passport_expiry\": \"2026-07-05 00:00:00\", \"passport_number\": \"PASSPORTNUM5\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 15:28:34', '2026-06-05 15:28:34'),
(178, 36, 'Testing', 'created', 'App\\Models\\Student', 14, NULL, '{\"id\": 14, \"city\": \"surat\", \"image\": null, \"state\": null, \"gender\": \"male\", \"section\": \"A\", \"user_id\": 48, \"class_id\": 15, \"institute\": \"school\", \"is_active\": true, \"school_id\": 21, \"created_at\": \"2026-06-05 11:28:34\", \"updated_at\": \"2026-06-05 11:28:34\", \"blood_group\": \"A+\", \"father_name\": \"xyz\", \"parent_name\": \"pqr\", \"roll_number\": \"1\", \"date_of_birth\": \"2010-07-12 00:00:00\", \"mobile_number\": \"8697534210\", \"parent_mobile\": \"4444444444\", \"father_contact_number\": \"3333333333\", \"alternative_mobile_number\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 15:28:34', '2026-06-05 15:28:34'),
(179, 36, 'Testing', 'created', 'App\\Models\\User', 49, NULL, '{\"id\": 49, \"name\": \"lmn\", \"email\": \"lmn@example.com\", \"password\": \"$2y$12$SXD/Z3Y2daGmneenqj8MKOw9gmkecp0f3seyBQLD/MM6myh7xeI7e\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 21, \"created_at\": \"2026-06-06 16:08:47\", \"updated_at\": \"2026-06-06 16:08:47\", \"passport_expiry\": null, \"passport_number\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-06 20:08:47', '2026-06-06 20:08:47'),
(180, 36, 'Testing', 'created', 'App\\Models\\Student', 15, NULL, '{\"id\": 15, \"city\": \"city\", \"image\": null, \"state\": null, \"gender\": \"male\", \"section\": \"A\", \"user_id\": 49, \"class_id\": 15, \"institute\": \"school\", \"is_active\": true, \"school_id\": 21, \"created_at\": \"2026-06-06 16:08:47\", \"updated_at\": \"2026-06-06 16:08:47\", \"blood_group\": null, \"father_name\": null, \"parent_name\": null, \"roll_number\": \"2\", \"date_of_birth\": \"2026-06-06 00:00:00\", \"mobile_number\": null, \"parent_mobile\": \"4444444444\", \"father_contact_number\": \"3333333333\", \"alternative_mobile_number\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-06 20:08:47', '2026-06-06 20:08:47'),
(181, 36, 'Testing', 'created', 'App\\Models\\User', 50, NULL, '{\"id\": 50, \"name\": \"Lmo\", \"email\": \"Lmo1@ex.com\", \"password\": \"$2y$12$Tm.e8Rqiht6Tvx0wzgLf8uvn5Gcp4M6eYfb80Jfq/foQ5JoSUgdMK\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 21, \"created_at\": \"2026-06-06 16:10:01\", \"updated_at\": \"2026-06-06 16:10:01\", \"passport_expiry\": null, \"passport_number\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-06 20:10:01', '2026-06-06 20:10:01'),
(182, 36, 'Testing', 'created', 'App\\Models\\Student', 16, NULL, '{\"id\": 16, \"city\": \"bardoli\", \"image\": null, \"state\": null, \"gender\": \"female\", \"section\": \"B\", \"user_id\": 50, \"class_id\": 17, \"institute\": \"school\", \"is_active\": true, \"school_id\": 21, \"created_at\": \"2026-06-06 16:10:01\", \"updated_at\": \"2026-06-06 16:10:01\", \"blood_group\": null, \"father_name\": null, \"parent_name\": null, \"roll_number\": \"1\", \"date_of_birth\": \"2026-06-06 00:00:00\", \"mobile_number\": null, \"parent_mobile\": null, \"father_contact_number\": null, \"alternative_mobile_number\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-06 20:10:01', '2026-06-06 20:10:01'),
(183, 36, 'Testing', 'created', 'App\\Models\\SchoolClass', 21, NULL, '{\"id\": 21, \"name\": null, \"program\": \"B. Tech\", \"section\": null, \"semester\": 2, \"institute\": \"college\", \"school_id\": 20, \"created_at\": \"2026-06-06 16:13:10\", \"department\": \"Information Technology\", \"updated_at\": \"2026-06-06 16:13:10\", \"academic_year\": \"2026-2027\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-06 20:13:10', '2026-06-06 20:13:10'),
(184, 36, 'Testing', 'created', 'App\\Models\\School', 22, NULL, '{\"id\": 22, \"code\": \"65\", \"logo\": null, \"name\": \"college4\", \"email\": null, \"phone\": \"0000000000\", \"address\": \"surat, gujarat\", \"institute\": \"college\", \"is_active\": true, \"created_at\": \"2026-06-08 09:43:41\", \"updated_at\": \"2026-06-08 09:43:41\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 13:43:41', '2026-06-08 13:43:41'),
(185, 36, 'Testing', 'deleted', 'App\\Models\\Course', 6, '{\"id\": \"6\", \"title\": \"Introduction to the Travel & Tourism Industry: Passport to the World\", \"status\": \"published\", \"end_date\": \"2027-02-22\", \"created_at\": \"2026-06-03 11:57:01\", \"deleted_at\": \"2026-06-08 10:08:27\", \"start_date\": \"2026-06-10\", \"updated_at\": \"2026-06-08 10:08:27\", \"cover_image\": \"courses/01KT62KXZRTQ7AZSK4SGDHXBY7.jpg\", \"description\": \"<h2><strong>Understand the key points of the customer journey in travel</strong></h2><p>The travel and tourism sector contributes hundreds of millions of jobs to the global economy each year, and it’s likely to continue increasing.</p><p>On this eight-week course, you’ll explore the customer journey through the eight stages of travel. Each week you’ll focus on a new stage, looking at the various aspects involved from both a customer and business perspective, as well as the trends and possible careers in each industry sector.</p><h2><strong>Develop your understanding of the pre-travel sectors of the tourism industry</strong></h2><p>Not every trip or experience will require the traveller to go through each stage of travel, but when going to a new destination, it’s likely they will use all eight stages.</p><p>You’ll start by delving into finding a destination and making reservations. Alongside discussing the jobs and careers within each stage, you’ll look at how social media and reviews influence decision making and the research around how destinations can better ‘cope with success’.</p><h2><strong>Explore the accommodation and food sectors of the industry</strong></h2><p>The internet has reshaped the travel and tourism industry, especially accommodation. With sites like <a href=\\\"http://Booking.com\\\">Booking.com</a> and AirBnB, there is ample opportunity (and competition) for businesses.</p><p>You’ll learn about the different types of hotels, from independent to luxury, as well as the competition from non-hotels. Then you’ll delve into the food sector, exploring the best menus to offer tourists and why it’s difficult to find authentic meals.</p><h2><strong>Discover how travellers share their experiences and feedback in the modern world</strong></h2><p>Towards the end of this course, you’ll delve into the post-travel stages of the tourism industry. This section will guide you through how social media, blogs, and review sites like TripAdvisor have changed the way people share their experiences.</p>\", \"total_hours\": null, \"enrollment_type\": \"open\", \"pass_percentage\": \"70\", \"course_details_pdf\": \"courses/details/01KT62KXZMBRZTKFZ2NCDHTP6W.pdf\"}', NULL, '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:08:27', '2026-06-08 14:08:27'),
(186, 36, 'Testing', 'created', 'App\\Models\\Course', 7, NULL, '{\"id\": 7, \"title\": \"Introduction to the Travel & Tourism Industry: Passport to the World\", \"status\": \"draft\", \"end_date\": \"2027-06-10 00:00:00\", \"created_at\": \"2026-06-08 10:19:09\", \"start_date\": \"2026-06-10 00:00:00\", \"updated_at\": \"2026-06-08 10:19:09\", \"cover_image\": null, \"description\": \"<h2><strong>Understand the key points of the customer journey in travel</strong></h2><p>The travel and tourism sector contributes hundreds of millions of jobs to the global economy each year, and it’s likely to continue increasing.</p><p>On this eight-week course, you’ll explore the customer journey through the eight stages of travel. Each week you’ll focus on a new stage, looking at the various aspects involved from both a customer and business perspective, as well as the trends and possible careers in each industry sector.</p><h2><strong>Develop your understanding of the pre-travel sectors of the tourism industry</strong></h2><p>Not every trip or experience will require the traveller to go through each stage of travel, but when going to a new destination, it’s likely they will use all eight stages.</p><p>You’ll start by delving into finding a destination and making reservations. Alongside discussing the jobs and careers within each stage, you’ll look at how social media and reviews influence decision making and the research around how destinations can better ‘cope with success’.</p><h2><strong>Explore the accommodation and food sectors of the industry</strong></h2><p>The internet has reshaped the travel and tourism industry, especially accommodation. With sites like <a href=\\\"http://Booking.com\\\">Booking.com</a> and AirBnB, there is ample opportunity (and competition) for businesses.</p><p>You’ll learn about the different types of hotels, from independent to luxury, as well as the competition from non-hotels. Then you’ll delve into the food sector, exploring the best menus to offer tourists and why it’s difficult to find authentic meals.</p><h2><strong>Discover how travellers share their experiences and feedback in the modern world</strong></h2><p>Towards the end of this course, you’ll delve into the post-travel stages of the tourism industry. This section will guide you through how social media, blogs, and review sites like TripAdvisor have changed the way people share their experiences.</p>\", \"enrollment_type\": \"open\", \"course_details_pdf\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:19:09', '2026-06-08 14:19:09'),
(187, 36, 'Testing', 'created', 'App\\Models\\Module', 6, NULL, '{\"id\": 6, \"type\": null, \"order\": 1, \"title\": \"TRAVEL & TOURISM INDUSTRY STRUCTURE\", \"overview\": null, \"course_id\": 7, \"file_path\": null, \"created_at\": \"2026-06-08 10:19:10\", \"updated_at\": \"2026-06-08 10:19:10\", \"mcq_enabled\": false, \"mcq_shuffle\": false, \"external_url\": null, \"scheduled_to\": \"2026-06-17 00:00:00\", \"deadline_date\": null, \"is_sequential\": true, \"duration_hours\": 10, \"scheduled_from\": \"2026-06-10 00:00:00\", \"use_submodules\": true, \"scheduled_month\": null, \"mcq_max_attempts\": null, \"mcq_pass_percent\": null, \"mcq_show_answers\": \"after_attempts\", \"link_visible_time\": null, \"reminder_days_before\": 3, \"requires_proof_upload\": false, \"mcq_time_limit_minutes\": null, \"certificate_issue_condition\": \"immediate\", \"provide_completion_certificate\": false, \"provide_participation_certificate\": true}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:19:10', '2026-06-08 14:19:10'),
(188, 36, 'Testing', 'created', 'App\\Models\\Submodule', 7, NULL, '{\"id\": 7, \"type\": \"lecture\", \"order\": 1, \"title\": \"SESSION 1: Defining Travellers\", \"overview\": \"<p><strong>Lecture 1 overview</strong></p>\", \"file_path\": null, \"module_id\": 6, \"created_at\": \"2026-06-08 10:19:10\", \"updated_at\": \"2026-06-08 10:19:10\", \"mcq_shuffle\": false, \"external_url\": null, \"delivery_mode\": \"in_person\", \"mcq_max_attempts\": null, \"mcq_pass_percent\": null, \"mcq_show_answers\": \"after_attempts\", \"link_visible_time\": null, \"requires_proof_upload\": false, \"mcq_time_limit_minutes\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:19:10', '2026-06-08 14:19:10'),
(189, 36, 'Testing', 'created', 'App\\Models\\Submodule', 8, NULL, '{\"id\": 8, \"type\": \"report_upload\", \"order\": 1, \"title\": \"SESSION 2: Classifying Travel &Tourism Companies\", \"overview\": \"<p>report topic</p>\", \"file_path\": null, \"module_id\": 6, \"created_at\": \"2026-06-08 10:19:10\", \"updated_at\": \"2026-06-08 10:19:10\", \"mcq_shuffle\": false, \"external_url\": null, \"delivery_mode\": \"virtual\", \"mcq_max_attempts\": null, \"mcq_pass_percent\": null, \"mcq_show_answers\": \"after_attempts\", \"link_visible_time\": null, \"requires_proof_upload\": false, \"mcq_time_limit_minutes\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:19:10', '2026-06-08 14:19:10'),
(190, 36, 'Testing', 'created', 'App\\Models\\Submodule', 9, NULL, '{\"id\": 9, \"type\": \"test_case\", \"order\": 3, \"title\": \"SESSION 3 : Tourism in India\", \"overview\": \"<p>case study instruction</p>\", \"file_path\": null, \"module_id\": 6, \"created_at\": \"2026-06-08 10:19:10\", \"updated_at\": \"2026-06-08 10:19:10\", \"mcq_shuffle\": false, \"external_url\": null, \"delivery_mode\": \"in_person\", \"mcq_max_attempts\": null, \"mcq_pass_percent\": null, \"mcq_show_answers\": \"after_attempts\", \"link_visible_time\": null, \"requires_proof_upload\": false, \"mcq_time_limit_minutes\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:19:10', '2026-06-08 14:19:10'),
(191, 36, 'Testing', 'created', 'App\\Models\\Submodule', 10, NULL, '{\"id\": 10, \"type\": \"assignment\", \"order\": 4, \"title\": \"SESSION 4 : Types Of Tourism\", \"overview\": \"<p>assignment details</p>\", \"file_path\": null, \"module_id\": 6, \"created_at\": \"2026-06-08 10:19:10\", \"updated_at\": \"2026-06-08 10:19:10\", \"mcq_shuffle\": false, \"external_url\": null, \"delivery_mode\": \"in_person\", \"mcq_max_attempts\": null, \"mcq_pass_percent\": null, \"mcq_show_answers\": \"after_attempts\", \"link_visible_time\": null, \"requires_proof_upload\": false, \"mcq_time_limit_minutes\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:19:10', '2026-06-08 14:19:10'),
(192, 36, 'Testing', 'created', 'App\\Models\\Submodule', 11, NULL, '{\"id\": 11, \"type\": \"industry_visit\", \"order\": 5, \"title\": \"SESSION 5 : Digitalization in Tourism\", \"overview\": \"<p>visit photo guidance</p>\", \"file_path\": null, \"module_id\": 6, \"created_at\": \"2026-06-08 10:19:10\", \"updated_at\": \"2026-06-08 10:19:10\", \"mcq_shuffle\": false, \"external_url\": null, \"delivery_mode\": \"in_person\", \"mcq_max_attempts\": null, \"mcq_pass_percent\": null, \"mcq_show_answers\": \"after_attempts\", \"link_visible_time\": null, \"requires_proof_upload\": false, \"mcq_time_limit_minutes\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:19:10', '2026-06-08 14:19:10'),
(193, 36, 'Testing', 'created', 'App\\Models\\Submodule', 12, NULL, '{\"id\": 12, \"type\": \"poster\", \"order\": 6, \"title\": \"Activity\", \"overview\": \"<p>Prepare a Poster on any one of the</p><p>following topic:</p><p>1. Eco tourism</p><p>2. Medical tourism</p><p>3. Adventure tourism</p><p>4. Digitalization in Tourism</p>\", \"file_path\": null, \"module_id\": 6, \"created_at\": \"2026-06-08 10:19:10\", \"updated_at\": \"2026-06-08 10:19:10\", \"mcq_shuffle\": false, \"external_url\": null, \"delivery_mode\": \"in_person\", \"mcq_max_attempts\": null, \"mcq_pass_percent\": null, \"mcq_show_answers\": \"after_attempts\", \"link_visible_time\": null, \"requires_proof_upload\": false, \"mcq_time_limit_minutes\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:19:10', '2026-06-08 14:19:10'),
(194, 36, 'Testing', 'updated', 'App\\Models\\Course', 7, '{\"status\": \"draft\", \"cover_image\": null}', '{\"status\": \"published\", \"cover_image\": \"courses/01KTJS1RR9X0BQAQPVE79KRRSK.jpg\"}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:19:56', '2026-06-08 14:19:56'),
(195, 36, 'Testing', 'updated', 'App\\Models\\Submodule', 12, '{\"order\": 6}', '{\"order\": 1}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:20:15', '2026-06-08 14:20:15'),
(196, 36, 'Testing', 'created', 'App\\Models\\Submodule', 13, NULL, '{\"id\": 13, \"type\": \"mcq_test\", \"order\": 6, \"title\": \"Quiz\", \"overview\": null, \"file_path\": null, \"module_id\": 6, \"created_at\": \"2026-06-08 10:21:18\", \"updated_at\": \"2026-06-08 10:21:18\", \"mcq_shuffle\": false, \"external_url\": null, \"delivery_mode\": \"virtual\", \"mcq_max_attempts\": 3, \"mcq_pass_percent\": 60, \"mcq_show_answers\": \"after_attempts\", \"link_visible_time\": null, \"requires_proof_upload\": false, \"mcq_time_limit_minutes\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:21:18', '2026-06-08 14:21:18'),
(197, 36, 'Testing', 'created', 'App\\Models\\McqQuestion', 2, NULL, '{\"id\": 2, \"order\": 1, \"points\": 1, \"module_id\": \"6\", \"explanation\": null, \"submodule_id\": 13, \"question_text\": \"Q1\", \"question_image\": null}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:21:18', '2026-06-08 14:21:18'),
(198, 36, 'Testing', 'created', 'App\\Models\\McqOption', 5, NULL, '{\"id\": 5, \"order\": 1, \"is_correct\": false, \"option_text\": \"A\", \"question_id\": 2}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:21:18', '2026-06-08 14:21:18'),
(199, 36, 'Testing', 'created', 'App\\Models\\McqOption', 6, NULL, '{\"id\": 6, \"order\": 1, \"is_correct\": false, \"option_text\": \"B\", \"question_id\": 2}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:21:18', '2026-06-08 14:21:18'),
(200, 36, 'Testing', 'created', 'App\\Models\\McqOption', 7, NULL, '{\"id\": 7, \"order\": 1, \"is_correct\": false, \"option_text\": \"C\", \"question_id\": 2}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:21:18', '2026-06-08 14:21:18'),
(201, 36, 'Testing', 'created', 'App\\Models\\McqOption', 8, NULL, '{\"id\": 8, \"order\": 1, \"is_correct\": false, \"option_text\": \"D\", \"question_id\": 2}', '223.236.31.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:21:18', '2026-06-08 14:21:18'),
(202, 36, 'Testing', 'deleted', 'App\\Models\\User', 37, '{\"id\": \"37\", \"name\": \"Ayush Prajapati\", \"email\": \"ayushprajapati@efsouls.com\", \"phone\": \"9876234510\", \"avatar\": \"user-avatars/01KT6DPCXQ4C50RCK8Q3C7JN9Z.png\", \"password\": \"$2y$12$oeqgdcuD2q/eKz7u9ZuISui7fQrf.lBcxVqySePXMvVUZ/dmjOtoG\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": null, \"created_at\": \"2026-05-30 05:44:23\", \"deleted_at\": null, \"role_level\": \"0\", \"updated_at\": \"2026-06-04 14:17:58\", \"remember_token\": \"TbC4MmBssp3e13YWjE1kjcu4f0TbT5oBb489j3zH61na0tFWMIamVpXHWYSq\", \"passport_expiry\": null, \"passport_number\": null, \"email_verified_at\": null}', NULL, '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 15:09:15', '2026-06-08 15:09:15'),
(203, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 51, NULL, '{\"id\": 51, \"name\": \"Ayush Prajapati\", \"email\": \"ayushprajapati@efsouls.com\", \"phone\": \"1236547895\", \"avatar\": null, \"password\": \"$2y$12$pHJeryUxAcqTnfiD/PRJU.4VdYldf89gsgZ9pb5QcNIVJlh5.5.W2\", \"is_active\": true, \"created_at\": \"2026-06-08 11:18:56\", \"updated_at\": \"2026-06-08 11:18:56\", \"passport_expiry\": null, \"passport_number\": null}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 15:18:56', '2026-06-08 15:18:56'),
(204, NULL, NULL, 'updated', 'App\\Models\\User', 36, '{\"password\": \"$2y$12$SjsZWmbw1Ufsu.MXuo24B.fckjzxxY6dxS3ICfKi1KA1rSRCYcSQC\", \"remember_token\": \"KdmDoCVIAOvluG3qd6C2MVIDzfXWqvedUDjfpWenlDoxTO2NZkGJeFLFOP3Z\"}', '{\"password\": \"$2y$12$EetJWMcxBQZzWdt8B9QzDu7DPuLUdTO7dxXh4ShEgisdCWl/F4qaC\", \"remember_token\": \"hGH3CrGUsIEzaVNCG7NaVWqNjvqeY7nnh7yb1FpJ5qFZdTSwrixGmCIAqIA8\"}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 15:27:22', '2026-06-08 15:27:22'),
(205, NULL, NULL, 'updated', 'App\\Models\\User', 3, '{\"password\": \"$2y$12$HkcGsQLsc2YpKtZLf6NnN.TIqXUHAAhQsFcVgsYaaoKQT.OAjO/a.\", \"remember_token\": null}', '{\"password\": \"$2y$12$DRcdHKYqAP70LgDc2rzYoe1QgWPjgMqA8xSxzsBkxbZfwQS78vGa.\", \"remember_token\": \"k4YIJUgaMQP7XaGa1jeFvJiBocDwtuaH31xwzcZFzCZqJ93ZoCldxCejmDeu\"}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 15:30:33', '2026-06-08 15:30:33'),
(206, 36, 'Testing', 'created', 'App\\Models\\User', 52, NULL, '{\"id\": 52, \"name\": \"Ayush\", \"email\": \"designer.efsouls@gmail.com\", \"password\": \"$2y$12$rnLggDoQ3JTfZ2aA2.lUaOStfL5/TS/QlOtQH7N9ZgOU2Pa0MJZ9i\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 21, \"created_at\": \"2026-06-08 11:35:22\", \"updated_at\": \"2026-06-08 11:35:22\", \"passport_expiry\": null, \"passport_number\": null}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 15:35:22', '2026-06-08 15:35:22'),
(207, 36, 'Testing', 'created', 'App\\Models\\Student', 17, NULL, '{\"id\": 17, \"city\": \"Aligadh\", \"image\": null, \"state\": null, \"gender\": \"male\", \"section\": \"A\", \"user_id\": 52, \"class_id\": 15, \"institute\": \"school\", \"is_active\": true, \"school_id\": 21, \"created_at\": \"2026-06-08 11:35:22\", \"updated_at\": \"2026-06-08 11:35:22\", \"blood_group\": null, \"father_name\": null, \"parent_name\": null, \"roll_number\": \"13\", \"date_of_birth\": \"2026-06-08 00:00:00\", \"mobile_number\": null, \"parent_mobile\": null, \"father_contact_number\": null, \"alternative_mobile_number\": null}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 15:35:22', '2026-06-08 15:35:22'),
(208, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"institute\": \"school\"}', '{\"institute\": \"both\"}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 15:41:26', '2026-06-08 15:41:26'),
(209, 51, 'Ayush Prajapati', 'created', 'App\\Models\\School', 23, NULL, '{\"id\": 23, \"code\": \"tscl1\", \"logo\": null, \"name\": \"test school\", \"email\": null, \"phone\": \"2134567890\", \"address\": \"surat\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-06-08 14:20:47\", \"updated_at\": \"2026-06-08 14:20:47\"}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 18:20:47', '2026-06-08 18:20:47'),
(210, 51, 'Ayush Prajapati', 'updated', 'App\\Models\\School', 1, '{\"code\": \"001\"}', '{\"code\": \"007\"}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 18:25:43', '2026-06-08 18:25:43'),
(211, 51, 'Ayush Prajapati', 'created', 'App\\Models\\SchoolClass', 22, NULL, '{\"id\": 22, \"name\": \"demo class 1\", \"program\": null, \"section\": \"A\", \"semester\": null, \"institute\": \"school\", \"school_id\": 21, \"created_at\": \"2026-06-08 14:29:09\", \"department\": null, \"updated_at\": \"2026-06-08 14:29:09\", \"academic_year\": \"2026-2027\"}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 18:29:09', '2026-06-08 18:29:09'),
(212, 51, 'Ayush Prajapati', 'updated', 'App\\Models\\SchoolClass', 22, '{\"section\": \"A\"}', '{\"section\": \"B\"}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 18:29:36', '2026-06-08 18:29:36'),
(213, 51, 'Ayush Prajapati', 'created', 'App\\Models\\User', 53, NULL, '{\"id\": 53, \"name\": \"dstu1\", \"email\": \"dstu1@gmail.com\", \"password\": \"$2y$12$e1jwihLUj57hKMz4iplsCepq827r3PZlfgyfZAQHkbEpzdlSQrDXe\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 21, \"created_at\": \"2026-06-08 14:33:38\", \"updated_at\": \"2026-06-08 14:33:38\", \"passport_expiry\": null, \"passport_number\": null}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 18:33:38', '2026-06-08 18:33:38'),
(214, 51, 'Ayush Prajapati', 'created', 'App\\Models\\Student', 18, NULL, '{\"id\": 18, \"city\": \"Surat\", \"image\": null, \"state\": null, \"gender\": \"female\", \"section\": \"B\", \"user_id\": 53, \"class_id\": 22, \"institute\": \"school\", \"is_active\": true, \"school_id\": 21, \"created_at\": \"2026-06-08 14:33:38\", \"updated_at\": \"2026-06-08 14:33:38\", \"blood_group\": null, \"father_name\": null, \"parent_name\": null, \"roll_number\": \"1\", \"date_of_birth\": \"2026-06-08 00:00:00\", \"mobile_number\": null, \"parent_mobile\": null, \"father_contact_number\": null, \"alternative_mobile_number\": null}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 18:33:38', '2026-06-08 18:33:38'),
(215, 51, 'Ayush Prajapati', 'deleted', 'App\\Models\\Faculty', 6, '{\"id\": \"6\", \"city\": \"city\", \"image\": \"temp-uploads/01KT8F76GDJ5WARZ883Y3CX2VT.png\", \"state\": null, \"gender\": \"male\", \"address\": null, \"program\": null, \"section\": \"[\\\"A\\\"]\", \"user_id\": \"47\", \"class_id\": \"[1]\", \"semester\": null, \"institute\": \"school\", \"is_active\": \"1\", \"school_id\": \"1\", \"created_at\": \"2026-06-04 10:14:42\", \"department\": null, \"state_code\": null, \"updated_at\": \"2026-06-04 10:15:44\", \"blood_group\": null, \"roll_number\": null, \"academic_year\": null, \"date_of_birth\": \"1910-11-11\", \"passport_expiry\": null, \"passport_number\": null}', NULL, '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 18:38:50', '2026-06-08 18:38:50'),
(216, 51, 'Ayush Prajapati', 'created', 'App\\Models\\Course', 8, NULL, '{\"id\": 8, \"title\": \"c11\", \"status\": \"draft\", \"end_date\": \"2026-06-08 00:00:00\", \"created_at\": \"2026-06-08 15:05:35\", \"start_date\": \"2026-06-08 00:00:00\", \"updated_at\": \"2026-06-08 15:05:35\", \"cover_image\": null, \"description\": \"<p></p>\", \"enrollment_type\": \"open\", \"course_details_pdf\": null}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 19:05:35', '2026-06-08 19:05:35'),
(217, 51, 'Ayush Prajapati', 'deleted', 'App\\Models\\Course', 8, '{\"id\": \"8\", \"title\": \"c11\", \"status\": \"draft\", \"end_date\": \"2026-06-08\", \"created_at\": \"2026-06-08 15:05:35\", \"deleted_at\": \"2026-06-08 15:06:14\", \"start_date\": \"2026-06-08\", \"updated_at\": \"2026-06-08 15:06:14\", \"cover_image\": null, \"description\": \"<p></p>\", \"total_hours\": null, \"enrollment_type\": \"open\", \"pass_percentage\": \"70\", \"course_details_pdf\": null}', NULL, '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 19:06:14', '2026-06-08 19:06:14'),
(218, 51, 'Ayush Prajapati', 'created', 'App\\Models\\Event', 5, NULL, '{\"id\": 5, \"year\": 2026, \"image\": \"[\\\"temp-uploads\\\\/01KTK9XA7T03VSEZ04BDF8NYAY.jpeg\\\"]\", \"title\": \"gallery\", \"created_at\": \"2026-06-08 15:14:36\", \"updated_at\": \"2026-06-08 15:14:36\"}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 19:14:36', '2026-06-08 19:14:36'),
(219, 51, 'Ayush Prajapati', 'created', 'App\\Models\\Notice', 6, NULL, '{\"id\": 6, \"body\": \"n1 body\", \"type\": \"alert\", \"title\": \"n1\", \"institute\": \"both\", \"send_push\": false, \"created_at\": \"2026-06-08 15:27:06\", \"created_by\": 51, \"expires_at\": \"2026-06-10 00:00:00\", \"publish_at\": \"2026-06-09 00:00:00\", \"school_ids\": \"[21]\", \"updated_at\": \"2026-06-08 15:27:06\", \"college_ids\": \"[20]\", \"target_class\": \"[\\\"demo class 1\\\",\\\"Grade 11 Science\\\"]\", \"target_program\": \"[\\\"B. Tech\\\"]\", \"target_section\": \"[\\\"A\\\",\\\"B\\\"]\", \"target_audience\": \"all\", \"target_semester\": \"[1,2]\", \"target_department\": \"[\\\"Information Technology\\\",\\\"Computer Science\\\"]\"}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 19:27:06', '2026-06-08 19:27:06'),
(220, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"institute\": \"both\", \"school_id\": null}', '{\"institute\": \"school\", \"school_id\": 21}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 19:35:22', '2026-06-08 19:35:22'),
(221, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"institute\": \"school\"}', '{\"institute\": \"both\"}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 19:48:43', '2026-06-08 19:48:43'),
(222, 51, 'Ayush Prajapati', 'created', 'App\\Models\\User', 54, NULL, '{\"id\": 54, \"name\": \"demo stu 1\", \"email\": \"demostu1@ex.com\", \"password\": \"$2y$12$/g3tXvw9wSOjjqNO0tc5QO/PhF8rcfYagwFMBsq4Q9lSi7JX5mlHy\", \"institute\": \"college\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 20, \"created_at\": \"2026-06-08 15:57:52\", \"updated_at\": \"2026-06-08 15:57:52\", \"passport_expiry\": null, \"passport_number\": null}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 19:57:52', '2026-06-08 19:57:52'),
(223, 51, 'Ayush Prajapati', 'created', 'App\\Models\\Student', 19, NULL, '{\"id\": 19, \"city\": \"Surat\", \"image\": null, \"state\": null, \"gender\": \"female\", \"program\": \"B. Tech\", \"user_id\": 54, \"semester\": 1, \"institute\": \"college\", \"is_active\": true, \"school_id\": 20, \"created_at\": \"2026-06-08 15:57:52\", \"department\": \"Information Technology\", \"updated_at\": \"2026-06-08 15:57:52\", \"blood_group\": null, \"father_name\": null, \"parent_name\": null, \"roll_number\": \"230843116000\", \"date_of_birth\": \"2026-06-08 00:00:00\", \"mobile_number\": null, \"parent_mobile\": null, \"father_contact_number\": null, \"alternative_mobile_number\": null}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 19:57:52', '2026-06-08 19:57:52'),
(224, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"institute\": \"both\", \"school_id\": \"21\"}', '{\"institute\": \"school\", \"school_id\": 7}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 20:08:05', '2026-06-08 20:08:05'),
(225, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"is_active\": true}', '{\"is_active\": false}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 14:46:13', '2026-06-09 14:46:13'),
(226, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"is_active\": false}', '{\"is_active\": true}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 14:46:59', '2026-06-09 14:46:59'),
(227, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"is_active\": true}', '{\"is_active\": false}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 15:43:21', '2026-06-09 15:43:21'),
(228, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"is_active\": false}', '{\"is_active\": true}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 18:52:57', '2026-06-09 18:52:57'),
(229, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"is_active\": true}', '{\"is_active\": false}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 18:53:08', '2026-06-09 18:53:08'),
(230, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"is_active\": false}', '{\"is_active\": true}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 18:54:50', '2026-06-09 18:54:50'),
(231, NULL, NULL, 'updated', 'App\\Models\\User', 51, '{\"password\": \"$2y$12$pHJeryUxAcqTnfiD/PRJU.4VdYldf89gsgZ9pb5QcNIVJlh5.5.W2\", \"remember_token\": null}', '{\"password\": \"$2y$12$smK10yZ7toXU96XUQ3IOo.vv11G4/9Skjv6jmCfqAL7NOdte669si\", \"remember_token\": \"AMyab2iIfwW7XSwxoFPrrQYpjHaHN9vf4opJbh7SoHuT6Su1tuu1RJ2pGVXi\"}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-06-09 18:56:12', '2026-06-09 18:56:12'),
(232, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqQuestion', 3, NULL, '{\"id\": 3, \"points\": 1, \"module_id\": \"6\", \"explanation\": null, \"submodule_id\": 13, \"question_text\": \"what is your name?\", \"question_image\": null}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 20:54:55', '2026-06-09 20:54:55'),
(233, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 9, NULL, '{\"id\": 9, \"is_correct\": true, \"option_text\": \"IDK\", \"question_id\": 3}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 20:54:55', '2026-06-09 20:54:55'),
(234, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 10, NULL, '{\"id\": 10, \"is_correct\": true, \"option_text\": \"Why should I tell you?\", \"question_id\": 3}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 20:54:55', '2026-06-09 20:54:55'),
(235, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 11, NULL, '{\"id\": 11, \"is_correct\": true, \"option_text\": \"None of your concern\", \"question_id\": 3}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 20:54:55', '2026-06-09 20:54:55'),
(236, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 12, NULL, '{\"id\": 12, \"is_correct\": false, \"option_text\": \"Ayush\", \"question_id\": 3}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 20:54:55', '2026-06-09 20:54:55'),
(237, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqQuestion', 4, NULL, '{\"id\": 4, \"points\": 1, \"module_id\": \"6\", \"explanation\": null, \"submodule_id\": 13, \"question_text\": \"1 + 1\", \"question_image\": null}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 20:56:51', '2026-06-09 20:56:51'),
(238, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 13, NULL, '{\"id\": 13, \"is_correct\": false, \"option_text\": \"11\", \"question_id\": 4}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 20:56:51', '2026-06-09 20:56:51'),
(239, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 14, NULL, '{\"id\": 14, \"is_correct\": false, \"option_text\": \"1+1\", \"question_id\": 4}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 20:56:51', '2026-06-09 20:56:51'),
(240, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 15, NULL, '{\"id\": 15, \"is_correct\": false, \"option_text\": \"0\", \"question_id\": 4}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 20:56:51', '2026-06-09 20:56:51'),
(241, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 16, NULL, '{\"id\": 16, \"is_correct\": true, \"option_text\": \"2\", \"question_id\": 4}', '27.57.176.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-09 20:56:51', '2026-06-09 20:56:51'),
(242, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"institute\": \"school\"}', '{\"institute\": \"both\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 13:31:51', '2026-06-10 13:31:51'),
(243, 51, 'Ayush Prajapati', 'created', 'App\\Models\\School', 24, NULL, '{\"id\": 24, \"code\": \"084\", \"logo\": null, \"name\": \"college 2\", \"email\": null, \"phone\": \"5555555555\", \"address\": \"surat\", \"institute\": \"college\", \"is_active\": true, \"created_at\": \"2026-06-10 09:34:35\", \"updated_at\": \"2026-06-10 09:34:35\", \"national_coordinator_id\": 51}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 13:34:35', '2026-06-10 13:34:35'),
(244, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 55, NULL, '{\"id\": 55, \"name\": \"test fac\", \"email\": \"testfac@ex.com\", \"password\": \"$2y$12$YAVqhbclZhm38cSgyzKaIuL6YHM.jQ7DcRV.Gwm2dLNQRmw0MM3ti\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 21, \"created_at\": \"2026-06-10 10:16:48\", \"updated_at\": \"2026-06-10 10:16:48\", \"passport_expiry\": null, \"passport_number\": null}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:16:48', '2026-06-10 14:16:48'),
(245, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Faculty', 7, NULL, '{\"id\": 7, \"city\": \"navsari\", \"image\": null, \"state\": null, \"gender\": \"female\", \"address\": null, \"program\": null, \"section\": \"[\\\"A\\\"]\", \"user_id\": 55, \"class_id\": \"[15]\", \"semester\": null, \"institute\": \"school\", \"is_active\": true, \"school_id\": 21, \"created_at\": \"2026-06-10 10:16:48\", \"department\": null, \"updated_at\": \"2026-06-10 10:16:48\", \"blood_group\": null, \"roll_number\": null, \"date_of_birth\": \"2026-06-10 00:00:00\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:16:48', '2026-06-10 14:16:48'),
(246, 51, 'Ayush Prajapati', 'deleted', 'App\\Models\\Faculty', 7, '{\"id\": \"7\", \"city\": \"navsari\", \"image\": null, \"state\": null, \"gender\": \"female\", \"address\": null, \"program\": null, \"section\": \"[\\\"A\\\"]\", \"user_id\": \"55\", \"class_id\": \"[15]\", \"semester\": null, \"institute\": \"school\", \"is_active\": \"1\", \"school_id\": \"21\", \"created_at\": \"2026-06-10 10:16:48\", \"department\": null, \"state_code\": null, \"updated_at\": \"2026-06-10 10:16:48\", \"blood_group\": null, \"roll_number\": null, \"academic_year\": null, \"date_of_birth\": \"2026-06-10\", \"passport_expiry\": null, \"passport_number\": null}', NULL, '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:21:37', '2026-06-10 14:21:37'),
(247, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"institute\": \"both\"}', '{\"institute\": \"school\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:35:36', '2026-06-10 14:35:36'),
(248, 20, 'Muffadalbodgam', 'created', 'App\\Models\\User', 56, NULL, '{\"id\": 56, \"name\": \"dummy\", \"email\": \"jexefi9671@herojp.com\", \"phone\": \"8000000000\", \"avatar\": null, \"password\": \"$2y$12$zDeq3a2IdttefO3ew2prdeDepsuf5iCYvq/i9IylW2GiFJOVKOceu\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-06-10 10:39:48\", \"updated_at\": \"2026-06-10 10:39:48\", \"passport_expiry\": null, \"passport_number\": null}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-10 14:39:48', '2026-06-10 14:39:48'),
(249, 56, 'dummy', 'created', 'App\\Models\\User', 57, NULL, '{\"id\": 57, \"name\": \"Muffadal bodgam\", \"email\": \"musffadal.bodgam.efsoulss@gmail.com\", \"password\": \"$2y$12$aht13xqQY72FnBQ93BknpOlKhTqUN5tXnIUgDEnt4.KoupjUPKkje\", \"institute\": \"school\", \"is_active\": true, \"school_id\": 1, \"created_at\": \"2026-06-10 10:42:07\", \"updated_at\": \"2026-06-10 10:42:07\", \"passport_expiry\": null, \"passport_number\": null}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-10 14:42:07', '2026-06-10 14:42:07'),
(250, 56, 'dummy', 'created', 'App\\Models\\Faculty', 8, NULL, '{\"id\": 8, \"city\": \"dd\", \"image\": null, \"state\": null, \"gender\": \"male\", \"address\": null, \"program\": null, \"section\": \"[\\\"A\\\"]\", \"user_id\": 57, \"class_id\": \"[1]\", \"semester\": null, \"institute\": \"school\", \"is_active\": true, \"school_id\": 1, \"created_at\": \"2026-06-10 10:42:07\", \"department\": null, \"updated_at\": \"2026-06-10 10:42:07\", \"blood_group\": null, \"roll_number\": null, \"date_of_birth\": \"2026-06-02 00:00:00\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-10 14:42:07', '2026-06-10 14:42:07'),
(251, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqQuestion', 5, NULL, '{\"id\": 5, \"points\": 1, \"module_id\": \"6\", \"explanation\": null, \"submodule_id\": 13, \"question_text\": \"What is your name?\", \"question_image\": null}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:54:03', '2026-06-10 14:54:03'),
(252, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 17, NULL, '{\"id\": 17, \"is_correct\": true, \"option_text\": \"IDK\", \"question_id\": 5}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:54:03', '2026-06-10 14:54:03'),
(253, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 18, NULL, '{\"id\": 18, \"is_correct\": true, \"option_text\": \"Why should I tell you?\", \"question_id\": 5}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:54:03', '2026-06-10 14:54:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `event`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(254, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 19, NULL, '{\"id\": 19, \"is_correct\": true, \"option_text\": \"None of your concern\", \"question_id\": 5}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:54:03', '2026-06-10 14:54:03'),
(255, 3, 'Rutu Bhatt', 'created', 'App\\Models\\McqOption', 20, NULL, '{\"id\": 20, \"is_correct\": false, \"option_text\": \"Ayush\", \"question_id\": 5}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:54:03', '2026-06-10 14:54:03'),
(256, 3, 'Rutu Bhatt', 'deleted', 'App\\Models\\Submodule', 13, '{\"id\": \"13\", \"type\": \"mcq_test\", \"order\": \"6\", \"title\": \"Quiz\", \"overview\": null, \"file_path\": null, \"module_id\": \"6\", \"created_at\": \"2026-06-08 10:21:18\", \"deleted_at\": \"2026-06-10 10:54:49\", \"updated_at\": \"2026-06-10 10:54:49\", \"mcq_shuffle\": \"0\", \"external_url\": null, \"delivery_mode\": \"virtual\", \"mcq_max_attempts\": \"3\", \"mcq_pass_percent\": \"60\", \"mcq_show_answers\": \"after_attempts\", \"link_visible_time\": null, \"requires_proof_upload\": \"0\", \"mcq_time_limit_minutes\": null}', NULL, '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:54:49', '2026-06-10 14:54:49'),
(257, 36, 'Testing', 'updated', 'App\\Models\\User', 51, '{\"is_active\": true}', '{\"is_active\": false}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:57:20', '2026-06-10 14:57:20'),
(258, 51, 'Ayush Prajapati', 'updated', 'App\\Models\\User', 51, '{\"remember_token\": \"AMyab2iIfwW7XSwxoFPrrQYpjHaHN9vf4opJbh7SoHuT6Su1tuu1RJ2pGVXi\"}', '{\"remember_token\": \"dka02feGosAkyIm0N6DHxY4n7zLQQpVMZ7vCuzNOZv5YGlc5XNhRNdqkLgJw\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 14:57:22', '2026-06-10 14:57:22'),
(259, 36, 'Testing', 'updated', 'App\\Models\\User', 51, '{\"is_active\": false}', '{\"is_active\": true}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-10 15:00:46', '2026-06-10 15:00:46'),
(260, NULL, NULL, 'updated', 'App\\Models\\User', 51, '{\"password\": \"$2y$12$smK10yZ7toXU96XUQ3IOo.vv11G4/9Skjv6jmCfqAL7NOdte669si\", \"remember_token\": \"dka02feGosAkyIm0N6DHxY4n7zLQQpVMZ7vCuzNOZv5YGlc5XNhRNdqkLgJw\"}', '{\"password\": \"$2y$12$YJSrUKhGxnWnzY3G5CXSs.VuYf7LcbUUla4l.r9GsKK1TC5tKjRXu\", \"remember_token\": \"JxgthzVMsGWtNvUn47DUEtnrI1jy4HU7ZEYvQb3o10fz4GCgnOE0Squvv2dk\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-06-10 15:02:18', '2026-06-10 15:02:18'),
(261, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\User', 20, '{\"remember_token\": \"zHXn7nZwn0Jq0yF1aRlvGWHaMAu9rUiIjpK0LzIc2aOWK5PILbCJ6M1fd7qT\"}', '{\"remember_token\": \"weTCtpKTE8a4RuBTicUCxc4m22ekPmAy4orE8q4alIlXLCo5Tkykci4uFNC6\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-10 16:05:25', '2026-06-10 16:05:25'),
(262, NULL, NULL, 'updated', 'App\\Models\\User', 2, '{\"password\": \"$2y$12$jj3mR2eQkmaSUqWmlILkU.IAs8ZukpLAAT.SsWkGEDzt7QEhs/Q/2\", \"remember_token\": null}', '{\"password\": \"$2y$12$Xuv2nFp2WIaVH7o5Qqxr6uDhd/7ub/UoTDcjZ1P.N2FsS8XVIjJgW\", \"remember_token\": \"cQaqnTSLS1JonAAehNzJ7LJ8V227JJPOShib90hd8984J2JRgpM3jCDahXhs\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-10 16:06:09', '2026-06-10 16:06:09'),
(263, NULL, 'SuperAdmin 2', 'updated', 'App\\Models\\User', 11, '{\"email\": \"vishal@gmqail.com\"}', '{\"email\": \"dojit98673@aspensif.com\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-10 16:09:19', '2026-06-10 16:09:19'),
(264, NULL, 'SuperAdmin 2', 'updated', 'App\\Models\\User', 2, '{\"remember_token\": \"cQaqnTSLS1JonAAehNzJ7LJ8V227JJPOShib90hd8984J2JRgpM3jCDahXhs\"}', '{\"remember_token\": \"6JVZxdqOJGfapgSjuzxTByGYPjt6FT7AdYS1LlK8FmhXnMoYCWq8EiMQRvk6\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-10 16:09:29', '2026-06-10 16:09:29'),
(265, NULL, NULL, 'updated', 'App\\Models\\User', 11, '{\"password\": \"$2y$12$f8p2h4.6RbceSV.8ZRWode9H5UzU9MGATZrZ.qpNKthwfByU6vWcS\", \"remember_token\": null}', '{\"password\": \"$2y$12$QxDidGNm5HRe.lWAMReQd.b7wEdiZIlAkYt0jshlXIUv8jllC.wxG\", \"remember_token\": \"SD6zs0gPbbVcykQjm1UbO2xCBGFVrHjqYKOnNtnF3lSZiIErmOpGzSISmXYZ\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-10 16:10:19', '2026-06-10 16:10:19'),
(266, 20, 'Muffadalbodgam', 'created', 'App\\Models\\School', 25, NULL, '{\"id\": 25, \"code\": \"99\", \"logo\": null, \"name\": \"bems\", \"email\": null, \"phone\": \"5555555558\", \"address\": \"3333\", \"institute\": \"school\", \"is_active\": true, \"created_at\": \"2026-06-10 13:50:46\", \"updated_at\": \"2026-06-10 13:50:46\", \"national_coordinator_id\": 20}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-10 17:50:46', '2026-06-10 17:50:46'),
(267, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"institute\": \"school\"}', '{\"institute\": \"both\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-11 14:25:30', '2026-06-11 14:25:30'),
(268, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 58, NULL, '{\"id\": 58, \"name\": \"AP\", \"email\": \"ap1@example.com\", \"phone\": \"7777777777\", \"avatar\": null, \"password\": \"$2y$12$5oZA0fDLEBURQP.j0uo5AuimXzrH222o6UbhmPBOFxOpr0Rd5dvJ6\", \"institute\": \"both\", \"is_active\": true, \"created_at\": \"2026-06-11 10:27:17\", \"updated_at\": \"2026-06-11 10:27:17\", \"passport_expiry\": null, \"passport_number\": null}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-11 14:27:17', '2026-06-11 14:27:17'),
(269, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 51, '{\"institute\": \"both\"}', '{\"institute\": \"school\"}', '182.65.193.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-11 16:21:45', '2026-06-11 16:21:45'),
(270, NULL, 'SuperAdmin 2', 'updated', 'App\\Models\\User', 2, '{\"password\": \"$2y$12$Xuv2nFp2WIaVH7o5Qqxr6uDhd/7ub/UoTDcjZ1P.N2FsS8XVIjJgW\"}', '{\"password\": \"$2y$12$7EmLcADzpBBFMZ02p4X5Uuk5J1TvtimU5rJgj4EPDfXMDhj7zMklu\"}', '223.235.172.240', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-12 16:11:26', '2026-06-12 16:11:26'),
(271, 20, 'Muffadalbodgam', 'deleted', 'App\\Models\\User', 2, '{\"id\": \"2\", \"name\": \"SuperAdmin 2\", \"email\": \"muffadalbodgam@efsouls.com\", \"phone\": \"3333333333\", \"avatar\": null, \"password\": \"$2y$12$7EmLcADzpBBFMZ02p4X5Uuk5J1TvtimU5rJgj4EPDfXMDhj7zMklu\", \"institute\": \"school\", \"is_active\": \"1\", \"is_alumni\": \"0\", \"school_id\": null, \"created_at\": \"2026-05-21 05:54:10\", \"deleted_at\": \"2026-05-23 12:36:12\", \"role_level\": \"0\", \"updated_at\": \"2026-06-12 12:11:26\", \"remember_token\": \"YyucNsYOJqDiXopf5oSEkpLgx1yHomefkhyKPpwfjoooShYpl2nAbGf2Idgp\", \"passport_expiry\": null, \"passport_number\": null, \"email_verified_at\": null}', NULL, '223.235.172.240', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-12 16:16:56', '2026-06-12 16:16:56'),
(272, 20, 'Muffadalbodgam', 'created', 'App\\Models\\User', 59, NULL, '{\"id\": 59, \"name\": \"Muffadal bodgam\", \"email\": \"muffadalbodgam@efsouls.com\", \"phone\": \"2000000000\", \"avatar\": null, \"password\": \"$2y$12$TcdakI.VV7wbJ6KGVDTwx.hGnlNj67JxMxbJS1wDb2jOPtjX17V6e\", \"is_active\": true, \"created_at\": \"2026-06-12 12:17:24\", \"updated_at\": \"2026-06-12 12:17:24\", \"passport_expiry\": null, \"passport_number\": null}', '223.235.172.240', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-12 16:17:24', '2026-06-12 16:17:24'),
(273, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\McqOption', 1, '{\"is_correct\": \"0\"}', '{\"is_correct\": false}', '223.235.172.240', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-12 16:39:37', '2026-06-12 16:39:37'),
(274, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\McqOption', 2, '{\"is_correct\": \"0\"}', '{\"is_correct\": false}', '223.235.172.240', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-12 16:39:37', '2026-06-12 16:39:37'),
(275, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\McqOption', 3, '{\"is_correct\": \"0\"}', '{\"is_correct\": false}', '223.235.172.240', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-12 16:39:37', '2026-06-12 16:39:37'),
(276, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\McqOption', 4, '{\"is_correct\": \"0\"}', '{\"is_correct\": false}', '223.235.172.240', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-12 16:39:37', '2026-06-12 16:39:37'),
(277, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\Module', 2, '{\"overview\": null}', '{\"overview\": \"<p>s</p>\"}', '223.235.172.240', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-12 16:39:37', '2026-06-12 16:39:37'),
(278, 20, 'Muffadalbodgam', 'updated', 'App\\Models\\Course', 1, '{\"is_enrollable\": false}', '{\"is_enrollable\": true}', '223.235.172.240', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-12 16:39:38', '2026-06-12 16:39:38'),
(279, 51, 'Ayush Prajapati', 'updated', 'App\\Models\\User', 51, '{\"password\": \"$2y$12$YJSrUKhGxnWnzY3G5CXSs.VuYf7LcbUUla4l.r9GsKK1TC5tKjRXu\"}', '{\"password\": \"$2y$12$811IlaiPEQfZ7g2Qn65r6.6RHoC9rVd0kmufUFGCV0Pktqlxs6U.2\"}', '223.235.172.240', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:151.0) Gecko/20100101 Firefox/151.0', '2026-06-12 18:26:18', '2026-06-12 18:26:18'),
(280, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\Course', 7, '{\"status\": \"published\"}', '{\"status\": \"draft\"}', '122.170.27.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-15 14:36:00', '2026-06-15 14:36:00'),
(281, 40, 'Vasava Shreyansh', 'updated', 'App\\Models\\User', 40, '{\"password\": \"$2y$12$eAUghxVA4Jl1u4ZwHYmsXO2te8nscJTsCALcN6YONlRTRU7GhXjXG\"}', '{\"password\": \"$2y$12$SjVgGQqzlYLFWzrbyp.fCOaVCWIB/9ImAQDmzH/5ZdeOzW67v34iq\"}', '122.170.27.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-15 17:54:04', '2026-06-15 17:54:04'),
(282, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\McqOption', 1, '{\"is_correct\": \"0\"}', '{\"is_correct\": false}', '122.170.27.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-15 18:27:49', '2026-06-15 18:27:49'),
(283, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\McqOption', 2, '{\"is_correct\": \"0\"}', '{\"is_correct\": false}', '122.170.27.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-15 18:27:49', '2026-06-15 18:27:49'),
(284, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\McqOption', 3, '{\"is_correct\": \"0\"}', '{\"is_correct\": true}', '122.170.27.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-15 18:27:49', '2026-06-15 18:27:49'),
(285, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\McqOption', 4, '{\"is_correct\": \"0\"}', '{\"is_correct\": false}', '122.170.27.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-15 18:27:49', '2026-06-15 18:27:49'),
(286, 43, 'Vasava Shreyansh', 'updated', 'App\\Models\\User', 43, '{\"password\": \"$2y$12$4vC2BXWF0BifFCNtHW1ZIuEELttYQq9lLFwFv5bYDOdlw/sN94DnG\"}', '{\"password\": \"$2y$12$zAuf0A7GGos4INrYEBrusu3hBs8S59yHtGj/lDca3JHK2bdEFVae6\"}', '122.170.27.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-15 18:56:36', '2026-06-15 18:56:36'),
(287, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\Course', 7, '{\"status\": \"draft\"}', '{\"status\": \"published\"}', '122.170.27.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-15 19:04:54', '2026-06-15 19:04:54'),
(288, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\User', 43, '{\"passport_expiry\": \"2026-06-08T18:30:00.000000Z\"}', '{\"passport_expiry\": \"2026-07-15 00:00:00\"}', '122.170.27.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-15 19:17:46', '2026-06-15 19:17:46'),
(289, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\Student', 11, '{\"roll_number\": null, \"mobile_number\": null, \"parent_mobile\": \"08320635489\"}', '{\"roll_number\": \"54\", \"mobile_number\": \"8320635489\", \"parent_mobile\": \"0320635489\"}', '122.170.27.105', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-15 19:17:46', '2026-06-15 19:17:46'),
(290, 3, 'Rutu Bhatt', 'created', 'App\\Models\\User', 60, NULL, '{\"id\": 60, \"name\": \"Ayush\", \"email\": \"230843116001@gmail.com\", \"password\": \"$2y$12$VPTu2v1CRvO/2ix2FAcI9.HRbSbgfj1PHXZcoIdS3k/qhMN/nY73K\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 7, \"created_at\": \"2026-06-16 14:37:26\", \"updated_at\": \"2026-06-16 14:37:26\", \"passport_expiry\": null, \"passport_number\": null}', '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-16 18:37:26', '2026-06-16 18:37:26'),
(291, 3, 'Rutu Bhatt', 'created', 'App\\Models\\Student', 20, NULL, '{\"id\": 20, \"city\": \"surat\", \"image\": null, \"state\": null, \"gender\": \"male\", \"section\": \"A\", \"user_id\": 60, \"class_id\": 8, \"institute\": \"school\", \"is_active\": true, \"school_id\": 7, \"created_at\": \"2026-06-16 14:37:26\", \"updated_at\": \"2026-06-16 14:37:26\", \"blood_group\": null, \"father_name\": null, \"parent_name\": null, \"roll_number\": \"13\", \"date_of_birth\": \"2026-06-16 00:00:00\", \"mobile_number\": null, \"parent_mobile\": null, \"father_contact_number\": null, \"alternative_mobile_number\": null}', '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-16 18:37:26', '2026-06-16 18:37:26'),
(292, 52, 'Ayush', 'updated', 'App\\Models\\User', 52, '{\"password\": \"$2y$12$rnLggDoQ3JTfZ2aA2.lUaOStfL5/TS/QlOtQH7N9ZgOU2Pa0MJZ9i\"}', '{\"password\": \"$2y$12$Nc.vG2r3Cfu1JYXUTYtdl.wEiaJRxT.SjWelXLzx6plBXWElsV5Hi\"}', '122.170.52.101', 'Dart/3.12 (dart:io)', '2026-06-16 18:41:52', '2026-06-16 18:41:52'),
(293, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\Course', 7, '{\"is_enrollable\": false}', '{\"is_enrollable\": true}', '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-16 18:48:10', '2026-06-16 18:48:10'),
(294, 3, 'Rutu Bhatt', 'updated', 'App\\Models\\User', 60, '{\"email\": \"230843116001@gmail.com\"}', '{\"email\": \"it.230843116001@gmail.com\"}', '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-16 19:00:37', '2026-06-16 19:00:37'),
(295, 3, 'Rutu Bhatt', 'deleted', 'App\\Models\\Student', 20, '{\"id\": \"20\", \"city\": \"surat\", \"image\": null, \"state\": null, \"gender\": \"male\", \"address\": null, \"program\": null, \"section\": \"A\", \"user_id\": \"60\", \"class_id\": \"8\", \"semester\": null, \"institute\": \"school\", \"is_active\": \"1\", \"school_id\": \"7\", \"created_at\": \"2026-06-16 14:37:26\", \"department\": null, \"state_code\": null, \"updated_at\": \"2026-06-16 14:37:26\", \"blood_group\": null, \"father_name\": null, \"parent_name\": null, \"roll_number\": \"13\", \"academic_year\": null, \"date_of_birth\": \"2026-06-16\", \"mobile_number\": null, \"parent_mobile\": null, \"parent_user_id\": null, \"father_contact_number\": null, \"alternative_mobile_number\": null}', NULL, '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-16 19:07:09', '2026-06-16 19:07:09'),
(296, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\Event', 1, '{\"year\": null}', '{\"year\": 2025}', '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-16 19:47:52', '2026-06-16 19:47:52'),
(297, 10, 'Shreyansh Vasava', 'deleted', 'App\\Models\\Student', 11, '{\"id\": \"11\", \"city\": \"Selamba\", \"image\": null, \"state\": \"Gujarat\", \"gender\": \"male\", \"address\": null, \"program\": null, \"section\": \"A\", \"user_id\": \"43\", \"class_id\": \"8\", \"semester\": null, \"institute\": \"school\", \"is_active\": \"1\", \"school_id\": \"7\", \"created_at\": \"2026-06-02 16:50:22\", \"deleted_at\": \"2026-06-17 17:08:22\", \"department\": null, \"state_code\": null, \"updated_at\": \"2026-06-17 17:08:22\", \"blood_group\": \"B-\", \"father_name\": null, \"parent_name\": \"pratapbhai\", \"roll_number\": \"54\", \"academic_year\": null, \"date_of_birth\": \"2026-01-13\", \"mobile_number\": \"8320635489\", \"parent_mobile\": \"0320635489\", \"parent_user_id\": null, \"academic_year_id\": null, \"father_contact_number\": null, \"alternative_mobile_number\": null}', NULL, '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-17 21:08:22', '2026-06-17 21:08:22'),
(298, 3, 'Rutu Bhatt', 'deleted', 'App\\Models\\Course', 2, '{\"id\": \"2\", \"title\": \"Visit\", \"status\": \"published\", \"end_date\": \"2026-05-31\", \"created_at\": \"2026-05-27 03:10:35\", \"deleted_at\": null, \"start_date\": \"2026-05-27\", \"updated_at\": \"2026-05-27 03:10:35\", \"cover_image\": \"courses/01KSKPK772KZJXX21S714B8637.jpg\", \"description\": \"<p></p>\", \"total_hours\": null, \"is_enrollable\": \"0\", \"certificate_id\": null, \"enrollment_type\": \"open\", \"pass_percentage\": \"70\", \"academic_year_id\": null, \"course_details_pdf\": null, \"certificate_builder_id\": null}', NULL, '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-18 13:29:24', '2026-06-18 13:29:24'),
(299, 10, 'Shreyansh Vasava', 'deleted', 'App\\Models\\Student', 11, '{\"id\": \"11\", \"city\": \"Selamba\", \"image\": null, \"state\": \"Gujarat\", \"gender\": \"male\", \"address\": null, \"program\": null, \"section\": \"A\", \"user_id\": \"43\", \"class_id\": \"8\", \"semester\": null, \"institute\": \"school\", \"is_active\": \"1\", \"school_id\": \"7\", \"created_at\": \"2026-06-02 16:50:22\", \"deleted_at\": \"2026-06-17 17:08:22\", \"department\": null, \"state_code\": null, \"updated_at\": \"2026-06-17 17:08:22\", \"blood_group\": \"B-\", \"father_name\": null, \"parent_name\": \"pratapbhai\", \"roll_number\": \"54\", \"academic_year\": null, \"date_of_birth\": \"2026-01-13\", \"mobile_number\": \"8320635489\", \"parent_mobile\": \"0320635489\", \"parent_user_id\": null, \"academic_year_id\": null, \"father_contact_number\": null, \"alternative_mobile_number\": null}', NULL, '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-18 14:20:25', '2026-06-18 14:20:25'),
(300, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\Module', 1, '{\"type\": \"video\", \"overview\": null, \"mcq_enabled\": true, \"mcq_shuffle\": true}', '{\"type\": \"assignment\", \"overview\": \"<ol start=\\\"1\\\"><li><p>Upload a file/image and write any necessary notes, then submit the assignment.</p></li></ol>\", \"mcq_enabled\": false, \"mcq_shuffle\": false}', '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-18 14:28:57', '2026-06-18 14:28:57'),
(301, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\Course', 9, NULL, '{\"id\": 9, \"title\": \"Test \", \"status\": \"published\", \"end_date\": \"2026-06-20 00:00:00\", \"created_at\": \"2026-06-18 10:58:17\", \"start_date\": \"2026-06-18 00:00:00\", \"updated_at\": \"2026-06-18 10:58:17\", \"cover_image\": \"courses/01KVCK75XFMGYBZY8RGZHVR7EW.jpg\", \"description\": \"<p>Course details <strong><mark>outline the essential information about an educational program or training module</mark></strong>. Key components typically include the <strong>course syllabus, duration, eligibility criteria, fees,</strong> and <strong>career outcomes</strong>. You can explore thousands of online programs and certifications through providers like <a href=\\\"https://www.coursera.org/\\\" target=\\\"_blank\\\" rel=\\\"noopener\\\" class=\\\"H23r4e\\\"><strong><u>Coursera</u></strong></a> or <a href=\\\"https://www.edx.org/\\\" target=\\\"_blank\\\" rel=\\\"noopener\\\" class=\\\"H23r4e\\\"><strong><u>edX</u></strong></a>. [<a href=\\\"https://www.lawinsider.com/dictionary/course-details\\\">1</a>, <a href=\\\"https://www.facebook.com/ImarticusLearning/videos/to-work-in-big-4-it-often-takes-more-than-just-a-degreemany-students-explore-cer/1007138771961077/\\\">2</a>, <a href=\\\"https://www.coursera.org/\\\">3</a>, <a href=\\\"https://learn.org/articles/what-is-edx\\\">4</a>, <a href=\\\"https://www.techtarget.com/searchhrsoftware/tip/A-list-of-the-most-popular-MOOCs-to-consider\\\">5</a>]</p>\", \"is_enrollable\": true, \"enrollment_type\": \"open\", \"course_details_pdf\": \"courses/details/01KVCK75X6878E57RF41HXPAMC.pdf\"}', '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-18 14:58:17', '2026-06-18 14:58:17'),
(302, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\Module', 7, NULL, '{\"id\": 7, \"type\": \"assignment\", \"title\": \"Test \", \"overview\": \"<ol start=\\\"1\\\"><li><p>Upload a file/image and write any necessary notes, then submit the assignment.</p></li></ol>\", \"course_id\": 9, \"file_path\": null, \"created_at\": \"2026-06-18 10:58:17\", \"updated_at\": \"2026-06-18 10:58:17\", \"mcq_enabled\": false, \"mcq_shuffle\": false, \"scheduled_to\": \"2026-06-26 00:00:00\", \"deadline_date\": \"2026-06-22 00:00:00\", \"is_sequential\": true, \"duration_hours\": 1, \"scheduled_from\": \"2026-06-19 00:00:00\", \"use_submodules\": false, \"scheduled_month\": \"May 2026\", \"mcq_show_answers\": \"after_attempts\", \"reminder_days_before\": 3, \"certificate_issue_condition\": \"completion\", \"provide_completion_certificate\": true, \"provide_participation_certificate\": true}', '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-18 14:58:17', '2026-06-18 14:58:17'),
(303, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\User', 61, NULL, '{\"id\": 61, \"name\": \"nanu\", \"email\": \"nanucreation786@gmail.com\", \"password\": \"$2y$12$UsNdDh.mfiuyvvxjloiKI.aJoJaYj8ex0vFAscNDmvN1zk88OPksa\", \"institute\": \"school\", \"is_active\": true, \"is_alumni\": false, \"school_id\": 7, \"created_at\": \"2026-06-18 14:36:31\", \"updated_at\": \"2026-06-18 14:36:31\", \"passport_expiry\": \"2026-07-11 00:00:00\", \"passport_number\": null}', '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-18 18:36:31', '2026-06-18 18:36:31'),
(304, 10, 'Shreyansh Vasava', 'created', 'App\\Models\\Student', 21, NULL, '{\"id\": 21, \"city\": \"Nevdiamba\", \"image\": null, \"state\": \"GUJARAT\", \"gender\": \"male\", \"section\": \"A\", \"user_id\": 61, \"class_id\": 8, \"institute\": \"school\", \"is_active\": true, \"school_id\": 7, \"created_at\": \"2026-06-18 14:36:31\", \"updated_at\": \"2026-06-18 14:36:31\", \"blood_group\": \"A+\", \"father_name\": \"TEST\", \"parent_name\": \"TEST\", \"roll_number\": \"95\", \"date_of_birth\": \"2020-01-18 00:00:00\", \"mobile_number\": \"8320635487\", \"parent_mobile\": \"7965835768\", \"father_contact_number\": \"8320635482\", \"alternative_mobile_number\": \"8320635489\"}', '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-18 18:36:31', '2026-06-18 18:36:31'),
(305, 10, 'Shreyansh Vasava', 'updated', 'App\\Models\\User', 10, '{\"avatar\": null}', '{\"avatar\": \"user-avatars/01KVD1Z67XKXE3QV7SFZT3DQGM.png\"}', '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-18 19:16:04', '2026-06-18 19:16:04');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('gttp-cache-login_otp_10', 's:6:\"253299\";', 1781845766),
('gttp-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:49:{i:0;a:4:{s:1:\"a\";s:1:\"1\";s:1:\"b\";s:15:\"view_audit_logs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:1;a:3:{s:1:\"a\";s:1:\"2\";s:1:\"b\";s:17:\"create_audit_logs\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";s:1:\"3\";s:1:\"b\";s:15:\"edit_audit_logs\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";s:1:\"4\";s:1:\"b\";s:17:\"delete_audit_logs\";s:1:\"c\";s:3:\"web\";}i:4;a:4:{s:1:\"a\";s:1:\"5\";s:1:\"b\";s:17:\"view_certificates\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:5;a:4:{s:1:\"a\";s:1:\"6\";s:1:\"b\";s:19:\"create_certificates\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:6;a:4:{s:1:\"a\";s:1:\"7\";s:1:\"b\";s:17:\"edit_certificates\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:7;a:4:{s:1:\"a\";s:1:\"8\";s:1:\"b\";s:19:\"delete_certificates\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:6;}}i:8;a:4:{s:1:\"a\";s:1:\"9\";s:1:\"b\";s:12:\"view_courses\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:6;}}i:9;a:4:{s:1:\"a\";s:2:\"10\";s:1:\"b\";s:14:\"create_courses\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:10;a:4:{s:1:\"a\";s:2:\"11\";s:1:\"b\";s:12:\"edit_courses\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:11;a:4:{s:1:\"a\";s:2:\"12\";s:1:\"b\";s:14:\"delete_courses\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:6;}}i:12;a:4:{s:1:\"a\";s:2:\"13\";s:1:\"b\";s:20:\"view_student_reports\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:13;a:4:{s:1:\"a\";s:2:\"14\";s:1:\"b\";s:22:\"create_student_reports\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:14;a:4:{s:1:\"a\";s:2:\"15\";s:1:\"b\";s:20:\"edit_student_reports\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:15;a:4:{s:1:\"a\";s:2:\"16\";s:1:\"b\";s:22:\"delete_student_reports\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:6;}}i:16;a:4:{s:1:\"a\";s:2:\"17\";s:1:\"b\";s:11:\"view_events\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:17;a:4:{s:1:\"a\";s:2:\"18\";s:1:\"b\";s:13:\"create_events\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:18;a:4:{s:1:\"a\";s:2:\"19\";s:1:\"b\";s:11:\"edit_events\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:19;a:4:{s:1:\"a\";s:2:\"20\";s:1:\"b\";s:13:\"delete_events\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:2;i:1;i:3;i:2;i:6;}}i:20;a:4:{s:1:\"a\";s:2:\"21\";s:1:\"b\";s:14:\"view_faculties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:21;a:4:{s:1:\"a\";s:2:\"22\";s:1:\"b\";s:16:\"create_faculties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:22;a:4:{s:1:\"a\";s:2:\"23\";s:1:\"b\";s:14:\"edit_faculties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:23;a:4:{s:1:\"a\";s:2:\"24\";s:1:\"b\";s:16:\"delete_faculties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:2;i:1;i:3;i:2;i:4;i:3;i:6;}}i:24;a:4:{s:1:\"a\";s:2:\"25\";s:1:\"b\";s:12:\"view_notices\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:6;}}i:25;a:4:{s:1:\"a\";s:2:\"26\";s:1:\"b\";s:14:\"create_notices\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:6;}}i:26;a:4:{s:1:\"a\";s:2:\"27\";s:1:\"b\";s:12:\"edit_notices\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:6;}}i:27;a:4:{s:1:\"a\";s:2:\"28\";s:1:\"b\";s:14:\"delete_notices\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:2;i:1;i:3;i:2;i:6;}}i:28;a:4:{s:1:\"a\";s:2:\"29\";s:1:\"b\";s:10:\"view_roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:29;a:4:{s:1:\"a\";s:2:\"30\";s:1:\"b\";s:12:\"create_roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:30;a:4:{s:1:\"a\";s:2:\"31\";s:1:\"b\";s:10:\"edit_roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:31;a:4:{s:1:\"a\";s:2:\"32\";s:1:\"b\";s:12:\"delete_roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:32;a:4:{s:1:\"a\";s:2:\"33\";s:1:\"b\";s:19:\"view_school_classes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:33;a:4:{s:1:\"a\";s:2:\"34\";s:1:\"b\";s:21:\"create_school_classes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:34;a:4:{s:1:\"a\";s:2:\"35\";s:1:\"b\";s:19:\"edit_school_classes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:35;a:4:{s:1:\"a\";s:2:\"36\";s:1:\"b\";s:21:\"delete_school_classes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:2;i:1;i:3;i:2;i:4;i:3;i:6;}}i:36;a:4:{s:1:\"a\";s:2:\"37\";s:1:\"b\";s:12:\"view_schools\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:37;a:4:{s:1:\"a\";s:2:\"38\";s:1:\"b\";s:14:\"create_schools\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:38;a:4:{s:1:\"a\";s:2:\"39\";s:1:\"b\";s:12:\"edit_schools\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:39;a:4:{s:1:\"a\";s:2:\"40\";s:1:\"b\";s:14:\"delete_schools\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:6;}}i:40;a:4:{s:1:\"a\";s:2:\"41\";s:1:\"b\";s:13:\"view_students\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:41;a:4:{s:1:\"a\";s:2:\"42\";s:1:\"b\";s:15:\"create_students\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:42;a:4:{s:1:\"a\";s:2:\"43\";s:1:\"b\";s:13:\"edit_students\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:43;a:4:{s:1:\"a\";s:2:\"44\";s:1:\"b\";s:15:\"delete_students\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:2;i:1;i:3;i:2;i:4;i:3;i:6;}}i:44;a:4:{s:1:\"a\";s:2:\"45\";s:1:\"b\";s:10:\"view_users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:45;a:4:{s:1:\"a\";s:2:\"46\";s:1:\"b\";s:12:\"create_users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:46;a:4:{s:1:\"a\";s:2:\"47\";s:1:\"b\";s:10:\"edit_users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:47;a:4:{s:1:\"a\";s:2:\"48\";s:1:\"b\";s:12:\"delete_users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:6;}}i:48;a:4:{s:1:\"a\";s:2:\"49\";s:1:\"b\";s:14:\"view_dashboard\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}}s:5:\"roles\";a:5:{i:0;a:3:{s:1:\"a\";s:1:\"2\";s:1:\"b\";s:11:\"Super Admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";s:1:\"1\";s:1:\"b\";s:20:\"National Coordinator\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";s:1:\"6\";s:1:\"b\";s:5:\"Admin\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";s:1:\"4\";s:1:\"b\";s:7:\"Faculty\";s:1:\"c\";s:3:\"web\";}i:4;a:3:{s:1:\"a\";s:1:\"3\";s:1:\"b\";s:9:\"Principal\";s:1:\"c\";s:3:\"web\";}}}', 1781931532);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` bigint UNSIGNED NOT NULL,
  `certificate_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `academic_year` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `background` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_title` text COLLATE utf8mb4_unicode_ci,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `course_ids` json DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signature` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signature_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `issued_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `student_id` bigint UNSIGNED DEFAULT NULL,
  `school_id` bigint UNSIGNED DEFAULT NULL,
  `approved_by` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `certificate_number`, `academic_year`, `course_name`, `background`, `title`, `sub_title`, `description`, `course_ids`, `type`, `signature`, `signature_2`, `issued_at`, `created_at`, `updated_at`, `student_id`, `school_id`, `approved_by`) VALUES
(1, NULL, NULL, NULL, 'images/certificate.png', 'Awarded to [student_name]', 'For completing [course]', 'This certificate is awarded to recognize the successful completion of the course [course] offered on the platform [platform_name] by [instructor_name]. The recipient, [student_name], has demonstrated commendable dedication and proficiency.', NULL, NULL, 'images/signature.png', NULL, NULL, '2026-05-21 09:54:09', '2026-05-21 09:54:09', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `certificate_builders`
--

CREATE TABLE `certificate_builders` (
  `id` bigint UNSIGNED NOT NULL,
  `background` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canvas_width` int NOT NULL DEFAULT '930',
  `canvas_height` int NOT NULL DEFAULT '600',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `signature` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `canvas_json` longtext COLLATE utf8mb4_unicode_ci,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orientation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'landscape'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificate_builders`
--

INSERT INTO `certificate_builders` (`id`, `background`, `canvas_width`, `canvas_height`, `title`, `sub_title`, `description`, `signature`, `created_at`, `updated_at`, `canvas_json`, `thumbnail`, `orientation`) VALUES
(1, 'uploads/website-images/certificate.png', 930, 600, 'T1', NULL, NULL, NULL, '2026-06-19 14:29:07', '2026-06-19 14:29:07', NULL, NULL, 'landscape');

-- --------------------------------------------------------

--
-- Table structure for table `certificate_builder_items`
--

CREATE TABLE `certificate_builder_items` (
  `id` bigint UNSIGNED NOT NULL,
  `certificate_id` bigint UNSIGNED DEFAULT NULL,
  `element_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `element_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `text_content` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `font_family` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `font_size` int DEFAULT '16',
  `letter_spacing` int NOT NULL DEFAULT '0',
  `line_height` decimal(4,1) NOT NULL DEFAULT '1.2',
  `font_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'normal',
  `font_weight` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'normal',
  `text_decoration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'none',
  `text_transform` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'none',
  `color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '#000000',
  `text_align` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'left',
  `width` int DEFAULT NULL,
  `height` int DEFAULT NULL,
  `rotation` int NOT NULL DEFAULT '0',
  `z_index` int NOT NULL DEFAULT '0',
  `is_locked` tinyint(1) NOT NULL DEFAULT '0',
  `x_position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `y_position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` bigint UNSIGNED NOT NULL,
  `school_id` bigint UNSIGNED NOT NULL,
  `institute` enum('school','college') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'school',
  `department` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `semester` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `program` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `academic_year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `school_id`, `institute`, `department`, `semester`, `program`, `name`, `section`, `academic_year`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'school', NULL, NULL, NULL, 'Class1', 'A', '2026-2027', '2026-05-21 10:04:55', '2026-05-21 10:04:55', NULL),
(2, 2, 'school', NULL, NULL, NULL, 'Class1', 'B', '2026-2027', '2026-05-21 10:05:20', '2026-06-05 14:27:30', NULL),
(8, 7, 'school', NULL, NULL, NULL, 'Grade 11 Commerce', 'A', '2026-27', '2026-05-27 19:30:38', '2026-05-27 19:32:21', NULL),
(15, 21, 'school', NULL, NULL, NULL, 'Grade 11 Science', 'A', '2026-2027', '2026-06-05 13:57:03', '2026-06-05 13:57:03', NULL),
(16, 21, 'school', NULL, NULL, NULL, 'Grade 11 Science', 'A', '2025-2026', '2026-06-05 13:57:28', '2026-06-05 13:57:28', NULL),
(17, 21, 'school', NULL, NULL, NULL, 'Grade 11 Science', 'B', '2026-2027', '2026-06-05 13:58:15', '2026-06-05 13:58:15', NULL),
(18, 20, 'college', 'Information Technology', '1', 'B. Tech', NULL, NULL, '2026-2027', '2026-06-05 14:00:12', '2026-06-05 14:00:12', NULL),
(19, 20, 'college', 'Computer Science', '1', 'B. Tech', NULL, NULL, '2026-2027', '2026-06-05 14:01:44', '2026-06-05 14:01:44', NULL),
(20, 20, 'college', 'Information Technology', '1', 'B. Tech', NULL, NULL, '2026-2027', '2026-06-05 14:02:09', '2026-06-05 14:02:09', NULL),
(21, 20, 'college', 'Information Technology', '2', 'B. Tech', NULL, NULL, '2026-2027', '2026-06-06 20:13:10', '2026-06-06 20:13:10', NULL),
(22, 21, 'school', NULL, NULL, NULL, 'demo class 1', 'B', '2026-2027', '2026-06-08 18:29:09', '2026-06-08 18:29:36', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `course_details_pdf` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `total_hours` smallint UNSIGNED DEFAULT NULL,
  `enrollment_type` enum('open','invite','batch') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `status` enum('draft','published','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `is_enrollable` tinyint(1) NOT NULL DEFAULT '0',
  `pass_percentage` tinyint UNSIGNED NOT NULL DEFAULT '70',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `certificate_id` bigint UNSIGNED DEFAULT NULL,
  `certificate_builder_id` bigint UNSIGNED DEFAULT NULL,
  `academic_year_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `description`, `course_details_pdf`, `cover_image`, `start_date`, `end_date`, `total_hours`, `enrollment_type`, `status`, `is_enrollable`, `pass_percentage`, `created_at`, `updated_at`, `deleted_at`, `certificate_id`, `certificate_builder_id`, `academic_year_id`) VALUES
(1, 'TRAVEL & TOURISM INDUSTRY STRUCTURE ', '<p>The <strong>Travel &amp; Tourism Industry Structure</strong> is the organization of different sectors that work together to provide travel services. It includes:</p><ul><li><p><strong>Service providers</strong> like airlines, hotels, restaurants, and tourist attractions</p></li><li><p><strong>Intermediaries</strong> such as travel agents and online booking platforms</p></li><li><p><strong>Supporting services</strong> like insurance, visa services, and currency exchange</p></li><li><p><strong>Government bodies</strong> that regulate and promote tourism</p></li><li><p><strong>Tourists</strong>, who are the customers</p></li></ul><p>All these parts work together to plan, manage, and deliver travel experiences.</p>', 'courses/details/01KS9NSHE3S85G49NCPP48GY4X.pdf', 'courses/01KS9NSHE6CK3WP8K5H7WC3XDH.jpg', '2026-05-21', '2026-05-24', NULL, 'open', 'published', 1, 70, '2026-05-21 10:17:12', '2026-06-12 16:39:38', NULL, NULL, NULL, NULL),
(3, 'Introduction to Travel & Tourism Passport to the World', '<p></p>', NULL, NULL, '2026-05-27', '2026-07-01', NULL, 'open', 'published', 0, 70, '2026-05-27 20:07:02', '2026-06-03 15:32:09', '2026-06-03 15:32:09', NULL, NULL, NULL),
(4, 'Introduction to the Travel & Tourism Industry: Passport to the World', '<p>Explore how the global travel and tourism industry works and start your career in the world’s fastest-growing industry.<br><br><strong>Understand the key points of the customer journey in travel</strong></p><p>The travel and tourism sector contributes hundreds of millions of jobs to the global economy each year, and it’s likely to continue increasing.</p><p>On this eight-week course, you’ll explore the customer journey through the eight stages of travel. Each week you’ll focus on a new stage, looking at the various aspects involved from both a customer and business perspective, as well as the trends and possible careers in each industry sector.</p><h2><strong>Develop your understanding of the pre-travel sectors of the tourism industry</strong></h2><p>Not every trip or experience will require the traveller to go through each stage of travel, but when going to a new destination, it’s likely they will use all eight stages.</p><p>You’ll start by delving into finding a destination and making reservations. Alongside discussing the jobs and careers within each stage, you’ll look at how social media and reviews influence decision making and the research around how destinations can better ‘cope with success’.</p><h2><strong>Explore the accommodation and food sectors of the industry</strong></h2><p>The internet has reshaped the travel and tourism industry, especially accommodation. With sites like <a href=\"http://Booking.com\">Booking.com</a> and AirBnB, there is ample opportunity (and competition) for businesses.</p><p>You’ll learn about the different types of hotels, from independent to luxury, as well as the competition from non-hotels. Then you’ll delve into the food sector, exploring the best menus to offer tourists and why it’s difficult to find authentic meals.</p><h2><strong>Discover how travellers share their experiences and feedback in the modern world</strong></h2><p>Towards the end of this course, you’ll delve into the post-travel stages of the tourism industry. This section will guide you through how social media, blogs, and review sites like TripAdvisor have changed the way people share their experiences.</p>', NULL, NULL, '2060-09-09', '2060-09-09', NULL, 'open', 'draft', 0, 70, '2026-05-29 09:24:18', '2026-05-30 11:20:16', '2026-05-30 11:20:16', NULL, NULL, NULL),
(5, 'Class 10 Mathematics', '<p></p>', NULL, NULL, '2026-05-30', '2026-05-31', NULL, 'open', 'draft', 0, 70, '2026-05-30 18:06:29', '2026-05-30 18:06:41', '2026-05-30 18:06:41', NULL, NULL, NULL),
(6, 'Introduction to the Travel & Tourism Industry: Passport to the World', '<h2><strong>Understand the key points of the customer journey in travel</strong></h2><p>The travel and tourism sector contributes hundreds of millions of jobs to the global economy each year, and it’s likely to continue increasing.</p><p>On this eight-week course, you’ll explore the customer journey through the eight stages of travel. Each week you’ll focus on a new stage, looking at the various aspects involved from both a customer and business perspective, as well as the trends and possible careers in each industry sector.</p><h2><strong>Develop your understanding of the pre-travel sectors of the tourism industry</strong></h2><p>Not every trip or experience will require the traveller to go through each stage of travel, but when going to a new destination, it’s likely they will use all eight stages.</p><p>You’ll start by delving into finding a destination and making reservations. Alongside discussing the jobs and careers within each stage, you’ll look at how social media and reviews influence decision making and the research around how destinations can better ‘cope with success’.</p><h2><strong>Explore the accommodation and food sectors of the industry</strong></h2><p>The internet has reshaped the travel and tourism industry, especially accommodation. With sites like <a href=\"http://Booking.com\">Booking.com</a> and AirBnB, there is ample opportunity (and competition) for businesses.</p><p>You’ll learn about the different types of hotels, from independent to luxury, as well as the competition from non-hotels. Then you’ll delve into the food sector, exploring the best menus to offer tourists and why it’s difficult to find authentic meals.</p><h2><strong>Discover how travellers share their experiences and feedback in the modern world</strong></h2><p>Towards the end of this course, you’ll delve into the post-travel stages of the tourism industry. This section will guide you through how social media, blogs, and review sites like TripAdvisor have changed the way people share their experiences.</p>', 'courses/details/01KT62KXZMBRZTKFZ2NCDHTP6W.pdf', 'courses/01KT62KXZRTQ7AZSK4SGDHXBY7.jpg', '2026-06-10', '2027-02-22', NULL, 'open', 'published', 0, 70, '2026-06-03 15:57:01', '2026-06-08 14:08:27', '2026-06-08 14:08:27', NULL, NULL, NULL),
(7, 'Introduction to the Travel & Tourism Industry: Passport to the World', '<h2><strong>Understand the key points of the customer journey in travel</strong></h2><p>The travel and tourism sector contributes hundreds of millions of jobs to the global economy each year, and it’s likely to continue increasing.</p><p>On this eight-week course, you’ll explore the customer journey through the eight stages of travel. Each week you’ll focus on a new stage, looking at the various aspects involved from both a customer and business perspective, as well as the trends and possible careers in each industry sector.</p><h2><strong>Develop your understanding of the pre-travel sectors of the tourism industry</strong></h2><p>Not every trip or experience will require the traveller to go through each stage of travel, but when going to a new destination, it’s likely they will use all eight stages.</p><p>You’ll start by delving into finding a destination and making reservations. Alongside discussing the jobs and careers within each stage, you’ll look at how social media and reviews influence decision making and the research around how destinations can better ‘cope with success’.</p><h2><strong>Explore the accommodation and food sectors of the industry</strong></h2><p>The internet has reshaped the travel and tourism industry, especially accommodation. With sites like <a href=\"http://Booking.com\">Booking.com</a> and AirBnB, there is ample opportunity (and competition) for businesses.</p><p>You’ll learn about the different types of hotels, from independent to luxury, as well as the competition from non-hotels. Then you’ll delve into the food sector, exploring the best menus to offer tourists and why it’s difficult to find authentic meals.</p><h2><strong>Discover how travellers share their experiences and feedback in the modern world</strong></h2><p>Towards the end of this course, you’ll delve into the post-travel stages of the tourism industry. This section will guide you through how social media, blogs, and review sites like TripAdvisor have changed the way people share their experiences.</p>', NULL, 'courses/01KTJS1RR9X0BQAQPVE79KRRSK.jpg', '2026-06-10', '2027-06-10', NULL, 'open', 'published', 1, 70, '2026-06-08 14:19:09', '2026-06-16 18:48:10', NULL, NULL, NULL, NULL),
(8, 'c11', '<p></p>', NULL, NULL, '2026-06-08', '2026-06-08', NULL, 'open', 'draft', 0, 70, '2026-06-08 19:05:35', '2026-06-08 19:06:14', '2026-06-08 19:06:14', NULL, NULL, NULL),
(9, 'Test ', '<p>Course details <strong><mark>outline the essential information about an educational program or training module</mark></strong>. Key components typically include the <strong>course syllabus, duration, eligibility criteria, fees,</strong> and <strong>career outcomes</strong>. You can explore thousands of online programs and certifications through providers like <a href=\"https://www.coursera.org/\" target=\"_blank\" rel=\"noopener\" class=\"H23r4e\"><strong><u>Coursera</u></strong></a> or <a href=\"https://www.edx.org/\" target=\"_blank\" rel=\"noopener\" class=\"H23r4e\"><strong><u>edX</u></strong></a>. [<a href=\"https://www.lawinsider.com/dictionary/course-details\">1</a>, <a href=\"https://www.facebook.com/ImarticusLearning/videos/to-work-in-big-4-it-often-takes-more-than-just-a-degreemany-students-explore-cer/1007138771961077/\">2</a>, <a href=\"https://www.coursera.org/\">3</a>, <a href=\"https://learn.org/articles/what-is-edx\">4</a>, <a href=\"https://www.techtarget.com/searchhrsoftware/tip/A-list-of-the-most-popular-MOOCs-to-consider\">5</a>]</p>', 'courses/details/01KVCK75X6878E57RF41HXPAMC.pdf', 'courses/01KVCK75XFMGYBZY8RGZHVR7EW.jpg', '2026-06-18', '2026-06-20', NULL, 'open', 'published', 1, 70, '2026-06-18 14:58:17', '2026-06-18 14:58:17', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `course_institute`
--

CREATE TABLE `course_institute` (
  `id` bigint UNSIGNED NOT NULL,
  `course_id` bigint UNSIGNED NOT NULL,
  `institute_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_user`
--

CREATE TABLE `course_user` (
  `id` bigint UNSIGNED NOT NULL,
  `course_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_user`
--

INSERT INTO `course_user` (`id`, `course_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 43, '2026-06-15 18:10:07', '2026-06-15 18:10:07'),
(2, 1, 10, '2026-06-15 18:29:44', '2026-06-15 18:29:44'),
(3, 1, 52, '2026-06-16 18:44:54', '2026-06-16 18:44:54'),
(4, 7, 52, '2026-06-16 18:48:25', '2026-06-16 18:48:25'),
(5, 7, 43, '2026-06-16 19:35:37', '2026-06-16 19:35:37'),
(6, 9, 43, '2026-06-18 14:58:43', '2026-06-18 14:58:43'),
(7, 9, 52, '2026-06-19 13:52:15', '2026-06-19 13:52:15');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` smallint UNSIGNED DEFAULT NULL,
  `image` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `academic_year_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `year`, `image`, `created_at`, `updated_at`, `deleted_at`, `academic_year_id`) VALUES
(1, 'Visit', 2025, '[\"events/01KS4JZ90MDYM20T5WZTHAXAQJ.jpg\", \"events/01KS4JZ90R6CR95NREJJY6KQM5.jpg\"]', '2026-05-21 10:18:39', '2026-06-16 19:47:52', NULL, NULL),
(2, 'Annual Conference 2024', NULL, '[\"events/01KSKNAFEK8HABN4N9RABFZPHP.webp\"]', '2026-05-27 06:48:20', '2026-05-27 06:48:20', NULL, NULL),
(5, 'gallery', 2026, '[\"temp-uploads/01KTK9XA7T03VSEZ04BDF8NYAY.jpeg\"]', '2026-06-08 19:14:36', '2026-06-08 19:14:36', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `faculties`
--

CREATE TABLE `faculties` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `school_id` bigint UNSIGNED NOT NULL,
  `roll_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blood_group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `academic_year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `institute` enum('school','college') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'school',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_expiry` date DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `class_id` json DEFAULT NULL,
  `section` json DEFAULT NULL,
  `department` json DEFAULT NULL,
  `program` json DEFAULT NULL,
  `semester` json DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculties`
--

INSERT INTO `faculties` (`id`, `user_id`, `school_id`, `roll_number`, `date_of_birth`, `gender`, `blood_group`, `address`, `academic_year`, `is_active`, `institute`, `image`, `passport_number`, `passport_expiry`, `city`, `state`, `state_code`, `created_at`, `updated_at`, `class_id`, `section`, `department`, `program`, `semester`, `deleted_at`) VALUES
(1, 6, 2, NULL, '1985-06-06', 'female', 'AB-', NULL, '2026-2027', 1, 'school', NULL, NULL, NULL, 'surat', 'gujarat', NULL, '2026-05-21 10:10:31', '2026-05-30 17:20:17', '[2]', '[\"B\"]', NULL, NULL, NULL, NULL),
(4, 42, 2, NULL, '1910-06-05', 'female', NULL, NULL, NULL, 1, 'school', NULL, NULL, NULL, 'surat', NULL, NULL, '2026-06-02 15:11:42', '2026-06-04 14:13:25', '[2]', '[\"B\"]', NULL, NULL, NULL, NULL),
(5, 44, 13, '-500', '1111-11-11', 'male', NULL, NULL, NULL, 1, 'college', NULL, NULL, NULL, 'surat', NULL, NULL, '2026-06-03 15:02:42', '2026-06-03 15:02:42', NULL, NULL, '[\"Information Technology\"]', '[\"B. Tech\"]', '[1]', NULL),
(8, 57, 1, NULL, '2026-06-02', 'male', NULL, NULL, NULL, 1, 'school', NULL, NULL, NULL, 'dd', NULL, NULL, '2026-06-10 14:42:07', '2026-06-10 14:42:07', '[1]', '[\"A\"]', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mcq_answers`
--

CREATE TABLE `mcq_answers` (
  `id` bigint UNSIGNED NOT NULL,
  `attempt_id` bigint UNSIGNED NOT NULL,
  `question_id` bigint UNSIGNED NOT NULL,
  `selected_option_ids` json NOT NULL,
  `is_correct` tinyint(1) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mcq_attempts`
--

CREATE TABLE `mcq_attempts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `module_id` bigint UNSIGNED NOT NULL,
  `submodule_id` bigint UNSIGNED DEFAULT NULL,
  `score` smallint UNSIGNED NOT NULL,
  `total_points` smallint UNSIGNED NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `passed` tinyint(1) NOT NULL,
  `attempt_number` tinyint UNSIGNED NOT NULL,
  `started_at` timestamp NOT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mcq_options`
--

CREATE TABLE `mcq_options` (
  `id` bigint UNSIGNED NOT NULL,
  `question_id` bigint UNSIGNED NOT NULL,
  `option_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT '0',
  `order` smallint UNSIGNED NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mcq_options`
--

INSERT INTO `mcq_options` (`id`, `question_id`, `option_text`, `is_correct`, `order`, `deleted_at`) VALUES
(1, 1, '1', 0, 1, NULL),
(2, 1, '2', 0, 2, NULL),
(3, 1, '3', 1, 3, NULL),
(4, 1, '4', 0, 4, NULL),
(17, 5, 'IDK', 1, 1, NULL),
(18, 5, 'Why should I tell you?', 1, 1, NULL),
(19, 5, 'None of your concern', 1, 1, NULL),
(20, 5, 'Ayush', 0, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `mcq_questions`
--

CREATE TABLE `mcq_questions` (
  `id` bigint UNSIGNED NOT NULL,
  `module_id` bigint UNSIGNED NOT NULL,
  `submodule_id` bigint UNSIGNED DEFAULT NULL,
  `question_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `question_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `explanation` text COLLATE utf8mb4_unicode_ci,
  `points` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `order` smallint UNSIGNED NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mcq_questions`
--

INSERT INTO `mcq_questions` (`id`, `module_id`, `submodule_id`, `question_text`, `question_image`, `explanation`, `points`, `order`, `deleted_at`) VALUES
(1, 1, NULL, 'test ', NULL, '1', 1, 1, NULL),
(5, 6, 13, 'What is your name?', NULL, NULL, 1, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_20_102714_create_schools_table', 1),
(5, '2026_02_20_111947_create_settings_table', 1),
(6, '2026_02_21_052441_create_permission_tables', 1),
(7, '2026_02_21_074503_create_academic_tables', 1),
(8, '2026_02_23_061922_create_projects_tables', 1),
(9, '2026_02_23_062402_create_syllabi_schedules_and_certificates_tables', 1),
(10, '2026_02_23_062602_add_school_id_to_users_table', 1),
(11, '2026_02_23_075530_remove_role_column_from_users_table', 1),
(12, '2026_02_24_114539_create_notifications_table', 1),
(13, '2026_02_26_055626_add_unique_constraint_to_student_attendance_table', 1),
(14, '2026_04_15_000000_create_audit_logs_table', 1),
(15, '2026_04_15_115715_add_extra_fields_to_users_table', 1),
(16, '2026_04_17_124557_remove_project_id_from_certificates_table', 1),
(17, '2026_05_01_111256_add_location_fields_to_students_table', 1),
(18, '2026_05_05_060502_create_courses_table', 1),
(19, '2026_05_05_060522_create_modules_table', 1),
(20, '2026_05_05_060629_create_module_criterias_table', 1),
(21, '2026_05_05_060655_create_mcq_questions_table', 1),
(22, '2026_05_05_060740_create_mcq_options_table', 1),
(23, '2026_05_05_060754_create_student_progress_table', 1),
(24, '2026_05_05_060806_create_mcq_attempts_table', 1),
(25, '2026_05_05_060817_create_mcq_answers_table', 1),
(26, '2026_05_05_070000_add_content_fields_to_modules_table', 1),
(27, '2026_05_06_100000_create_events_table', 1),
(28, '2026_05_13_124541_add_institute_to_schools_table', 1),
(29, '2026_05_13_125321_make_code_nullable_in_schools_table', 1),
(30, '2026_05_13_131020_add_institute_to_multiple_tables', 1),
(31, '2026_05_14_042845_add_department_semester_program_to_students_table', 1),
(32, '2026_05_14_044517_make_class_id_nullable_in_students_table', 1),
(33, '2026_05_14_045443_create_faculties_table', 1),
(34, '2026_05_14_055955_rename_super_coordinator_to_national_coordinator', 1),
(35, '2026_05_14_061500_add_national_coordinator_id_to_schools_table', 1),
(36, '2026_05_14_064500_change_faculty_columns_to_json', 1),
(37, '2026_05_15_071837_add_new_fields_to_courses_and_modules', 1),
(38, '2026_05_15_073550_add_institute_and_target_fields_to_notices_table', 1),
(39, '2026_05_15_110538_remove_unused_tables_and_project_id_from_certificates', 1),
(40, '2026_05_18_050451_recreate_certificates_table', 1),
(41, '2026_05_29_050038_add_student_id_and_school_id_to_certificates_table', 2),
(42, '2026_05_29_145500_add_year_to_events_table', 2),
(43, '2026_05_29_153000_add_course_ids_and_type_to_certificates_table', 2),
(44, '2026_05_30_044423_add_college_ids_to_notices_table', 2),
(45, '2026_05_27_120000_create_course_institute_pivot_table', 3),
(46, '2026_05_27_140000_create_submodules_table', 3),
(47, '2026_05_27_140100_add_overview_to_modules_table', 3),
(48, '2026_05_27_150000_add_module_calendar_activity_and_submodule_progress', 3),
(49, '2026_05_27_160000_harden_curriculum_schema_and_progress', 3),
(50, '2026_05_30_100000_add_mcq_support_to_submodules', 3),
(51, '2026_06_02_160325_add_contact_numbers_to_students_table', 4),
(52, '2026_06_04_103700_modify_code_unique_index_on_schools_table', 5),
(53, '2026_06_04_113900_add_missing_columns_to_certificates_table', 5),
(54, '2026_06_04_114800_change_notice_target_fields_to_json', 5),
(55, '2026_06_12_050000_create_national_coordinator_school_table', 6),
(56, '2026_06_12_060000_add_is_enrollable_to_courses_and_course_user_table', 6),
(57, '2024_05_16_034644_create_certificate_builders_table', 7),
(58, '2024_05_16_041919_create_certificate_builder_items_table', 7),
(59, '2026_06_12_000000_update_certificate_builder_tables', 8),
(60, '2026_06_12_000001_add_style_columns_to_certificate_builder_items_table', 8),
(61, '2026_06_12_000002_add_text_align_to_certificate_builder_items_table', 8),
(62, '2026_06_16_000000_create_certificate_builders_table', 9),
(63, '2026_06_16_000001_create_certificate_builder_items_table', 9),
(64, '2026_06_16_000002_add_certificate_builder_id_to_courses_table', 9),
(65, '2026_06_16_161603_add_advanced_fields_to_certificate_builder_items_table', 9),
(66, '2026_06_17_135733_add_soft_deletes_and_indexes_to_tables', 9),
(67, '2026_06_17_145422_create_academic_years_table', 9),
(68, '2026_06_17_145550_add_academic_year_id_to_core_tables', 9),
(69, '2026_06_18_103649_add_dimensions_and_advanced_text_to_certificate_builder_tables', 10),
(70, '2026_06_18_150034_add_canvas_json_to_certificate_builders_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(6, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 6),
(2, 'App\\Models\\User', 8),
(6, 'App\\Models\\User', 9),
(2, 'App\\Models\\User', 10),
(1, 'App\\Models\\User', 11),
(3, 'App\\Models\\User', 12),
(6, 'App\\Models\\User', 14),
(6, 'App\\Models\\User', 16),
(3, 'App\\Models\\User', 17),
(1, 'App\\Models\\User', 18),
(1, 'App\\Models\\User', 19),
(2, 'App\\Models\\User', 20),
(2, 'App\\Models\\User', 27),
(1, 'App\\Models\\User', 28),
(1, 'App\\Models\\User', 29),
(7, 'App\\Models\\User', 30),
(7, 'App\\Models\\User', 32),
(7, 'App\\Models\\User', 33),
(1, 'App\\Models\\User', 35),
(6, 'App\\Models\\User', 36),
(4, 'App\\Models\\User', 40),
(7, 'App\\Models\\User', 41),
(4, 'App\\Models\\User', 42),
(7, 'App\\Models\\User', 43),
(4, 'App\\Models\\User', 44),
(7, 'App\\Models\\User', 45),
(7, 'App\\Models\\User', 46),
(4, 'App\\Models\\User', 47),
(7, 'App\\Models\\User', 48),
(7, 'App\\Models\\User', 49),
(7, 'App\\Models\\User', 50),
(1, 'App\\Models\\User', 51),
(7, 'App\\Models\\User', 52),
(7, 'App\\Models\\User', 53),
(7, 'App\\Models\\User', 54),
(4, 'App\\Models\\User', 55),
(1, 'App\\Models\\User', 56),
(4, 'App\\Models\\User', 57),
(1, 'App\\Models\\User', 58),
(6, 'App\\Models\\User', 59),
(7, 'App\\Models\\User', 60),
(7, 'App\\Models\\User', 61);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` bigint UNSIGNED NOT NULL,
  `course_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `use_submodules` tinyint(1) NOT NULL DEFAULT '0',
  `type` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overview` longtext COLLATE utf8mb4_unicode_ci,
  `activity_description` longtext COLLATE utf8mb4_unicode_ci,
  `activity_topics` json DEFAULT NULL,
  `external_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_visible_time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requires_proof_upload` tinyint(1) NOT NULL DEFAULT '0',
  `provide_participation_certificate` tinyint(1) NOT NULL DEFAULT '0',
  `provide_completion_certificate` tinyint(1) NOT NULL DEFAULT '0',
  `certificate_issue_condition` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `certificate_issue_date` date DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` smallint UNSIGNED NOT NULL DEFAULT '1',
  `duration_hours` smallint UNSIGNED DEFAULT NULL,
  `is_sequential` tinyint(1) NOT NULL DEFAULT '1',
  `deadline_date` date DEFAULT NULL,
  `scheduled_from` date DEFAULT NULL,
  `scheduled_to` date DEFAULT NULL,
  `scheduled_month` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reminder_days_before` tinyint UNSIGNED DEFAULT '3',
  `mcq_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `mcq_pass_percent` tinyint UNSIGNED DEFAULT NULL,
  `mcq_max_attempts` tinyint UNSIGNED DEFAULT NULL,
  `mcq_shuffle` tinyint(1) NOT NULL DEFAULT '0',
  `mcq_time_limit_minutes` smallint UNSIGNED DEFAULT NULL,
  `mcq_show_answers` enum('immediately','after_attempts','never') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'after_attempts',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `course_id`, `title`, `use_submodules`, `type`, `overview`, `activity_description`, `activity_topics`, `external_url`, `link_visible_time`, `requires_proof_upload`, `provide_participation_certificate`, `provide_completion_certificate`, `certificate_issue_condition`, `certificate_issue_date`, `file_path`, `order`, `duration_hours`, `is_sequential`, `deadline_date`, `scheduled_from`, `scheduled_to`, `scheduled_month`, `reminder_days_before`, `mcq_enabled`, `mcq_pass_percent`, `mcq_max_attempts`, `mcq_shuffle`, `mcq_time_limit_minutes`, `mcq_show_answers`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Defining Travellers', 0, 'assignment', '<ol start=\"1\"><li><p>Upload a file/image and write any necessary notes, then submit the assignment.</p></li></ol>', NULL, NULL, 'https://youtu.be/KqNrZMX49F0?si=GLuEicOsWuyRu5ZC', NULL, 0, 1, 0, 'immediate', NULL, NULL, 1, 1, 1, NULL, NULL, NULL, NULL, 3, 0, 10, 1, 0, 10, 'after_attempts', '2026-05-21 10:17:12', '2026-06-18 14:28:57', NULL),
(2, 1, 'Capture Picture ', 0, 'report_upload', '<p>s</p>', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, 1, NULL, 1, NULL, NULL, NULL, NULL, 3, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-05-23 09:44:09', '2026-06-12 16:39:37', NULL),
(4, 3, 'The Customer JourneyUNIT 1: TRAVEL & TOURISM INDUSTRY STRUCTURE  ', 0, 'assignment', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, 1, NULL, 1, NULL, NULL, NULL, NULL, 3, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-05-27 20:07:02', '2026-05-30 11:19:45', NULL),
(5, 6, 'TRAVEL & TOURISM INDUSTRY STRUCTURE', 1, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 0, 'immediate', NULL, NULL, 1, 10, 1, NULL, '2026-06-05', '2026-07-05', NULL, 3, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-04 14:30:59', '2026-06-04 14:30:59', NULL),
(6, 7, 'TRAVEL & TOURISM INDUSTRY STRUCTURE', 1, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 0, 'immediate', NULL, NULL, 1, 10, 1, NULL, '2026-06-10', '2026-06-17', NULL, 3, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-08 14:19:10', '2026-06-08 14:19:10', NULL),
(7, 9, 'Test ', 0, 'assignment', '<ol start=\"1\"><li><p>Upload a file/image and write any necessary notes, then submit the assignment.</p></li></ol>', NULL, NULL, NULL, NULL, 0, 1, 1, 'completion', NULL, NULL, 1, 1, 1, '2026-06-22', '2026-06-19', '2026-06-26', 'May 2026', 3, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-18 14:58:17', '2026-06-18 14:58:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `module_criterias`
--

CREATE TABLE `module_criterias` (
  `id` bigint UNSIGNED NOT NULL,
  `module_id` bigint UNSIGNED NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `input_type` enum('url','file_upload','text','date','checkbox','photo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `needs_approval` tinyint(1) NOT NULL DEFAULT '0',
  `helper_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accepted_file_types` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_file_size_mb` tinyint UNSIGNED DEFAULT '10',
  `order` smallint UNSIGNED NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `national_coordinator_school`
--

CREATE TABLE `national_coordinator_school` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `school_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `national_coordinator_school`
--

INSERT INTO `national_coordinator_school` (`id`, `user_id`, `school_id`, `created_at`, `updated_at`) VALUES
(1, 20, 25, '2026-06-12 16:12:15', '2026-06-12 16:12:15'),
(2, 29, 5, '2026-06-12 16:12:15', '2026-06-12 16:12:15'),
(3, 29, 6, '2026-06-12 16:12:15', '2026-06-12 16:12:15'),
(4, 29, 8, '2026-06-12 16:12:15', '2026-06-12 16:12:15'),
(5, 29, 12, '2026-06-12 16:12:15', '2026-06-12 16:12:15'),
(6, 35, 3, '2026-06-12 16:12:15', '2026-06-12 16:12:15'),
(7, 35, 4, '2026-06-12 16:12:15', '2026-06-12 16:12:15'),
(8, 35, 14, '2026-06-12 16:12:15', '2026-06-12 16:12:15'),
(9, 51, 7, '2026-06-15 18:22:25', '2026-06-15 18:22:25');

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` bigint UNSIGNED NOT NULL,
  `institute` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'school',
  `school_id` bigint UNSIGNED DEFAULT NULL,
  `school_ids` json DEFAULT NULL,
  `college_ids` json DEFAULT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('news','event','announcement','alert') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'announcement',
  `target_audience` enum('all','faculty','students','parents','coordinators') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `target_class` json DEFAULT NULL,
  `target_section` json DEFAULT NULL,
  `target_program` json DEFAULT NULL,
  `target_department` json DEFAULT NULL,
  `target_semester` json DEFAULT NULL,
  `send_push` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Trigger FCM push notification',
  `publish_at` timestamp NULL DEFAULT NULL COMMENT 'Scheduled publish; null = immediate',
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `academic_year_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `institute`, `school_id`, `school_ids`, `college_ids`, `created_by`, `title`, `body`, `type`, `target_audience`, `target_class`, `target_section`, `target_program`, `target_department`, `target_semester`, `send_push`, `publish_at`, `expires_at`, `created_at`, `updated_at`, `deleted_at`, `academic_year_id`) VALUES
(1, 'school', NULL, '[1, 2]', NULL, 3, 'Visit', 'This is to inform all concerned that a visit event has been scheduled on [date] at [venue]. The event will begin at [time] and aims to provide valuable exposure and learning experience to all participants.\n\nAll attendees are requested to report on time and follow the instructions given by the organizers. Proper discipline and adherence to guidelines are expected throughout the visit.\n\nFor any queries or further information, please contact [name/designation/contact].\n\nWe look forward to your active participation.', 'event', 'all', '[\"Class1\"]', '[\"A\"]', NULL, NULL, NULL, 0, '2026-05-21 16:30:00', NULL, '2026-05-21 10:20:46', '2026-05-21 10:20:46', NULL, NULL),
(2, 'college', NULL, '[14]', NULL, 3, 'Event', 'This is to inform all concerned that a visit event has been scheduled on [date] at [venue]. The event will begin at [time] and aims to provide valuable exposure and learning experience to all participants.\n\nAll attendees are requested to report on time and follow the instructions given by the organizers. Proper discipline and adherence to guidelines are expected throughout the visit.\n\nFor any queries or further information, please contact [name/designation/contact].\n\nWe look forward to your active participation.', 'event', 'all', NULL, NULL, '[\"B. Tech\"]', '[\"Information Technology\"]', '[\"1st\"]', 1, '2009-09-09 13:09:59', '2009-09-09 13:09:59', '2026-05-21 10:22:35', '2026-05-29 12:34:07', NULL, NULL),
(3, 'college', NULL, '[3, 4]', NULL, 10, 'Annual Conference 2024', 'Join us for the GTTP India Annual Conference on Tourism & Heritage. Registration closes on April 15th. All coordinators and faculty must attend.', 'event', 'all', NULL, NULL, '[\"B. Tech\"]', '[\"Information Technology\"]', NULL, 0, '2026-05-23 15:34:49', '2026-05-30 17:36:56', '2026-05-23 10:05:04', '2026-05-23 10:05:04', NULL, NULL),
(4, 'school', NULL, '[7]', NULL, 8, 'Test1', 'testing push notification', 'announcement', 'all', NULL, NULL, NULL, NULL, NULL, 0, '2026-05-23 20:04:07', '2026-05-23 20:04:30', '2026-05-23 14:35:55', '2026-05-23 14:37:37', NULL, NULL),
(5, 'school', NULL, '[7]', NULL, 10, 'Visit', 'An industrial visit is a structured, educational tour of a manufacturing plant, corporate office, or production facility. It bridges the gap between classroom theory and real-world practice by allowing students and professionals to observe daily operations, workplace culture, and modern machinery firsthand.', 'announcement', 'all', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-05-27 06:57:19', '2026-05-30 08:14:46', NULL, NULL),
(6, 'both', NULL, '[21]', '[20]', 51, 'n1', 'n1 body', 'alert', 'all', '[\"demo class 1\", \"Grade 11 Science\"]', '[\"A\", \"B\"]', '[\"B. Tech\"]', '[\"Information Technology\", \"Computer Science\"]', '[1, 2]', 0, '2026-06-09 04:00:00', '2026-06-10 04:00:00', '2026-06-08 19:27:06', '2026-06-08 19:27:06', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('mbodgam53@gmail.com', '$2y$12$m/DAo.ogmeh.pNIcL.73WOmWgHD4lTWsXsSXKTCKGxEgx7nrtIP.q', '2026-06-04 20:39:20');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view_audit_logs', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(2, 'create_audit_logs', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(3, 'edit_audit_logs', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(4, 'delete_audit_logs', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(5, 'view_certificates', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(6, 'create_certificates', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(7, 'edit_certificates', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(8, 'delete_certificates', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(9, 'view_courses', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(10, 'create_courses', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(11, 'edit_courses', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(12, 'delete_courses', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(13, 'view_student_reports', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(14, 'create_student_reports', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(15, 'edit_student_reports', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(16, 'delete_student_reports', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(17, 'view_events', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(18, 'create_events', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(19, 'edit_events', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(20, 'delete_events', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(21, 'view_faculties', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(22, 'create_faculties', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(23, 'edit_faculties', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(24, 'delete_faculties', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(25, 'view_notices', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(26, 'create_notices', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(27, 'edit_notices', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(28, 'delete_notices', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(29, 'view_roles', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(30, 'create_roles', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(31, 'edit_roles', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(32, 'delete_roles', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(33, 'view_school_classes', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(34, 'create_school_classes', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(35, 'edit_school_classes', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(36, 'delete_school_classes', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(37, 'view_schools', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(38, 'create_schools', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(39, 'edit_schools', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(40, 'delete_schools', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(41, 'view_students', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(42, 'create_students', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(43, 'edit_students', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(44, 'delete_students', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(45, 'view_users', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(46, 'create_users', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(47, 'edit_users', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(48, 'delete_users', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(49, 'view_dashboard', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'National Coordinator', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(2, 'Super Admin', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(3, 'Principal', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(4, 'Faculty', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(6, 'Admin', 'web', '2026-05-21 09:54:09', '2026-05-21 09:54:09'),
(7, 'Student', 'web', '2026-05-27 10:47:37', '2026-05-27 10:47:37');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(5, 1),
(6, 1),
(7, 1),
(9, 1),
(10, 1),
(11, 1),
(13, 1),
(14, 1),
(15, 1),
(17, 1),
(18, 1),
(19, 1),
(21, 1),
(22, 1),
(23, 1),
(25, 1),
(26, 1),
(27, 1),
(33, 1),
(34, 1),
(35, 1),
(37, 1),
(38, 1),
(39, 1),
(41, 1),
(42, 1),
(43, 1),
(45, 1),
(46, 1),
(47, 1),
(49, 1),
(1, 2),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(16, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2),
(21, 2),
(22, 2),
(23, 2),
(24, 2),
(25, 2),
(26, 2),
(27, 2),
(28, 2),
(29, 2),
(30, 2),
(31, 2),
(32, 2),
(33, 2),
(34, 2),
(35, 2),
(36, 2),
(37, 2),
(38, 2),
(39, 2),
(40, 2),
(41, 2),
(42, 2),
(43, 2),
(44, 2),
(45, 2),
(46, 2),
(47, 2),
(48, 2),
(49, 2),
(13, 3),
(17, 3),
(18, 3),
(19, 3),
(20, 3),
(21, 3),
(22, 3),
(23, 3),
(24, 3),
(25, 3),
(26, 3),
(27, 3),
(28, 3),
(33, 3),
(34, 3),
(35, 3),
(36, 3),
(41, 3),
(42, 3),
(43, 3),
(44, 3),
(49, 3),
(9, 4),
(13, 4),
(17, 4),
(18, 4),
(19, 4),
(21, 4),
(22, 4),
(23, 4),
(24, 4),
(33, 4),
(34, 4),
(35, 4),
(36, 4),
(41, 4),
(42, 4),
(43, 4),
(44, 4),
(49, 4),
(5, 6),
(6, 6),
(7, 6),
(8, 6),
(9, 6),
(10, 6),
(11, 6),
(12, 6),
(13, 6),
(14, 6),
(15, 6),
(16, 6),
(17, 6),
(18, 6),
(19, 6),
(20, 6),
(21, 6),
(22, 6),
(23, 6),
(24, 6),
(25, 6),
(26, 6),
(27, 6),
(28, 6),
(33, 6),
(34, 6),
(35, 6),
(36, 6),
(37, 6),
(38, 6),
(39, 6),
(40, 6),
(41, 6),
(42, 6),
(43, 6),
(44, 6),
(45, 6),
(46, 6),
(47, 6),
(48, 6),
(49, 6);

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `institute` enum('school','college') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'school',
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Short identifier for the branch',
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `national_coordinator_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schools`
--

INSERT INTO `schools` (`id`, `name`, `institute`, `code`, `address`, `phone`, `email`, `logo`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `national_coordinator_id`) VALUES
(1, 'School1', 'school', '007', 'surat, gujarat', '4578327848', 'school1@gmail.com', NULL, 1, '2026-05-21 10:02:28', '2026-06-11 16:21:45', '2026-05-27 08:32:28', NULL),
(2, 'School2', 'school', '002', 'surat, gujarat', '7483827563', 'school2@gmail.com', NULL, 1, '2026-05-21 10:02:56', '2026-06-11 16:21:45', NULL, NULL),
(3, 'college1', 'school', NULL, 'surat, gujarat', '7483827564', 'college1@gmail.com', NULL, 1, '2026-05-21 10:03:55', '2026-05-30 06:57:55', NULL, 35),
(4, 'scl1', 'school', '-3000', 'surat, gujarat', '7483827565', 'college2@gmail.com', NULL, 1, '2026-05-21 10:04:21', '2026-06-02 13:42:26', '2026-06-02 13:42:26', 35),
(5, 'school4', 'school', '65', 'surat', '9887965462', NULL, NULL, 1, '2026-05-21 10:46:24', '2026-05-28 10:21:18', NULL, 29),
(6, 'rngpit', 'school', '084', 'tajpore', '1236547789', NULL, NULL, 1, '2026-05-21 14:19:38', '2026-05-28 10:21:18', NULL, 29),
(7, 'COUNTRYSIDE INTERNATIONAL SCHOOL', 'school', '1416', 'Near Bhesan Railway Crossing, CIS Barbodhan Road, Opp. Segvachhama Bus Stop, SURAT - 395005 - GUJARAT - INDIA', '7096670000', 'ciscompdept@gmail.com', 'school-logos/01KSA5APG0571DZD2A1VS88EY0.jpg', 1, '2026-05-23 14:15:40', '2026-05-29 08:22:33', NULL, NULL),
(8, 'Jajnan', 'school', '00', 'Surat', '6666666666', NULL, NULL, 1, '2026-05-23 16:32:30', '2026-05-28 10:21:18', NULL, 29),
(9, '1', 'school', 'd', 'd', '1234567890', NULL, NULL, 1, '2026-05-25 14:12:24', '2026-05-25 14:12:44', '2026-05-25 14:12:44', NULL),
(12, '  School 3  ', 'school', 'SCH@#$%', 'add', '1111111111', NULL, NULL, 1, '2026-05-25 14:43:54', '2026-05-28 10:21:18', NULL, 29),
(13, 'college3', 'college', NULL, 'surat, gujarat', '0987654327', NULL, NULL, 0, '2026-05-25 15:30:35', '2026-06-11 16:21:45', '2026-05-25 15:30:45', NULL),
(14, 'clg1', 'college', '5', 'navsari', '1243568790', NULL, NULL, 1, '2026-05-28 10:30:23', '2026-06-03 19:13:08', NULL, 35),
(15, 'scl1', 'school', '1', 'Gujarat ', '0192837475', NULL, NULL, 1, '2026-06-02 13:43:13', '2026-06-02 13:43:33', '2026-06-02 13:43:33', NULL),
(18, 'scl5', 'school', 'v', 'surat, gujarat', '1243567890', NULL, NULL, 1, '2026-06-04 13:14:30', '2026-06-04 13:14:30', NULL, NULL),
(20, 'demo college', 'college', 'democlg001', 'navsari', '2222222222', 'demoscl1@example.com', NULL, 1, '2026-06-05 13:44:15', '2026-06-11 16:21:45', NULL, NULL),
(21, 'demo school', 'school', 'demoscl001', 'navsari', '9999999999', NULL, NULL, 1, '2026-06-05 13:45:02', '2026-06-11 16:21:45', NULL, NULL),
(22, 'college4', 'college', '65', 'surat, gujarat', '0000000000', NULL, NULL, 1, '2026-06-08 13:43:41', '2026-06-11 16:21:45', NULL, NULL),
(23, 'test school', 'school', 'tscl1', 'surat', '2134567890', NULL, NULL, 1, '2026-06-08 18:20:47', '2026-06-08 18:20:47', NULL, NULL),
(24, 'college 2', 'college', '084', 'surat', '5555555555', NULL, NULL, 1, '2026-06-10 13:34:35', '2026-06-10 14:35:36', NULL, NULL),
(25, 'bems', 'school', '99', '3333', '5555555558', NULL, NULL, 1, '2026-06-10 17:50:46', '2026-06-10 17:50:46', NULL, 20);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('BAV9LSN43zyAsCjfq0dVx5xlLkFHFuQags81axu8', 3, '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoiSHJXYUIwanRNVjNIMGVmVEV4eU92a0NDanJPdXhOOUhsZW9tWTVpWiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjYwOiJodHRwczovL2d0dHAuZWZzb3Vscy5jb20vYWRtaW4vY2VydGlmaWNhdGUtYnVpbGRlcnMvMS9kZXNpZ24iO3M6NToicm91dGUiO3M6NTI6ImZpbGFtZW50LmFkbWluLnJlc291cmNlcy5jZXJ0aWZpY2F0ZS1idWlsZGVycy5kZXNpZ24iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjg6ImZpbGFtZW50IjthOjA6e31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJkNzBhMjkwNWQ5NWFlYjE0ZTEzZmIyMjgwNjQzMGViNjBmMjc1ZWVmMGNlYTBmYzM0MjMxYTY0MjRhZDFkM2M0IjtzOjY6InRhYmxlcyI7YTo2OntzOjQwOiI5M2I0OGZkZDRlZDcxNDIxNmVkNzUxNmU5OWFkNmNlZV9jb2x1bW5zIjthOjExOntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NToiaW1hZ2UiO3M6NToibGFiZWwiO3M6NzoiUHJvZmlsZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJpbnN0aXR1dGUiO3M6NToibGFiZWwiO3M6OToiSW5zdGl0dXRlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjExOiJzY2hvb2wubmFtZSI7czo1OiJsYWJlbCI7czoxNDoiSW5zdGl0dXRlIE5hbWUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjowO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6OToidXNlci5uYW1lIjtzOjU6ImxhYmVsIjtzOjQ6Ik5hbWUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjowO31pOjQ7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTY6InNjaG9vbENsYXNzLm5hbWUiO3M6NToibGFiZWwiO3M6NToiQ2xhc3MiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjowO31pOjU7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6Nzoic2VjdGlvbiI7czo1OiJsYWJlbCI7czo3OiJTZWN0aW9uIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aTo2O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjc6InByb2dyYW0iO3M6NToibGFiZWwiO3M6NzoiUHJvZ3JhbSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6NzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiZGVwYXJ0bWVudCI7czo1OiJsYWJlbCI7czoxMDoiRGVwYXJ0bWVudCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6ODthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo4OiJzZW1lc3RlciI7czo1OiJsYWJlbCI7czo4OiJTZW1lc3RlciI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6OTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMToicm9sbF9udW1iZXIiO3M6NToibGFiZWwiO3M6MTE6IlJvbGwgTnVtYmVyIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aToxMDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJpc19hY3RpdmUiO3M6NToibGFiZWwiO3M6NjoiQWN0aXZlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9fXM6NDA6ImM1ZGFkNDBhY2NjNDBjMWEyYmJjMGIwY2ZhYjA0NWZmX2NvbHVtbnMiO2E6NDp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjk6InVzZXJfbmFtZSI7czo1OiJsYWJlbCI7czo0OiJVc2VyIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo1OiJldmVudCI7czo1OiJsYWJlbCI7czo1OiJFdmVudCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6ImlwX2FkZHJlc3MiO3M6NToibGFiZWwiO3M6MTA6IklQIEFkZHJlc3MiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJjcmVhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjQ6IlRpbWUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9fXM6NDA6ImU2NDQ4MzNmNGU0ZTA4NzEyMzE1ZGE3MWIzM2ZhY2QyX2NvbHVtbnMiO2E6Nzp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjY6ImF2YXRhciI7czo1OiJsYWJlbCI7czo2OiJBdmF0YXIiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjQ6Im5hbWUiO3M6NToibGFiZWwiO3M6NDoiTmFtZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NToiZW1haWwiO3M6NToibGFiZWwiO3M6MTM6IkVtYWlsIGFkZHJlc3MiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6InBob25lIjtzOjU6ImxhYmVsIjtzOjY6Ik1vYmlsZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjQ7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6InJvbGVzLm5hbWUiO3M6NToibGFiZWwiO3M6NToiUm9sZXMiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo1O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJjcmVhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJDcmVhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9aTo2O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJ1cGRhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJVcGRhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9fXM6NDA6IjQ2Y2MwOTRkYTA1ZmMxZTBiN2M0ZDhkMDZmZTViMWQxX2NvbHVtbnMiO2E6Njp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjExOiJjb3Zlcl9pbWFnZSI7czo1OiJsYWJlbCI7czoxMToiQ292ZXIgaW1hZ2UiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6InRpdGxlIjtzOjU6ImxhYmVsIjtzOjEyOiJDb3Vyc2UgVGl0bGUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjE1OiJlbnJvbGxtZW50X3R5cGUiO3M6NToibGFiZWwiO3M6MTk6IkNvdXJzZSBBY2Nlc3MgU2NvcGUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjY6InN0YXR1cyI7czo1OiJsYWJlbCI7czo2OiJTdGF0dXMiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEzOiJpc19lbnJvbGxhYmxlIjtzOjU6ImxhYmVsIjtzOjEwOiJFbnJvbGxhYmxlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoic3RhcnRfZGF0ZSI7czo1OiJsYWJlbCI7czoxMDoiU3RhcnQgZGF0ZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO319czo0MDoiMzUzMzZhODA4Nzc4ODM0Zjg5NDE3NDcxMTJjMjY0M2VfY29sdW1ucyI7YTozOntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NDoibmFtZSI7czo1OiJsYWJlbCI7czo5OiJSb2xlIE5hbWUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjE3OiJwZXJtaXNzaW9uc19jb3VudCI7czo1OiJsYWJlbCI7czoxMToiUGVybWlzc2lvbnMiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJjcmVhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJDcmVhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9fXM6NDA6ImExMmU0ZDkxMGI0ZmVmNjg2YmNhZGRmYjk2ODZlNmEyX2NvbHVtbnMiO2E6NDp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjk6InRodW1ibmFpbCI7czo1OiJsYWJlbCI7czo3OiJQcmV2aWV3IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo1OiJ0aXRsZSI7czo1OiJsYWJlbCI7czoxNjoiQ2VydGlmaWNhdGUgTmFtZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6ImNyZWF0ZWRfYXQiO3M6NToibGFiZWwiO3M6MTA6IkNyZWF0ZWQgYXQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjowO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6InVwZGF0ZWRfYXQiO3M6NToibGFiZWwiO3M6MTA6IlVwZGF0ZWQgYXQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjowO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjoxO319fX0=', 1781845930),
('VlFM5tPfy4XiQZFdpu7JHaXVl1EDtK6WZA9pI5EI', 10, '122.170.52.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoicVpjTEJIZjJpOTUzZXVqVmU2dTh0TURjdzk4UHN0YWFiajY3czJsayI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQwOiJodHRwczovL2d0dHAuZWZzb3Vscy5jb20vYWRtaW4vZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjMwOiJmaWxhbWVudC5hZG1pbi5wYWdlcy5kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjg6ImZpbGFtZW50IjthOjA6e31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxMDtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMjVlZWEzZDdmYjhmZGNlY2U0M2Q0ZWMzMDFiNGI0NjA2ODViNWMyZmM5NjcxM2ZmZGFlMTI2ZWZkY2YzYTAwZCI7czo2OiJ0YWJsZXMiO2E6MTp7czo0MDoiYThlYmIzZDliNzU3ZTlmNzkxNzE4MDhjYzI0NGRmOTBfY29sdW1ucyI7YToxMTp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6ImltYWdlIjtzOjU6ImxhYmVsIjtzOjc6IlByb2ZpbGUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjowO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6OToiaW5zdGl0dXRlIjtzOjU6ImxhYmVsIjtzOjk6Ikluc3RpdHV0ZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMToic2Nob29sLm5hbWUiO3M6NToibGFiZWwiO3M6MTQ6Ikluc3RpdHV0ZSBOYW1lIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjk6InVzZXIubmFtZSI7czo1OiJsYWJlbCI7czo0OiJOYW1lIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJ1c2VyLmVtYWlsIjtzOjU6ImxhYmVsIjtzOjU6IkVtYWlsIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aTo1O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjg6ImNsYXNzX2lkIjtzOjU6ImxhYmVsIjtzOjU6ImNsYXNzIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aTo2O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjc6InNlY3Rpb24iO3M6NToibGFiZWwiO3M6Nzoic2VjdGlvbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6NzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo3OiJwcm9ncmFtIjtzOjU6ImxhYmVsIjtzOjc6IlByb2dyYW0iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjowO31pOjg7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6ImRlcGFydG1lbnQiO3M6NToibGFiZWwiO3M6MTA6IkRlcGFydG1lbnQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjowO31pOjk7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6ODoic2VtZXN0ZXIiO3M6NToibGFiZWwiO3M6ODoiU2VtZXN0ZXIiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjowO31pOjEwO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjk6ImlzX2FjdGl2ZSI7czo1OiJsYWJlbCI7czo5OiJJcyBhY3RpdmUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjowO319fX0=', 1781845460);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `school_id` bigint UNSIGNED NOT NULL,
  `institute` enum('school','college') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'school',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `class_id` bigint UNSIGNED DEFAULT NULL,
  `roll_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blood_group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_number` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alternative_mobile_number` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `father_contact_number` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `father_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_mobile` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_user_id` bigint UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `semester` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `program` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `academic_year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `academic_year_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `school_id`, `institute`, `image`, `class_id`, `roll_number`, `date_of_birth`, `gender`, `blood_group`, `address`, `parent_name`, `mobile_number`, `alternative_mobile_number`, `father_contact_number`, `father_name`, `parent_mobile`, `parent_user_id`, `is_active`, `created_at`, `updated_at`, `city`, `state`, `state_code`, `department`, `semester`, `program`, `section`, `academic_year`, `deleted_at`, `academic_year_id`) VALUES
(5, 30, 7, 'school', NULL, 8, NULL, '1982-09-11', 'female', 'O+', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-27 19:37:24', '2026-05-27 19:37:24', 'Surat', 'Gujarat', NULL, NULL, NULL, NULL, 'A', NULL, NULL, NULL),
(6, 32, 14, 'college', '\"temp-uploads\\/01KT6M2WWMYRMPN7CDHM2F57VR.png\"', NULL, '5', '2026-05-28', 'other', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-28 09:54:46', '2026-06-03 21:02:17', 'surat', NULL, NULL, 'Information Technology', '1st', 'B. Tech', NULL, NULL, NULL, NULL),
(7, 33, 14, 'college', NULL, NULL, '50', '2026-04-02', 'male', 'A+', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-28 10:33:35', '2026-06-02 20:30:06', 'surat', NULL, NULL, 'Information Technology', '1st', 'B. Tech', NULL, NULL, NULL, NULL),
(10, 41, 14, 'college', 'temp-uploads/01KT649TR8DTQRP96E7XXF39EM.png', NULL, '55', '2026-05-28', 'other', 'O-', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-06-02 14:43:05', '2026-06-03 16:26:27', 'surat', NULL, NULL, 'Information Technology', '1st', 'B. Tech', NULL, NULL, NULL, NULL),
(12, 45, 1, 'school', NULL, 1, '35', '2026-06-04', 'male', 'A+', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-06-04 14:05:53', '2026-06-04 14:05:53', 'rrr', NULL, NULL, NULL, NULL, NULL, 'A', NULL, NULL, NULL),
(13, 46, 1, 'school', NULL, 1, '7', '1950-11-11', 'female', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-06-04 14:12:17', '2026-06-04 14:12:17', 'surat', NULL, NULL, NULL, NULL, NULL, 'A', NULL, NULL, NULL),
(14, 48, 21, 'school', NULL, 15, '1', '2010-07-12', 'male', 'A+', NULL, 'pqr', '8697534210', NULL, '3333333333', 'xyz', '4444444444', NULL, 1, '2026-06-05 15:28:34', '2026-06-05 15:28:34', 'surat', NULL, NULL, NULL, NULL, NULL, 'A', NULL, NULL, NULL),
(15, 49, 21, 'school', NULL, 15, '2', '2026-06-06', 'male', NULL, NULL, NULL, NULL, NULL, '3333333333', NULL, '4444444444', NULL, 1, '2026-06-06 20:08:47', '2026-06-06 20:08:47', 'city', NULL, NULL, NULL, NULL, NULL, 'A', NULL, NULL, NULL),
(16, 50, 21, 'school', NULL, 17, '1', '2026-06-06', 'female', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-06-06 20:10:01', '2026-06-06 20:10:01', 'bardoli', NULL, NULL, NULL, NULL, NULL, 'B', NULL, NULL, NULL),
(17, 52, 21, 'school', NULL, 15, '13', '2026-06-08', 'male', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-06-08 15:35:22', '2026-06-08 15:35:22', 'Aligadh', NULL, NULL, NULL, NULL, NULL, 'A', NULL, NULL, NULL),
(18, 53, 21, 'school', NULL, 22, '1', '2026-06-08', 'female', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-06-08 18:33:38', '2026-06-08 18:33:38', 'Surat', NULL, NULL, NULL, NULL, NULL, 'B', NULL, NULL, NULL),
(19, 54, 20, 'college', NULL, NULL, '230843116000', '2026-06-08', 'female', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-06-08 19:57:52', '2026-06-08 19:57:52', 'Surat', NULL, NULL, 'Information Technology', '1', 'B. Tech', NULL, NULL, NULL, NULL),
(21, 61, 7, 'school', NULL, 8, '95', '2020-01-18', 'male', 'A+', NULL, 'TEST', '8320635487', '8320635489', '8320635482', 'TEST', '7965835768', NULL, 1, '2026-06-18 18:36:31', '2026-06-18 18:36:31', 'Nevdiamba', 'GUJARAT', NULL, NULL, NULL, NULL, 'A', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_progress`
--

CREATE TABLE `student_progress` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `course_id` bigint UNSIGNED NOT NULL,
  `module_id` bigint UNSIGNED NOT NULL,
  `submodule_id` bigint UNSIGNED DEFAULT NULL,
  `criteria_id` bigint UNSIGNED DEFAULT NULL,
  `status` enum('pending','submitted','approved','rejected','not_required') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `submitted_value` text COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `reviewed_by` bigint UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `submodules`
--

CREATE TABLE `submodules` (
  `id` bigint UNSIGNED NOT NULL,
  `module_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` smallint UNSIGNED NOT NULL DEFAULT '1',
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivery_mode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'in_person',
  `overview` longtext COLLATE utf8mb4_unicode_ci,
  `external_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_visible_time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requires_proof_upload` tinyint(1) NOT NULL DEFAULT '0',
  `mcq_pass_percent` tinyint UNSIGNED DEFAULT NULL,
  `mcq_max_attempts` tinyint UNSIGNED DEFAULT NULL,
  `mcq_shuffle` tinyint(1) NOT NULL DEFAULT '0',
  `mcq_time_limit_minutes` smallint UNSIGNED DEFAULT NULL,
  `mcq_show_answers` enum('immediately','after_attempts','never') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'after_attempts',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `submodules`
--

INSERT INTO `submodules` (`id`, `module_id`, `title`, `order`, `type`, `delivery_mode`, `overview`, `external_url`, `file_path`, `link_visible_time`, `requires_proof_upload`, `mcq_pass_percent`, `mcq_max_attempts`, `mcq_shuffle`, `mcq_time_limit_minutes`, `mcq_show_answers`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 5, 'SESSION 1: Defining Travellers', 1, 'lecture', 'in_person', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-04 14:30:59', '2026-06-04 14:30:59', NULL),
(2, 5, 'SESSION 2: Classifying Travel &Tourism Companies', 2, 'lecture', 'in_person', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-04 14:30:59', '2026-06-04 14:30:59', NULL),
(3, 5, 'SESSION 3 : Tourism in India', 3, 'lecture', 'in_person', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-04 14:30:59', '2026-06-04 14:30:59', NULL),
(4, 5, 'SESSION 4 : Types Of Tourism', 4, 'lecture', 'in_person', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-04 14:30:59', '2026-06-04 14:30:59', NULL),
(5, 5, 'SESSION 5 : Digitalization in Tourism', 5, 'lecture', 'in_person', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-04 14:30:59', '2026-06-04 14:30:59', NULL),
(6, 5, 'Activity/ Assignment', 6, 'poster', 'in_person', '<table><tbody><tr><td rowspan=\"1\" colspan=\"1\"><p><strong>Prepare a Poster on any  one of the following topic:</strong></p><p><strong>1.       Eco tourism</strong></p><p><strong>2.       Medical tourism</strong></p><p><strong>3.       Adventure tourism</strong></p><p><strong>4.       Digitalization in Tourism</strong></p></td></tr></tbody></table>', NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-04 14:30:59', '2026-06-04 14:30:59', NULL),
(7, 6, 'SESSION 1: Defining Travellers', 1, 'lecture', 'in_person', '<p><strong>Lecture 1 overview</strong></p>', NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-08 14:19:10', '2026-06-08 14:19:10', NULL),
(8, 6, 'SESSION 2: Classifying Travel &Tourism Companies', 1, 'report_upload', 'virtual', '<p>report topic</p>', NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-08 14:19:10', '2026-06-08 14:19:10', NULL),
(9, 6, 'SESSION 3 : Tourism in India', 3, 'test_case', 'in_person', '<p>case study instruction</p>', NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-08 14:19:10', '2026-06-08 14:19:10', NULL),
(10, 6, 'SESSION 4 : Types Of Tourism', 4, 'assignment', 'in_person', '<p>assignment details</p>', NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-08 14:19:10', '2026-06-08 14:19:10', NULL),
(11, 6, 'SESSION 5 : Digitalization in Tourism', 5, 'industry_visit', 'in_person', '<p>visit photo guidance</p>', NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-08 14:19:10', '2026-06-08 14:19:10', NULL),
(12, 6, 'Activity', 1, 'poster', 'in_person', '<p>Prepare a Poster on any one of the</p><p>following topic:</p><p>1. Eco tourism</p><p>2. Medical tourism</p><p>3. Adventure tourism</p><p>4. Digitalization in Tourism</p>', NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 'after_attempts', '2026-06-08 14:19:10', '2026-06-08 14:20:15', NULL),
(13, 6, 'Quiz', 6, 'mcq_test', 'virtual', NULL, NULL, NULL, NULL, 0, 60, 3, 0, NULL, 'after_attempts', '2026-06-08 14:21:18', '2026-06-10 14:54:49', '2026-06-10 14:54:49');

-- --------------------------------------------------------

--
-- Table structure for table `syllabi_schedules_and_certificates_tables`
--

CREATE TABLE `syllabi_schedules_and_certificates_tables` (
  `id` bigint UNSIGNED NOT NULL,
  `school_id` bigint UNSIGNED DEFAULT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `academic_year` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g. 2024-25',
  `description` text COLLATE utf8mb4_unicode_ci,
  `content` json DEFAULT NULL COMMENT 'Structured syllabus content / milestones',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_expiry` date DEFAULT NULL,
  `role_level` tinyint NOT NULL DEFAULT '0',
  `is_alumni` tinyint(1) NOT NULL DEFAULT '0',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `school_id` bigint UNSIGNED DEFAULT NULL,
  `institute` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'school'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `passport_number`, `passport_expiry`, `role_level`, `is_alumni`, `avatar`, `is_active`, `remember_token`, `created_at`, `updated_at`, `deleted_at`, `school_id`, `institute`) VALUES
(1, 'Admin', 'arpitshah@efsouls.com', NULL, '$2y$12$lfNPG56FzdNHl6D6XkBme.oR14xevMcCOQxI0rByKdzmmZ85TvwCu', '1236547892', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-21 09:54:10', '2026-05-21 10:23:35', NULL, NULL, 'school'),
(3, 'Rutu Bhatt', 'testing.efsouls@gmail.com', NULL, '$2y$12$DRcdHKYqAP70LgDc2rzYoe1QgWPjgMqA8xSxzsBkxbZfwQS78vGa.', '7584265422', NULL, NULL, 0, 0, 'user-avatars/01KSVFBWS3KJHT2X5DSWYKJ0F5.png', 1, 'k4YIJUgaMQP7XaGa1jeFvJiBocDwtuaH31xwzcZFzCZqJ93ZoCldxCejmDeu', '2026-05-21 10:00:33', '2026-06-08 15:30:33', NULL, NULL, 'school'),
(6, 'fac1', 'fac1@gmail.com', NULL, '$2y$12$iymwHsPeVyaLpr5mLBAmSuPYmGQgwc1kvFgKjlOZk9DtIiCzMeXFy', NULL, 'A1234568', NULL, 0, 0, NULL, 1, NULL, '2026-05-21 10:10:31', '2026-05-30 17:20:17', NULL, 2, 'school'),
(8, 'Shweta Mishra', 'shwetamishra82@gmail.com', NULL, '$2y$12$I.Re11/usk.kAhY33CuW8.QTwMYCsVSWh894d6n/Z2rLlfsF2evrW', '9998968451', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-21 10:27:08', '2026-05-23 13:59:35', NULL, NULL, 'both'),
(10, 'Shreyansh Vasava', 'shreyanshvasava@efsouls.com', NULL, '$2y$12$7Ac6Qy5MYcewFrz8fOH1T.0lxBUk9qLpEI8UamakBnoDW87WLDpd6', '7483827565', NULL, NULL, 0, 0, 'user-avatars/01KVD1Z67XKXE3QV7SFZT3DQGM.png', 1, NULL, '2026-05-21 10:30:25', '2026-06-18 19:16:04', NULL, NULL, 'school'),
(11, 'Vishal', 'dojit98673@aspensif.com', NULL, '$2y$12$QxDidGNm5HRe.lWAMReQd.b7wEdiZIlAkYt0jshlXIUv8jllC.wxG', '5465465123', NULL, NULL, 0, 0, NULL, 1, 'SD6zs0gPbbVcykQjm1UbO2xCBGFVrHjqYKOnNtnF3lSZiIErmOpGzSISmXYZ', '2026-05-21 10:47:59', '2026-06-10 16:10:19', NULL, NULL, 'school'),
(12, 'Mr. Raju', 'raju@gmail.com', NULL, '$2y$12$kf64aPu2LL1rS3GXcW2yd.5D3uh8OEx2V7AZMOMQ4fKQLFRzE244C', '5441165544', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-21 10:48:55', '2026-05-21 10:48:55', NULL, 5, 'school'),
(14, 'Jajnan', 'vayine1613@marineso.com', NULL, '$2y$12$xOZcV9PraMvZbAp6Bbaf7Od5LQUIu4L2eN0lWwOra86.tbYh55QGu', '6666666666', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-21 15:04:48', '2026-05-21 15:04:48', NULL, NULL, 'school'),
(16, 'admin test ', 'sngpp72@gmail.com', NULL, '$2y$12$nSzpprgOPjXx7X8A.e5.WeCpOmHBhONskm9.Ye8uFq2rVypT8fmtW', '7894561233', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-23 09:36:45', '2026-05-23 09:36:45', NULL, NULL, 'school'),
(17, 'Sheetal Mukherji', 'ciseducatorshwetamishra@gmail.com', NULL, '$2y$12$4dqJ92L1sfVn9AgSgyuiUexxax23I4.BnmQYWg6I2R6pLIkb2IRfy', '7016112379', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-23 14:21:31', '2026-05-23 14:21:31', NULL, 7, 'school'),
(18, 'Dr. Zubin Master', 'zubinrmaster@gmail.com', NULL, '$2y$12$I/5FMw3EdZeRH7sxV85yLu44wTBcL7L6cJ44DZqbL.WoQ0EOGM1c2', '9898178781', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-23 14:22:51', '2026-05-23 14:29:35', NULL, NULL, 'both'),
(19, 'Dr. Manisha Vyas', 'Iamdrmanisha.vyas@gmail.com', NULL, '$2y$12$37.Y4P3aJrPZPrJDwhRGBOGonphl1xaNB/dwAWw51yBvv2h8UXZMC', '9879011399', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-23 14:28:27', '2026-05-23 14:28:27', NULL, NULL, 'both'),
(20, 'Muffadalbodgam', 'mbodgam53@gmail.com', NULL, '$2y$12$6q.Ao/FolOsSNn/5332lt.em0Ce0vs76V283NYvkX67yEfUkvQHFW', '0000000000', NULL, NULL, 0, 0, NULL, 1, 'wfdke7eROEwI66DdrQli2lK9zf6xeVaRc9CPHF2Aqs7KpY6VE9MCqQXObWDn', '2026-05-23 17:28:10', '2026-05-25 04:23:01', NULL, NULL, 'school'),
(27, 'Dr. Sanjay Mehta', 'sanjaykom2000@gmail.com', NULL, '$2y$12$hID8hGZg2skLAiYeBPFFNu0f7UZV1rl2vfa4WISkb9md.LE/uYv/q', '9824344920', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-27 19:23:19', '2026-05-27 19:23:19', NULL, NULL, 'school'),
(28, 'Ms. Sheela Menon', 'menonsheelajp@gmail.com', NULL, '$2y$12$dYFdUvQAuQlTp4tKrk1jYOgCohAHGmfhZmWtEY7JxjCCwA73N1di2', '9825138755', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-27 19:26:37', '2026-05-27 19:26:37', NULL, NULL, 'both'),
(29, 'Ms. Priti Desai', 'priti.b.desai14@gmail.com', NULL, '$2y$12$sOiH8e38/ShJ0x0UjiKyeO0dlgKRtjyh6lpu4lHjOheOKXbr3TDRm', '9898598765', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-27 19:28:06', '2026-05-28 10:21:18', NULL, NULL, 'school'),
(30, 'SM', 'shweta_ynr2003@yahoo.co.in', NULL, '$2y$12$csuo0HwN.X3kLCp3p7FnreHUTbnDDdySSnUDZyYJONXpUp.pBXf/K', NULL, '12345678', NULL, 0, 0, NULL, 1, NULL, '2026-05-27 19:37:24', '2026-05-27 19:37:24', NULL, 7, 'school'),
(32, 'stu1', 'stu1@gmail.com', NULL, '$2y$12$PrirP1q/WUg6B.znUV0W9uXp4YqWCBi0vmDx4iaWx2L5uU6dmizxW', NULL, '9876543210111111111111111111', '2060-09-09', 0, 0, NULL, 1, NULL, '2026-05-28 09:54:46', '2026-06-02 14:40:37', NULL, 14, 'college'),
(33, 'stu5', 'stu5@gmail.com', NULL, '$2y$12$RsMHIy4iul8v6TxUjhulHewVNrS.sWSDzzU63XoquVErMMvl5L3H2', NULL, 'passportnum', '2060-09-09', 0, 0, NULL, 1, NULL, '2026-05-28 10:33:35', '2026-05-28 10:33:35', NULL, 14, 'college'),
(35, 'NC1', 'NC1@gmail.com', NULL, '$2y$12$P9SxC/fmeX/V7wRt8rF8NOQCSgSW2d.arMzPTd/9NEBIYmyAK6QSC', '1236547890', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-05-30 06:57:55', '2026-05-30 06:57:55', NULL, NULL, 'both'),
(36, 'Testing', 'rutubhatt@efsouls.com', NULL, '$2y$12$EetJWMcxBQZzWdt8B9QzDu7DPuLUdTO7dxXh4ShEgisdCWl/F4qaC', '2348765901', NULL, NULL, 0, 0, NULL, 1, 'hGH3CrGUsIEzaVNCG7NaVWqNjvqeY7nnh7yb1FpJ5qFZdTSwrixGmCIAqIA8', '2026-05-30 07:37:35', '2026-06-08 15:27:22', NULL, NULL, 'school'),
(40, 'Vasava Shreyansh', 'kalilinux78610@gmail.com', NULL, '$2y$12$SjVgGQqzlYLFWzrbyp.fCOaVCWIB/9ImAQDmzH/5ZdeOzW67v34iq', NULL, '879465', NULL, 0, 0, NULL, 1, NULL, '2026-05-31 15:09:19', '2026-06-15 17:54:04', NULL, 7, 'school'),
(41, 'stu1', 'stu2@gmail.com', NULL, '$2y$12$HmWAMcih1LyxmWjTxUp1H.mtc3yWNHALst6D35ske23u3QaRkmIaS', NULL, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-02 14:43:05', '2026-06-02 14:43:05', NULL, 14, 'college'),
(42, 'fac1', 'fac2@gmail.com', NULL, '$2y$12$3eHvSZkrHH0EX2oe.vszieXdQZiwRr.EqJkoZiYmJHTvZQ9m9YzYe', NULL, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-02 15:11:42', '2026-06-02 15:11:42', NULL, 2, 'school'),
(43, 'Vasava Shreyansh', 'vasavashreyansh999@gmail.com', NULL, '$2y$12$zAuf0A7GGos4INrYEBrusu3hBs8S59yHtGj/lDca3JHK2bdEFVae6', NULL, '7845135', '2026-07-15', 0, 0, NULL, 1, NULL, '2026-06-02 20:50:22', '2026-06-15 19:17:46', NULL, 7, 'school'),
(44, 'fac3', 'fac3@gmail.com', NULL, '$2y$12$G53WHWZNrPxRH2wzWVFZa.JFqct66O12uFBdGwN0aBHU4LOcfiJZi', NULL, 'passportnum1', '2027-06-03', 0, 0, NULL, 1, NULL, '2026-06-03 15:02:41', '2026-06-03 15:08:31', NULL, 13, 'college'),
(45, 'rahkesh', 'rahkesh@gmail.com', NULL, '$2y$12$vQvkZHvhLEgA3RH.3GUnPOrPiLckyWMUiBkt3aV2U3EdzBecuZEUq', NULL, '1212121212121212121', '2026-06-18', 0, 0, NULL, 1, NULL, '2026-06-04 14:05:53', '2026-06-04 14:05:53', NULL, 1, 'school'),
(46, 'stu', 'stu7@gmail.com', NULL, '$2y$12$VnfbFpa/LhjYyqRP1ptZIeA0r1xapxBx5svI9kNT68nlyO24fzRzO', NULL, 'PASSPORTNUM3', '2026-06-11', 0, 0, NULL, 1, NULL, '2026-06-04 14:12:17', '2026-06-04 14:12:17', NULL, 1, 'school'),
(47, 'fac', 'fac5@gmail.com', NULL, '$2y$12$fwt8IjSxxgwnWPWR2JpegelOpwuBrb4cZyxIbOAklH06JlbqFc2R.', NULL, 'PASSPORTNUM4', NULL, 0, 0, NULL, 1, NULL, '2026-06-04 14:14:42', '2026-06-04 14:14:42', NULL, 1, 'school'),
(48, 'abc', 'abc@example.com', NULL, '$2y$12$2R3uQlN1iStyBqrEXU.IVuKe3U8gPTpRd1Rgzh5KhWRzOi2TC5ZHq', NULL, 'PASSPORTNUM5', '2026-07-05', 0, 0, NULL, 1, NULL, '2026-06-05 15:28:34', '2026-06-05 15:28:34', NULL, 21, 'school'),
(49, 'lmn', 'lmn@example.com', NULL, '$2y$12$SXD/Z3Y2daGmneenqj8MKOw9gmkecp0f3seyBQLD/MM6myh7xeI7e', NULL, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-06 20:08:47', '2026-06-06 20:08:47', NULL, 21, 'school'),
(50, 'Lmo', 'Lmo1@ex.com', NULL, '$2y$12$Tm.e8Rqiht6Tvx0wzgLf8uvn5Gcp4M6eYfb80Jfq/foQ5JoSUgdMK', NULL, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-06 20:10:01', '2026-06-06 20:10:01', NULL, 21, 'school'),
(51, 'Ayush Prajapati', 'ayushprajapati@efsouls.com', NULL, '$2y$12$811IlaiPEQfZ7g2Qn65r6.6RHoC9rVd0kmufUFGCV0Pktqlxs6U.2', '1236547895', NULL, NULL, 0, 0, NULL, 1, 'Miy0bG5oTIlRpINGsiUXWoF0AMKh8LCumlPWep1qvEy9u3Jj2KzMMixom6m0', '2026-06-08 15:18:56', '2026-06-12 18:26:18', NULL, 7, 'school'),
(52, 'Ayush', 'designer.efsouls@gmail.com', NULL, '$2y$12$Nc.vG2r3Cfu1JYXUTYtdl.wEiaJRxT.SjWelXLzx6plBXWElsV5Hi', NULL, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-08 15:35:22', '2026-06-16 18:41:52', NULL, 21, 'school'),
(53, 'dstu1', 'dstu1@gmail.com', NULL, '$2y$12$e1jwihLUj57hKMz4iplsCepq827r3PZlfgyfZAQHkbEpzdlSQrDXe', NULL, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-08 18:33:38', '2026-06-08 18:33:38', NULL, 21, 'school'),
(54, 'demo stu 1', 'demostu1@ex.com', NULL, '$2y$12$/g3tXvw9wSOjjqNO0tc5QO/PhF8rcfYagwFMBsq4Q9lSi7JX5mlHy', NULL, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-08 19:57:52', '2026-06-08 19:57:52', NULL, 20, 'college'),
(55, 'test fac', 'testfac@ex.com', NULL, '$2y$12$YAVqhbclZhm38cSgyzKaIuL6YHM.jQ7DcRV.Gwm2dLNQRmw0MM3ti', NULL, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-10 14:16:48', '2026-06-10 14:16:48', NULL, 21, 'school'),
(56, 'dummy', 'jexefi9671@herojp.com', NULL, '$2y$12$zDeq3a2IdttefO3ew2prdeDepsuf5iCYvq/i9IylW2GiFJOVKOceu', '8000000000', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-10 14:39:48', '2026-06-10 14:39:48', NULL, NULL, 'school'),
(57, 'Muffadal bodgam', 'musffadal.bodgam.efsoulss@gmail.com', NULL, '$2y$12$aht13xqQY72FnBQ93BknpOlKhTqUN5tXnIUgDEnt4.KoupjUPKkje', NULL, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-10 14:42:07', '2026-06-10 14:42:07', NULL, 1, 'school'),
(58, 'AP', 'ap1@example.com', NULL, '$2y$12$5oZA0fDLEBURQP.j0uo5AuimXzrH222o6UbhmPBOFxOpr0Rd5dvJ6', '7777777777', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-11 14:27:17', '2026-06-11 14:27:17', NULL, NULL, 'both'),
(59, 'Muffadal bodgam', 'muffadalbodgam@efsouls.com', NULL, '$2y$12$TcdakI.VV7wbJ6KGVDTwx.hGnlNj67JxMxbJS1wDb2jOPtjX17V6e', '2000000000', NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-12 16:17:24', '2026-06-12 16:17:24', NULL, NULL, 'school'),
(60, 'Ayush', 'it.230843116001@gmail.com', NULL, '$2y$12$VPTu2v1CRvO/2ix2FAcI9.HRbSbgfj1PHXZcoIdS3k/qhMN/nY73K', NULL, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-06-16 18:37:26', '2026-06-16 19:00:37', NULL, 7, 'school'),
(61, 'nanu', 'nanucreation786@gmail.com', NULL, '$2y$12$UsNdDh.mfiuyvvxjloiKI.aJoJaYj8ex0vFAscNDmvN1zk88OPksa', NULL, NULL, '2026-07-11', 0, 0, NULL, 1, NULL, '2026-06-18 18:36:31', '2026-06-18 18:36:31', NULL, 7, 'school');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_years`
--
ALTER TABLE `academic_years`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academic_years_name_unique` (`name`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `certificates_certificate_number_unique` (`certificate_number`),
  ADD KEY `certificates_student_id_foreign` (`student_id`),
  ADD KEY `certificates_school_id_foreign` (`school_id`),
  ADD KEY `certificates_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `certificate_builders`
--
ALTER TABLE `certificate_builders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certificate_builder_items`
--
ALTER TABLE `certificate_builder_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `certificate_builder_items_certificate_id_foreign` (`certificate_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `classes_school_id_foreign` (`school_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `courses_certificate_id_foreign` (`certificate_id`),
  ADD KEY `courses_certificate_builder_id_foreign` (`certificate_builder_id`),
  ADD KEY `courses_academic_year_id_foreign` (`academic_year_id`);

--
-- Indexes for table `course_institute`
--
ALTER TABLE `course_institute`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_institute_course_id_institute_id_unique` (`course_id`,`institute_id`),
  ADD KEY `course_institute_institute_id_foreign` (`institute_id`);

--
-- Indexes for table `course_user`
--
ALTER TABLE `course_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_user_course_id_user_id_unique` (`course_id`,`user_id`),
  ADD KEY `course_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `events_academic_year_id_foreign` (`academic_year_id`);

--
-- Indexes for table `faculties`
--
ALTER TABLE `faculties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `faculties_passport_number_unique` (`passport_number`),
  ADD KEY `faculties_user_id_foreign` (`user_id`),
  ADD KEY `faculties_school_id_foreign` (`school_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcq_answers`
--
ALTER TABLE `mcq_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mcq_answers_attempt_id_foreign` (`attempt_id`),
  ADD KEY `mcq_answers_question_id_foreign` (`question_id`);

--
-- Indexes for table `mcq_attempts`
--
ALTER TABLE `mcq_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mcq_attempts_user_id_foreign` (`user_id`),
  ADD KEY `mcq_attempts_module_id_foreign` (`module_id`),
  ADD KEY `mcq_attempts_submodule_id_foreign` (`submodule_id`);

--
-- Indexes for table `mcq_options`
--
ALTER TABLE `mcq_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mcq_options_question_id_foreign` (`question_id`);

--
-- Indexes for table `mcq_questions`
--
ALTER TABLE `mcq_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mcq_questions_module_id_foreign` (`module_id`),
  ADD KEY `mcq_questions_submodule_id_foreign` (`submodule_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `modules_course_id_foreign` (`course_id`);

--
-- Indexes for table `module_criterias`
--
ALTER TABLE `module_criterias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `module_criterias_module_id_foreign` (`module_id`);

--
-- Indexes for table `national_coordinator_school`
--
ALTER TABLE `national_coordinator_school`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `national_coordinator_school_user_id_school_id_unique` (`user_id`,`school_id`),
  ADD KEY `national_coordinator_school_school_id_foreign` (`school_id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notices_created_by_foreign` (`created_by`),
  ADD KEY `notices_school_id_type_publish_at_index` (`school_id`,`type`,`publish_at`),
  ADD KEY `notices_academic_year_id_foreign` (`academic_year_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `schools_code_institute_unique` (`code`,`institute`),
  ADD KEY `schools_national_coordinator_id_foreign` (`national_coordinator_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `students_user_id_foreign` (`user_id`),
  ADD KEY `students_school_id_foreign` (`school_id`),
  ADD KEY `students_parent_user_id_foreign` (`parent_user_id`),
  ADD KEY `students_class_id_foreign` (`class_id`),
  ADD KEY `students_academic_year_id_foreign` (`academic_year_id`);

--
-- Indexes for table `student_progress`
--
ALTER TABLE `student_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_progress_user_id_criteria_id_unique` (`user_id`,`criteria_id`),
  ADD UNIQUE KEY `student_progress_user_id_submodule_id_unique` (`user_id`,`submodule_id`),
  ADD KEY `student_progress_course_id_foreign` (`course_id`),
  ADD KEY `student_progress_module_id_foreign` (`module_id`),
  ADD KEY `student_progress_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `student_progress_user_id_index` (`user_id`),
  ADD KEY `student_progress_criteria_id_foreign` (`criteria_id`),
  ADD KEY `student_progress_submodule_id_foreign` (`submodule_id`);

--
-- Indexes for table `submodules`
--
ALTER TABLE `submodules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `submodules_module_id_order_index` (`module_id`,`order`);

--
-- Indexes for table `syllabi_schedules_and_certificates_tables`
--
ALTER TABLE `syllabi_schedules_and_certificates_tables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `syllabi_schedules_and_certificates_tables_school_id_foreign` (`school_id`),
  ADD KEY `syllabi_schedules_and_certificates_tables_created_by_foreign` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_passport_number_unique` (`passport_number`),
  ADD KEY `users_school_id_foreign` (`school_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_years`
--
ALTER TABLE `academic_years`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=306;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `certificate_builders`
--
ALTER TABLE `certificate_builders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `certificate_builder_items`
--
ALTER TABLE `certificate_builder_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `course_institute`
--
ALTER TABLE `course_institute`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_user`
--
ALTER TABLE `course_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `faculties`
--
ALTER TABLE `faculties`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mcq_answers`
--
ALTER TABLE `mcq_answers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mcq_attempts`
--
ALTER TABLE `mcq_attempts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mcq_options`
--
ALTER TABLE `mcq_options`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `mcq_questions`
--
ALTER TABLE `mcq_questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `module_criterias`
--
ALTER TABLE `module_criterias`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `national_coordinator_school`
--
ALTER TABLE `national_coordinator_school`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `student_progress`
--
ALTER TABLE `student_progress`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `submodules`
--
ALTER TABLE `submodules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `syllabi_schedules_and_certificates_tables`
--
ALTER TABLE `syllabi_schedules_and_certificates_tables`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `certificates_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `certificates_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `certificates_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `certificate_builder_items`
--
ALTER TABLE `certificate_builder_items`
  ADD CONSTRAINT `certificate_builder_items_certificate_id_foreign` FOREIGN KEY (`certificate_id`) REFERENCES `certificate_builders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `courses_certificate_builder_id_foreign` FOREIGN KEY (`certificate_builder_id`) REFERENCES `certificate_builders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `courses_certificate_id_foreign` FOREIGN KEY (`certificate_id`) REFERENCES `certificate_builders` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `course_institute`
--
ALTER TABLE `course_institute`
  ADD CONSTRAINT `course_institute_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_institute_institute_id_foreign` FOREIGN KEY (`institute_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_user`
--
ALTER TABLE `course_user`
  ADD CONSTRAINT `course_user_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `faculties`
--
ALTER TABLE `faculties`
  ADD CONSTRAINT `faculties_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `faculties_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mcq_answers`
--
ALTER TABLE `mcq_answers`
  ADD CONSTRAINT `mcq_answers_attempt_id_foreign` FOREIGN KEY (`attempt_id`) REFERENCES `mcq_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mcq_answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `mcq_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mcq_attempts`
--
ALTER TABLE `mcq_attempts`
  ADD CONSTRAINT `mcq_attempts_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mcq_attempts_submodule_id_foreign` FOREIGN KEY (`submodule_id`) REFERENCES `submodules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mcq_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mcq_options`
--
ALTER TABLE `mcq_options`
  ADD CONSTRAINT `mcq_options_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `mcq_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mcq_questions`
--
ALTER TABLE `mcq_questions`
  ADD CONSTRAINT `mcq_questions_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mcq_questions_submodule_id_foreign` FOREIGN KEY (`submodule_id`) REFERENCES `submodules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `modules`
--
ALTER TABLE `modules`
  ADD CONSTRAINT `modules_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `module_criterias`
--
ALTER TABLE `module_criterias`
  ADD CONSTRAINT `module_criterias_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `national_coordinator_school`
--
ALTER TABLE `national_coordinator_school`
  ADD CONSTRAINT `national_coordinator_school_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `national_coordinator_school_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notices`
--
ALTER TABLE `notices`
  ADD CONSTRAINT `notices_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notices_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schools`
--
ALTER TABLE `schools`
  ADD CONSTRAINT `schools_national_coordinator_id_foreign` FOREIGN KEY (`national_coordinator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `students_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_parent_user_id_foreign` FOREIGN KEY (`parent_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `students_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_progress`
--
ALTER TABLE `student_progress`
  ADD CONSTRAINT `student_progress_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_progress_criteria_id_foreign` FOREIGN KEY (`criteria_id`) REFERENCES `module_criterias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_progress_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_progress_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `student_progress_submodule_id_foreign` FOREIGN KEY (`submodule_id`) REFERENCES `submodules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_progress_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `submodules`
--
ALTER TABLE `submodules`
  ADD CONSTRAINT `submodules_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `syllabi_schedules_and_certificates_tables`
--
ALTER TABLE `syllabi_schedules_and_certificates_tables`
  ADD CONSTRAINT `syllabi_schedules_and_certificates_tables_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `syllabi_schedules_and_certificates_tables_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
