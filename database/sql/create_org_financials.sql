-- ============================================
-- OrgSync+ Finance Table Creation
-- Run this SQL in phpMyAdmin or MySQL CLI
-- ============================================

-- Create org_financials table if it doesn't exist
CREATE TABLE IF NOT EXISTS `org_financials` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `orgs_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expense` decimal(12,2) NOT NULL DEFAULT 0.00,
  `profit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_money` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `org_financials_orgs_id_index` (`orgs_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional: Add foreign key if your organizations table uses string IDs
-- ALTER TABLE `org_financials` 
-- ADD CONSTRAINT `org_financials_orgs_id_foreign` 
-- FOREIGN KEY (`orgs_id`) REFERENCES `organizations`(`orgs_id`) ON DELETE CASCADE;

-- ============================================
-- Verify the table was created
-- ============================================
DESCRIBE `org_financials`;
