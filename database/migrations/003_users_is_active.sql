-- Upgrade saja: untuk DB baru, impor database/schema.sql (kolom is_active sudah ada di CREATE users).
-- Akun aktif: 0 = tidak bisa login, tidak tampil di Jelajahi Profil
ALTER TABLE `users`
  ADD COLUMN `is_active` tinyint(1) NOT NULL DEFAULT 1 AFTER `jelajahi_allowed`;
