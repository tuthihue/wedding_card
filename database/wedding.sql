CREATE DATABASE IF NOT EXISTS wedding_bich CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wedding_bich;

CREATE TABLE IF NOT EXISTS wishes (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nickname VARCHAR(40) NOT NULL,
  message VARCHAR(500) NOT NULL,
  status ENUM('visible','hidden') NOT NULL DEFAULT 'visible',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_wishes_status_created (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
