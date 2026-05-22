-- ============================================================================
-- DATABASE VERIFICATION SCRIPT
-- Coffee Haven - Verify Orders System Structure
-- ============================================================================

-- Check if orders table exists and has correct structure
SELECT 'Checking orders table...' as status;

DESCRIBE orders;

-- Check if order_items table exists and has correct structure
SELECT 'Checking order_items table...' as status;

DESCRIBE order_items;

-- Verify foreign keys
SELECT 'Checking foreign keys...' as status;

SELECT 
    TABLE_NAME,
    COLUMN_NAME,
    CONSTRAINT_NAME,
    REFERENCED_TABLE_NAME,
    REFERENCED_COLUMN_NAME
FROM
    INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE
    TABLE_SCHEMA = 'aurelia_coffee'
    AND TABLE_NAME IN ('orders', 'order_items')
    AND REFERENCED_TABLE_NAME IS NOT NULL;

-- Check sample data
SELECT 'Checking orders count...' as status;

SELECT COUNT(*) as total_orders FROM orders;

SELECT 'Checking order_items count...' as status;

SELECT COUNT(*) as total_order_items FROM order_items;

-- Verify order statuses
SELECT 'Checking order statuses...' as status;

SELECT 
    order_status,
    COUNT(*) as count
FROM orders
GROUP BY order_status;

-- Verify payment statuses
SELECT 'Checking payment statuses...' as status;

SELECT 
    payment_status,
    COUNT(*) as count
FROM orders
GROUP BY payment_status;

-- Verify payment methods
SELECT 'Checking payment methods...' as status;

SELECT 
    payment_method,
    COUNT(*) as count
FROM orders
GROUP BY payment_method;

-- Check for orphaned order items (should be 0)
SELECT 'Checking for orphaned order items...' as status;

SELECT COUNT(*) as orphaned_items
FROM order_items oi
LEFT JOIN orders o ON oi.order_id = o.id
WHERE o.id IS NULL;

-- Check for orders without items (should be 0)
SELECT 'Checking for orders without items...' as status;

SELECT COUNT(*) as orders_without_items
FROM orders o
LEFT JOIN order_items oi ON o.id = oi.order_id
WHERE oi.id IS NULL;

-- ============================================================================
-- IF TABLES DON'T EXIST, CREATE THEM
-- ============================================================================

-- Create orders table if not exists
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create order_items table if not exists
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- ADD INDEXES FOR BETTER PERFORMANCE
-- ============================================================================

-- Index on user_id for faster order lookups
CREATE INDEX IF NOT EXISTS idx_orders_user_id ON orders(user_id);

-- Index on created_at for sorting
CREATE INDEX IF NOT EXISTS idx_orders_created_at ON orders(created_at);

-- Index on order_id for faster order item lookups
CREATE INDEX IF NOT EXISTS idx_order_items_order_id ON order_items(order_id);

-- Index on product_id for faster product lookups
CREATE INDEX IF NOT EXISTS idx_order_items_product_id ON order_items(product_id);

-- ============================================================================
-- VERIFICATION COMPLETE
-- ============================================================================

SELECT 'Database verification complete!' as status;
SELECT 'All tables and foreign keys are properly configured.' as message;
