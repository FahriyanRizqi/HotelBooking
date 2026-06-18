-- XAMPP-ready database for Aurora Hotel / HOTEL project
-- Import this file from phpMyAdmin or run:
-- mysql -u root < DATABASE/hotel_booking.sql

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `hotel_booking` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `hotel_booking`;

SET FOREIGN_KEY_CHECKS = 0;
DROP VIEW IF EXISTS `kamar`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `customers`;
DROP TABLE IF EXISTS `rooms`;
DROP TABLE IF EXISTS `admin_users`;
DROP TABLE IF EXISTS `admin`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(150) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `role` varchar(30) NOT NULL DEFAULT 'user',
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(150) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'admin',
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_username_unique` (`username`),
  UNIQUE KEY `admin_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Legacy table kept because USER/INCLUDES/get_orders.php still references admin_users.
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_users_username_unique` (`username`),
  UNIQUE KEY `admin_users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `capacity` int(11) NOT NULL DEFAULT 1,
  `size` varchar(20) NOT NULL DEFAULT '0',
  `bed_type` varchar(100) NOT NULL DEFAULT 'Single',
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '[]' CHECK (json_valid(`features`)),
  `available` tinyint(1) NOT NULL DEFAULT 1,
  `status` varchar(30) NOT NULL DEFAULT 'Available',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `room_id` int(11) NOT NULL,
  `guest_name` varchar(150) NOT NULL,
  `guest_email` varchar(150) NOT NULL,
  `guest_phone` varchar(20) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `special_requests` text DEFAULT NULL,
  `total_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(50) DEFAULT NULL,
  `virtual_account` varchar(50) DEFAULT NULL,
  `payment_status` varchar(30) NOT NULL DEFAULT 'pending',
  `booking_status` varchar(30) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  -- Compatibility columns for older helper code.
  `id_kamar` int(11) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`id`),
  KEY `bookings_customer_id_index` (`customer_id`),
  KEY `bookings_room_id_index` (`room_id`),
  KEY `bookings_guest_email_index` (`guest_email`),
  KEY `bookings_virtual_account_index` (`virtual_account`),
  CONSTRAINT `bookings_customer_fk` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `bookings_room_fk` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `resi` varchar(100) NOT NULL,
  `bank` varchar(100) NOT NULL,
  `account` varchar(100) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `notifications_booking_id_index` (`booking_id`),
  CONSTRAINT `notifications_booking_fk` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE VIEW `kamar` AS
SELECT
  `id` AS `id_kamar`,
  `type` AS `nama_kamar`,
  `price` AS `harga`,
  `capacity`,
  `size`,
  `bed_type`,
  `available`,
  `status`,
  `image`,
  `created_at`
FROM `rooms`;

INSERT INTO `users` (`id`, `username`, `password`, `email`, `full_name`, `phone`, `address`, `is_active`, `role`, `created_at`) VALUES
(1, 'user', '$2y$10$lSVHyy1JpqFqrRCSd.pjs.NKmlTqcLsFgKrxQx58CWFawpGTs/fF.', 'user@example.com', 'User Demo', '081234567890', 'Surakarta', 1, 'user', NOW());

INSERT INTO `admin` (`id`, `username`, `password`, `email`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$9j66X9WQ7rpo7QO/eXSUGuLbkGq44ZBRduVMxRuShw9cbY1uUTNYG', 'admin@example.com', 'admin', NOW());

INSERT INTO `admin_users` (`id`, `username`, `password_hash`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$9j66X9WQ7rpo7QO/eXSUGuLbkGq44ZBRduVMxRuShw9cbY1uUTNYG', 'admin@example.com', NOW());

INSERT INTO `rooms` (`id`, `type`, `description`, `price`, `capacity`, `size`, `bed_type`, `features`, `available`, `status`, `image`, `created_at`) VALUES
(1, 'Standar', 'Kamar nyaman untuk tamu dengan fasilitas dasar hotel.', 450000.00, 2, '24', 'Queen', '["WiFi","AC","TV"]', 1, 'Available', '../ASSETS/kamar standar.jpg', NOW()),
(2, 'Superior', 'Kamar lebih luas dengan area kerja dan fasilitas lengkap.', 650000.00, 2, '30', 'Queen', '["WiFi","AC","Smart TV","Coffee Maker"]', 1, 'Available', '../ASSETS/view 1.jpg', NOW()),
(3, 'Deluxe', 'Kamar premium dengan suasana tenang untuk istirahat.', 1000000.00, 2, '36', 'King', '["WiFi","AC","Smart TV","Coffee Maker","Mini Bar"]', 1, 'Available', '../ASSETS/view 2.jpg', NOW()),
(4, 'Suite', 'Suite luas untuk pengalaman menginap terbaik.', 1500000.00, 4, '52', 'King', '["WiFi","AC","Smart TV","Coffee Maker","Mini Bar","Living Room"]', 1, 'Available', '../ASSETS/view 3.jpg', NOW());

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `address`, `created_at`) VALUES
(1, 'User Demo', 'user@example.com', '081234567890', 'Surakarta', NOW());

INSERT INTO `bookings` (`id`, `customer_id`, `room_id`, `guest_name`, `guest_email`, `guest_phone`, `check_in`, `check_out`, `special_requests`, `total_price`, `payment_method`, `virtual_account`, `payment_status`, `booking_status`, `created_at`, `id_kamar`, `email`, `status`) VALUES
(1, 1, 3, 'User Demo', 'user@example.com', '081234567890', '2026-06-20', '2026-06-22', 'Demo booking', 2000000.00, 'bri', '002260618000001', 'pending', 'pending', NOW(), 3, 'user@example.com', 'pending');

ALTER TABLE `users` AUTO_INCREMENT = 2;
ALTER TABLE `admin` AUTO_INCREMENT = 2;
ALTER TABLE `admin_users` AUTO_INCREMENT = 2;
ALTER TABLE `rooms` AUTO_INCREMENT = 5;
ALTER TABLE `customers` AUTO_INCREMENT = 2;
ALTER TABLE `bookings` AUTO_INCREMENT = 2;

