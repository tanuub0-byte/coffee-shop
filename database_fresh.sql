-- ============================================================================
-- AURÉLIA COFFEE LOUNGE - Fresh Database with Admin & User
-- ============================================================================
-- Created: 2026
-- Description: Complete database setup with sample admin and user accounts
-- ============================================================================

-- Drop database if exists and create fresh
DROP DATABASE IF EXISTS aurelia_coffee;
CREATE DATABASE aurelia_coffee CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aurelia_coffee;

-- ============================================================================
-- TABLE: users
-- Description: Stores all user accounts (admin and regular users)
-- ============================================================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL COMMENT 'Hashed with bcrypt',
    phone VARCHAR(20),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: categories
-- Description: Product categories
-- ============================================================================
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: products
-- Description: All coffee products and merchandise
-- ============================================================================
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2) DEFAULT NULL,
    stock_quantity INT DEFAULT 0,
    category_id INT,
    featured ENUM('yes', 'no') DEFAULT 'no',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_featured (featured),
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: product_images
-- Description: Product image gallery
-- ============================================================================
CREATE TABLE product_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product (product_id),
    INDEX idx_primary (is_primary)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: cart
-- Description: Shopping cart items
-- ============================================================================
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: orders
-- Description: Customer orders
-- ============================================================================
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (order_status),
    INDEX idx_payment (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: order_items
-- Description: Individual items in each order
-- ============================================================================
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order (order_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: reviews
-- Description: Product reviews and ratings
-- ============================================================================
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT,
    review_image VARCHAR(255),
    status ENUM('approved', 'pending') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product (product_id),
    INDEX idx_status (status),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: coupons
-- Description: Discount coupons
-- ============================================================================
CREATE TABLE coupons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    discount_percent INT NOT NULL,
    expiry_date DATE,
    usage_limit INT DEFAULT NULL,
    times_used INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_code (code),
    INDEX idx_expiry (expiry_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: newsletter
-- Description: Newsletter subscribers
-- ============================================================================
CREATE TABLE newsletter (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: settings
-- Description: Site configuration settings
-- ============================================================================
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- INSERT DEFAULT DATA
-- ============================================================================

-- ============================================================================
-- INSERT: Admin and User Accounts
-- Password for all accounts: admin123 (hashed with bcrypt)
-- ============================================================================

INSERT INTO users (name, email, password, phone, role) VALUES 
-- ADMIN ACCOUNT
('Admin User', 'admin@aureliacoffee.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1-555-0001', 'admin'),

-- REGULAR USER ACCOUNTS (for testing)
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1-555-0101', 'user'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1-555-0102', 'user'),
('Mike Johnson', 'mike@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1-555-0103', 'user'),
('Sarah Williams', 'sarah@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1-555-0104', 'user');

-- ============================================================================
-- INSERT: Categories
-- ============================================================================

INSERT INTO categories (name, description) VALUES 
('Espresso', 'Rich and bold espresso-based drinks'),
('Cold Brew', 'Smooth cold-brewed coffee beverages'),
('Specialty Coffee', 'Unique and premium coffee creations'),
('Coffee Beans', 'Premium whole bean coffee for home brewing'),
('Merchandise', 'AURÉLIA branded products and accessories'),
('Pastries', 'Fresh baked goods and desserts');

-- ============================================================================
-- INSERT: Products
-- ============================================================================

INSERT INTO products (name, description, price, discount_price, stock_quantity, category_id, featured) VALUES 
-- Espresso Category
('Signature Espresso', 'Rich and bold espresso crafted from premium Arabica beans sourced from Colombia. Perfect balance of sweetness and intensity.', 4.50, 3.99, 100, 1, 'yes'),
('Vanilla Latte', 'Smooth espresso with steamed milk and vanilla syrup. Topped with a delicate foam art.', 5.50, NULL, 80, 1, 'yes'),
('Caramel Macchiato', 'Espresso with vanilla, steamed milk, and caramel drizzle. A sweet and indulgent treat.', 6.00, 5.50, 90, 1, 'yes'),
('Cappuccino', 'Classic Italian coffee with equal parts espresso, steamed milk, and foam.', 4.75, NULL, 95, 1, 'no'),
('Americano', 'Bold espresso diluted with hot water for a smooth, rich flavor.', 3.50, NULL, 120, 1, 'no'),

-- Cold Brew Category
('Iced Cold Brew', 'Smooth cold brew steeped for 24 hours. Naturally sweet with low acidity.', 5.00, NULL, 120, 2, 'yes'),
('Nitro Cold Brew', 'Cold brew infused with nitrogen for a creamy, cascading texture.', 6.50, NULL, 60, 2, 'yes'),
('Vanilla Sweet Cream Cold Brew', 'Cold brew topped with house-made vanilla sweet cream.', 5.75, 5.25, 85, 2, 'no'),
('Salted Caramel Cold Brew', 'Cold brew with salted caramel syrup and cream.', 6.00, NULL, 75, 2, 'no'),

-- Specialty Coffee Category
('Mocha Frappuccino', 'Blended coffee with chocolate, milk, and whipped cream.', 6.50, NULL, 70, 3, 'no'),
('White Chocolate Mocha', 'Espresso with white chocolate sauce and steamed milk.', 6.25, 5.75, 65, 3, 'no'),
('Pumpkin Spice Latte', 'Seasonal favorite with pumpkin, cinnamon, and nutmeg.', 6.00, NULL, 50, 3, 'yes'),
('Honey Lavender Latte', 'Unique blend of espresso, honey, and lavender syrup.', 6.50, NULL, 45, 3, 'no'),

-- Coffee Beans Category
('Ethiopian Single Origin', 'Premium Ethiopian coffee beans with floral and fruity notes. Light roast.', 18.99, 16.99, 50, 4, 'yes'),
('Colombian Reserve', 'Rich Colombian beans with chocolate and caramel undertones. Medium roast.', 16.99, NULL, 45, 4, 'no'),
('Italian Dark Roast', 'Bold and intense dark roast beans. Perfect for espresso.', 15.99, 14.99, 55, 4, 'no'),
('House Blend', 'Our signature blend of Central and South American beans.', 14.99, NULL, 80, 4, 'yes'),

-- Merchandise Category
('AURÉLIA Travel Mug', 'Premium insulated stainless steel travel mug with gold logo. Keeps drinks hot for 6 hours.', 24.99, 19.99, 30, 5, 'yes'),
('Coffee Grinder', 'Professional burr grinder for perfect coffee grounds every time.', 89.99, 79.99, 15, 5, 'no'),
('French Press', 'Classic French press coffee maker. Makes 4 cups.', 34.99, NULL, 25, 5, 'no'),
('AURÉLIA T-Shirt', 'Premium cotton t-shirt with embroidered logo. Available in multiple sizes.', 29.99, 24.99, 50, 5, 'no'),

-- Pastries Category
('Chocolate Croissant', 'Buttery croissant filled with premium Belgian chocolate.', 4.50, NULL, 40, 6, 'no'),
('Blueberry Muffin', 'Fresh baked muffin loaded with wild blueberries.', 3.75, NULL, 35, 6, 'no'),
('Almond Biscotti', 'Crunchy Italian biscotti perfect for dipping in coffee.', 3.25, NULL, 60, 6, 'no'),
('Cinnamon Roll', 'Warm cinnamon roll with cream cheese frosting.', 5.50, 4.99, 30, 6, 'yes');

-- ============================================================================
-- INSERT: Product Images (Placeholder paths)
-- ============================================================================

INSERT INTO product_images (product_id, image_path, is_primary) VALUES 
-- Espresso products
(1, 'uploads/products/espresso-1.jpg', 1),
(2, 'uploads/products/vanilla-latte-1.jpg', 1),
(3, 'uploads/products/caramel-macchiato-1.jpg', 1),
(4, 'uploads/products/cappuccino-1.jpg', 1),
(5, 'uploads/products/americano-1.jpg', 1),

-- Cold Brew products
(6, 'uploads/products/cold-brew-1.jpg', 1),
(7, 'uploads/products/nitro-cold-brew-1.jpg', 1),
(8, 'uploads/products/vanilla-cold-brew-1.jpg', 1),
(9, 'uploads/products/salted-caramel-cold-brew-1.jpg', 1),

-- Specialty products
(10, 'uploads/products/mocha-frappuccino-1.jpg', 1),
(11, 'uploads/products/white-chocolate-mocha-1.jpg', 1),
(12, 'uploads/products/pumpkin-spice-latte-1.jpg', 1),
(13, 'uploads/products/honey-lavender-latte-1.jpg', 1),

-- Coffee Beans
(14, 'uploads/products/ethiopian-beans-1.jpg', 1),
(15, 'uploads/products/colombian-beans-1.jpg', 1),
(16, 'uploads/products/italian-dark-roast-1.jpg', 1),
(17, 'uploads/products/house-blend-1.jpg', 1),

-- Merchandise
(18, 'uploads/products/travel-mug-1.jpg', 1),
(19, 'uploads/products/coffee-grinder-1.jpg', 1),
(20, 'uploads/products/french-press-1.jpg', 1),
(21, 'uploads/products/tshirt-1.jpg', 1),

-- Pastries
(22, 'uploads/products/chocolate-croissant-1.jpg', 1),
(23, 'uploads/products/blueberry-muffin-1.jpg', 1),
(24, 'uploads/products/almond-biscotti-1.jpg', 1),
(25, 'uploads/products/cinnamon-roll-1.jpg', 1);

-- ============================================================================
-- INSERT: Sample Coupons
-- ============================================================================

INSERT INTO coupons (code, discount_percent, expiry_date, usage_limit) VALUES 
('WELCOME10', 10, '2026-12-31', 100),
('LUXURY20', 20, '2026-06-30', 50),
('GOLD25', 25, '2026-03-31', 25),
('NEWUSER15', 15, '2026-12-31', 200),
('FREESHIP', 100, '2026-12-31', NULL);

-- ============================================================================
-- INSERT: Default Settings
-- ============================================================================

INSERT INTO settings (setting_key, setting_value) VALUES 
('site_name', 'AURÉLIA COFFEE LOUNGE'),
('site_logo', 'assets/images/logo.png'),
('tax_rate', '10'),
('shipping_charge', '5.00'),
('currency', 'USD'),
('hero_video', 'assets/images/hero-video.mp4'),
('contact_email', 'info@aureliacoffee.com'),
('contact_phone', '+1 (555) 123-4567'),
('store_address', '123 Luxury Avenue, New York, NY 10001');

-- ============================================================================
-- INSERT: Sample Reviews (Approved)
-- ============================================================================

INSERT INTO reviews (user_id, product_id, rating, review_text, status) VALUES 
(2, 1, 5, 'Best espresso I have ever tasted! Rich and smooth with perfect crema.', 'approved'),
(3, 1, 5, 'Absolutely love this espresso. Worth every penny!', 'approved'),
(4, 2, 4, 'Great vanilla latte, but could use a bit more vanilla flavor.', 'approved'),
(5, 6, 5, 'The cold brew is amazing! Smooth and not bitter at all.', 'approved'),
(2, 14, 5, 'These Ethiopian beans are incredible. Floral notes are perfect!', 'approved'),
(3, 18, 5, 'Love the travel mug! Keeps my coffee hot for hours.', 'approved'),
(4, 22, 4, 'Delicious croissant, pairs perfectly with coffee.', 'approved');

-- ============================================================================
-- CREATE VIEWS (Optional - for easier queries)
-- ============================================================================

-- View: Active Products with Category
CREATE VIEW v_active_products AS
SELECT 
    p.id,
    p.name,
    p.description,
    p.price,
    p.discount_price,
    p.stock_quantity,
    p.featured,
    c.name as category_name,
    pi.image_path as primary_image
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
WHERE p.stock_quantity > 0;

-- View: Order Summary
CREATE VIEW v_order_summary AS
SELECT 
    o.id as order_id,
    o.created_at as order_date,
    u.name as customer_name,
    u.email as customer_email,
    o.total_amount,
    o.payment_status,
    o.order_status,
    COUNT(oi.id) as total_items
FROM orders o
JOIN users u ON o.user_id = u.id
LEFT JOIN order_items oi ON o.id = oi.order_id
GROUP BY o.id;

-- ============================================================================
-- STORED PROCEDURES (Optional - for common operations)
-- ============================================================================

DELIMITER //

-- Procedure: Get Product with Average Rating
CREATE PROCEDURE sp_get_product_details(IN p_product_id INT)
BEGIN
    SELECT 
        p.*,
        c.name as category_name,
        COALESCE(AVG(r.rating), 0) as avg_rating,
        COUNT(r.id) as review_count
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN reviews r ON p.id = r.product_id AND r.status = 'approved'
    WHERE p.id = p_product_id
    GROUP BY p.id;
END //

-- Procedure: Get User Order History
CREATE PROCEDURE sp_get_user_orders(IN p_user_id INT)
BEGIN
    SELECT 
        o.*,
        COUNT(oi.id) as total_items
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.user_id = p_user_id
    GROUP BY o.id
    ORDER BY o.created_at DESC;
END //

DELIMITER ;

-- ============================================================================
-- INDEXES FOR PERFORMANCE (Additional)
-- ============================================================================

-- Already created inline with tables, but adding composite indexes
CREATE INDEX idx_product_category_featured ON products(category_id, featured);
CREATE INDEX idx_order_user_status ON orders(user_id, order_status);
CREATE INDEX idx_review_product_status ON reviews(product_id, status);

-- ============================================================================
-- DATABASE SETUP COMPLETE
-- ============================================================================

-- Display success message
SELECT 'Database created successfully!' as Status;
SELECT 'Admin Email: admin@aureliacoffee.com' as Admin_Login;
SELECT 'Admin Password: admin123' as Admin_Password;
SELECT 'User Accounts: john@example.com, jane@example.com, mike@example.com, sarah@example.com' as Test_Users;
SELECT 'All passwords: admin123' as All_Passwords;
SELECT COUNT(*) as Total_Products FROM products;
SELECT COUNT(*) as Total_Users FROM users;
SELECT COUNT(*) as Total_Categories FROM categories;

-- ============================================================================
-- END OF DATABASE SCRIPT
-- ============================================================================
