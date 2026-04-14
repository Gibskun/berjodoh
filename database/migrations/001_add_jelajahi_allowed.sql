-- Upgrade saja: untuk DB baru, impor database/schema.sql (sudah berisi kolom ini).
-- Jalankan sekali pada database yang sudah ada (setelah impor schema lama).
-- Menambah izin admin untuk melihat kandidat di Jelajahi Profil.

ALTER TABLE `users`
  ADD COLUMN `jelajahi_allowed` tinyint(1) NOT NULL DEFAULT 0
  COMMENT 'Izin admin: lihat kandidat di Jelajahi Profil'
  AFTER `role`;
