-- Account Manager MySQL Schema
-- Generated: 2026-01-31
-- Run this after creating your MySQL database

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Table structure for `admins`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('super_admin', 'admin') NOT NULL DEFAULT 'admin',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `remember_token` VARCHAR(100) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `admins_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `mother_accounts`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mother_accounts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `status` ENUM('active', 'expiring', 'expired', 'banned', 'archived') NOT NULL DEFAULT 'active',
    `expires_at` TIMESTAMP NOT NULL,
    `banned_at` TIMESTAMP NULL,
    `archived_at` TIMESTAMP NULL,
    `ban_reason` TEXT NULL,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    INDEX `mother_accounts_status_index` (`status`),
    INDEX `mother_accounts_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `buyers`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `buyers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NULL,
    `phone` VARCHAR(50) NULL,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `accounts`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `accounts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `tiktok_id` VARCHAR(255) NOT NULL,
    `status` ENUM('raw', 'active', 'transfer_due', 'emergency_transfer', 'expired', 'cooldown', 'banned') NOT NULL DEFAULT 'raw',
    `plan_type` ENUM('7_days', '30_days', '3_months') NULL,
    `mother_account_id` BIGINT UNSIGNED NULL,
    `current_buyer_id` BIGINT UNSIGNED NULL,
    `order_id` VARCHAR(255) NULL,
    `receipt_reference` TEXT NULL,
    `activated_at` TIMESTAMP NULL,
    `plan_expires_at` TIMESTAMP NULL,
    `transfer_due_at` TIMESTAMP NULL,
    `countdown_paused_at` TIMESTAMP NULL,
    `cooldown_started_at` TIMESTAMP NULL,
    `banned_at` TIMESTAMP NULL,
    `ban_reason` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `accounts_email_unique` (`email`),
    INDEX `accounts_status_index` (`status`),
    INDEX `accounts_tiktok_id_index` (`tiktok_id`),
    INDEX `accounts_plan_expires_at_index` (`plan_expires_at`),
    INDEX `accounts_transfer_due_at_index` (`transfer_due_at`),
    CONSTRAINT `accounts_mother_account_id_foreign` FOREIGN KEY (`mother_account_id`) REFERENCES `mother_accounts` (`id`) ON DELETE SET NULL,
    CONSTRAINT `accounts_current_buyer_id_foreign` FOREIGN KEY (`current_buyer_id`) REFERENCES `buyers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `account_buyer_history`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `account_buyer_history` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `account_id` BIGINT UNSIGNED NOT NULL,
    `buyer_id` BIGINT UNSIGNED NOT NULL,
    `plan_type` ENUM('7_days', '30_days', '3_months') NULL,
    `order_id` VARCHAR(255) NULL,
    `receipt_reference` TEXT NULL,
    `started_at` TIMESTAMP NULL,
    `ended_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    INDEX `account_buyer_history_account_id_index` (`account_id`),
    INDEX `account_buyer_history_buyer_id_index` (`buyer_id`),
    CONSTRAINT `account_buyer_history_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `account_buyer_history_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `buyers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `account_transfers`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `account_transfers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `account_id` BIGINT UNSIGNED NOT NULL,
    `from_mother_id` BIGINT UNSIGNED NULL,
    `to_mother_id` BIGINT UNSIGNED NOT NULL,
    `transfer_reason` VARCHAR(50) NOT NULL,
    `transferred_at` TIMESTAMP NOT NULL,
    `transferred_by` BIGINT UNSIGNED NOT NULL,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    INDEX `account_transfers_account_id_index` (`account_id`),
    INDEX `account_transfers_transferred_at_index` (`transferred_at`),
    CONSTRAINT `account_transfers_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `account_transfers_from_mother_id_foreign` FOREIGN KEY (`from_mother_id`) REFERENCES `mother_accounts` (`id`) ON DELETE SET NULL,
    CONSTRAINT `account_transfers_to_mother_id_foreign` FOREIGN KEY (`to_mother_id`) REFERENCES `mother_accounts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `account_transfers_transferred_by_foreign` FOREIGN KEY (`transferred_by`) REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `account_status_history`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `account_status_history` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `account_id` BIGINT UNSIGNED NOT NULL,
    `from_status` VARCHAR(50) NOT NULL,
    `to_status` VARCHAR(50) NOT NULL,
    `changed_by` BIGINT UNSIGNED NULL,
    `reason` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    INDEX `account_status_history_account_id_index` (`account_id`),
    CONSTRAINT `account_status_history_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `account_status_history_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `alerts`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `alerts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `type` ENUM('transfer_due', 'mother_expiring', 'plan_expiring', 'emergency_transfer') NOT NULL,
    `alertable_type` VARCHAR(255) NOT NULL,
    `alertable_id` BIGINT UNSIGNED NOT NULL,
    `message` TEXT NOT NULL,
    `severity` ENUM('info', 'warning', 'danger', 'critical') NOT NULL DEFAULT 'warning',
    `is_resolved` TINYINT(1) NOT NULL DEFAULT 0,
    `resolved_at` TIMESTAMP NULL,
    `resolved_by` BIGINT UNSIGNED NULL,
    `escalated` TINYINT(1) NOT NULL DEFAULT 0,
    `escalated_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    INDEX `alerts_type_index` (`type`),
    INDEX `alerts_is_resolved_index` (`is_resolved`),
    INDEX `alerts_alertable_index` (`alertable_type`, `alertable_id`),
    CONSTRAINT `alerts_resolved_by_foreign` FOREIGN KEY (`resolved_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `activity_logs`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `admin_id` BIGINT UNSIGNED NULL,
    `action` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `loggable_type` VARCHAR(255) NULL,
    `loggable_id` BIGINT UNSIGNED NULL,
    `old_values` JSON NULL,
    `new_values` JSON NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    INDEX `activity_logs_action_index` (`action`),
    INDEX `activity_logs_loggable_index` (`loggable_type`, `loggable_id`),
    INDEX `activity_logs_created_at_index` (`created_at`),
    CONSTRAINT `activity_logs_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `database_backups`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `database_backups` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `filename` VARCHAR(255) NOT NULL,
    `path` VARCHAR(255) NOT NULL,
    `size_bytes` BIGINT UNSIGNED NULL,
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `database_backups_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `settings`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `key` VARCHAR(255) NOT NULL,
    `value` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for Laravel sessions
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `sessions_user_id_index` (`user_id`),
    INDEX `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for Laravel cache
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for Laravel jobs
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` TINYINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
    `id` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `total_jobs` INT NOT NULL,
    `pending_jobs` INT NOT NULL,
    `failed_jobs` INT NOT NULL,
    `failed_job_ids` LONGTEXT NOT NULL,
    `options` MEDIUMTEXT NULL,
    `cancelled_at` INT NULL,
    `created_at` INT NOT NULL,
    `finished_at` INT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(255) NOT NULL,
    `connection` TEXT NOT NULL,
    `queue` TEXT NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Default admin user (password: 'password')
-- --------------------------------------------------------
INSERT INTO `admins` (`name`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
('Super Admin', 'admin@example.com', '$2y$12$97j8LTzUyxgsyG6GUcURtOvdrvBhMh9ZPYWsaszwkucBzwnVxub.i', 'super_admin', 1, NOW(), NOW());

SET FOREIGN_KEY_CHECKS=1;
COMMIT;
