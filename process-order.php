<?php
require_once 'config.php';

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if(!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to place an order';
    redirect(SITE_URL . '/login.php');
}

// Check if cart is empty
if(empty($_SESSION['cart'])) {
    $_SESSION['error'] = 'Your cart is empty';
    redirect(SITE_URL . '/cart.php');
}

// Verify POST request and CSRF token
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(SITE_URL . '/cart.php');
}

if(!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    $_SESSION['error'] = 'Invalid security token';
    redirect(SITE_URL . '/checkout.php');
}

// Get form data
$name = sanitize($_POST['name']);
$email = sanitize($_POST['email']);
$phone = sanitize($_POST['phone']);
$address = sanitize($_POST['address']);
$city = sanitize($_POST['city']);
$state = sanitize($_POST['state']);
$zip = sanitize($_POST['zip']);
$country = sanitize($_POST['country']);
$notes = sanitize($_POST['notes'] ?? '');
$payment_method = sanitize($_POST['payment_method']);

// Validate UPI ID if UPI payment is selected
$upi_id = null;
if($payment_method === 'upi') {
    $upi_id = sanitize($_POST['upi_id'] ?? '');
    if(empty($upi_id)) {
        $_SESSION['error'] = 'UPI ID is required for UPI payment';
        redirect(SITE_URL . '/checkout.php');
    }
    
    // Validate UPI ID format
    if(!preg_match('/^[a-zA-Z0-9._-]+@[a-zA-Z]+$/', $upi_id)) {
        $_SESSION['error'] = 'Invalid UPI ID format';
        redirect(SITE_URL . '/checkout.php');
    }
}

// Calculate totals
$subtotal = 0;
$product_ids = array_keys($_SESSION['cart']);
$placeholders = str_repeat('?,', count($product_ids) - 1) . '?';

$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($product_ids);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($products as $product) {
    $quantity = $_SESSION['cart'][$product['id']];
    $price = $product['discount_price'] ?? $product['price'];
    $subtotal += $price * $quantity;
}

$discount = 0;
if(isset($_SESSION['coupon'])) {
    $discount = ($subtotal * $_SESSION['coupon']['discount_percent']) / 100;
}

$tax = ($subtotal - $discount) * (TAX_RATE / 100);
$shipping = SHIPPING_CHARGE;
$grand_total = $subtotal - $discount + $tax + $shipping;

// Create shipping address
$shipping_address = json_encode([
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'address' => $address,
    'city' => $city,
    'state' => $state,
    'zip' => $zip,
    'country' => $country,
    'notes' => $notes,
    'upi_id' => $upi_id
]);

try {
    $pdo->beginTransaction();
    
    // Determine payment and order status based on payment method
    if($payment_method === 'upi') {
        $payment_status = 'pending';
        $order_status = 'pending';
    } elseif($payment_method === 'cod') {
        $payment_status = 'pending';
        $order_status = 'pending';
    } else {
        $payment_status = 'pending';
        $order_status = 'pending';
    }
    
    // Create order
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, payment_method, payment_status, order_status, shipping_address, created_at) 
                           VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$_SESSION['user_id'], $grand_total, $payment_method, $payment_status, $order_status, $shipping_address]);
    
    $order_id = $pdo->lastInsertId();
    
    // Verify order was created
    if(!$order_id) {
        throw new Exception('Failed to create order');
    }
    
    // Create order items
    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    
    foreach($products as $product) {
        if(!isset($_SESSION['cart'][$product['id']])) {
            continue;
        }
        
        $quantity = $_SESSION['cart'][$product['id']];
        $price = $product['discount_price'] ?? $product['price'];
        
        // Insert order item
        $stmt->execute([$order_id, $product['id'], $quantity, $price]);
        
        // Update stock
        $update_stmt = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?");
        $update_stmt->execute([$quantity, $product['id'], $quantity]);
    }
    
    // Update coupon usage
    if(isset($_SESSION['coupon'])) {
        $pdo->prepare("UPDATE coupons SET times_used = times_used + 1 WHERE code = ?")
            ->execute([$_SESSION['coupon']['code']]);
    }
    
    $pdo->commit();
    
    // Clear cart and coupon AFTER successful commit
    unset($_SESSION['cart']);
    unset($_SESSION['coupon']);
    
    // Set success message based on payment method
    if($payment_method === 'upi') {
        $_SESSION['success'] = 'Order placed successfully! Please complete the UPI payment to confirm your order.';
    } elseif($payment_method === 'cod') {
        $_SESSION['success'] = 'Order placed successfully! Pay with cash upon delivery.';
    } else {
        $_SESSION['success'] = 'Order placed successfully!';
    }
    
    // Redirect based on payment method
    if($payment_method === 'stripe') {
        // Check if stripe payment file exists
        if(file_exists(__DIR__ . '/payment/stripe.php')) {
            redirect(SITE_URL . '/payment/stripe.php?order_id=' . $order_id);
        } else {
            redirect(SITE_URL . '/order-success.php?order_id=' . $order_id);
        }
    } else {
        redirect(SITE_URL . '/order-success.php?order_id=' . $order_id);
    }
    
} catch(Exception $e) {
    $pdo->rollBack();
    error_log("Order processing error: " . $e->getMessage());
    $_SESSION['error'] = 'Order processing failed: ' . $e->getMessage();
    redirect(SITE_URL . '/checkout.php');
}
?>
