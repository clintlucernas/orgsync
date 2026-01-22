-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2025 at 11:10 PM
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
-- Database: `orgsync`
--

--
-- Merged Database: orgsync
-- Generated: 2025-12-28
-- All dummy data removed for fresh deployment
--

DELIMITER $$
--
-- Procedures
--
DROP PROCEDURE IF EXISTS `GenerateNextId`$$
CREATE PROCEDURE `GenerateNextId` (IN `table_name_param` VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, OUT `next_id` VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci)
BEGIN
    DECLARE current_num INT DEFAULT 0;
    DECLARE prefix_val VARCHAR(10) DEFAULT '';
    DECLARE padding_val INT DEFAULT 4;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET next_id = 'ERROR';
    END;
    
    START TRANSACTION;
    
    -- Get current counter info with explicit collation
    SELECT current_number, prefix, padding 
    INTO current_num, prefix_val, padding_val
    FROM id_counters 
    WHERE table_name COLLATE utf8mb4_unicode_ci = table_name_param COLLATE utf8mb4_unicode_ci;
    
    -- Increment counter
    SET current_num = current_num + 1;
    
    -- Update counter
    UPDATE id_counters 
    SET current_number = current_num 
    WHERE table_name COLLATE utf8mb4_unicode_ci = table_name_param COLLATE utf8mb4_unicode_ci;
    
    -- Generate formatted ID
    SET next_id = CONCAT(prefix_val, LPAD(current_num, padding_val, '0'));
    
    COMMIT;
END$$

--
-- Functions
--
DROP FUNCTION IF EXISTS `GetNextId`$$
CREATE FUNCTION `GetNextId` (`table_name_param` VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci) RETURNS VARCHAR(20) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci DETERMINISTIC READS SQL DATA
BEGIN
    DECLARE current_num INT DEFAULT 0;
    DECLARE prefix_val VARCHAR(10) DEFAULT '';
    DECLARE padding_val INT DEFAULT 4;
    DECLARE next_id VARCHAR(20) DEFAULT '';
    
    -- Get current counter info with explicit collation
    SELECT current_number + 1, prefix, padding 
    INTO current_num, prefix_val, padding_val
    FROM id_counters 
    WHERE table_name COLLATE utf8mb4_unicode_ci = table_name_param COLLATE utf8mb4_unicode_ci;
    
    -- Update counter
    UPDATE id_counters 
    SET current_number = current_num 
    WHERE table_name COLLATE utf8mb4_unicode_ci = table_name_param COLLATE utf8mb4_unicode_ci;
    
    -- Generate formatted ID
    SET next_id = CONCAT(prefix_val, LPAD(current_num, padding_val, '0'));
    
    RETURN next_id;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `account_portal_credentials`
--

CREATE TABLE `account_portal_credentials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organization_name` varchar(255) NOT NULL,
  `abbreviation` varchar(255) DEFAULT NULL,
  `organization_email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `password_changed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `adviser`
--

CREATE TABLE `adviser` (
  `adviser_id` int(11) NOT NULL,
  `orgs_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `advi_created_at` datetime DEFAULT NULL,
  `advi_updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `adviser_change_history`
--

CREATE TABLE `adviser_change_history` (
  `history_id` int(11) NOT NULL,
  `adviser_id` int(11) NOT NULL,
  `old_first_name` varchar(255) DEFAULT NULL,
  `old_last_name` varchar(255) DEFAULT NULL,
  `old_email` varchar(255) DEFAULT NULL,
  `old_contact_number` varchar(50) DEFAULT NULL,
  `old_department` varchar(255) DEFAULT NULL,
  `old_position` varchar(255) DEFAULT NULL,
  `changed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `adviser_details`
--

CREATE TABLE `adviser_details` (
  `id` int(11) NOT NULL,
  `adviser_id` int(11) NOT NULL,
  `adv_first_name` varchar(255) DEFAULT NULL,
  `adv_last_name` varchar(255) DEFAULT NULL,
  `adv_email` varchar(255) DEFAULT NULL,
  `adv_contact_number` varchar(50) DEFAULT NULL,
  `adv_department` varchar(255) DEFAULT NULL,
  `adv_position` varchar(255) DEFAULT NULL,
  `adv_created_at` datetime DEFAULT NULL,
  `adv_updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcement_comments`
--

CREATE TABLE `announcement_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `announcement_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` varchar(255) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_type` varchar(255) NOT NULL DEFAULT 'student',
  `comment` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcement_likes`
--

CREATE TABLE `announcement_likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `announcement_id` varchar(255) DEFAULT NULL,
  `comment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `likeable_type` enum('announcement','comment') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcement_notifications`
--

CREATE TABLE `announcement_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `announcement_id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `notified_at` timestamp NULL DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `ANN_ID` bigint(20) UNSIGNED NOT NULL,
  `ANN_TITLE` varchar(255) NOT NULL,
  `ANN_MESSAGE` text NOT NULL,
  `target_audience` enum('all','students','organizations','sas_staff','adviser','dean','campus_director') NOT NULL DEFAULT 'all',
  `is_emergency` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` varchar(255) DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `views_count` int(11) NOT NULL DEFAULT 0,
  `SAS_ID` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcements_new`
--

CREATE TABLE `announcements_new` (
  `ANN_ID` varchar(255) NOT NULL,
  `SAS_ID` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `type` enum('announcement','warning','urgent') NOT NULL DEFAULT 'announcement',
  `is_emergency` tinyint(1) NOT NULL DEFAULT 0,
  `is_urgent` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('draft','published','scheduled','archived') NOT NULL DEFAULT 'draft',
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `recipients` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`recipients`)),
  `attachment_path` varchar(255) DEFAULT NULL,
  `attachment_name` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `views_count` int(11) NOT NULL DEFAULT 0,
  `likes_count` int(11) NOT NULL DEFAULT 0,
  `shares_count` int(11) NOT NULL DEFAULT 0,
  `comments_count` int(11) NOT NULL DEFAULT 0,
  `priority_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `campus_director`
--

CREATE TABLE `campus_director` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `college_dean_invitations`
--

CREATE TABLE `college_dean_invitations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(64) NOT NULL,
  `college` varchar(255) NOT NULL,
  `dean_email` varchar(255) DEFAULT NULL,
  `invited_by` varchar(255) DEFAULT NULL,
  `status` enum('pending','accepted','expired') NOT NULL DEFAULT 'pending',
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `accepted_by_email` varchar(255) DEFAULT NULL,
  `created_user_id` varchar(255) DEFAULT NULL,
  `accepted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dean`
--

CREATE TABLE `dean` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `digital_signatures`
--

CREATE TABLE `digital_signatures` (
  `SIGNATURE_ID` int(11) NOT NULL,
  `document_id` int(11) NOT NULL,
  `signatory_user_id` int(11) NOT NULL,
  `signature_data` varchar(500) NOT NULL,
  `signed_at` datetime NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_details`
--

CREATE TABLE `event_details` (
  `event_det_id` varchar(10) NOT NULL,
  `event_id` varchar(10) NOT NULL,
  `ev_name` varchar(255) NOT NULL,
  `ev_description` text DEFAULT NULL,
  `ev_start_date` date NOT NULL,
  `ev_end_date` date NOT NULL,
  `ev_loc` varchar(255) DEFAULT NULL,
  `ev_sdg_aligned` tinyint(1) NOT NULL DEFAULT 0,
  `selected_sdgs` longtext DEFAULT NULL,
  `ev_is_igp_event` tinyint(1) NOT NULL DEFAULT 0,
  `ev_status` enum('PENDING','ONGOING','CANCELLED') NOT NULL DEFAULT 'PENDING',
  `ev_supporting_pdfs` text DEFAULT NULL,
  `ev_updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ev_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `event_details`
--
DELIMITER $$
DROP TRIGGER IF EXISTS `before_insert_event_details`$$
CREATE TRIGGER `before_insert_event_details` BEFORE INSERT ON `event_details` FOR EACH ROW BEGIN
    INSERT INTO event_details_seq VALUES (NULL);
    SET NEW.event_det_id = CONCAT('EVD', LPAD(LAST_INSERT_ID(), 4, '0'));
END$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `event_details_seq`
--

CREATE TABLE `event_details_seq` (
  `id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_documents`
--

CREATE TABLE `event_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` varchar(20) NOT NULL,
  `document_type` enum('letter_of_intent','program_flow','outside_event_form','adviser_letter','participants_list','director_letter','other') NOT NULL,
  `document_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `file_size` int(11) DEFAULT NULL,
  `requires_signature` tinyint(1) NOT NULL DEFAULT 0,
  `signature_completed` tinyint(1) NOT NULL DEFAULT 0,
  `signed_file_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_attendance`
--

CREATE TABLE `event_attendance` (
  `event_attendance_id` int(11) NOT NULL,
  `event_id` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `attendee_type` enum('member','non-member') NOT NULL DEFAULT 'non-member',
  `student_id` varchar(50) DEFAULT NULL,
  `attended_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_feedback`
--

CREATE TABLE `event_feedback` (
  `feedback_id` int(11) NOT NULL,
  `event_id` varchar(20) NOT NULL,
  `qr_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `membership_status` enum('Member','Non-Member') NOT NULL,
  `review_score` int(11) DEFAULT NULL CHECK (`review_score` between 1 and 5),
  `review_comment` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_feedback_stats`
--

CREATE TABLE `event_feedback_stats` (
  `stats_id` int(11) NOT NULL,
  `event_id` varchar(20) NOT NULL,
  `member_count` int(11) DEFAULT 0,
  `outsider_count` int(11) DEFAULT 0,
  `average_review_score` decimal(3,2) DEFAULT 0.00,
  `total_responses` int(11) DEFAULT 0,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_qr_codes`
--

CREATE TABLE `event_qr_codes` (
  `qr_id` int(11) NOT NULL,
  `event_id` varchar(20) NOT NULL,
  `qr_code_data` varchar(500) NOT NULL,
  `qr_image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_seq`
--

CREATE TABLE `event_seq` (
  `id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_signatures`
--

CREATE TABLE `event_signatures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_document_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` varchar(20) NOT NULL,
  `signatory_role` enum('adviser','college_dean','campus_director','sas') NOT NULL,
  `signatory_user_id` varchar(20) DEFAULT NULL,
  `signatory_name` varchar(255) NOT NULL,
  `signatory_email` varchar(255) DEFAULT NULL,
  `signature_status` enum('pending','signed','declined') NOT NULL DEFAULT 'pending',
  `signature_data` text DEFAULT NULL,
  `signature_image_path` varchar(255) DEFAULT NULL,
  `signing_order` int(11) NOT NULL DEFAULT 0,
  `comments` text DEFAULT NULL,
  `signed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `eventdetailsseq`
--

CREATE TABLE `eventdetailsseq` (
  `seq` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `event_id` varchar(10) NOT NULL,
  `orgs_id` varchar(10) NOT NULL,
  `finance_id` varchar(10) DEFAULT NULL,
  `user_id` varchar(10) DEFAULT NULL,
  `event_det_id` varchar(10) NOT NULL,
  `ev_status` enum('PENDING','ONGOING','CANCELLED') NOT NULL DEFAULT 'PENDING',
  `event_updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `event_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Triggers `event`
--
DELIMITER $$
DROP TRIGGER IF EXISTS `before_insert_event`$$
CREATE TRIGGER `before_insert_event` BEFORE INSERT ON `event` FOR EACH ROW BEGIN
    INSERT INTO eventseq VALUES (NULL);
    SET NEW.event_id = CONCAT('EV', LPAD(LAST_INSERT_ID(), 4, '0'));
END$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `eventseq`
--

CREATE TABLE `eventseq` (
  `seq` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `finance`
--

CREATE TABLE `finance` (
  `finance_id` int(11) NOT NULL,
  `orgs_id` varchar(16) NOT NULL,
  `event_id` varchar(20) DEFAULT NULL,
  `event_details_id` varchar(16) NOT NULL,
  `finance_details_id` int(11) NOT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `finance_created_at` datetime NOT NULL,
  `finance_updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `finance_details`
--

CREATE TABLE `finance_details` (
  `finance_details_id` int(11) NOT NULL,
  `finance_funds_raised` decimal(12,2) NOT NULL,
  `finance_status` varchar(50) NOT NULL DEFAULT 'Submitted',
  `finance_start_date` date DEFAULT NULL,
  `finance_end_date` date DEFAULT NULL,
  `finance_invest_amount` decimal(12,2) DEFAULT NULL,
  `finance_target_amount` decimal(12,2) DEFAULT NULL,
  `finance_created_at` datetime NOT NULL,
  `finance_updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `finance_expenses`
--

CREATE TABLE `finance_expenses` (
  `expense_id` int(11) NOT NULL,
  `finance_id` int(11) NOT NULL,
  `particulars` varchar(255) DEFAULT NULL,
  `or_number` varchar(50) DEFAULT NULL,
  `or_date` date DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `receipt_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `finance_receipts`
--

CREATE TABLE `finance_receipts` (
  `receipt_id` int(11) NOT NULL,
  `finance_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `financedetailsseq`
--

CREATE TABLE `financedetailsseq` (
  `seq` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `financeseq`
--

CREATE TABLE `financeseq` (
  `finance_seq` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `id_counters`
--

CREATE TABLE `id_counters` (
  `table_name` varchar(50) NOT NULL,
  `prefix` varchar(10) NOT NULL,
  `current_number` int(11) NOT NULL DEFAULT 0,
  `padding` int(11) NOT NULL DEFAULT 4,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_reads`
--

CREATE TABLE `notification_reads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `notification_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `read_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('announcement','warning','info','error') NOT NULL DEFAULT 'announcement',
  `recipients` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`recipients`)),
  `created_by` varchar(20) NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `org_events`
--

CREATE TABLE `org_events` (
  `event_id` int(10) UNSIGNED NOT NULL,
  `org_id` int(10) UNSIGNED DEFAULT NULL,
  `event_name` varchar(255) DEFAULT NULL,
  `award_earned` varchar(255) DEFAULT NULL,
  `is_sdg_event` tinyint(4) NOT NULL DEFAULT 0,
  `is_collab_sao` tinyint(4) NOT NULL DEFAULT 0,
  `submission_late_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `org_financials`
--

CREATE TABLE `org_financials` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(10) UNSIGNED NOT NULL,
  `expense` decimal(12,2) NOT NULL DEFAULT 0.00,
  `profit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_money` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `org_letters`
--

CREATE TABLE `org_letters` (
  `document_id` bigint(20) UNSIGNED NOT NULL,
  `organization_id` varchar(255) NOT NULL,
  `event_id` bigint(20) UNSIGNED DEFAULT NULL,
  `document_type` varchar(255) NOT NULL,
  `document_category` varchar(255) NOT NULL DEFAULT 'event',
  `original_file_path` varchar(255) NOT NULL,
  `signed_file_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','in_progress','completed','rejected') NOT NULL DEFAULT 'pending',
  `remarks` text DEFAULT NULL,
  `doc_created_at` timestamp NULL DEFAULT NULL,
  `doc_signed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `org_requests`
--

CREATE TABLE `org_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organization_id` varchar(20) NOT NULL,
  `request_type` enum('event','other_concern') NOT NULL DEFAULT 'event',
  `request_title` varchar(255) NOT NULL,
  `request_description` text DEFAULT NULL,
  `event_name` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_sdg_aligned` tinyint(1) NOT NULL DEFAULT 0,
  `selected_sdgs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`selected_sdgs`)),
  `event_type` enum('inside','outside') DEFAULT NULL,
  `letter_of_intent` varchar(255) DEFAULT NULL,
  `letter_for_venue` varchar(255) DEFAULT NULL,
  `letter_for_participation` varchar(255) DEFAULT NULL,
  `outside_event_form` varchar(255) DEFAULT NULL,
  `recommending_approval` varchar(255) DEFAULT NULL,
  `other_documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`other_documents`)),
  `adviser_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `adviser_approved_at` timestamp NULL DEFAULT NULL,
  `adviser_remarks` text DEFAULT NULL,
  `sas_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `sas_approved_at` timestamp NULL DEFAULT NULL,
  `sas_remarks` text DEFAULT NULL,
  `dean_status` enum('pending','approved','rejected') DEFAULT NULL,
  `dean_approved_at` timestamp NULL DEFAULT NULL,
  `dean_remarks` text DEFAULT NULL,
  `campus_director_status` enum('pending','approved','rejected') DEFAULT NULL,
  `campus_director_approved_at` timestamp NULL DEFAULT NULL,
  `campus_director_remarks` text DEFAULT NULL,
  `overall_status` enum('pending','approved','rejected','transferred') NOT NULL DEFAULT 'pending',
  `event_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organization`
--

CREATE TABLE `organization` (
  `orgs_id` varchar(10) NOT NULL,
  `seq_id` int(10) UNSIGNED NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `orgs_details_id` varchar(12) NOT NULL,
  `orgs_name` varchar(100) NOT NULL,
  `orgs_logo` mediumblob DEFAULT NULL,
  `orgs_status` tinyint(1) NOT NULL,
  `orgs_created_at` date NOT NULL,
  `orgs_updated_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Triggers `organization`
--
DELIMITER $$
CREATE TRIGGER `bi_organization` BEFORE INSERT ON `organization` FOR EACH ROW BEGIN
            INSERT INTO organization_seq VALUES (NULL);
            SET NEW.seq_id  = LAST_INSERT_ID();
            SET NEW.orgs_id = CONCAT('ORGS', LPAD(NEW.seq_id, 4, '0'));
        END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `organization_applications`
--

CREATE TABLE `organization_applications` (
  `id` varchar(20) NOT NULL,
  `organization_name` varchar(255) NOT NULL,
  `displayed_organization_name` varchar(255) DEFAULT NULL,
  `abbreviation` varchar(255) NOT NULL,
  `organization_email` varchar(255) DEFAULT NULL,
  `president_name` varchar(255) NOT NULL,
  `degree_program` varchar(255) NOT NULL,
  `year_level` varchar(255) NOT NULL,
  `contact_number` varchar(255) NOT NULL,
  `president_email` varchar(255) DEFAULT NULL,
  `email_address` varchar(255) DEFAULT NULL,
  `facebook_account` varchar(255) DEFAULT NULL,
  `student_id_number` varchar(255) DEFAULT NULL,
  `student_id_photo_path` varchar(255) DEFAULT NULL,
  `cor_file_path` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `applied_at` timestamp NULL DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `organization_image_path` varchar(255) DEFAULT NULL,
  `student_id_path` varchar(255) DEFAULT NULL,
  `president_cor_file_path` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'pending',
  `sas_approval_status` varchar(255) NOT NULL DEFAULT 'pending',
  `sas_notes` text DEFAULT NULL,
  `sas_reviewed_by` varchar(255) DEFAULT NULL,
  `sas_reviewed_at` timestamp NULL DEFAULT NULL,
  `cd_approval_status` varchar(255) NOT NULL DEFAULT 'pending',
  `cd_comments` text DEFAULT NULL,
  `cd_reviewed_by` varchar(255) DEFAULT NULL,
  `cd_reviewed_at` timestamp NULL DEFAULT NULL,
  `final_status` varchar(255) NOT NULL DEFAULT 'pending',
  `final_approval_notes` text DEFAULT NULL,
  `final_approved_at` timestamp NULL DEFAULT NULL,
  `orgsync_organization_id` varchar(50) DEFAULT NULL,
  `revision_notes` text DEFAULT NULL,
  `document_review_status` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`document_review_status`)),
  `all_documents_verified` tinyint(1) NOT NULL DEFAULT 0,
  `priority_level` varchar(255) NOT NULL DEFAULT 'normal',
  `internal_notes` text DEFAULT NULL,
  `constitution_bylaws_path` varchar(255) DEFAULT NULL,
  `officers_list_path` varchar(255) DEFAULT NULL,
  `members_list_path` varchar(255) DEFAULT NULL,
  `activity_plan_path` varchar(255) DEFAULT NULL,
  `endorsement_letter_path` varchar(255) DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `reviewed_by` varchar(255) DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `reactivation_requested_at` timestamp NULL DEFAULT NULL,
  `adviser_email` varchar(255) DEFAULT NULL,
  `adviser_department` varchar(255) DEFAULT NULL,
  `proposed_adviser_1_name` varchar(255) DEFAULT NULL,
  `proposed_adviser_1_email` varchar(255) DEFAULT NULL,
  `proposed_adviser_1_department` varchar(255) DEFAULT NULL,
  `proposed_adviser_2_name` varchar(255) DEFAULT NULL,
  `proposed_adviser_2_email` varchar(255) DEFAULT NULL,
  `proposed_adviser_2_department` varchar(255) DEFAULT NULL,
  `proposed_adviser_3_name` varchar(255) DEFAULT NULL,
  `proposed_adviser_3_email` varchar(255) DEFAULT NULL,
  `proposed_adviser_3_department` varchar(255) DEFAULT NULL,
  `selected_adviser_number` int(11) DEFAULT NULL COMMENT '1, 2, or 3 - which adviser CD selected',
  `cd_adviser_selected_at` timestamp NULL DEFAULT NULL,
  `cd_selected_by` varchar(255) DEFAULT NULL COMMENT 'CD user_id who made selection',
  `adviser_account_created` tinyint(1) NOT NULL DEFAULT 0,
  `adviser_username` varchar(255) DEFAULT NULL,
  `adviser_account_created_at` timestamp NULL DEFAULT NULL,
  `dean_name` varchar(255) DEFAULT NULL,
  `dean_email` varchar(255) DEFAULT NULL,
  `dean_department` varchar(255) DEFAULT NULL,
  `dean_account_created` tinyint(1) NOT NULL DEFAULT 0,
  `dean_username` varchar(255) DEFAULT NULL,
  `dean_account_created_at` timestamp NULL DEFAULT NULL,
  `processing_start_time` decimal(16,6) DEFAULT NULL,
  `processing_completed_at` timestamp NULL DEFAULT NULL,
  `processing_error` text DEFAULT NULL,
  `application_stage` varchar(255) DEFAULT 'submitted',
  `status_timeline` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`status_timeline`)),
  `submitted_at` timestamp NULL DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `approved_rejected_at` timestamp NULL DEFAULT NULL,
  `organization_type` varchar(255) DEFAULT NULL,
  `organization_college` varchar(255) DEFAULT NULL,
  `organization_description` text DEFAULT NULL,
  `adviser_name` varchar(255) DEFAULT NULL,
  `vice_president_name` varchar(255) DEFAULT NULL,
  `secretary_name` varchar(255) DEFAULT NULL,
  `treasurer_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Triggers `organization_applications`
--
DELIMITER $$
CREATE TRIGGER `organization_applications_before_insert` BEFORE INSERT ON `organization_applications` FOR EACH ROW BEGIN 
                IF NEW.id IS NULL OR NEW.id = '' THEN
                    SET NEW.id = GetNextId('organization_applications');
                END IF;
            END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `organization_details`
--

CREATE TABLE `organization_details` (
  `orgs_details_id` varchar(12) NOT NULL,
  `seq_id` int(10) UNSIGNED NOT NULL,
  `orgs_id` varchar(10) NOT NULL,
  `stud_id_number` varchar(20) NOT NULL,
  `orgs_name` varchar(100) NOT NULL,
  `orgs_type` varchar(100) NOT NULL,
  `orgs_college` varchar(100) NOT NULL,
  `orgs_status` tinyint(1) NOT NULL,
  `orgs_founded_year` date NOT NULL,
  `orgs_description` varchar(100) NOT NULL,
  `orgs_created_at` date NOT NULL,
  `orgs_updated_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Triggers `organization_details`
--
DELIMITER $$
CREATE TRIGGER `bi_organization_details` BEFORE INSERT ON `organization_details` FOR EACH ROW BEGIN
            INSERT INTO organization_details_seq VALUES (NULL);
            SET NEW.seq_id          = LAST_INSERT_ID();
            SET NEW.orgs_details_id = CONCAT('ORGSDET', LPAD(NEW.seq_id, 4, '0'));
        END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `organization_details_seq`
--

CREATE TABLE `organization_details_seq` (
  `id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organization_seq`
--

CREATE TABLE `organization_seq` (
  `id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organizations`
--

CREATE TABLE `organizations` (
  `org_id` int(10) UNSIGNED NOT NULL,
  `orgs_id` varchar(20) NOT NULL,
  `user_id` varchar(20) DEFAULT NULL,
  `orgs_name` varchar(100) NOT NULL,
  `abbreviation` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `orgs_type` varchar(100) DEFAULT NULL,
  `orgs_status` tinyint(1) NOT NULL DEFAULT 1,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `president_name` varchar(255) DEFAULT NULL,
  `degree_program` varchar(255) DEFAULT NULL,
  `year_level` varchar(20) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `president_email` varchar(255) DEFAULT NULL,
  `facebook_account` varchar(255) DEFAULT NULL,
  `student_id_number` varchar(20) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `orgs_founded_year` year(4) DEFAULT NULL,
  `orgs_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `orgs_updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Triggers `organizations`
--
DELIMITER $$
CREATE TRIGGER `organizations_before_insert` BEFORE INSERT ON `organizations` FOR EACH ROW BEGIN 
                IF NEW.orgs_id IS NULL OR NEW.orgs_id = '' THEN
                    SET NEW.orgs_id = GetNextId('organizations');
                END IF;
            END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `orgseq`
--

CREATE TABLE `orgseq` (
  `seq` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orgsofficers`
--

CREATE TABLE `orgsofficers` (
  `stud_id_number` varchar(20) NOT NULL,
  `orgs_id` varchar(10) NOT NULL,
  `offi_det_id` varchar(10) NOT NULL,
  `orgs_details_id` varchar(12) NOT NULL,
  `stud_full_name` varchar(100) DEFAULT NULL,
  `stud_created_at` date DEFAULT NULL,
  `stud_updated_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orgsofficers_details`
--

CREATE TABLE `orgsofficers_details` (
  `offi_det_id` varchar(10) NOT NULL,
  `seq_id` int(10) UNSIGNED NOT NULL,
  `stud_id_number` varchar(20) NOT NULL,
  `offi_det_college` varchar(100) NOT NULL,
  `offi_det_section` varchar(100) DEFAULT NULL,
  `offi_det_department` varchar(100) DEFAULT NULL,
  `offi_det_program` varchar(100) DEFAULT NULL,
  `offi_det_position` varchar(100) DEFAULT NULL,
  `offi_det_contact` varchar(50) DEFAULT NULL,
  `offi_det_email` varchar(255) DEFAULT NULL,
  `offi_det_cor_path` varchar(500) DEFAULT NULL COMMENT 'Certificate of Registration file path',
  `offi_det_signature_path` varchar(500) DEFAULT NULL COMMENT 'Signature image file path',
  `offi_det_created_at` date DEFAULT NULL,
  `offi_det_updated_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Triggers `orgsofficers_details`
--
DELIMITER $$
CREATE TRIGGER `bi_orgsofficers_details` BEFORE INSERT ON `orgsofficers_details` FOR EACH ROW BEGIN
  INSERT INTO orgsofficers_details_seq VALUES (NULL);
  SET NEW.seq_id     = LAST_INSERT_ID();
  SET NEW.offi_det_id = CONCAT('OFC', LPAD(NEW.seq_id, 4, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `orgsofficers_details_seq`
--

CREATE TABLE `orgsofficers_details_seq` (
  `id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otp_verifications`
--

CREATE TABLE `otp_verifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `otp_code` varchar(6) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `attempts` int(11) NOT NULL DEFAULT 0,
  `session_id` varchar(255) DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_requests`
--

CREATE TABLE `password_reset_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `username` varchar(100) NOT NULL,
  `status` enum('pending','completed','rejected') NOT NULL DEFAULT 'pending',
  `processed_by` varchar(20) DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personnel`
--

CREATE TABLE `personnel` (
  `personnel_id` varchar(20) NOT NULL,
  `user_id` varchar(20) DEFAULT NULL,
  `pers_role` varchar(100) DEFAULT NULL,
  `pers_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `pers_updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Triggers `personnel`
--
DELIMITER $$
CREATE TRIGGER `personnel_before_insert` BEFORE INSERT ON `personnel` FOR EACH ROW BEGIN 
                IF NEW.personnel_id IS NULL OR NEW.personnel_id = '' THEN
                    SET NEW.personnel_id = GetNextId('personnel');
                END IF;
            END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` varchar(20) NOT NULL,
  `orgs_id` varchar(20) DEFAULT NULL,
  `report_term` varchar(100) DEFAULT NULL,
  `report_overall_score` varchar(100) DEFAULT NULL,
  `report_notes` varchar(255) DEFAULT NULL,
  `report_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `report_updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Triggers `reports`
--
DELIMITER $$
CREATE TRIGGER `reports_before_insert` BEFORE INSERT ON `reports` FOR EACH ROW BEGIN 
                IF NEW.report_id IS NULL OR NEW.report_id = '' THEN
                    SET NEW.report_id = GetNextId('reports');
                END IF;
            END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `sas_staff`
--

CREATE TABLE `sas_staff` (
  `sas_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(50) DEFAULT NULL,
  `staff_name` varchar(255) DEFAULT NULL,
  `staff_email` varchar(255) DEFAULT NULL,
  `staff_department` varchar(255) DEFAULT NULL,
  `staff_position` varchar(100) DEFAULT NULL,
  `staff_contact` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` varchar(20) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `signatory_routing`
--

CREATE TABLE `signatory_routing` (
  `routing_id` bigint(20) UNSIGNED NOT NULL,
  `document_id` bigint(20) UNSIGNED NOT NULL,
  `signatory_role` varchar(255) NOT NULL,
  `signatory_user_id` varchar(20) DEFAULT NULL,
  `sequence_order` int(11) NOT NULL,
  `status` enum('waiting','pending','approved','rejected') NOT NULL DEFAULT 'waiting',
  `remarks` text DEFAULT NULL,
  `notified_at` timestamp NULL DEFAULT NULL,
  `viewed_at` timestamp NULL DEFAULT NULL,
  `acted_at` timestamp NULL DEFAULT NULL,
  `signature_hash` varchar(255) DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_logs`
--

CREATE TABLE `system_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `user_role` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `session_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`session_data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_notifications`
--

CREATE TABLE `user_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `user_type` varchar(255) NOT NULL DEFAULT 'student',
  `announcement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notification_type` varchar(255) NOT NULL DEFAULT 'announcement',
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `priority` enum('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` varchar(20) NOT NULL,
  `orgs_id` varchar(20) DEFAULT NULL,
  `personnel_id` varchar(20) DEFAULT NULL,
  `complete_name` varchar(255) NOT NULL,
  `username` varchar(100) NOT NULL,
  `signature_pin` varchar(6) DEFAULT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `USER_PIN` varchar(32) DEFAULT '1234',
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `user_role` varchar(50) DEFAULT NULL,
  `account_status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `department` varchar(255) DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `approved_by` varchar(255) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(255) DEFAULT NULL,
  `academic_year` varchar(10) DEFAULT NULL,
  `system_activation_date` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `organization` varchar(255) DEFAULT NULL,
  `user_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Triggers `users`
--
DELIMITER $$
CREATE TRIGGER `users_before_insert` BEFORE INSERT ON `users` FOR EACH ROW BEGIN 
                IF NEW.user_id IS NULL OR NEW.user_id = '' THEN
                    SET NEW.user_id = GetNextId('users');
                END IF;
            END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

-- Indexes for table `account_portal_credentials`
--
ALTER TABLE `account_portal_credentials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `account_portal_credentials_username_unique` (`username`);
-- Indexes for table `announcement_comments`
--
ALTER TABLE `announcement_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `announcement_comments_announcement_id_index` (`announcement_id`),
  ADD KEY `announcement_comments_parent_id_index` (`parent_id`),
  ADD KEY `announcement_comments_user_id_index` (`user_id`),
  ADD KEY `announcement_comments_created_at_index` (`created_at`);
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`ANN_ID`),
  ADD KEY `announcements_target_audience_index` (`target_audience`),
  ADD KEY `announcements_is_active_index` (`is_active`),
  ADD KEY `announcements_is_emergency_index` (`is_emergency`),
  ADD KEY `announcements_is_archived_index` (`is_archived`),
  ADD KEY `announcements_published_at_index` (`published_at`),
  ADD KEY `announcements_created_at_index` (`created_at`);
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);
-- Indexes for table `campus_director`
--
ALTER TABLE `campus_director`
  ADD PRIMARY KEY (`id`);
-- Indexes for table `college_dean_invitations`
--
ALTER TABLE `college_dean_invitations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `college_dean_invitations_token_unique` (`token`),
  ADD KEY `college_dean_invitations_token_status_index` (`token`,`status`),
  ADD KEY `college_dean_invitations_expires_at_index` (`expires_at`);
-- Indexes for table `dean`
--
ALTER TABLE `dean`
  ADD PRIMARY KEY (`id`);
-- Indexes for table `event_details`
--
ALTER TABLE `event_details`
  ADD PRIMARY KEY (`event_det_id`);
-- Indexes for table `event_details_seq`
--
ALTER TABLE `event_details_seq`
  ADD PRIMARY KEY (`id`);
-- Indexes for table `event_attendance`
--
ALTER TABLE `event_attendance`
  ADD PRIMARY KEY (`event_attendance_id`),
  ADD KEY `event_id` (`event_id`);
-- Indexes for table `event_feedback`
--
ALTER TABLE `event_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `qr_id` (`qr_id`);
-- Indexes for table `event_feedback_stats`
--
ALTER TABLE `event_feedback_stats`
  ADD PRIMARY KEY (`stats_id`),
  ADD UNIQUE KEY `event_id` (`event_id`);
-- Indexes for table `event_qr_codes`
--
ALTER TABLE `event_qr_codes`
  ADD PRIMARY KEY (`qr_id`),
  ADD UNIQUE KEY `qr_code_data` (`qr_code_data`),
  ADD KEY `event_id` (`event_id`);
-- Indexes for table `event_seq`
--
ALTER TABLE `event_seq`
  ADD PRIMARY KEY (`id`);
-- Indexes for table `eventdetailsseq`
--
ALTER TABLE `eventdetailsseq`
  ADD PRIMARY KEY (`seq`);
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`event_id`);
-- Indexes for table `eventseq`
--
ALTER TABLE `eventseq`
  ADD PRIMARY KEY (`seq`);
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);
-- Indexes for table `finance`
--
ALTER TABLE `finance`
  ADD PRIMARY KEY (`finance_id`),
  ADD KEY `finance_details_id` (`finance_details_id`),
  ADD KEY `event_details_id` (`event_details_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `orgs_id` (`orgs_id`);
-- Indexes for table `finance_details`
--
ALTER TABLE `finance_details`
  ADD PRIMARY KEY (`finance_details_id`);
-- Indexes for table `finance_expenses`
--
ALTER TABLE `finance_expenses`
  ADD PRIMARY KEY (`expense_id`),
  ADD KEY `finance_id` (`finance_id`);
-- Indexes for table `finance_receipts`
--
ALTER TABLE `finance_receipts`
  ADD PRIMARY KEY (`receipt_id`),
  ADD KEY `finance_id` (`finance_id`);
-- Indexes for table `financedetailsseq`
--
ALTER TABLE `financedetailsseq`
  ADD PRIMARY KEY (`seq`);
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);
-- Indexes for table `org_events`
--
ALTER TABLE `org_events`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `org_events_org_id_foreign` (`org_id`);
-- Indexes for table `org_financials`
--
ALTER TABLE `org_financials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `org_financials_org_id_foreign` (`org_id`);
-- Indexes for table `org_letters`
--
ALTER TABLE `org_letters`
  ADD PRIMARY KEY (`document_id`),
  ADD KEY `org_letters_event_id_foreign` (`event_id`),
  ADD KEY `org_letters_organization_id_foreign` (`organization_id`);
-- Indexes for table `org_requests`
--
ALTER TABLE `org_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `org_requests_organization_id_foreign` (`organization_id`);
-- Indexes for table `organization`
--
ALTER TABLE `organization`
  ADD PRIMARY KEY (`orgs_id`),
  ADD UNIQUE KEY `seq_id` (`seq_id`),
  ADD KEY `fk_org_orgdetails` (`orgs_details_id`);
-- Indexes for table `organization_applications`
--
ALTER TABLE `organization_applications`
  ADD PRIMARY KEY (`id`);
-- Indexes for table `organization_details`
--
ALTER TABLE `organization_details`
  ADD PRIMARY KEY (`orgs_details_id`),
  ADD UNIQUE KEY `seq_id` (`seq_id`),
  ADD KEY `fk_orgdet_org` (`orgs_id`),
  ADD KEY `fk_orgdet_student` (`stud_id_number`);
-- Indexes for table `organization_details_seq`
--
ALTER TABLE `organization_details_seq`
  ADD PRIMARY KEY (`id`);
-- Indexes for table `organization_seq`
--
ALTER TABLE `organization_seq`
  ADD PRIMARY KEY (`id`);
-- Indexes for table `organizations`
--
ALTER TABLE `organizations`
  ADD PRIMARY KEY (`org_id`),
  ADD UNIQUE KEY `orgs_id` (`orgs_id`);
-- Indexes for table `orgseq`
--
ALTER TABLE `orgseq`
  ADD PRIMARY KEY (`seq`);
-- Indexes for table `orgsofficers`
--
ALTER TABLE `orgsofficers`
  ADD PRIMARY KEY (`stud_id_number`),
  ADD KEY `fk_officer_org` (`orgs_id`),
  ADD KEY `fk_officer_offidet` (`offi_det_id`),
  ADD KEY `fk_officer_orgdet` (`orgs_details_id`);
-- Indexes for table `orgsofficers_details`
--
ALTER TABLE `orgsofficers_details`
  ADD PRIMARY KEY (`offi_det_id`),
  ADD UNIQUE KEY `seq_id` (`seq_id`),
  ADD KEY `fk_offidet_student` (`stud_id_number`);
-- Indexes for table `orgsofficers_details_seq`
--
ALTER TABLE `orgsofficers_details_seq`
  ADD PRIMARY KEY (`id`);
-- Indexes for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `password_reset_requests_user_id_foreign` (`user_id`),
  ADD KEY `password_reset_requests_processed_by_foreign` (`processed_by`);
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);
-- Indexes for table `personnel`
--
ALTER TABLE `personnel`
  ADD PRIMARY KEY (`personnel_id`),
  ADD KEY `personnel_user_id_foreign` (`user_id`);
-- Indexes for table `sas_staff`
--
ALTER TABLE `sas_staff`
  ADD PRIMARY KEY (`sas_id`),
  ADD KEY `sas_staff_user_id_foreign` (`user_id`);
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);
-- Indexes for table `signatory_routing`
--
ALTER TABLE `signatory_routing`
  ADD PRIMARY KEY (`routing_id`),
  ADD KEY `signatory_routing_document_id_sequence_order_index` (`document_id`,`sequence_order`),
  ADD KEY `signatory_routing_signatory_user_id_status_index` (`signatory_user_id`,`status`);
-- Indexes for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_notifications_user_id_index` (`user_id`),
  ADD KEY `user_notifications_user_type_index` (`user_type`),
  ADD KEY `user_notifications_announcement_id_index` (`announcement_id`),
  ADD KEY `user_notifications_is_read_index` (`is_read`),
  ADD KEY `user_notifications_priority_index` (`priority`),
  ADD KEY `user_notifications_created_at_index` (`created_at`);
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_user_email_unique` (`user_email`),
  ADD KEY `users_account_status_index` (`account_status`),
  ADD KEY `users_user_role_index` (`user_role`),
  ADD KEY `users_academic_year_index` (`academic_year`),
  ADD KEY `users_approved_by_index` (`approved_by`);

--
-- AUTO_INCREMENT for dumped tables
--

-- AUTO_INCREMENT for table `account_portal_credentials`
--
ALTER TABLE `account_portal_credentials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
-- AUTO_INCREMENT for table `announcement_comments`
--
ALTER TABLE `announcement_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `ANN_ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
-- AUTO_INCREMENT for table `campus_director`
--
ALTER TABLE `campus_director`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
-- AUTO_INCREMENT for table `college_dean_invitations`
--
ALTER TABLE `college_dean_invitations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
-- AUTO_INCREMENT for table `dean`
--
ALTER TABLE `dean`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
-- AUTO_INCREMENT for table `event_details_seq`
--
ALTER TABLE `event_details_seq`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
-- AUTO_INCREMENT for table `event_attendance`
--
ALTER TABLE `event_attendance`
  MODIFY `event_attendance_id` int(11) NOT NULL AUTO_INCREMENT;
-- AUTO_INCREMENT for table `event_feedback`
--
ALTER TABLE `event_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
-- AUTO_INCREMENT for table `event_feedback_stats`
--
ALTER TABLE `event_feedback_stats`
  MODIFY `stats_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
-- AUTO_INCREMENT for table `event_qr_codes`
--
ALTER TABLE `event_qr_codes`
  MODIFY `qr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
-- AUTO_INCREMENT for table `event_seq`
--
ALTER TABLE `event_seq`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
-- AUTO_INCREMENT for table `eventdetailsseq`
--
ALTER TABLE `eventdetailsseq`
  MODIFY `seq` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
-- AUTO_INCREMENT for table `eventseq`
--
ALTER TABLE `eventseq`
  MODIFY `seq` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
-- AUTO_INCREMENT for table `finance`
--
ALTER TABLE `finance`
  MODIFY `finance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
-- AUTO_INCREMENT for table `finance_details`
--
ALTER TABLE `finance_details`
  MODIFY `finance_details_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
-- AUTO_INCREMENT for table `finance_expenses`
--
ALTER TABLE `finance_expenses`
  MODIFY `expense_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
-- AUTO_INCREMENT for table `finance_receipts`
--
ALTER TABLE `finance_receipts`
  MODIFY `receipt_id` int(11) NOT NULL AUTO_INCREMENT;
-- AUTO_INCREMENT for table `financedetailsseq`
--
ALTER TABLE `financedetailsseq`
  MODIFY `seq` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;
-- AUTO_INCREMENT for table `org_events`
--
ALTER TABLE `org_events`
  MODIFY `event_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
-- AUTO_INCREMENT for table `org_financials`
--
ALTER TABLE `org_financials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
-- AUTO_INCREMENT for table `org_letters`
--
ALTER TABLE `org_letters`
  MODIFY `document_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
-- AUTO_INCREMENT for table `org_requests`
--
ALTER TABLE `org_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
-- AUTO_INCREMENT for table `organization_details_seq`
--
ALTER TABLE `organization_details_seq`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
-- AUTO_INCREMENT for table `organization_seq`
--
ALTER TABLE `organization_seq`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
-- AUTO_INCREMENT for table `organizations`
--
ALTER TABLE `organizations`
  MODIFY `org_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
-- AUTO_INCREMENT for table `orgseq`
--
ALTER TABLE `orgseq`
  MODIFY `seq` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
-- AUTO_INCREMENT for table `orgsofficers_details_seq`
--
ALTER TABLE `orgsofficers_details_seq`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
-- AUTO_INCREMENT for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
-- AUTO_INCREMENT for table `sas_staff`
--
ALTER TABLE `sas_staff`
  MODIFY `sas_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
-- AUTO_INCREMENT for table `signatory_routing`
--
ALTER TABLE `signatory_routing`
  MODIFY `routing_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
-- AUTO_INCREMENT for table `user_notifications`
--
ALTER TABLE `user_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

-- Constraints for table `announcement_comments`
--
ALTER TABLE `announcement_comments`
  ADD CONSTRAINT `announcement_comments_announcement_id_foreign` FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`ANN_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `announcement_comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `announcement_comments` (`id`) ON DELETE CASCADE;
-- Constraints for table `event_attendance`
--
ALTER TABLE `event_attendance`
  ADD CONSTRAINT `event_attendance_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`) ON DELETE CASCADE;
-- Constraints for table `event_feedback`
--
ALTER TABLE `event_feedback`
  ADD CONSTRAINT `event_feedback_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_feedback_ibfk_2` FOREIGN KEY (`qr_id`) REFERENCES `event_qr_codes` (`qr_id`) ON DELETE CASCADE;
-- Constraints for table `event_feedback_stats`
--
ALTER TABLE `event_feedback_stats`
  ADD CONSTRAINT `event_feedback_stats_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`) ON DELETE CASCADE;
-- Constraints for table `event_qr_codes`
--
ALTER TABLE `event_qr_codes`
  ADD CONSTRAINT `event_qr_codes_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`) ON DELETE CASCADE;
-- Constraints for table `finance`
--
ALTER TABLE `finance`
  ADD CONSTRAINT `finance_ibfk_1` FOREIGN KEY (`finance_details_id`) REFERENCES `finance_details` (`finance_details_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `finance_ibfk_2` FOREIGN KEY (`event_details_id`) REFERENCES `event_details` (`event_details_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `finance_ibfk_3` FOREIGN KEY (`orgs_id`) REFERENCES `organization` (`orgs_id`) ON DELETE CASCADE;
-- Constraints for table `finance_expenses`
--
ALTER TABLE `finance_expenses`
  ADD CONSTRAINT `finance_expenses_ibfk_1` FOREIGN KEY (`finance_id`) REFERENCES `finance` (`finance_id`) ON DELETE CASCADE;
-- Constraints for table `finance_receipts`
--
ALTER TABLE `finance_receipts`
  ADD CONSTRAINT `finance_receipts_ibfk_1` FOREIGN KEY (`finance_id`) REFERENCES `finance` (`finance_id`) ON DELETE CASCADE;
-- Constraints for table `org_events`
--
ALTER TABLE `org_events`
  ADD CONSTRAINT `org_events_org_id_foreign` FOREIGN KEY (`org_id`) REFERENCES `organizations` (`org_id`) ON DELETE CASCADE;
-- Constraints for table `org_financials`
--
ALTER TABLE `org_financials`
  ADD CONSTRAINT `org_financials_org_id_foreign` FOREIGN KEY (`org_id`) REFERENCES `organizations` (`org_id`) ON DELETE CASCADE;
-- Constraints for table `orgsofficers`
--
ALTER TABLE `orgsofficers`
  ADD CONSTRAINT `fk_officer_offidet` FOREIGN KEY (`offi_det_id`) REFERENCES `orgsofficers_details` (`offi_det_id`),
  ADD CONSTRAINT `fk_officer_org` FOREIGN KEY (`orgs_id`) REFERENCES `organization` (`orgs_id`),
  ADD CONSTRAINT `fk_officer_orgdet` FOREIGN KEY (`orgs_details_id`) REFERENCES `organization_details` (`orgs_details_id`);
-- Constraints for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD CONSTRAINT `user_notifications_announcement_id_foreign` FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`ANN_ID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
