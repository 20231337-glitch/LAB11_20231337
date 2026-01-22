-- ==============================
-- LAB 11 - Topic 1: Categories
-- database.sql
-- ==============================

CREATE DATABASE IF NOT EXISTS $DbName
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE $DbName;

DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL,
  status TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_slug (slug),
  KEY idx_categories_name (name),
  KEY idx_categories_status (status)
) ENGINE=InnoDB;

-- Seed >= 5 rows
INSERT INTO categories (name, slug, status) VALUES
(N'Áo thun',        'ao-thun',        1),
(N'Áo sơ mi',       'ao-so-mi',       1),
(N'Quần jean',      'quan-jean',      1),
(N'Váy',            'vay',            1),
(N'Phụ kiện',       'phu-kien',       1),
(N'Giày dép',       'giay-dep',       0);