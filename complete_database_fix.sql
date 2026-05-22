-- ============================================================================
-- COMPLETE DATABASE FIX - Coffee Haven
-- Run in phpMyAdmin SQL tab
-- ============================================================================

USE aurelia_coffee;

-- Drop tables if exist (for clean install)
DROP TABLE IF EXISTS newsletter;
DROP TABLE IF EXISTS site_settings;

-- ============================================================================
-- CREATE site_settings TABLE
-- ============================================================================
CREATE TABLE site_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default settings
INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name', 'AURÉLIA COFFEE LOUNGE'),
('site_email', 'admin@aureliacoffee.com'),
('site_phone', '+91 1234567890'),
('site_address', 'Mumbai, India'),
('currency', '₹'),
('tax_rate', '18'),
('shipping_charge', '50'),
('facebook_url', 'https://facebook.com'),
('instagram_url', 'https://instagram.com'),
('twitter_url', 'https://twitter.com');

-- ============================================================================
-- CREATE newsletter TABLE
-- ============================================================================
CREATE TABLE newsletter (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- VERIFY ORDERS TABLE HAS shipping_address COLUMN
-- ============================================================================
-- This column should already exist in orders table
-- If not, add it:
-- ALTER TABLE orders ADD COLUMN shipping_address TEXT AFTER order_status;

-- ============================================================================
-- VERIFICATION QUERIES
-- ============================================================================
SELECT 'site_settings table created' AS status;
SELECT COUNT(*) AS settings_count FROM site_settings;

SELECT 'newsletter table created' AS status;
SELECT COUNT(*) AS newsletter_count FROM newsletter;

SELECT 'Database setup complete!' AS message;
