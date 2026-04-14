-- Contoh halaman baru berbasis CMS dynamic page (cms.php?page=promo-ramadhan).
-- Jalankan setelah 005_create_cms_contents.sql.

INSERT INTO `cms_contents` (`page_slug`, `content_key`, `selector`, `attr_name`, `content_value`, `is_html`, `is_active`, `sort_order`, `updated_by`, `created_at`, `updated_at`) VALUES
('promo-ramadhan.html', 'meta_title', 'title', NULL, 'Promo Ramadhan - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('promo-ramadhan.html', 'hero_title', '#cms-root h1', NULL, 'Promo Ramadhan Berjodoh', 0, 1, 10, 1, NOW(), NOW()),
('promo-ramadhan.html', 'hero_desc', '#cms-root p', NULL, 'Temukan pasangan sevisi dengan penawaran spesial bulan ini.', 0, 1, 20, 1, NOW(), NOW()),
('promo-ramadhan.html', 'component_banner', '#cms-components', '__append_html', '<section class="p-4 rounded-4" style="background:#fff3f5;border:1px solid #f0c6cc"><h2 class="h5 mb-2">Paket Promo</h2><p class="mb-0">Diskon 20% untuk pendaftaran bulan ini.</p></section>', 1, 1, 30, 1, NOW(), NOW()),
('promo-ramadhan.html', 'component_cta', '#cms-components', '__append_html', '<section class="mt-3"><a class="btn btn-primary" href="produk.html">Lihat Paket</a></section>', 1, 1, 40, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE
  `selector` = VALUES(`selector`),
  `attr_name` = VALUES(`attr_name`),
  `content_value` = VALUES(`content_value`),
  `is_html` = VALUES(`is_html`),
  `is_active` = VALUES(`is_active`),
  `sort_order` = VALUES(`sort_order`),
  `updated_by` = VALUES(`updated_by`),
  `updated_at` = VALUES(`updated_at`);
