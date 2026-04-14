-- Menyimpan konten teks/atribut per halaman untuk CMS admin.

CREATE TABLE IF NOT EXISTS `cms_contents` (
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
