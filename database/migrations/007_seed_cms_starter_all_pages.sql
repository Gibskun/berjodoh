-- Seed starter CMS untuk semua halaman utama.
-- Jalankan setelah 005_create_cms_contents.sql.

INSERT INTO `cms_contents` (`page_slug`, `content_key`, `selector`, `attr_name`, `content_value`, `is_html`, `is_active`, `sort_order`, `updated_by`, `created_at`, `updated_at`) VALUES
('index_after_login.html', 'meta_title', 'title', NULL, 'Beranda - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('artikel.html', 'meta_title', 'title', NULL, 'Artikel Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('artikel_isi_1.html', 'meta_title', 'title', NULL, 'Artikel - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('artikel_isi_2.html', 'meta_title', 'title', NULL, 'Artikel - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('login.html', 'meta_title', 'title', NULL, 'Login - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('profil.html', 'meta_title', 'title', NULL, 'Profil - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('kandidat.html', 'meta_title', 'title', NULL, 'Jelajahi Profil - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('kandidat.php', 'meta_title', 'title', NULL, 'Jelajahi Profil - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('produk.html', 'meta_title', 'title', NULL, 'Produk Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('tentang.html', 'footer_about_title', 'footer h3.mb-3', NULL, 'Tentang Berjodoh', 0, 1, 1000, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE
  `selector` = VALUES(`selector`),
  `content_value` = VALUES(`content_value`),
  `is_html` = VALUES(`is_html`),
  `is_active` = VALUES(`is_active`),
  `sort_order` = VALUES(`sort_order`),
  `updated_by` = VALUES(`updated_by`),
  `updated_at` = VALUES(`updated_at`);
