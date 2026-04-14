-- Seed starter CMS untuk halaman artikel.
-- Jalankan setelah 005_create_cms_contents.sql.

INSERT INTO `cms_contents` (`page_slug`, `content_key`, `selector`, `attr_name`, `content_value`, `is_html`, `is_active`, `sort_order`, `updated_by`, `created_at`, `updated_at`) VALUES
('artikel.html', 'meta_title', 'title', NULL, 'Artikel Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('artikel.html', 'hero_title', '.home .text h3', NULL, 'Hal-hal yang Wajib <span> Ditanyakan Saat Pertemuan Pertama! </span>', 1, 1, 10, 1, NOW(), NOW()),
('artikel.html', 'hero_desc', '.home .text p', NULL, 'Pertemuan pertama adalah kesempatan emas. Bukan untuk basa-basi panjang, tapi untuk mengetahui apakah hubungan ini layak dilanjutkan.', 0, 1, 20, 1, NOW(), NOW()),
('artikel.html', 'hero_cta', '.home .text .btn', NULL, 'Baca Selengkapnya', 0, 1, 30, 1, NOW(), NOW()),
('artikel.html', 'section_title', '.title .title-text h2', NULL, 'Kenali Mau Kamu', 0, 1, 40, 1, NOW(), NOW()),
('artikel.html', 'section_subtitle', '.title .title-text .subtitle', NULL, 'Biar Hatimu Nggak Mudah Tersesat', 0, 1, 50, 1, NOW(), NOW()),
('artikel.html', 'filter_all', '.post-filter .filter-item[data-filter="all"]', NULL, 'All', 0, 1, 60, 1, NOW(), NOW()),
('artikel.html', 'post1_title', '.post-box:nth-of-type(1) .post-title', NULL, 'Menikmati Hidup Sebagai Single: Bukan Nunggu, Tapi Bertumbuh', 0, 1, 70, 1, NOW(), NOW()),
('artikel.html', 'post2_title', '.post-box:nth-of-type(2) .post-title', NULL, 'Jangan Mulai Dengan "Hai", Langsung Tenggelam!', 0, 1, 80, 1, NOW(), NOW()),
('artikel.html', 'post3_title', '.post-box:nth-of-type(3) .post-title', NULL, 'Berhenti Menganggap Hubungan Sebagai Tujuan Akhir', 0, 1, 90, 1, NOW(), NOW()),
('artikel.html', 'post4_title', '.post-box:nth-of-type(4) .post-title', NULL, 'Kamu Tidak Harus Sempurna Untuk Dicintai.', 0, 1, 100, 1, NOW(), NOW()),
('artikel.html', 'post5_title', '.post-box:nth-of-type(5) .post-title', NULL, 'Jangan Menyimpan Emosi Terlalu Lama', 0, 1, 110, 1, NOW(), NOW()),
('artikel.html', 'post6_title', '.post-box:nth-of-type(6) .post-title', NULL, 'Siap Menikah Itu Bukan Cuma Siap Sayang, Tapi Siap Bertanggung Jawab', 0, 1, 120, 1, NOW(), NOW()),
('artikel_isi_1.html', 'meta_title', 'title', NULL, 'Artikel - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('artikel_isi_1.html', 'article_title', '.content .text h3', NULL, 'Hal-hal yang Wajib Ditanyakan Saat Pertemuan Pertama!', 0, 1, 10, 1, NOW(), NOW()),
('artikel_isi_1.html', 'article_meta', '.content .text p', NULL, '- 21 Agustus 2025 in Dating Tips', 0, 1, 20, 1, NOW(), NOW()),
('artikel_isi_1.html', 'article_heading1', '.content .description h2:nth-of-type(1)', NULL, 'Biar nggak buang waktu sama orang yang nggak sejalan.', 0, 1, 30, 1, NOW(), NOW()),
('artikel_isi_1.html', 'article_heading2', '.content .description h2:nth-of-type(2)', NULL, 'Di bawah ini adalah beberapa hal yang penting banget ditanyakan (atau diamati) saat first meet.', 0, 1, 40, 1, NOW(), NOW()),
('artikel_isi_1.html', 'article_heading3', '.content .description h2:nth-of-type(3)', NULL, '1. Visi Pernikahan: Apa Tujuannya Menikah?', 0, 1, 50, 1, NOW(), NOW()),
('artikel_isi_1.html', 'article_heading4', '.content .description h2:nth-of-type(4)', NULL, '2. Apa yang Dia Cari dari Pasangan?', 0, 1, 60, 1, NOW(), NOW()),
('artikel_isi_2.html', 'meta_title', 'title', NULL, 'Artikel - Berjodoh', 0, 1, 1, 1, NOW(), NOW()),
('artikel_isi_2.html', 'article_title', '.content .text h3', NULL, 'Menikmati Hidup Sebagai Single: Bukan Nunggu, Tapi Bertumbuh', 0, 1, 10, 1, NOW(), NOW()),
('artikel_isi_2.html', 'article_meta', '.content .text p', NULL, '- 12 February 2025 in Single Life', 0, 1, 20, 1, NOW(), NOW()),
('artikel_isi_2.html', 'article_heading1', '.content .description h2:nth-of-type(1)', NULL, 'Single itu Status, Bukan Masalah', 0, 1, 30, 1, NOW(), NOW()),
('artikel_isi_2.html', 'article_heading2', '.content .description h2:nth-of-type(2)', NULL, 'Berhenti Menunggu, Mulai Mengisi', 0, 1, 40, 1, NOW(), NOW()),
('artikel_isi_2.html', 'article_heading3', '.content .description h2:nth-of-type(3)', NULL, 'Mengenal Diri Sendiri Lebih Dalam', 0, 1, 50, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE
  `selector` = VALUES(`selector`),
  `attr_name` = VALUES(`attr_name`),
  `content_value` = VALUES(`content_value`),
  `is_html` = VALUES(`is_html`),
  `is_active` = VALUES(`is_active`),
  `sort_order` = VALUES(`sort_order`),
  `updated_by` = VALUES(`updated_by`),
  `updated_at` = VALUES(`updated_at`);
