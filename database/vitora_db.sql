-- ========================================================
-- VITORA HOLDINGS - SEMESTER II DYNAMIC WEB DATABASE SCHEMA
-- Institution: Sai Pali Institute of Technology & Management (SITM)
-- Department: Department of Software Engineering
-- Student: Ajuna Emmanuel Praise | Semester: 2
-- Database: MySQL (InnoDB, utf8mb4)
-- ========================================================

CREATE DATABASE IF NOT EXISTS `vitora_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `vitora_db`;

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `phone` VARCHAR(30) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  `avatar` VARCHAR(255) DEFAULT 'default-avatar.png',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `contact_submissions`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `contact_submissions`;
CREATE TABLE `contact_submissions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `subject` VARCHAR(200) NOT NULL,
  `service_interest` VARCHAR(100) DEFAULT 'General Inquiry',
  `message` TEXT NOT NULL,
  `captcha_score` DECIMAL(3,2) DEFAULT 0.90,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `status` ENUM('new', 'read', 'replied', 'archived') NOT NULL DEFAULT 'new',
  `admin_reply` TEXT DEFAULT NULL,
  `replied_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_contact_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `gallery_categories`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `gallery_categories`;
CREATE TABLE `gallery_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(80) NOT NULL UNIQUE,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `gallery_images`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `gallery_images`;
CREATE TABLE `gallery_images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `uploaded_by` INT DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `views_count` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_gallery_category` FOREIGN KEY (`category_id`) REFERENCES `gallery_categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_gallery_uploader` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `quote_requests`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `quote_requests`;
CREATE TABLE `quote_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `company_name` VARCHAR(150) NOT NULL,
  `contact_person` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `pillar` VARCHAR(100) NOT NULL,
  `estimated_volume` VARCHAR(100) DEFAULT NULL,
  `specifications` TEXT NOT NULL,
  `status` ENUM('pending', 'reviewing', 'approved', 'declined') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_quote_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- SEED DATA
-- --------------------------------------------------------

-- Default Password for both accounts below is: Password@2026
-- Hashed using password_hash('Password@2026', PASSWORD_DEFAULT)
-- $2y$10$p0qgcsFQgpvlL83l2r/t6uiJU4bCft6NPz13QNJ1G9QVGvD2/K/ha

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `role`) VALUES
(1, 'Ajuna Emmanuel (Admin)', 'admin@vitoraholdings.com', '+256 700 000 001', '$2y$10$p0qgcsFQgpvlL83l2r/t6uiJU4bCft6NPz13QNJ1G9QVGvD2/K/ha', 'admin'),
(2, 'Sarah Namagembe', 'client@vitoraholdings.com', '+256 700 000 002', '$2y$10$p0qgcsFQgpvlL83l2r/t6uiJU4bCft6NPz13QNJ1G9QVGvD2/K/ha', 'user');

-- Categories
INSERT INTO `gallery_categories` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Specialty Coffee & Agroforestry', 'coffee', 'Direct-trade Grade 1 Arabica micro-lots and smallholder sustainable farming operations'),
(2, 'Fleet Telematics & Eco-Tech', 'telematics', 'Real-time vehicle GPS, onboard telematics, and digital fuel monitoring hardware'),
(3, 'Regional Logistics & Freight', 'logistics', 'Cross-border bonded transit, warehousing facilities, and Mombasa FOB container handling'),
(4, 'SEAL Healthcare Solutions', 'healthcare', 'Tactical emergency wound closures, medical trauma sprays, and clinical partner outreach');

-- Gallery Seed Images (mapped to uploads/gallery directory)
INSERT INTO `gallery_images` (`id`, `category_id`, `title`, `description`, `image_path`, `uploaded_by`, `is_featured`) VALUES
(1, 1, 'Mt. Elgon Arabica Harvest', 'High-altitude micro-lot harvesting in partnership with 12,000 smallholder farmer cooperatives across Uganda.', 'uploads/gallery/coffee-agroforestry.jpg', 1, 1),
(2, 2, 'Fleet Eco-Telematics Hub', 'Centralized IoT dispatch and digital fuel consumption tracking platform installed across regional transit fleets.', 'uploads/gallery/fleet-telematics.jpg', 1, 1),
(3, 3, 'Bonded Regional Transit & Port Logistics', 'FOB Mombasa green coffee container loading and cross-border cold-chain cargo forwarding operations.', 'uploads/gallery/freight-logistics.jpg', 1, 1),
(4, 4, 'SEAL Rapid Trauma Medical Distribution', 'Advanced emergency medical kits and rapid wound closure supplies deployed across regional emergency clinics.', 'uploads/gallery/seal-healthcare.jpg', 1, 1);

-- Sample Contact Inquiries
INSERT INTO `contact_submissions` (`id`, `user_id`, `name`, `email`, `phone`, `subject`, `service_interest`, `message`, `status`) VALUES
(1, 2, 'James Mukasa', 'jmukasa@greenfields.co.ug', '+256 772 123 456', 'Inquiry on Specialty Coffee Export Partnership', 'Agribusiness & Coffee', 'We are interested in contracting 20 metric tons of Grade 1 Bugisu Arabica for the upcoming European export season. Kindly provide delivery terms.', 'read'),
(2, NULL, 'Robert Ochieng', 'rochieng@atlaslogistics.co.ke', '+254 711 987 654', 'Telematics Fleet System Integration', 'Fleet Telematics', 'Requesting a quote for equipping our 35 heavy commercial trucks with Fuel Eco Tech telematics and real-time fuel anti-siphon monitoring.', 'new');
