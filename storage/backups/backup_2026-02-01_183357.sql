-- Database Backup
-- Generated: 2026-02-01 18:33:57



-- Table: account_buyer_history
DROP TABLE IF EXISTS `account_buyer_history`;
CREATE TABLE `account_buyer_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `account_id` bigint(20) unsigned NOT NULL,
  `buyer_id` bigint(20) unsigned NOT NULL,
  `order_id` varchar(255) DEFAULT NULL,
  `receipt_reference` text DEFAULT NULL COMMENT 'Text reference for receipt',
  `plan_type` enum('7d','30d','3mo') NOT NULL,
  `started_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ended_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `account_buyer_history_account_id_index` (`account_id`),
  KEY `account_buyer_history_buyer_id_index` (`buyer_id`),
  KEY `account_buyer_history_order_id_index` (`order_id`),
  CONSTRAINT `account_buyer_history_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `account_buyer_history_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `buyers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- Table: account_status_history
DROP TABLE IF EXISTS `account_status_history`;
CREATE TABLE `account_status_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `account_id` bigint(20) unsigned NOT NULL,
  `from_status` varchar(50) DEFAULT NULL,
  `to_status` varchar(50) NOT NULL,
  `changed_by` bigint(20) unsigned DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `account_status_history_changed_by_foreign` (`changed_by`),
  KEY `account_status_history_account_id_index` (`account_id`),
  KEY `account_status_history_created_at_index` (`created_at`),
  CONSTRAINT `account_status_history_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `account_status_history_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `account_status_history` VALUES ('7', '4', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 17:27:22');
INSERT INTO `account_status_history` VALUES ('8', '5', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('9', '6', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('10', '7', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('11', '8', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('12', '9', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('13', '10', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('14', '11', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('15', '12', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('16', '13', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('17', '14', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('18', '15', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('19', '16', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('20', '17', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('21', '18', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('22', '19', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('23', '20', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');
INSERT INTO `account_status_history` VALUES ('24', '21', NULL, 'raw', '1', 'Imported as raw account', '2026-02-01 18:00:15');


-- Table: account_transfers
DROP TABLE IF EXISTS `account_transfers`;
CREATE TABLE `account_transfers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `account_id` bigint(20) unsigned NOT NULL,
  `from_mother_id` bigint(20) unsigned DEFAULT NULL,
  `to_mother_id` bigint(20) unsigned NOT NULL,
  `transfer_reason` varchar(255) NOT NULL,
  `transferred_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `transferred_by` bigint(20) unsigned NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `account_transfers_from_mother_id_foreign` (`from_mother_id`),
  KEY `account_transfers_to_mother_id_foreign` (`to_mother_id`),
  KEY `account_transfers_transferred_by_foreign` (`transferred_by`),
  KEY `account_transfers_account_id_index` (`account_id`),
  KEY `account_transfers_transferred_at_index` (`transferred_at`),
  CONSTRAINT `account_transfers_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `account_transfers_from_mother_id_foreign` FOREIGN KEY (`from_mother_id`) REFERENCES `mother_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `account_transfers_to_mother_id_foreign` FOREIGN KEY (`to_mother_id`) REFERENCES `mother_accounts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `account_transfers_transferred_by_foreign` FOREIGN KEY (`transferred_by`) REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- Table: accounts
DROP TABLE IF EXISTS `accounts`;
CREATE TABLE `accounts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'Plain text for admin access',
  `tiktok_id` varchar(255) NOT NULL,
  `status` enum('raw','active','transfer_due','expired','cooldown','banned','emergency_transfer') NOT NULL DEFAULT 'raw',
  `plan_type` enum('7d','30d','3mo') DEFAULT NULL COMMENT 'NULL when raw',
  `plan_activated_at` timestamp NULL DEFAULT NULL,
  `plan_expires_at` timestamp NULL DEFAULT NULL,
  `transfer_due_at` timestamp NULL DEFAULT NULL COMMENT 'Based on mother expiry',
  `countdown_paused_at` timestamp NULL DEFAULT NULL COMMENT 'Set when emergency/banned',
  `mother_account_id` bigint(20) unsigned DEFAULT NULL,
  `current_buyer_id` bigint(20) unsigned DEFAULT NULL,
  `imported_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `archived_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `accounts_current_buyer_id_foreign` (`current_buyer_id`),
  KEY `accounts_status_index` (`status`),
  KEY `accounts_email_index` (`email`),
  KEY `accounts_tiktok_id_index` (`tiktok_id`),
  KEY `accounts_plan_expires_at_index` (`plan_expires_at`),
  KEY `accounts_transfer_due_at_index` (`transfer_due_at`),
  KEY `accounts_mother_account_id_index` (`mother_account_id`),
  CONSTRAINT `accounts_current_buyer_id_foreign` FOREIGN KEY (`current_buyer_id`) REFERENCES `buyers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `accounts_mother_account_id_foreign` FOREIGN KEY (`mother_account_id`) REFERENCES `mother_accounts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `accounts` VALUES ('4', 'orka7@primails.me', 'capcut', '2294796399', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 17:27:22', '2026-02-01 17:27:22', '2026-02-01 17:27:22', NULL);
INSERT INTO `accounts` VALUES ('5', 'harrietlynas@ndhello.us', 'capcut', '5096417774', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('6', 'jdmacgill@nhotv.com', 'capcut', '7484306048', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('7', 'gtnpmep@iclou1d.com', 'capcut', '3044848572', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('8', '1390474420@bnyhr.us', 'capcut', '43335476073', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('9', '1390474420@gmailot.com', 'capcut', '0543506881', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('10', '1390474420@cetgpt.com', 'capcut', '0244585589', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('11', '1390474420@smakit.vn', 'capcut', '2698321361', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('12', 'hrkwck@jtpx.xyz', 'capcut', '0779338781', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('13', 'hrkwck@slcr.xyz', 'capcut', '8977502243', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('14', 'hrkwck@mutudev.com', 'capcut', '2615953314', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('15', 'mashertorsher@anjay.id', 'capcut', '5241352010', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('16', 'ksjhwk66@pop-game.top', 'capcut', '0379316033', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('17', 'darkecloude@arigo.site', 'capcut', '1826284785', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('18', 'phivan@shahidrazi.online', 'capcut', '1686275541', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('19', 'phivan@maohe.cloud', 'capcut', '4530179978', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('20', 'phivan@pp-t8.lol', 'capcut', '2070792201', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);
INSERT INTO `accounts` VALUES ('21', 'phivan@aiqoe.com', 'capcut', '6838266611', 'raw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-01 18:00:15', '2026-02-01 18:00:15', '2026-02-01 18:00:15', NULL);


-- Table: activity_logs
DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `loggable_type` varchar(255) DEFAULT NULL COMMENT 'Polymorphic',
  `loggable_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_admin_id_index` (`admin_id`),
  KEY `activity_logs_action_index` (`action`),
  KEY `activity_logs_loggable_type_loggable_id_index` (`loggable_type`,`loggable_id`),
  KEY `activity_logs_created_at_index` (`created_at`),
  CONSTRAINT `activity_logs_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `activity_logs` VALUES ('1', '1', 'auth.login', 'Admin Super Admin logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 16:49:53');
INSERT INTO `activity_logs` VALUES ('2', '1', 'auth.login', 'Admin Super Admin logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 16:50:52');
INSERT INTO `activity_logs` VALUES ('3', '1', 'auth.logout', 'Admin Super Admin logged out', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 16:55:46');
INSERT INTO `activity_logs` VALUES ('4', '1', 'auth.login', 'Admin Super Admin logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 16:56:47');
INSERT INTO `activity_logs` VALUES ('5', '1', 'buyer.created', 'Buyer Test Buyer created', 'App\\Models\\Buyer', '1', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 16:57:19');
INSERT INTO `activity_logs` VALUES ('6', '1', 'mother.created', 'Mother account Test Mother created', 'App\\Models\\MotherAccount', '1', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 16:57:50');
INSERT INTO `activity_logs` VALUES ('7', '1', 'accounts.imported', 'Imported 1 raw accounts', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, '{\"count\":1}', '2026-02-01 16:58:36');
INSERT INTO `activity_logs` VALUES ('8', '1', 'account.activated', 'Account testaccount@example.com activated with 7 Days plan', 'App\\Models\\Account', '1', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '{\"status\":\"raw\"}', '{\"status\":\"active\",\"plan_type\":\"7d\"}', '2026-02-01 16:58:59');
INSERT INTO `activity_logs` VALUES ('9', '1', 'account.deleted', 'Account testaccount@example.com deleted', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 17:04:48');
INSERT INTO `activity_logs` VALUES ('10', '1', 'buyer.deleted', 'Buyer Test Buyer deleted', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 17:05:07');
INSERT INTO `activity_logs` VALUES ('11', '1', 'buyer.created', 'Buyer UX Test Buyer created', 'App\\Models\\Buyer', '2', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 17:09:46');
INSERT INTO `activity_logs` VALUES ('12', '1', 'buyer.deleted', 'Buyer UX Test Buyer deleted', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 17:10:11');
INSERT INTO `activity_logs` VALUES ('13', '1', 'mother.created', 'Mother account Test Mother created', 'App\\Models\\MotherAccount', '2', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 17:15:33');
INSERT INTO `activity_logs` VALUES ('14', '1', 'accounts.imported', 'Imported 2 raw accounts', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, '{\"count\":2}', '2026-02-01 17:16:02');
INSERT INTO `activity_logs` VALUES ('15', '1', 'account.activated', 'Account test1@email.com activated with 7 Days plan', 'App\\Models\\Account', '2', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '{\"status\":\"raw\"}', '{\"status\":\"active\",\"plan_type\":\"7d\"}', '2026-02-01 17:16:20');
INSERT INTO `activity_logs` VALUES ('16', '1', 'mother.created', 'Mother account Test Mother 2 created', 'App\\Models\\MotherAccount', '3', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 17:17:29');
INSERT INTO `activity_logs` VALUES ('17', '1', 'account.transferred', 'Account test1@email.com transferred to mother Test Mother 2', 'App\\Models\\Account', '2', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '{\"mother_account_id\":2}', '{\"mother_account_id\":3}', '2026-02-01 17:18:13');
INSERT INTO `activity_logs` VALUES ('18', '1', 'mother.banned', 'Mother account Test Mother banned. 0 accounts marked for emergency transfer.', 'App\\Models\\MotherAccount', '2', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 17:18:59');
INSERT INTO `activity_logs` VALUES ('19', '1', 'account.emergency_transfer', 'Account test1@email.com marked for emergency transfer', 'App\\Models\\Account', '2', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 17:19:51');
INSERT INTO `activity_logs` VALUES ('20', '1', 'mother.banned', 'Mother account Test Mother 2 banned. 1 accounts marked for emergency transfer.', 'App\\Models\\MotherAccount', '3', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 17:19:51');
INSERT INTO `activity_logs` VALUES ('21', '1', 'account.deleted', 'Account test1@email.com deleted', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 17:20:55');
INSERT INTO `activity_logs` VALUES ('22', '1', 'account.deleted', 'Account test2@email.com deleted', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 17:21:23');
INSERT INTO `activity_logs` VALUES ('23', '1', 'accounts.imported', 'Imported 1 raw accounts', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, '{\"count\":1}', '2026-02-01 17:27:22');
INSERT INTO `activity_logs` VALUES ('24', '1', 'accounts.imported', 'Imported 17 raw accounts', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, '{\"count\":17}', '2026-02-01 18:00:15');
INSERT INTO `activity_logs` VALUES ('25', '1', 'accounts.imported', 'Imported 1 raw accounts', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, '{\"count\":1}', '2026-02-01 18:02:05');
INSERT INTO `activity_logs` VALUES ('26', '1', 'mother.created', 'Mother account Mother Test 1 created', 'App\\Models\\MotherAccount', '4', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 18:02:16');
INSERT INTO `activity_logs` VALUES ('27', '1', 'account.activated', 'Account test1@demo.com activated with 30 Days plan', 'App\\Models\\Account', '22', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '{\"status\":\"raw\"}', '{\"status\":\"active\",\"plan_type\":\"30d\"}', '2026-02-01 18:02:38');
INSERT INTO `activity_logs` VALUES ('28', '1', 'account.expired', 'Account test1@demo.com expired', 'App\\Models\\Account', '22', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 18:02:45');
INSERT INTO `activity_logs` VALUES ('29', '1', 'account.cooldown', 'Account test1@demo.com moved to cooldown', 'App\\Models\\Account', '22', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 18:02:48');
INSERT INTO `activity_logs` VALUES ('30', '1', 'account.returned_to_raw', 'Account test1@demo.com returned to raw inventory', 'App\\Models\\Account', '22', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 18:02:51');
INSERT INTO `activity_logs` VALUES ('31', '1', 'account.activated', 'Account test1@demo.com activated with 30 Days plan', 'App\\Models\\Account', '22', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '{\"status\":\"raw\"}', '{\"status\":\"active\",\"plan_type\":\"30d\"}', '2026-02-01 18:03:05');
INSERT INTO `activity_logs` VALUES ('32', '1', 'mother.created', 'Mother account Mother Test 2 created', 'App\\Models\\MotherAccount', '5', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 18:03:29');
INSERT INTO `activity_logs` VALUES ('33', '1', 'mother.created', 'Mother account Target Mother created', 'App\\Models\\MotherAccount', '6', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 18:10:52');
INSERT INTO `activity_logs` VALUES ('34', '1', 'accounts.imported', 'Imported 1 raw accounts', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, '{\"count\":1}', '2026-02-01 18:11:16');
INSERT INTO `activity_logs` VALUES ('35', '1', 'account.activated', 'Account navtest@email.com activated with 7 Days plan', 'App\\Models\\Account', '23', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '{\"status\":\"raw\"}', '{\"status\":\"active\",\"plan_type\":\"7d\"}', '2026-02-01 18:12:23');
INSERT INTO `activity_logs` VALUES ('36', '1', 'account.deleted', 'Account navtest@email.com deleted', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 18:14:41');
INSERT INTO `activity_logs` VALUES ('37', '1', 'account.transferred', 'Account test1@demo.com transferred to mother Mother Test 2', 'App\\Models\\Account', '22', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '{\"mother_account_id\":4}', '{\"mother_account_id\":5}', '2026-02-01 18:16:56');
INSERT INTO `activity_logs` VALUES ('38', '1', 'account.emergency_transfer', 'Account test1@demo.com marked for emergency transfer', 'App\\Models\\Account', '22', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 18:17:03');
INSERT INTO `activity_logs` VALUES ('39', '1', 'mother.banned', 'Mother account Mother Test 2 banned. 1 accounts marked for emergency transfer.', 'App\\Models\\MotherAccount', '5', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 18:17:03');
INSERT INTO `activity_logs` VALUES ('40', '1', 'account.transferred', 'Account test1@demo.com transferred to mother Mother Test 1', 'App\\Models\\Account', '22', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '{\"mother_account_id\":5}', '{\"mother_account_id\":4}', '2026-02-01 18:17:27');
INSERT INTO `activity_logs` VALUES ('41', '1', 'account.deleted', 'Account test1@demo.com deleted', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', NULL, NULL, '2026-02-01 18:17:47');
INSERT INTO `activity_logs` VALUES ('42', NULL, 'backup.created', 'Database backup created (PHP): backup_2026-02-01_182610.sql', 'App\\Models\\DatabaseBackup', '1', '127.0.0.1', 'Symfony', NULL, NULL, '2026-02-01 18:26:10');


-- Table: admins
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','operator','viewer') NOT NULL DEFAULT 'operator',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admins` VALUES ('1', 'Super Admin', 'admin@example.com', '$2y$12$t8r6IUYqttvKInmQcGOcOecjiUZN0cxvUHHLBcsBY3ePRVjUHGms2', 'super_admin', '1', NULL, '2026-02-01 16:48:27', '2026-02-01 16:48:27');


-- Table: alerts
DROP TABLE IF EXISTS `alerts`;
CREATE TABLE `alerts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('transfer_due','mother_expiring','plan_expiring','emergency_transfer','account_expired') NOT NULL,
  `priority` enum('critical','high','medium','low') NOT NULL DEFAULT 'medium',
  `alertable_type` varchar(255) NOT NULL COMMENT 'Polymorphic: Account or MotherAccount',
  `alertable_id` bigint(20) unsigned NOT NULL,
  `message` text NOT NULL,
  `is_resolved` tinyint(1) NOT NULL DEFAULT 0,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `resolved_by` bigint(20) unsigned DEFAULT NULL,
  `escalated` tinyint(1) NOT NULL DEFAULT 0,
  `escalated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `alerts_resolved_by_foreign` (`resolved_by`),
  KEY `alerts_type_index` (`type`),
  KEY `alerts_priority_index` (`priority`),
  KEY `alerts_is_resolved_index` (`is_resolved`),
  KEY `alerts_alertable_type_alertable_id_index` (`alertable_type`,`alertable_id`),
  CONSTRAINT `alerts_resolved_by_foreign` FOREIGN KEY (`resolved_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `alerts` VALUES ('1', 'emergency_transfer', 'critical', 'App\\Models\\Account', '22', 'EMERGENCY: Account test1@demo.com needs immediate transfer', '1', '2026-02-01 18:17:12', '1', '0', NULL, '2026-02-01 18:17:05', '2026-02-01 18:17:12');
INSERT INTO `alerts` VALUES ('2', 'emergency_transfer', 'critical', 'App\\Models\\Account', '22', 'EMERGENCY: Account test1@demo.com needs immediate transfer', '1', '2026-02-01 18:18:02', '1', '0', NULL, '2026-02-01 18:17:16', '2026-02-01 18:18:02');


-- Table: buyers
DROP TABLE IF EXISTS `buyers`;
CREATE TABLE `buyers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `contact_info` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `buyers_name_index` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- Table: cache
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- Table: cache_locks
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- Table: database_backups
DROP TABLE IF EXISTS `database_backups`;
CREATE TABLE `database_backups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL,
  `size_bytes` bigint(20) unsigned NOT NULL,
  `path` varchar(500) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `database_backups_created_at_index` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `database_backups` VALUES ('1', 'backup_2026-02-01_182610.sql', '37361', '/Users/nicolebautista/Desktop/capcut/storage/backups/backup_2026-02-01_182610.sql', '2026-02-01 18:26:10');


-- Table: failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- Table: job_batches
DROP TABLE IF EXISTS `job_batches`;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- Table: jobs
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- Table: migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO `migrations` VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO `migrations` VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO `migrations` VALUES ('4', '2026_01_31_000001_create_admins_table', '1');
INSERT INTO `migrations` VALUES ('5', '2026_01_31_000002_create_mother_accounts_table', '1');
INSERT INTO `migrations` VALUES ('6', '2026_01_31_000003_create_buyers_table', '1');
INSERT INTO `migrations` VALUES ('7', '2026_01_31_000004_create_accounts_table', '1');
INSERT INTO `migrations` VALUES ('8', '2026_01_31_000005_create_account_buyer_history_table', '1');
INSERT INTO `migrations` VALUES ('9', '2026_01_31_000006_create_account_transfers_table', '1');
INSERT INTO `migrations` VALUES ('10', '2026_01_31_000007_create_account_status_history_table', '1');
INSERT INTO `migrations` VALUES ('11', '2026_01_31_000008_create_alerts_table', '1');
INSERT INTO `migrations` VALUES ('12', '2026_01_31_000009_create_activity_logs_table', '1');
INSERT INTO `migrations` VALUES ('13', '2026_01_31_000010_create_database_backups_table', '1');
INSERT INTO `migrations` VALUES ('14', '2026_01_31_000011_create_settings_table', '1');
INSERT INTO `migrations` VALUES ('15', '2026_01_31_000012_fix_transfer_reason_column', '1');


-- Table: mother_accounts
DROP TABLE IF EXISTS `mother_accounts`;
CREATE TABLE `mother_accounts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `status` enum('active','expiring','expired','archived','banned') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL COMMENT 'Exactly 7 days from creation',
  `banned_at` timestamp NULL DEFAULT NULL,
  `archived_at` timestamp NULL DEFAULT NULL,
  `ban_reason` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mother_accounts_status_index` (`status`),
  KEY `mother_accounts_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- Table: password_reset_tokens
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- Table: sessions
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sessions` VALUES ('38nL2lelOtzlen5jJ4umYV5zUqJZqZSv3V2BRg6C', '1', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSFg5RjBTZENVbVhQWGo4NVIyN1hqQUlLRUd6U09MMzJLNDNJbnJnbyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI5OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYmFja3VwcyI7czo1OiJyb3V0ZSI7czoxMzoiYmFja3Vwcy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', '1769942035');
INSERT INTO `sessions` VALUES ('wTa6NgfUgt84Bk104BKT5mAL1RLPaEwkbT6gc1YI', '1', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWGllVE45OUdIa0cyUXhJeE5aRlFnNHNWUkZRb2U2M2NNSW84NlhMUiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjUyOiJsb2dpbl9hZG1pbl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', '1769941162');


-- Table: settings
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` VALUES ('1', 'expiring_soon_threshold_hours', '24', '2026-02-01 16:48:27', '2026-02-01 16:48:27');
INSERT INTO `settings` VALUES ('2', 'mother_account_lifespan_days', '7', '2026-02-01 16:48:27', '2026-02-01 16:48:27');
INSERT INTO `settings` VALUES ('3', 'max_accounts_per_mother', '30', '2026-02-01 16:48:27', '2026-02-01 16:48:27');
INSERT INTO `settings` VALUES ('4', 'backup_retention_days', '30', '2026-02-01 16:48:27', '2026-02-01 16:48:27');


-- Table: users
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

