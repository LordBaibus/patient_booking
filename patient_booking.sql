-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2026 at 08:19 AM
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
-- Database: `patient_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_admins`
--

CREATE TABLE `booking_admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_admins`
--

INSERT INTO `booking_admins` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'ADMIN USER', '2026-04-29 22:06:18', '2026-04-29 22:06:18');

-- --------------------------------------------------------

--
-- Table structure for table `booking_appointment_details`
--

CREATE TABLE `booking_appointment_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `appointment_id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_appointment_requests`
--

CREATE TABLE `booking_appointment_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `start` time NOT NULL,
  `end` time NOT NULL,
  `date` date NOT NULL,
  `status` enum('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `reason` varchar(255) DEFAULT NULL,
  `clinic` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_cache`
--

CREATE TABLE `booking_cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_cache`
--

INSERT INTO `booking_cache` (`key`, `value`, `expiration`) VALUES
('laravel_cache_77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:1;', 1777532510),
('laravel_cache_77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1777532510;', 1777532510);

-- --------------------------------------------------------

--
-- Table structure for table `booking_cache_locks`
--

CREATE TABLE `booking_cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_doctors`
--

CREATE TABLE `booking_doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `specialty` varchar(255) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_failed_jobs`
--

CREATE TABLE `booking_failed_jobs` (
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
-- Table structure for table `booking_jobs`
--

CREATE TABLE `booking_jobs` (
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
-- Table structure for table `booking_job_batches`
--

CREATE TABLE `booking_job_batches` (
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
-- Table structure for table `booking_password_reset_tokens`
--

CREATE TABLE `booking_password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_sessions`
--

CREATE TABLE `booking_sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_sessions`
--

INSERT INTO `booking_sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('6BhF5qqzIZwDFt2BTXWXRLrrEGXHPy0WMa69dF0j', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidFp4SVdyNzlmWElFWXgzQnFJQmZqYWVpSm9rYm5HTnBHYjM5RkZtMSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTk6Imh0dHA6Ly9ib29raW5nLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1777532150),
('Kg21aWOw7ls1B5AK1aB6DzUtp9kkYljzlFcYd77o', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoicHVrTktJVXBQRG9NcFZPRGVmMmVsaXQyOXgwZkJVcXVkUnBCR25kRCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9ib29raW5nLnRlc3QvdmVyaWZ5LWVtYWlsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMjoiaHR0cDovL2Jvb2tpbmcudGVzdC9wYXRpZW50L2Jvb2siO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO30=', 1777532464),
('mWXsWusg3qzuHuTR6GGzPfcXE2MWurVIFHbupXMA', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZGlJT0xvRjJQcXRjNHpGcGlWVWp3cGJQdGR6MG1NZ1JEZHByV1cyOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NjU6Imh0dHA6Ly9nb29kaXNoLWlzYWRvcmEtdW5wYXR0ZXJuZWQubmdyb2stZnJlZS5kZXYvcGF0aWVudC9kb2N0b3JzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1777530221),
('NQTxYcKTldoFbFe9cwdObB3ByCO2TO63rpL28pdX', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM2QwSnFVRHdYZnpLbGNBWk10SG16dFQxWnVBMVJDbWdNelppeG5qUyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NjU6Imh0dHA6Ly9nb29kaXNoLWlzYWRvcmEtdW5wYXR0ZXJuZWQubmdyb2stZnJlZS5kZXYvcGF0aWVudC9kb2N0b3JzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1777530286),
('UeQpVxKfYYezOUcnrhlshvg07aeceI5jm40ElVJ0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRG5QeU9iMks5ejNFUTlQemlWNUpvRjhjcGVBeHNNajlFNjh1MXhxeCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYXRpZW50L2RvY3RvcnMiO319', 1777530294),
('uFg1oyZSma3sfgX5D1a99rSzJYAZ1o7mw1Hc7OBR', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNmJHdlpFNUtkbm1YUDVVc2drdzdjSlVFd1BIdHRqM29OaEhGc2pUeCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly9nb29kaXNoLWlzYWRvcmEtdW5wYXR0ZXJuZWQubmdyb2stZnJlZS5kZXYiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1777530038);

-- --------------------------------------------------------

--
-- Table structure for table `booking_users`
--

CREATE TABLE `booking_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','patient') NOT NULL DEFAULT 'patient',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `patient_verified_at` timestamp NULL DEFAULT NULL,
  `patient_id` bigint(20) UNSIGNED DEFAULT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_users`
--

INSERT INTO `booking_users` (`id`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `patient_verified_at`, `patient_id`, `admin_id`) VALUES
(1, 'admin@email.com', '2026-04-29 22:06:17', '$2y$12$ATja.APRu7oXZJt7NkuhnO2fve/atqY.BjmgvCRRWTjZ.hjvFMlTu', 'admin', '3M5mMxmNCE', '2026-04-29 22:06:18', '2026-04-29 22:06:18', NULL, NULL, 1),
(2, '1@email.com', '2026-04-29 22:06:18', '$2y$12$uybVyeSlZizRN0BXB8I1XuC0nxj2WpIkj.e7B.VsKwRzJUjb6vkhe', 'patient', 'dwujK6dd4r', '2026-04-29 22:06:18', '2026-04-29 22:06:18', NULL, 1, NULL),
(3, 'admin@gmail.com', NULL, '$2y$12$09JNYukjsQ1n80B0nKDZy.FXyMoKVwX2SoBIAOcJdCkuNnIEDDoZG', 'patient', NULL, '2026-04-29 22:06:54', '2026-04-29 22:06:54', '2026-04-29 22:06:54', 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doctor_schedules`
--

CREATE TABLE `doctor_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `day` tinyint(4) NOT NULL,
  `start` time NOT NULL,
  `end` time NOT NULL,
  `break_start` time DEFAULT NULL,
  `break_end` time DEFAULT NULL,
  `clinic` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0000_01_01_000000_create_patients_table', 1),
(2, '0000_01_01_000001_create_appointments_table', 1),
(3, '0001_01_01_000000_create_users_table', 1),
(4, '0001_01_01_000001_create_cache_table', 1),
(5, '0001_01_01_000002_create_jobs_table', 1),
(6, '2025_07_01_022503_create_doctors_table', 1),
(7, '2025_07_01_022810_create_doctor_schedules_table', 1),
(8, '2025_07_01_031042_create_admins_table', 1),
(9, '2025_07_01_031510_add_admin_id_to_users_table', 1),
(10, '2025_07_03_020833_create_appointment_details_table', 1),
(11, '2025_07_14_082015_create_appointment_requests_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `gender` varchar(255) NOT NULL,
  `civil_status` varchar(255) NOT NULL,
  `height` varchar(255) DEFAULT NULL,
  `weight` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) NOT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `type_of_transaction` varchar(255) NOT NULL,
  `card_number` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `guardian_name` varchar(255) DEFAULT NULL,
  `relationship` varchar(255) DEFAULT NULL,
  `guardian_address` text DEFAULT NULL,
  `referring_physician` varchar(255) DEFAULT NULL,
  `primary_care_physician` varchar(255) DEFAULT NULL,
  `referring_institution` varchar(255) DEFAULT NULL,
  `pastmedical` text DEFAULT NULL,
  `medical` text DEFAULT NULL,
  `vaccination` text DEFAULT NULL,
  `drug` text DEFAULT NULL,
  `dosage` varchar(255) DEFAULT NULL,
  `obgyn` text DEFAULT NULL,
  `others` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `first_name`, `middle_name`, `last_name`, `birthdate`, `gender`, `civil_status`, `height`, `weight`, `mobile`, `telephone`, `type_of_transaction`, `card_number`, `address`, `notes`, `occupation`, `company_name`, `guardian_name`, `relationship`, `guardian_address`, `referring_physician`, `primary_care_physician`, `referring_institution`, `pastmedical`, `medical`, `vaccination`, `drug`, `dosage`, `obgyn`, `others`, `created_at`, `updated_at`) VALUES
(1, 'Firsty', NULL, 'Russell', '1982-06-16', 'Male', 'Widowed', '1.46', '80.17', '1-984-392-8978', '1-440-694-3350', 'cash', NULL, '778 Cassin Drives\nEichmannfort, AR 34078', 'Eum qui voluptatum nostrum eum dicta incidunt.', NULL, NULL, NULL, 'Sibling', '4093 Gia Park\nNorth Lupe, TX 44552-4233', NULL, NULL, NULL, 'Delectus rerum repudiandae aut quia.', 'Qui assumenda eum dolor beatae in.', 'Quisquam quasi illum dicta veritatis sint.', 'enim', 'Twice a day', 'Et vel ex qui quo unde amet voluptatem.', NULL, '2026-04-29 22:06:18', '2026-04-29 22:06:18'),
(2, 'admin', NULL, 'Admin', '2026-04-30', 'Male', 'Single', NULL, NULL, '09111111111', NULL, 'Cash', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-29 22:06:54', '2026-04-29 22:06:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking_admins`
--
ALTER TABLE `booking_admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking_appointment_details`
--
ALTER TABLE `booking_appointment_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_appointment_details_appointment_id_foreign` (`appointment_id`),
  ADD KEY `booking_appointment_details_patient_id_foreign` (`patient_id`),
  ADD KEY `booking_appointment_details_doctor_id_foreign` (`doctor_id`);

--
-- Indexes for table `booking_appointment_requests`
--
ALTER TABLE `booking_appointment_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_appointment_requests_user_id_foreign` (`user_id`),
  ADD KEY `booking_appointment_requests_doctor_id_foreign` (`doctor_id`);

--
-- Indexes for table `booking_cache`
--
ALTER TABLE `booking_cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `booking_cache_locks`
--
ALTER TABLE `booking_cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `booking_doctors`
--
ALTER TABLE `booking_doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_doctors_code_unique` (`code`);

--
-- Indexes for table `booking_failed_jobs`
--
ALTER TABLE `booking_failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `booking_jobs`
--
ALTER TABLE `booking_jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_jobs_queue_index` (`queue`);

--
-- Indexes for table `booking_job_batches`
--
ALTER TABLE `booking_job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking_password_reset_tokens`
--
ALTER TABLE `booking_password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `booking_sessions`
--
ALTER TABLE `booking_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_sessions_user_id_index` (`user_id`),
  ADD KEY `booking_sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `booking_users`
--
ALTER TABLE `booking_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_users_email_unique` (`email`),
  ADD KEY `booking_users_patient_id_foreign` (`patient_id`),
  ADD KEY `booking_users_admin_id_foreign` (`admin_id`);

--
-- Indexes for table `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_schedules_doctor_id_foreign` (`doctor_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_admins`
--
ALTER TABLE `booking_admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking_appointment_details`
--
ALTER TABLE `booking_appointment_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_appointment_requests`
--
ALTER TABLE `booking_appointment_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_doctors`
--
ALTER TABLE `booking_doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_failed_jobs`
--
ALTER TABLE `booking_failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_jobs`
--
ALTER TABLE `booking_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_users`
--
ALTER TABLE `booking_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_appointment_details`
--
ALTER TABLE `booking_appointment_details`
  ADD CONSTRAINT `booking_appointment_details_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_appointment_details_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `booking_doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_appointment_details_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking_appointment_requests`
--
ALTER TABLE `booking_appointment_requests`
  ADD CONSTRAINT `booking_appointment_requests_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `booking_doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_appointment_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `booking_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking_users`
--
ALTER TABLE `booking_users`
  ADD CONSTRAINT `booking_users_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `booking_admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `booking_users_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`);

--
-- Constraints for table `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  ADD CONSTRAINT `doctor_schedules_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `booking_doctors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

CREATE TABLE `booking_doctor_slots` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `start` time NOT NULL,
  `end` time NOT NULL,
  `is_booked` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY (`doctor_id`),
  CONSTRAINT `booking_doctor_slots_doctor_id_foreign`
    FOREIGN KEY (`doctor_id`) REFERENCES `booking_doctors` (`id`)
    ON DELETE CASCADE
);