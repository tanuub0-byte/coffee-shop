<?php
require_once 'config.php';

// Example shipping address JSON from your order
$shipping_json = '{"name":"tashha","email":"tashha@gmail.com","phone":"7862969956","address":"punitnagar","city":"rajkot","state":"gujrat","zip":"678900","country":"india","notes":"","upi_id":null}';

// Decode JSON
$shipping_data = json_decode($shipping_json, true);

// Validate JSON decode
if(json_last_error() !== JSON_ERROR_NONE) {
    die('Invalid JSON: ' . json_last_error_msg());
}

// Extract values with null handling
$name = $shipping_data['name'] ?? null;
$email = $shipping_data['email'] ?? null;
$phone = $shipping_data['phone'] ?? null;
$address = $shipping_data['address'] ?? null;
$city = $shipping_data['city'] ?? null;
$state = $shipping_data['state'] ?? null;
$zip = $shipping_data['zip'] ?? null;
$country = $shipping_data['country'] ?? null;
$notes = !empty($shipping_data['notes']) ? $shipping_data['notes'] : null;
$upi_id = !empty($shipping_data['upi_id']) ? $shipping_data['upi_id'] : null;

// Insert into orders table (shipping_address column stores JSON)
try {
    $stmt = $pdo->prepare("INSERT INTO orders 
                          (user_id, total_amount, payment_method, payment_status, order_status, shipping_address, created_at) 
                          VALUES (?, ?, ?, ?, ?, ?, NOW())");
    
    $user_id = $_SESSION['user_id'];
    $total_amount = 1500.00;
    $payment_method = 'upi';
    $payment_status = 'pending';
    $order_status = 'pending';
    
    $stmt->execute([
        $user_id,
        $total_amount,
        $payment_method,
        $payment_status,
        $order_status,
        $shipping_json
    ]);
    
    $order_id = $pdo->lastInsertId();
    echo "Order created successfully! Order ID: " . $order_id;
    
} catch(PDOException $e) {
    error_log("Order insert error: " . $e->getMessage());
    echo "Error: " . $e->getMessage();
}

// ============================================================================
// ALTERNATIVE: If you want separate shipping_addresses table
// ============================================================================

/*
-- SQL to create separate table:
CREATE TABLE shipping_addresses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    zip VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    notes TEXT,
    upi_id VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

// PHP Insert code:
$stmt = $pdo->prepare("INSERT INTO shipping_addresses 
                      (order_id, name, email, phone, address, city, state, zip, country, notes, upi_id) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->execute([
    $order_id,
    $name,
    $email,
    $phone,
    $address,
    $city,
    $state,
    $zip,
    $country,
    $notes,
    $upi_id
]);
*/
?>
