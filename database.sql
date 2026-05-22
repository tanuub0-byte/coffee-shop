-- Create Database
CREATE DATABASE IF NOT EXISTS aurelia_coffee;
USE  aurelia_coffee;

-- Users Table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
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
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Product Images Table
CREATE TABLE product_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Cart Table
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders Table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order Items Table
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Reviews Table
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
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Coupons Table
CREATE TABLE coupons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    discount_percent INT NOT NULL,
    expiry_date DATE,
    usage_limit INT DEFAULT NULL,
    times_used INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Newsletter Table
CREATE TABLE newsletter (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Settings Table
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT
);

-- Insert Default Admin User (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@aureliacoffee.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert Categories
INSERT INTO categories (name) VALUES 
('Espresso'),
('Cold Brew'),
('Specialty Coffee'),
('Coffee Beans'),
('Merchandise'),
('Pastries');

-- Insert Sample Products
INSERT INTO products (name, description, price, discount_price, stock_quantity, category_id, featured) VALUES 
('Signature Espresso', 'Rich and bold espresso crafted from premium Arabica beans', 4.50, 3.99, 100, 1, 'yes'),
('Vanilla Latte', 'Smooth espresso with steamed milk and vanilla syrup', 5.50, NULL, 80, 1, 'yes'),
('Caramel Macchiato', 'Espresso with vanilla, steamed milk, and caramel drizzle', 6.00, 5.50, 90, 1, 'yes'),
('Iced Cold Brew', 'Smooth cold brew steeped for 24 hours', 5.00, NULL, 120, 2, 'yes'),
('Nitro Cold Brew', 'Cold brew infused with nitrogen for a creamy texture', 6.50, NULL, 60, 2, 'no'),
('Ethiopian Single Origin', 'Premium Ethiopian coffee beans with floral notes', 18.99, 16.99, 50, 4, 'yes'),
('Colombian Reserve', 'Rich Colombian beans with chocolate undertones', 16.99, NULL, 45, 4, 'no'),
('Mocha Frappuccino', 'Blended coffee with chocolate and whipped cream', 6.50, NULL, 70, 3, 'no'),
('AURÉLIA Travel Mug', 'Premium insulated travel mug with gold logo', 24.99, 19.99, 30, 5, 'yes'),
('Chocolate Croissant', 'Buttery croissant filled with premium chocolate', 4.50, NULL, 40, 6, 'no');

-- Insert Product Images (placeholder paths)
INSERT INTO product_images (product_id, image_path, is_primary) VALUES 
(1, 'uploads/espresso1.jpg', 1),
(2, 'uploads/latte1.jpg', 1),
(3, 'uploads/macchiato1.jpg', 1),
(4, 'uploads/coldbrew1.jpg', 1),
(5, 'uploads/nitro1.jpg', 1),
(6, 'uploads/ethiopian1.jpg', 1),
(7, 'uploads/colombian1.jpg', 1),
(8, 'uploads/mocha1.jpg', 1),
(9, 'uploads/mug1.jpg', 1),
(10, 'uploads/croissant1.jpg', 1);

-- Insert Sample Coupons
INSERT INTO coupons (code, discount_percent, expiry_date, usage_limit) VALUES 
('WELCOME10', 10, '2026-12-31', 100),
('LUXURY20', 20, '2026-06-30', 50),
('GOLD25', 25, '2026-03-31', 25);

-- Insert Default Settings
INSERT INTO settings (setting_key, setting_value) VALUES 
('site_logo', 'assets/images/logo.png'),
('tax_rate', '10'),
('shipping_charge', '5.00'),
('hero_video', 'assets/images/hero-video.mp4');
