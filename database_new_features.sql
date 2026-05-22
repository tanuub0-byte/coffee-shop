-- ============================================
-- Coffee Heaven - New Features Database Schema
-- ============================================
-- Features: Review System & Invoice System
-- Date: 2026-03-08
-- ============================================

-- 1. REVIEWS TABLE
-- Stores user reviews for products
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `rating` TINYINT NOT NULL CHECK (rating >= 1 AND rating <= 5),
  `review_text` TEXT NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_user_product_review` (`user_id`, `product_id`),
  INDEX `idx_product` (`product_id`),
  INDEX `idx_user` (`user_id`),
  INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Note: Invoice functionality uses existing 'orders' and 'order_items' tables
-- No additional tables needed for invoice feature

-- ============================================
-- END OF SCHEMA
-- ============================================
