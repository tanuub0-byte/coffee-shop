-- ========================================
-- WISHLIST TABLE INSTALLATION
-- ========================================
-- Database: aurelia_coffee
-- Purpose: Create wishlist table for user favorite products
-- Auto-created by system if missing
-- ========================================

-- Drop table if exists (use with caution in production)
-- DROP TABLE IF EXISTS wishlist;

-- Create wishlist table
CREATE TABLE IF NOT EXISTS wishlist (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Prevent duplicate entries
    UNIQUE KEY unique_user_product (user_id, product_id),
    
    -- Foreign key constraints for data integrity
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    
    -- Indexes for performance
    INDEX idx_user_id (user_id),
    INDEX idx_product_id (product_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- VERIFICATION QUERIES
-- ========================================

-- Check if table exists
-- SHOW TABLES LIKE 'wishlist';

-- View table structure
-- DESCRIBE wishlist;

-- Count wishlist entries
-- SELECT COUNT(*) as total_wishlist_items FROM wishlist;

-- View wishlist with user and product details
-- SELECT w.*, u.username, p.name as product_name 
-- FROM wishlist w
-- JOIN users u ON w.user_id = u.id
-- JOIN products p ON w.product_id = p.id
-- ORDER BY w.created_at DESC;

-- ========================================
-- NOTES
-- ========================================
-- 1. Table is auto-created by wishlist.php if missing
-- 2. UNIQUE constraint prevents duplicate wishlist entries
-- 3. CASCADE delete removes wishlist items when user/product deleted
-- 4. All queries use prepared statements (SQL injection safe)
-- 5. No manual installation required - system handles it automatically
-- ========================================
