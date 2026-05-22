-- ============================================================================
-- FIX MISSING TABLES - Coffee Haven
-- Run this in phpMyAdmin SQL tab
-- ============================================================================

USE aurelia_coffee;

-- Create site_settings table
CREATE TABLE IF NOT EXISTS site_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
('twitter_url', 'https://twitter.com')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);

-- Create newsletter table
CREATE TABLE IF NOT EXISTS newsletter (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create index for faster queries
CREATE INDEX idx_newsletter_status ON newsletter(status);
CREATE INDEX idx_newsletter_email ON newsletter(email);
