CREATE DATABASE IF NOT EXISTS structura_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE structura_db;
CREATE TABLE IF NOT EXISTS inquiries (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL,
 phone VARCHAR(40) NULL,
 subject VARCHAR(120) NULL,
 message TEXT NOT NULL,
 ip_hash CHAR(64) NULL,
 status ENUM('new','in_progress','closed') NOT NULL DEFAULT 'new',
 created_at DATETIME NOT NULL,
 INDEX idx_inquiries_created (created_at),
 INDEX idx_inquiries_status (status)
) ENGINE=InnoDB;
