-- Migration Script untuk Database yang Sudah Ada
-- Gunakan script ini jika database sudah ada dan perlu update struktur

USE `infodepok`;

-- Cek dan tambahkan kolom jika belum ada
-- Untuk tabel complaints
ALTER TABLE `complaints` 
  MODIFY COLUMN `status` enum('baru','diproses','selesai') NOT NULL DEFAULT 'baru';

-- Pastikan index ada untuk performa
ALTER TABLE `complaints` 
  ADD INDEX IF NOT EXISTS `idx_status` (`status`),
  ADD INDEX IF NOT EXISTS `idx_created_at` (`created_at`);

ALTER TABLE `articles` 
  ADD INDEX IF NOT EXISTS `idx_status` (`status`),
  ADD INDEX IF NOT EXISTS `idx_category_id` (`category_id`);

ALTER TABLE `categories` 
  ADD INDEX IF NOT EXISTS `idx_parent_id` (`parent_id`);

ALTER TABLE `banners` 
  ADD INDEX IF NOT EXISTS `idx_is_active` (`is_active`),
  ADD INDEX IF NOT EXISTS `idx_sort_order` (`sort_order`);

-- Update existing data jika diperlukan
-- Pastikan semua complaint memiliki status yang valid
UPDATE `complaints` SET `status` = 'baru' WHERE `status` NOT IN ('baru', 'diproses', 'selesai');
