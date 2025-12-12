-- Migration: create_sponsors_table.sql
-- Usage: run this in your MySQL console or via phpMyAdmin while connected to the `techflow` database.
-- Example: mysql -u root -p techflow < create_sponsors_table.sql

-- Table: sponsors
-- Stores sponsor records (financial, material or service contributions)

CREATE TABLE IF NOT EXISTS `sponsors` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(191) NOT NULL,
  `email` VARCHAR(191) DEFAULT NULL,
  `phone` VARCHAR(32) DEFAULT NULL,
  `type` ENUM('financiere','materielle','service','mixte') NOT NULL DEFAULT 'financiere',
  `value` DECIMAL(12,2) DEFAULT NULL COMMENT 'Monétaire (TND) — si applicable',
  `start_date` DATE DEFAULT NULL,
  `end_date` DATE DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_sponsors_name` (`name`),
  INDEX `idx_sponsors_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional sample data (uncomment to insert):
-- INSERT INTO `sponsors` (`name`,`email`,`phone`,`type`,`value`,`start_date`,`end_date`,`notes`) VALUES
-- ('Société Alpha','contact@alpha.tn','12345678','financiere',5000.00,'2025-01-01','2025-12-31','Soutien financier annuel'),
-- ('Entreprise Beta','hello@beta.tn','23456789','materielle',NULL,'2025-04-01','2025-04-30','Fourniture de matériel'),
-- ('Association Gamma','info@gamma.tn','34567890','mixte',1200.00,'2025-03-01','2025-09-01','Mixte: don + participation') ;

-- Notes:
-- - Adjust table name or columns to match your app conventions.
-- - If you already have a `sponsors` table, review columns before running.
-- - To rollback, run: DROP TABLE IF EXISTS `sponsors`;
