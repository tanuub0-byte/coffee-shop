<?php
/**
 * Helper Functions for Coffee Shop Website
 * Image handling, product validation, and utility functions
 */

/**
 * Get product image path with fallback to default
 * @param string $imagePath - The image path from database
 * @param string $defaultImage - Default image if not found
 * @return string - Valid image path
 */
function getProductImage($imagePath, $defaultImage = 'assets/images/no-image.svg') {
    if(empty($imagePath)) {
        return $defaultImage;
    }
    
    // Check if file exists
    if(file_exists($imagePath)) {
        return $imagePath;
    }
    
    // Try with uploads/ prefix if not already present
    if(!str_starts_with($imagePath, 'uploads/') && file_exists('uploads/' . $imagePath)) {
        return 'uploads/' . $imagePath;
    }
    
    return $defaultImage;
}

/**
 * Check if image exists and is valid
 * @param string $imagePath - The image path to check
 * @return bool - True if image exists
 */
function hasValidImage($imagePath) {
    if(empty($imagePath)) {
        return false;
    }
    
    // Check direct path
    if(file_exists($imagePath)) {
        return true;
    }
    
    // Check with uploads/ prefix
    if(!str_starts_with($imagePath, 'uploads/') && file_exists('uploads/' . $imagePath)) {
        return true;
    }
    
    return false;
}

/**
 * Validate product exists and is available
 * @param PDO $pdo - Database connection
 * @param int $productId - Product ID to validate
 * @return array|false - Product data or false if not found
 */
function validateProduct($pdo, $productId) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 1");
        $stmt->execute([$productId]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        error_log("Product validation error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get product with primary image
 * @param PDO $pdo - Database connection
 * @param int $productId - Product ID
 * @return array|false - Product with image data
 */
function getProductWithImage($pdo, $productId) {
    try {
        $stmt = $pdo->prepare("SELECT p.*, pi.image_path, c.name as category_name 
                               FROM products p 
                               LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                               LEFT JOIN categories c ON p.category_id = c.id
                               WHERE p.id = ? AND p.status = 1");
        $stmt->execute([$productId]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        error_log("Get product error: " . $e->getMessage());
        return false;
    }
}

/**
 * Check if product is in stock
 * @param array $product - Product data
 * @return bool - True if in stock
 */
function isInStock($product) {
    return isset($product['stock_quantity']) && $product['stock_quantity'] > 0;
}

/**
 * Get discount percentage
 * @param float $originalPrice - Original price
 * @param float $discountPrice - Discounted price
 * @return int - Discount percentage
 */
function getDiscountPercent($originalPrice, $discountPrice) {
    if($originalPrice <= 0 || $discountPrice >= $originalPrice) {
        return 0;
    }
    return round((($originalPrice - $discountPrice) / $originalPrice) * 100);
}
?>
