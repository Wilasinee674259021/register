-- migrate_add_shipping_name.sql
-- Adds shipping_name column to shipping_option if missing and seeds default values

USE `run_event`;

-- 1) Add column if not exists (works on MySQL 8+ / MariaDB modern versions)
ALTER TABLE `shipping_option` ADD COLUMN IF NOT EXISTS `shipping_name` VARCHAR(100) DEFAULT NULL;

-- 2) Populate shipping_name from existing `type` column when available
UPDATE `shipping_option`
SET `shipping_name` = TRIM(`type`)
WHERE (`shipping_name` IS NULL OR `shipping_name` = '') AND (`type` IS NOT NULL AND TRIM(`type`) <> '');

-- 3) Ensure there are default options (id 1 = EMS, id 2 = รับหน้างาน)
INSERT INTO `shipping_option` (`shipping_id`, `type`, `cost`, `detail`, `shipping_name`)
SELECT 1, 'EMS', 0, '', 'EMS' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `shipping_option` WHERE `shipping_id` = 1);

INSERT INTO `shipping_option` (`shipping_id`, `type`, `cost`, `detail`, `shipping_name`)
SELECT 2, 'รับหน้างาน', 0, '', 'รับหน้างาน' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `shipping_option` WHERE `shipping_id` = 2);

-- 4) As a safety, set a non-null default if needed
UPDATE `shipping_option` SET `shipping_name` = 'Unknown' WHERE `shipping_name` IS NULL OR TRIM(`shipping_name`) = '';