-- Upgrade saja: untuk DB baru, impor database/schema.sql (INSERT site_settings sudah lengkap).
-- Pengaturan WhatsApp untuk tombol "Lihat Produk" (Regular / Premium)
INSERT IGNORE INTO `site_settings` (`key`, `value`) VALUES
('whatsapp_phone', ''),
('whatsapp_msg_regular', 'Halo, saya tertarik dengan paket Regular Berjodoh.'),
('whatsapp_msg_premium', 'Halo, saya tertarik dengan paket Premium Berjodoh.');
