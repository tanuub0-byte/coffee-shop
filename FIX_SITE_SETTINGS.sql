DROP TABLE IF EXISTS site_settings;

CREATE TABLE site_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name', 'AURÉLIA COFFEE LOUNGE'),
('site_email', 'admin@aureliacoffee.com'),
('admin_email', 'admin@aureliacoffee.com'),
('site_phone', '+91 1234567890'),
('site_address', 'Mumbai, India'),
('currency', '₹'),
('tax_rate', '18'),
('shipping_charge', '50'),
('facebook_url', 'https://facebook.com'),
('instagram_url', 'https://instagram.com'),
('twitter_url', 'https://twitter.com');

SELECT 'SUCCESS: site_settings table created' AS Status;
