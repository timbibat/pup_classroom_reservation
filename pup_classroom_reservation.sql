-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 27, 2025 at 01:14 PM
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
-- Database: `pup_classroom_reservation`
--

-- --------------------------------------------------------

--
-- Table structure for table `classrooms`
--

CREATE TABLE `classrooms` (
  `id` int(11) NOT NULL,
  `room_number` varchar(50) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `status` enum('available','maintenance','disabled') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classrooms`
--

INSERT INTO `classrooms` (`id`, `room_number`, `room_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'MB206', 'Computer Laboratory 1', 'available', '2025-06-17 05:50:33', '2025-06-22 15:48:18'),
(9, 'MB207', 'Computer Laboratory 2', 'available', '2025-06-17 05:50:33', '2025-06-22 15:48:39'),
(10, 'NB101', 'Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 14:18:31'),
(11, 'NB102', 'Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 14:15:51'),
(12, 'NB103', 'Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 14:15:51'),
(13, 'NB201', 'IE LAB', 'available', '2025-06-17 05:50:33', '2025-06-22 14:39:47'),
(14, 'NB202', 'EE Lab', 'available', '2025-06-17 05:50:33', '2025-06-22 14:44:29'),
(15, 'NB203', 'Smart Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 14:48:21'),
(16, 'NB204', 'Smart Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 14:50:36'),
(17, 'NB205', 'Smart Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 14:50:36'),
(19, 'NB206', 'Smart Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:03:26'),
(20, 'NB301', 'Psychology Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:03:26'),
(21, 'NB302', 'Smart Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:03:26'),
(22, 'NB303', 'Smart Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:19:34'),
(23, 'NB304', 'Smart Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:19:34'),
(24, 'NB305', 'Smart Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:19:34'),
(25, 'NB306', 'Smart Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:19:34'),
(26, 'NB401 A', 'Large Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:33:25'),
(27, 'NB401 B', 'Large Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:32:58'),
(28, 'NB402', 'Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:32:58'),
(29, 'NB403', 'Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:32:58'),
(30, 'OLD LIBRARY RM 1', 'Library', 'available', '2025-06-17 05:50:33', '2025-06-22 15:32:58'),
(31, 'OLD LIBRARY RM 2', 'Library', 'available', '2025-06-17 05:50:33', '2025-06-22 15:32:58'),
(32, 'MB103', 'Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:44:06'),
(34, 'MB104', 'Classroom', 'available', '2025-06-17 05:50:33', '2025-06-22 15:44:06'),
(35, 'MB204', 'ECE Laboratory', 'available', '2025-06-17 05:50:33', '2025-06-22 15:44:06');

-- --------------------------------------------------------

--
-- Table structure for table `classroom_details`
--

CREATE TABLE `classroom_details` (
  `id` int(11) NOT NULL,
  `classroom_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `building` varchar(255) DEFAULT NULL,
  `floor` varchar(50) DEFAULT NULL,
  `equipment` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classroom_details`
--

INSERT INTO `classroom_details` (`id`, `classroom_id`, `description`, `capacity`, `building`, `floor`, `equipment`, `image_url`) VALUES
(1, 1, 'Fully equipped computer lab with 40 workstations, projector, and air conditioning', 40, 'Main Building', '2', 'Projector, Computers, Air Conditioning', 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=400'),
(2, 9, 'Fully equipped computer lab with 40 workstations, projector, and air conditioning', 40, 'Main Building', '2', 'Projector, Computers, Air Conditioning', 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=400'),
(3, 10, 'Simple classroom with 50 student chairs, blackboard, and ceiling fans', 50, 'New Building', '1', 'Chair', 'https://i.postimg.cc/RVQmQH6w/1F-Old.jpg'),
(4, 11, 'Simple classroom with 50 student chairs, blackboard, and ceiling fans', 50, 'New Building', '1', 'Chair', 'https://i.postimg.cc/qqxFn2bR/1FOld3.jpg'),
(5, 12, 'Simple classroom with 50 student chairs, blackboard, and ceiling fans', 50, 'New Building', '1', 'Chair', 'https://i.postimg.cc/fyD2wJzh/1FOld5.jpg'),
(6, 13, 'Basic Industrial Engineering lab with workbenches, manual tools, whiteboard, and ventilation fans', 50, 'New Building', '2', 'Simple Industrial Engineering lab with workbenches, stopwatches, measurement tools, and whiteboard for process analysis', 'https://ie.emu.edu.tr/PhotoGalleries/ergonomics/DSC_0184.JPG?RenditionID=7'),
(7, 14, 'Basic Electrical Engineering lab equipped with breadboards, multimeters, power supplies, and oscilloscopes for hands-on circuit analysis and testing', 50, 'New Building', '2', 'Simple Electrical Engineering lab with breadboards, power supplies, multimeters, and oscilloscopes for basic circuit experiments', 'https://www.sjsu.edu/ee/pics/lab-pics/Lab-290.JPG'),
(8, 15, 'Simple classroom with 50 student chairs, whiteboard, and ceiling fans', 50, 'New Building', '2', 'Chair, TV, Lan Ports', 'https://i.postimg.cc/xC3ryrqn/2-F-Smart1.jpg'),
(9, 16, 'Simple classroom with 50 student chairs, whiteboard, and ceiling fans', 50, 'New Building', '2', 'Chair, TV, Lan Ports', 'https://i.postimg.cc/Y0r35ZRr/2-F-Smart1.jpg'),
(10, 17, 'Simple classroom with 50 student chairs, whiteboard, and ceiling fans', 50, 'New Building', '2', 'Chair, TV, Lan Ports', 'https://i.postimg.cc/sg3Rxg2K/2-F-Smart5.jpg'),
(11, 19, 'Simple classroom with 50 student chairs, whiteboard, and ceiling fans', 50, 'New Building', '2', 'Chair, TV, Lan Ports', 'https://i.postimg.cc/SRtDhVjw/3-F-Smart1.jpg'),
(12, 20, 'Psychology classroom with student desks, projector, whiteboard, and audio-visual equipment for lectures and group discussions', 50, 'New Building', '2', 'Student desks, projector, whiteboard, and test materials for lectures and behavioral activities', 'https://mir-s3-cdn-cf.behance.net/project_modules/source/ac5fe323594427.56360a597c7b3.jpg'),
(13, 21, 'Simple classroom with 50 student chairs, whiteboard, and ceiling fans', 50, 'New Building', '3', 'Chair, TV, Lan Ports', 'https://i.postimg.cc/FFD9SS28/3-F-Smart2.jpg'),
(14, 22, 'Simple classroom with 50 student chairs, whiteboard, and ceiling fans', 50, 'New Building', '3', 'Chair, TV, Lan Ports', 'https://i.postimg.cc/K8twPS1j/3-F-Smart3.jpg'),
(15, 23, 'Simple classroom with 50 student chairs, whiteboard, and ceiling fans', 50, 'New Building', '3', 'Chair, TV, Lan Ports', 'https://i.postimg.cc/G24ZsBGw/2-F-Smart2.jpg'),
(16, 24, 'Simple classroom with 50 student chairs, whiteboard, and ceiling fans', 50, 'New Building', '3', 'Chair, TV, Lan Ports', 'https://i.postimg.cc/SRtDhVjw/3-F-Smart1.jpg'),
(17, 25, 'Simple classroom with 50 student chairs, whiteboard, and ceiling fans', 50, 'New Building', '3', 'Chair, TV, Lan Ports', 'https://i.postimg.cc/Y0r35ZRr/2-F-Smart1.jpg'),
(18, 26, 'Simple classroom with 70 student chairs, blackboard, and ceiling fans', 70, 'New Building', '4', 'Chair and Blackboard', 'https://i.postimg.cc/XNGrnQZx/4-F-old-large-capacity.jpg'),
(19, 27, 'Simple classroom with 40 student chairs, blackboard, and ceiling fans', 40, 'New Building', '4', 'Chair and Blackboard', 'https://i.postimg.cc/pVzP075N/4F-old2.jpg'),
(20, 28, 'Simple classroom with 40 student chairs, blackboard, and ceiling fans', 40, 'New Building', '4', 'Chair and Blackboard', 'https://i.postimg.cc/SQcVj2XX/Old-2-F-1.jpg'),
(21, 29, 'Simple classroom with 40 student chairs, blackboard, and ceiling fans', 40, 'New Building', '4', 'Chair and Blackboard', 'https://i.postimg.cc/6Q7fKyJp/Old-4-F-2.jpg'),
(22, 30, 'Simple library with bookshelves, reading tables, computer station, and quiet study area for research and reading.', 40, 'New Building', '1', 'Bookshelves, reading tables, computer station, and circulation desk for study and resource access', 'https://www.voicesofruralindia.org/wp-content/uploads/2020/11/ylswjsy7stw-scaled.jpg'),
(23, 31, 'Simple library with bookshelves, reading tables, computer station, and quiet study area for research and reading.', 40, 'New Building', '1', 'Bookshelves, reading tables, computer station, and circulation desk for study and resource access', 'https://www.voicesofruralindia.org/wp-content/uploads/2020/11/ylswjsy7stw-scaled.jpg'),
(24, 32, 'Simple classroom with 50 student chairs, blackboard, and ceiling fans', 50, 'Main Building', '1', 'Chair', 'https://i.postimg.cc/GhkN0gP5/1-F-Old-1.jpg'),
(25, 34, 'Simple classroom with 50 student chairs, blackboard, and ceiling fans', 50, 'Main Building', '1', 'Chair', 'https://i.postimg.cc/pVzP075N/4F-old2.jpg'),
(26, 35, 'Simple Electronics and Communications Engineering lab with breadboards, signal generators, oscilloscopes, and digital trainer kits for circuit and communication system experiments.', 50, 'Main Building', '1', 'Breadboards, signal generators, oscilloscopes, and digital trainer kits for electronics and communication experiments.', 'https://www.akgec.ac.in/wp-content/uploads/2020/09/ECEProjectLab1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reservation_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `type` varchar(50) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `reservation_id`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 5, NULL, 'Your reservation for room 201B on Jun 18, 2025 at 7:00-8:00 AM has been **DENIED** because another reservation was approved for this time slot.', 'danger', 1, '2025-06-18 14:27:58'),
(3, 6, NULL, 'Your reservation for room 201B on Jun 18, 2025 at 7:00-8:00 AM has been **DENIED** and removed.', 'danger', 1, '2025-06-18 14:28:49'),
(4, 5, NULL, 'Your reservation for room 201B on Jun 18, 2025 at 7:00-8:00 AM has been **DENIED** and removed.', 'danger', 0, '2025-06-18 14:39:12'),
(5, 5, NULL, 'Your reservation for room 201B on Jun 18, 2025 at 7:00-8:00 AM has been **DENIED** because another reservation was approved for this time slot.', 'danger', 0, '2025-06-18 14:40:35'),
(7, 6, NULL, 'Your reservation for room 201B on Jun 18, 2025 at 7:00-8:00 AM has been **DENIED** and removed.', 'danger', 1, '2025-06-18 15:10:08'),
(8, 6, 10, 'Your reservation for room MB207 on Jun 22, 2025 at 11:00-12:00 PM has been **APPROVED**.', 'success', 1, '2025-06-22 15:50:30'),
(9, 6, 11, 'Your reservation for room NB203 on Jun 22, 2025 at 11:00-12:00 PM has been **APPROVED**.', 'success', 1, '2025-06-22 15:50:32'),
(10, 6, 12, 'Your reservation for room MB207 on Jun 22, 2025 at 10:00-11:00 AM has been **APPROVED**.', 'success', 1, '2025-06-22 15:52:09'),
(11, 7, 13, 'Your reservation for room MB207 on Jun 23, 2025 at 2:00-3:00 PM has been **APPROVED**.', 'success', 1, '2025-06-23 06:34:11'),
(12, 7, NULL, 'Your reservation for room NB201 on Jun 23, 2025 at 8:00-9:00 PM has been **DENIED** and removed.', 'danger', 1, '2025-06-23 06:36:28'),
(14, 7, 16, 'Your reservation for room MB204 on Jun 23, 2025 at 10:00-11:00 AM has been **APPROVED**.', 'success', 1, '2025-06-23 06:40:41'),
(15, 7, 17, 'Your reservation for room MB204 on Jun 23, 2025 at 11:00-12:00 PM has been **APPROVED**.', 'success', 1, '2025-06-23 06:40:43'),
(16, 7, NULL, 'Your reservation for room MB204 on Jun 23, 2025 at 9:00-10:00 AM has been **DENIED** and removed.', 'danger', 1, '2025-06-23 06:48:07'),
(17, 8, 18, 'Your reservation for room MB104 on Jun 24, 2025 at 7:00-8:00 AM has been **APPROVED**.', 'success', 1, '2025-06-24 05:18:27'),
(18, 8, NULL, 'Your reservation for room MB104 on Jun 24, 2025 at 9:00-10:00 AM has been **DENIED** because another reservation was approved for this time slot.', 'danger', 1, '2025-06-24 05:30:19'),
(19, 6, 20, 'Your reservation for room MB104 on Jun 24, 2025 at 9:00-10:00 AM has been **APPROVED**.', 'success', 0, '2025-06-24 05:30:19'),
(20, 6, 21, 'Your reservation for room NB203 on Jun 24, 2025 at 9:00-10:00 AM has been **APPROVED**.', 'success', 0, '2025-06-24 23:19:09'),
(21, 6, 22, 'Your reservation for room MB104 on Jun 25, 2025 at 9:00-10:00 AM has been **APPROVED**.', 'success', 0, '2025-06-25 23:03:12'),
(22, 6, 22, 'Your reservation for room MB104 on Jun 25, 2025 at 9:00-10:00 AM has been **DENIED** by the administrator.', 'danger', 0, '2025-06-25 23:19:07'),
(23, 5, 23, 'Your reservation for room MB103 on Jun 25, 2025 at 9:00-10:00 AM has been **DENIED** by the administrator.', 'danger', 0, '2025-06-25 23:19:42'),
(24, 5, NULL, 'Your reservation for room MB103 on Jun 25, 2025 at 7:00-8:00 AM has been **DENIED** because another reservation was approved for this time slot.', 'danger', 0, '2025-06-25 23:22:34'),
(25, 6, 25, 'Your reservation for room MB103 on Jun 25, 2025 at 7:00-8:00 AM has been **APPROVED**.', 'success', 0, '2025-06-25 23:22:34'),
(26, 6, 25, 'Your reservation for room MB103 on Jun 25, 2025 at 7:00-8:00 AM has been **CANCELLED** by the administrator.', 'danger', 0, '2025-06-25 23:24:09'),
(27, 6, NULL, 'Your reservation for room MB103 on Jun 25, 2025 at 7:00-8:00 AM has been **CANCELLED** because another reservation was approved for this time slot.', 'danger', 0, '2025-06-25 23:25:42'),
(28, 5, 27, 'Your reservation for room MB103 on Jun 25, 2025 at 7:00-8:00 AM has been **APPROVED**.', 'success', 0, '2025-06-25 23:25:42'),
(29, 5, 27, 'Your reservation for room MB103 on Jun 25, 2025 at 7:00-8:00 AM has been **CANCELLED** by the administrator.', 'danger', 0, '2025-06-25 23:26:00'),
(30, 9, 28, 'Your reservation for room MB206 on Jun 26, 2025 at 3:00-4:00 PM has been **APPROVED**.', 'success', 0, '2025-06-26 07:15:54');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `classroom_id` int(11) NOT NULL,
  `time_slot_id` int(11) NOT NULL,
  `reservation_date` date DEFAULT NULL,
  `status` enum('confirmed','pending','cancelled') DEFAULT 'confirmed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `user_id` int(11) DEFAULT NULL,
  `reserved_by` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `classroom_id`, `time_slot_id`, `reservation_date`, `status`, `created_at`, `updated_at`, `user_id`, `reserved_by`) VALUES
(1, 1, 1, '2025-06-17', 'confirmed', '2025-06-17 05:51:17', '2025-06-24 05:23:04', NULL, 'asdad'),
(2, 1, 2, '2025-06-17', 'confirmed', '2025-06-17 06:26:41', '2025-06-24 05:23:04', 3, 'john doe'),
(3, 1, 3, '2025-06-17', 'confirmed', '2025-06-17 06:28:31', '2025-06-24 05:23:04', 4, 'Bato Dela Rosa'),
(4, 1, 4, '2025-06-17', 'confirmed', '2025-06-17 06:28:42', '2025-06-24 05:23:04', 4, 'Bato Dela Rosa'),
(10, 9, 5, '2025-06-22', 'confirmed', '2025-06-22 15:49:59', '2025-06-24 05:23:04', 6, 'Timothy Irwin T. Bibat'),
(11, 15, 5, '2025-06-22', 'confirmed', '2025-06-22 15:50:15', '2025-06-24 05:23:04', 6, 'Timothy Irwin T. Bibat'),
(12, 9, 4, '2025-06-22', 'confirmed', '2025-06-22 15:51:59', '2025-06-24 05:23:04', 6, 'Timothy Irwin T. Bibat'),
(13, 9, 8, '2025-06-23', 'confirmed', '2025-06-23 06:33:14', '2025-06-24 05:23:04', 7, 'Joshua Pogi'),
(16, 35, 4, '2025-06-23', 'confirmed', '2025-06-23 06:40:04', '2025-06-24 05:23:04', 7, 'Joshua Pogi'),
(17, 35, 5, '2025-06-23', 'confirmed', '2025-06-23 06:40:25', '2025-06-24 05:23:04', 7, 'Joshua Pogi'),
(18, 34, 1, '2025-06-24', 'confirmed', '2025-06-24 05:14:00', '2025-06-24 05:23:04', 8, 'rowelgabriel'),
(20, 34, 3, '2025-06-24', 'confirmed', '2025-06-24 05:30:00', '2025-06-24 05:30:19', 6, 'Timothy Irwin T. Bibat'),
(21, 15, 3, '2025-06-24', 'confirmed', '2025-06-24 23:18:43', '2025-06-24 23:19:09', 6, 'Timothy Irwin T. Bibat'),
(22, 34, 3, '2025-06-25', '', '2025-06-25 23:02:05', '2025-06-25 23:19:07', 6, 'Timothy Irwin T. Bibat'),
(23, 32, 3, '2025-06-25', '', '2025-06-25 23:19:37', '2025-06-25 23:19:42', 5, 'admin'),
(24, 32, 1, '2025-06-25', '', '2025-06-25 23:22:05', '2025-06-25 23:22:34', 5, 'admin'),
(25, 32, 1, '2025-06-25', 'cancelled', '2025-06-25 23:22:22', '2025-06-25 23:24:09', 6, 'Timothy Irwin T. Bibat'),
(26, 32, 1, '2025-06-25', 'cancelled', '2025-06-25 23:25:03', '2025-06-25 23:25:42', 6, 'Timothy Irwin T. Bibat'),
(27, 32, 1, '2025-06-25', 'cancelled', '2025-06-25 23:25:32', '2025-06-25 23:26:00', 5, 'admin'),
(28, 1, 9, '2025-06-26', 'confirmed', '2025-06-26 07:15:08', '2025-06-26 07:15:54', 9, 'Melani Castillo');

-- --------------------------------------------------------

--
-- Table structure for table `reservation_details`
--

CREATE TABLE `reservation_details` (
  `id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `contact_info` varchar(255) DEFAULT NULL,
  `purpose` text DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `year` varchar(20) DEFAULT NULL,
  `section` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservation_details`
--

INSERT INTO `reservation_details` (`id`, `reservation_id`, `contact_info`, `purpose`, `course`, `year`, `section`) VALUES
(1, 1, 'dawda', 'afa3wg', NULL, NULL, NULL),
(2, 2, '123', '', NULL, NULL, NULL),
(3, 3, '1234', '', NULL, NULL, NULL),
(4, 4, '1234', '', NULL, NULL, NULL),
(5, 10, '09', 'class', 'BSIT', '2', '1'),
(6, 11, '09', 'Exam', 'BSIT', '2', '1'),
(7, 12, '09', 'qwe', 'BSIT', '2', '1'),
(8, 13, '099999999', 'Class', 'BSIT', '2', '1'),
(9, 16, '09', 'class', 'BSIT', '2', '1'),
(10, 17, '09', 'class', 'BSIT', '2', '1'),
(16, 18, '132', 'class', 'it', '2', '1'),
(18, 20, '123', 'class', 'it', '2', '1'),
(19, 21, '09', 'class', 'BSIT', '2', '1'),
(20, 22, '09', 'Class\r\n', 'BSIT', '2', '1'),
(21, 23, 'asd', 'asd', 'ads', 'asd', 'asd'),
(22, 24, 'asd', 'qwe', 'sd', 'sd', 'sd'),
(23, 25, 'asd', 'asd', 'ads', 'qwe', 'asdasd'),
(24, 26, 'asd', 'qwe', 'qwe', 'qwe', '2'),
(25, 27, 'asd', 'ads', 'asd', 'asd', 'asd'),
(26, 28, '09999934', 'Presentation', 'BSIT', '2', '1');

-- --------------------------------------------------------

--
-- Table structure for table `time_slots`
--

CREATE TABLE `time_slots` (
  `id` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `slot_label` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `time_slots`
--

INSERT INTO `time_slots` (`id`, `start_time`, `end_time`, `slot_label`) VALUES
(1, '07:00:00', '08:00:00', '7:00-8:00 AM'),
(2, '08:00:00', '09:00:00', '8:00-9:00 AM'),
(3, '09:00:00', '10:00:00', '9:00-10:00 AM'),
(4, '10:00:00', '11:00:00', '10:00-11:00 AM'),
(5, '11:00:00', '12:00:00', '11:00-12:00 PM'),
(6, '12:00:00', '13:00:00', '12:00-1:00 PM'),
(7, '13:00:00', '14:00:00', '1:00-2:00 PM'),
(8, '14:00:00', '15:00:00', '2:00-3:00 PM'),
(9, '15:00:00', '16:00:00', '3:00-4:00 PM'),
(10, '16:00:00', '17:00:00', '4:00-5:00 PM'),
(11, '17:00:00', '18:00:00', '5:00-6:00 PM'),
(12, '18:00:00', '19:00:00', '6:00-7:00 PM'),
(13, '19:00:00', '20:00:00', '7:00-8:00 PM'),
(14, '20:00:00', '21:00:00', '8:00-9:00 PM');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `user_type` enum('admin','user') DEFAULT 'user',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `user_type`, `status`, `created_at`, `updated_at`) VALUES
(3, 'student123', 'student@gmail.com', '$2y$10$Q14BKiSYlSV9mM/mmnRtO.w7lnloVdNFA9ChWFxr5dIVVzdV0tFJa', 'john doe', 'user', 'active', '2025-06-17 06:22:20', '2025-06-17 06:22:20'),
(4, 'student1234', 'student1@gmail.com', '$2y$10$vTPCuRnIIbuCrkY3ALgOU.Br9s9MBkvmZwWJPOkMYyN1kM9GTNiBm', 'Bato Dela Rosa', 'user', 'active', '2025-06-17 06:27:48', '2025-06-17 06:27:48'),
(5, 'admin', 'admin@pup.edu.ph', '$2y$10$NLFathJ7GjVa25PxXi7F5O60pVP4dEazFOVPB5yXDP9x3TF7XXmFy', 'admin', 'admin', 'active', '2025-06-17 06:30:20', '2025-06-17 06:39:18'),
(6, 'tim', 'timothybibat654@gmail.com', '$2y$10$crhU5OQwE95u8Fuv6Oit9urcg89xnnKSMGeJMcJJezkIiU9J/rBQW', 'Timothy Irwin T. Bibat', 'user', 'active', '2025-06-18 14:27:22', '2025-06-18 14:27:22'),
(7, 'Joshua', 'joshuapogi@gmail.com', '$2y$10$53BtHAHG2dBqa2TUqQEMa.YbaoVoG9.CXwMput5l1QfAWxWw1qH0e', 'Joshua Pogi', 'admin', 'active', '2025-06-23 06:30:41', '2025-06-23 06:37:18'),
(8, 'rowel', 'rowel@gmail.com', '$2y$10$S1xRAAsZclh9bncw3dB/peKIe3Z0xbUz0wG8b8hrJyoIfR6wo9TtO', 'rowelgabriel', 'user', 'active', '2025-06-24 05:11:04', '2025-06-24 05:11:04'),
(9, 'Melani', 'melani@gmail.com', '$2y$10$e05Xj4hjx36w3grtCQ/Mi.jEgbqI2boDORrSLPENc7uVZBnnjrJ8S', 'Melani Castillo', 'admin', 'active', '2025-06-26 07:13:19', '2025-06-26 07:16:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `classrooms`
--
ALTER TABLE `classrooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_number` (`room_number`);

--
-- Indexes for table `classroom_details`
--
ALTER TABLE `classroom_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `classroom_id` (`classroom_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `reservation_id` (`reservation_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `unique_reservation` (`classroom_id`,`time_slot_id`),
  ADD KEY `time_slot_id` (`time_slot_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `reservation_details`
--
ALTER TABLE `reservation_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservation_id` (`reservation_id`);

--
-- Indexes for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `classrooms`
--
ALTER TABLE `classrooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `classroom_details`
--
ALTER TABLE `classroom_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `reservation_details`
--
ALTER TABLE `reservation_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `time_slots`
--
ALTER TABLE `time_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `classroom_details`
--
ALTER TABLE `classroom_details`
  ADD CONSTRAINT `classroom_details_ibfk_1` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`time_slot_id`) REFERENCES `time_slots` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reservation_details`
--
ALTER TABLE `reservation_details`
  ADD CONSTRAINT `reservation_details_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
