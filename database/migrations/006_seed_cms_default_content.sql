-- Seed awal CMS agar panel admin langsung berisi contoh konten yang bisa diedit.
-- Jalankan setelah 005_create_cms_contents.sql.

INSERT INTO `cms_contents` (`page_slug`, `content_key`, `selector`, `attr_name`, `content_value`, `is_html`, `is_active`, `sort_order`, `updated_by`, `created_at`, `updated_at`) VALUES
('index.html', 'meta_title', 'title', NULL, 'Berjodoh - Platform Jodoh Terpercaya', 0, 1, 1, 1, NOW(), NOW()),
('index.html', 'hero_subtitle', '.hero-subtitle', NULL, 'PLATFORM JODOH TERPERCAYA', 0, 1, 10, 1, NOW(), NOW()),
('index.html', 'hero_title', '.hero-title', NULL, 'Bertemu yang Tepat, di Waktu yang Tepat', 0, 1, 20, 1, NOW(), NOW()),
('index.html', 'hero_desc', '.hero-description', NULL, 'Platform yang menghubungkanmu dengan sosok yang cocok secara nilai, minat, dan tujuan hidup.', 0, 1, 30, 1, NOW(), NOW()),
('index.html', 'cta_primary', '.cta .btn[href="produk.html"]', NULL, 'Mulai Dari Sini', 0, 1, 40, 1, NOW(), NOW()),
('index.html', 'cta_secondary', '.cta .btn.btn-white-outline[href="tentang.html"]', NULL, 'Mengenal Berjodoh', 0, 1, 50, 1, NOW(), NOW()),
('index.html', 'about_heading', '#about h2', NULL, 'Membantu Anda Menemukan Pasangan yang Tepat, Sevisi, dan Siap Berkomitmen', 0, 1, 60, 1, NOW(), NOW()),
('index.html', 'pricing_heading', '#pricing h2', NULL, 'Paket setiap kebutuhan', 0, 1, 70, 1, NOW(), NOW()),
('index.html', 'faq_heading', '#faq h2', NULL, 'Frequently Asked Questions', 0, 1, 80, 1, NOW(), NOW()),
('index.html', 'contact_heading', '#contact h2', NULL, 'Contact Us', 0, 1, 90, 1, NOW(), NOW()),
('tentang.html', 'meta_title', 'title', NULL, 'Tentang Kami - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('tentang.html', 'header_title', '.header-text h1', NULL, 'Tentang Kami', 0, 1, 10, 1, NOW(), NOW()),
('tentang.html', 'about_tag', '.about-asa-text .about-tag', NULL, 'Tentang Kami', 0, 1, 20, 1, NOW(), NOW()),
('tentang.html', 'about_title', '.about-asa-text h2', NULL, 'Membangun Relasi Serius <br /> dengan Nilai & Tujuan Sejalan', 1, 1, 30, 1, NOW(), NOW()),
('tentang.html', 'about_desc', '.about-asa-text .about-desc', NULL, 'BERJODOH hadir sebagai ruang aman bagi kamu yang ingin melangkah menuju hubungan yang lebih serius.', 0, 1, 40, 1, NOW(), NOW()),
('tentang.html', 'service_heading', '.asa-services-header h2', NULL, 'Apa yang ASA Lakukan untuk Kamu', 0, 1, 50, 1, NOW(), NOW()),
('tentang.html', 'stat_label', '.stat-card span', NULL, 'Koneksi Bermakna', 0, 1, 60, 1, NOW(), NOW()),
('produk.html', 'meta_title', 'title', NULL, 'Produk Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('login.html', 'meta_title', 'title', NULL, 'Login - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('kandidat.php', 'meta_title', 'title', NULL, 'Jelajahi Profil - Berjodoh', 0, 1, 1, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE
  `selector` = VALUES(`selector`),
  `attr_name` = VALUES(`attr_name`),
  `content_value` = VALUES(`content_value`),
  `is_html` = VALUES(`is_html`),
  `is_active` = VALUES(`is_active`),
  `sort_order` = VALUES(`sort_order`),
  `updated_by` = VALUES(`updated_by`),
  `updated_at` = VALUES(`updated_at`);
