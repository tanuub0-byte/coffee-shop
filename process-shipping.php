<?php
require_once 'config.php';

if(!isLoggedIn()) {
    die(json_encode(['success' => false, 'message' => 'Not logged in']));
}

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['success' => false, 'message' => 'Invalid request']));
}

try {
    $pdo->beginTransaction();
    
    $user_id = $_SESSION['user_id'];
    $payment_method = trim($_POST['payment_method'] ?? '');
    $total_amount = (float)($_POST['total_amount'] ?? 0);
    
    if($total_amount <= 0) {
        throw new Exception('Invalid order amount');
    }
    
    if(!in_array($payment_method, ['cod', 'upi'])) {
        throw new Exception('Invalid payment method');
    }
    
    $shipping_data = [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'state' => trim($_POST['state'] ?? ''),
        'zip' => trim($_POST['zip'] ?? ''),
        'country' => trim($_POST['country'] ?? 'India'),
        'notes' => trim($_POST['notes'] ?? ''),
        'upi_id' => $payment_method === 'upi' ? trim($_POST['upi_id'] ?? '') : null
    ];
    
    if(empty($shipping_data['name']) || empty($shipping_data['email']) || 
       empty($shipping_data['phone']) || empty($shipping_data['address']) || 
       empty($shipping_data['city']) || empty($shipping_data['state']) || 
       empty($shipping_data['zip'])) {
        throw new Exception('All shipping fields are required');
    }
    
    if($payment_method === 'upi' && empty($shipping_data['upi_id'])) {
        throw new Exception('UPI ID is required');
    }
    
    $shipping_json = json_encode($shipping_data);
    
    $stmt = $pdo->prepare("INSERT INTO orders 
                          (user_id, total_amount, payment_method, payment_status, order_status, shipping_address, created_at) 
                          VALUES (:user_id, :total, :payment, :pay_status, :order_status, :shipping, NOW())");
    
    $stmt->execute([
        ':user_id' => $user_id,
        ':total' => $total_amount,
        ':payment' => $payment_method,
        ':pay_status' => 'pending',
        ':order_status' => 'pending',
        ':shipping' => $shipping_json
    ]);
    
    $order_id = $pdo->lastInsertId();
    
    if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        
        foreach($_SESSION['cart'] as $product_id => $item) {
            $item_stmt->execute([
                $order_id,
                $product_id,
                $item['quantity'],
                $item['price']
            ]);
        }
        
        unset($_SESSION['cart']);
    }
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully',
        'order_id' => $order_id
    ]);
    
} catch(Exception $e) {
    if($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Order Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
