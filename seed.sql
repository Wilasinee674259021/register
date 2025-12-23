-- seed.sql: create reference tables and sample rows for run_event

-- Ensure using the correct database
-- Replace `run_event` with your DB name if different
CREATE DATABASE IF NOT EXISTS `run_event` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `run_event`;

-- shipping_option table
CREATE TABLE IF NOT EXISTS shipping_option (
  shipping_id INT PRIMARY KEY,
  shipping_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO shipping_option (shipping_id, shipping_name) VALUES
(1, 'EMS'),
(2, 'รับหน้างาน')
ON DUPLICATE KEY UPDATE shipping_name = VALUES(shipping_name);

-- category table
CREATE TABLE IF NOT EXISTS category (
  category_id INT PRIMARY KEY,
  category_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO category (category_id, category_name) VALUES
(1, 'Mini Marathon'),
(2, 'Half Marathon')
ON DUPLICATE KEY UPDATE category_name = VALUES(category_name);
