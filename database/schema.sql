-- ASA Berjodoh — skema MySQL lengkap untuk inisialisasi database pertama.
-- Impor file ini saja (phpMyAdmin atau mysql CLI). Isinya sudah mencakup perubahan dari
-- database/migrations/001 s.d. 004 (jelajahi_allowed, site_settings WhatsApp, is_active, tabel password_resets).
-- Folder migrations/ tetap berguna untuk men-upgrade database yang masih memakai skema lama.
--
-- Demo: demo@asa.local / password — langganan aktif; Jelajahi Profil butuh jelajahi_allowed=1 (set admin via API / DB).

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `profile_likes`;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `subscriptions`;
DROP TABLE IF EXISTS `matching_preferences`;
DROP TABLE IF EXISTS `profiles`;
DROP TABLE IF EXISTS `site_settings`;
DROP TABLE IF EXISTS `cms_contents`;
DROP TABLE IF EXISTS `password_resets`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `jelajahi_allowed` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Izin admin: lihat kandidat di Jelajahi Profil',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0 = login diblokir, disembunyikan dari Jelajahi',
  `email_verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_resets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `otp_hash` varchar(255) DEFAULT NULL,
  `otp_expires_at` datetime DEFAULT NULL,
  `reset_token_hash` varchar(255) DEFAULT NULL,
  `reset_expires_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `password_resets_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `profiles` (
  `user_id` bigint unsigned NOT NULL,
  `headline` varchar(255) DEFAULT NULL,
  `bio` text,
  `birth_date` date DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `religion_code` varchar(32) DEFAULT NULL,
  `city_slug` varchar(64) DEFAULT NULL,
  `location_label` varchar(255) DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `photo_url` varchar(512) DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `company` varchar(255) DEFAULT NULL,
  `phone` varchar(64) DEFAULT NULL,
  `website` varchar(512) DEFAULT NULL,
  `interests_json` text,
  `looking_for_json` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `matching_preferences` (
  `user_id` bigint unsigned NOT NULL,
  `interested_in` varchar(32) DEFAULT NULL,
  `platform_goal` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `matching_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `subscriptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `status` enum('active','expired','cancelled','pending') NOT NULL DEFAULT 'pending',
  `ends_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subscriptions_user_id_foreign` (`user_id`),
  CONSTRAINT `subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `site_settings` (
  `key` varchar(64) NOT NULL,
  `value` text,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_contents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `page_slug` varchar(120) NOT NULL,
  `content_key` varchar(120) NOT NULL,
  `selector` varchar(255) NOT NULL,
  `attr_name` varchar(64) DEFAULT NULL,
  `content_value` longtext NOT NULL,
  `is_html` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int NOT NULL DEFAULT 0,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cms_contents_page_key_unique` (`page_slug`,`content_key`),
  KEY `cms_contents_page_slug_idx` (`page_slug`),
  KEY `cms_contents_updated_by_idx` (`updated_by`),
  CONSTRAINT `cms_contents_updated_by_fk` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `profile_likes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `liker_user_id` bigint unsigned NOT NULL,
  `liked_user_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `profile_likes_unique` (`liker_user_id`,`liked_user_id`),
  KEY `profile_likes_liked_user_id_foreign` (`liked_user_id`),
  CONSTRAINT `profile_likes_liker_user_id_foreign` FOREIGN KEY (`liker_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `profile_likes_liked_user_id_foreign` FOREIGN KEY (`liked_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- bcrypt "password" (Laravel-style demo hash)
INSERT INTO `site_settings` (`key`, `value`) VALUES
('jelajahi_profil_enabled', '1'),
('jelajahi_profil_message', 'Fitur Jelajahi Profil sedang tidak tersedia.'),
('whatsapp_phone', ''),
('whatsapp_msg_regular', 'Halo, saya tertarik dengan paket Regular Berjodoh.'),
('whatsapp_msg_premium', 'Halo, saya tertarik dengan paket Premium Berjodoh.');

INSERT INTO `users` (`id`, `email`, `password`, `name`, `username`, `role`, `jelajahi_allowed`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'admin@asa.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin ASA', 'admin_asa', 'admin', 1, 1, NOW(), NOW()),
(2, 'demo@asa.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Demo Member', 'demo_user', 'user', 0, 1, NOW(), NOW()),
(3, 'zakie@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Zakie', 'zakie', 'user', 0, 1, NOW(), NOW()),
(4, 'annisa@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Annisa', 'annisa', 'user', 0, 1, NOW(), NOW()),
(5, 'dimas@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Dimas', 'dimas', 'user', 0, 1, NOW(), NOW());

INSERT INTO `profiles` (`user_id`, `headline`, `bio`, `birth_date`, `gender`, `religion_code`, `city_slug`, `location_label`, `occupation`, `photo_url`, `is_public`, `interests_json`, `looking_for_json`, `created_at`, `updated_at`) VALUES
(1, 'Tim ASA', 'Admin', NULL, 'male', 'muslim', 'jakarta', 'Jakarta', 'Platform', NULL, 0, '[]', '[]', NOW(), NOW()),
(2, 'Product Designer', 'Suka kopi dan hiking.', '1995-05-03', 'female', 'muslim', 'jakarta', 'Jakarta', 'Product Designer', 'assets/images/kandidat/gambar4.jpg', 1,
 '["🎵 Concerts","🏛 Museums & galleries","☕ Coffee","⛰ Hiking trips"]',
 '["🔍 A long-term relationship","A life partner","Empathy","Humor"]', NOW(), NOW()),
(3, 'Psychiatric Specialist', 'Profesional kesehatan mental.', '1990-01-15', 'male', 'muslim', 'tangerang', 'Tangerang, Banten', 'Psychiatric Specialist', 'assets/images/kandidat/gambar4.jpg', 1,
 '["🎵 Concerts","🏛 Museums & galleries","☕ Coffee","⛰ Hiking trips"]',
 '["🔍 A long-term relationship","A life partner","Empathy","Humor","Humility"]', NOW(), NOW()),
(4, 'Mental Specialist', 'Fokus pada kesejahteraan pasien.', '1992-07-22', 'female', 'christian', 'jakarta', 'Jakarta', 'Mental Specialist', 'assets/images/kandidat/gambar7.jpg', 1,
 '["📚 Reading","🎨 Art","🧘 Yoga"]',
 '["Hubungan serius","Komunikasi terbuka"]', NOW(), NOW()),
(5, 'Mental Specialist', 'Senang diskusi dan musik.', '1988-11-30', 'male', 'muslim', 'tangerang', 'Tangerang, Banten', 'Mental Specialist', 'assets/images/kandidat/gambar5.jpg', 1,
 '["🎵 Concerts","☕ Coffee"]',
 '["Pasangan hidup","Keluarga"]', NOW(), NOW());

INSERT INTO `matching_preferences` (`user_id`, `interested_in`, `platform_goal`, `created_at`, `updated_at`) VALUES
(2, 'Pria', 'Mencari pasangan serius', NOW(), NOW()),
(3, 'Wanita', 'Mencari pasangan serius', NOW(), NOW()),
(4, 'Pria', 'Menjalin perkenalan sehat', NOW(), NOW()),
(5, 'Wanita', 'Mencari teman sefrekuensi', NOW(), NOW());

INSERT INTO `subscriptions` (`user_id`, `status`, `ends_at`, `created_at`, `updated_at`) VALUES
(2, 'active', DATE_ADD(NOW(), INTERVAL 365 DAY), NOW(), NOW());
