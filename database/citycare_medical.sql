-- CityCare Medical Store & Digital Compliance System (DEMO SAMPLE SCHEMA)
-- Compatible with MySQL 8.0+ / MariaDB 10.4+ (XAMPP)
-- Note: You can either import this file in phpMyAdmin OR run `php artisan migrate --seed` after configuring .env for MySQL.

CREATE DATABASE IF NOT EXISTS `citycare_medical`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `citycare_medical`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `is_admin` TINYINT(1) NOT NULL DEFAULT 0,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `store_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `store_name` VARCHAR(255) NOT NULL,
  `tagline` VARCHAR(255) NULL DEFAULT NULL,
  `logo_path` VARCHAR(255) NULL DEFAULT NULL,
  `owner_name` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `whatsapp_number` VARCHAR(40) NULL DEFAULT NULL,
  `email` VARCHAR(255) NOT NULL,
  `address` TEXT NOT NULL,
  `business_days` VARCHAR(255) NOT NULL DEFAULT 'Monday – Sunday',
  `opening_time` VARCHAR(30) NOT NULL DEFAULT '9:00 AM',
  `closing_time` VARCHAR(30) NOT NULL DEFAULT '10:00 PM',
  `about_intro` TEXT NULL,
  `commitment_text` TEXT NULL,
  `google_maps_embed_url` TEXT NULL,
  `google_maps_directions_url` TEXT NULL,
  `is_hospital_pharmacy` TINYINT(1) NOT NULL DEFAULT 0,
  `last_website_updated_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `drug_licenses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pharmacy_name` VARCHAR(255) NOT NULL,
  `license_holder_name` VARCHAR(255) NOT NULL,
  `license_number` VARCHAR(255) NOT NULL,
  `license_type` VARCHAR(255) NOT NULL,
  `store_address` TEXT NOT NULL,
  `issuing_authority` VARCHAR(255) NULL DEFAULT NULL,
  `issue_date` DATE NULL DEFAULT NULL,
  `valid_until` DATE NULL DEFAULT NULL,
  `document_path` VARCHAR(255) NULL DEFAULT NULL,
  `notes` TEXT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pharmacists` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(255) NOT NULL,
  `registration_number` VARCHAR(255) NOT NULL,
  `qualification` VARCHAR(255) NOT NULL,
  `designation` VARCHAR(255) NULL DEFAULT NULL,
  `experience_years` TINYINT UNSIGNED NULL DEFAULT NULL,
  `pharmacy_association` VARCHAR(255) NULL DEFAULT NULL,
  `professional_profile` TEXT NULL,
  `photo_path` VARCHAR(255) NULL DEFAULT NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `medicine_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `medicine_categories_name_unique` (`name`),
  UNIQUE KEY `medicine_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `medicines` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `medicine_name` VARCHAR(255) NOT NULL,
  `generic_name` VARCHAR(255) NOT NULL,
  `manufacturer` VARCHAR(255) NOT NULL,
  `pack_size` VARCHAR(255) NULL DEFAULT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `stock_quantity` INT UNSIGNED NULL DEFAULT NULL,
  `availability_status` VARCHAR(30) NOT NULL DEFAULT 'available',
  `ptr` DECIMAL(10,2) NULL DEFAULT NULL,
  `ptc` DECIMAL(10,2) NULL DEFAULT NULL,
  `last_updated_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `medicines_medicine_name_index` (`medicine_name`),
  KEY `medicines_generic_name_index` (`generic_name`),
  KEY `medicines_availability_status_index` (`availability_status`),
  KEY `medicines_last_updated_at_index` (`last_updated_at`),
  CONSTRAINT `medicines_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `medicine_categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `stock_updates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `medicine_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `medicine_name_snapshot` VARCHAR(255) NOT NULL,
  `action` VARCHAR(40) NOT NULL,
  `previous_status` VARCHAR(30) NULL DEFAULT NULL,
  `new_status` VARCHAR(30) NULL DEFAULT NULL,
  `previous_quantity` INT UNSIGNED NULL DEFAULT NULL,
  `new_quantity` INT UNSIGNED NULL DEFAULT NULL,
  `notes` VARCHAR(255) NULL DEFAULT NULL,
  `updated_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `stock_updates_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_updates_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `contact_inquiries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `email` VARCHAR(150) NULL DEFAULT NULL,
  `subject` VARCHAR(160) NOT NULL,
  `message` TEXT NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'new',
  `admin_notes` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_inquiries_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `compliance_checks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'pending',
  `last_checked_at` DATE NULL DEFAULT NULL,
  `next_review_date` DATE NULL DEFAULT NULL,
  `remarks` TEXT NULL,
  `updated_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `compliance_checks_status_index` (`status`),
  CONSTRAINT `compliance_checks_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
