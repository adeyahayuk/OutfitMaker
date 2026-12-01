-- ==========================================================
-- Database: outfitmaker
-- Deskripsi: Skema database untuk aplikasi OutfitMaker
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `outfitmaker`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `outfitmaker`;

-- ----------------------------------------------------------
-- 1. Tabel users
-- Menyimpan data akun pengguna
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 2. Tabel clothes
-- Menyimpan koleksi pakaian pribadi milik masing-masing user
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `clothes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `category` ENUM('Atasan', 'Bawahan', 'Sepatu', 'Aksesori') NOT NULL,
  `sub_category` VARCHAR(80) NOT NULL,
  `color_hex` VARCHAR(20) NOT NULL,
  `color_name` VARCHAR(60) NOT NULL,
  `notes` TEXT DEFAULT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_clothes_user_category` (`user_id`, `category`),
  CONSTRAINT `fk_clothes_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 3. Tabel outfits
-- Menyimpan informasi utama outfit yang dibuat user
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `outfits` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `occasion` ENUM('Kuliah', 'Hangout', 'Formal', 'Olahraga', 'Sehari-hari') NOT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_outfits_user_occasion` (`user_id`, `occasion`),
  CONSTRAINT `fk_outfits_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 4. Tabel outfit_items
-- Tabel penghubung antara outfits dan clothes
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `outfit_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `outfit_id` INT UNSIGNED NOT NULL,
  `clothes_id` INT UNSIGNED NOT NULL,
  `slot_type` ENUM('Atasan', 'Bawahan', 'Sepatu', 'Aksesori') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_outfit_clothes` (`outfit_id`, `clothes_id`),
  KEY `idx_outfit_items_clothes` (`clothes_id`),
  CONSTRAINT `fk_outfit_items_outfit`
    FOREIGN KEY (`outfit_id`) REFERENCES `outfits` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_outfit_items_clothes`
    FOREIGN KEY (`clothes_id`) REFERENCES `clothes` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
