<?php
require_once '../config.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

// Initialize cart in session if not exists
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// CSRF Protection (except for read-only operations)
if($action !== 'count') {
    $token = $_POST['csrf_token'] ?? '';
    if(!verifyCSRFToken($token)) {
        echo json_encode(['success' => false, 'message' => 'Invalid security token']);
        exit;
    }
}

switch($action) {
    case 'add':
        $product_id = (int)$_POST['product_id'];
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        // Validate quantity
        if($quantity <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
            exit;
        }
        
        // Check if product exists and has stock
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 1");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if(!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found or unavailable']);
            exit;
        }
        
        // Calculate total quantity in cart
        $current_qty = $_SESSION['cart'][$product_id] ?? 0;
        $total_qty = $current_qty + $quantity;
        
        if($product['stock_quantity'] < $total_qty) {
            echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
            exit;
        }
        
        // Add to cart
        if(isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        
        echo json_encode(['success' => true, 'message' => 'Product added to cart', 'count' => array_sum($_SESSION['cart'])]);
        break;
        
    case 'update':
        $product_id = (int)$_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        
        if($quantity < 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
            exit;
        }
        
        if($quantity == 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            // Verify stock availability
            $stmt = $pdo->prepare("SELECT stock_quantity FROM products WHERE id = ? AND status = 1");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            
            if(!$product) {
                echo json_encode(['success' => false, 'message' => 'Product not found or unavailable']);
                exit;
            }
            
            if($product['stock_quantity'] < $quantity) {
                echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
                exit;
            }
            
            $_SESSION['cart'][$product_id] = $quantity;
        }
        
        echo json_encode(['success' => true, 'message' => 'Cart updated', 'count' => array_sum($_SESSION['cart'])]);
        break;
        
    case 'remove':
        $product_id = (int)$_POST['product_id'];
        unset($_SESSION['cart'][$product_id]);
        
        echo json_encode(['success' => true, 'message' => 'Product removed from cart', 'count' => array_sum($_SESSION['cart'])]);
        break;
        
    case 'count':
        $count = array_sum($_SESSION['cart']);
        echo json_encode(['count' => $count]);
        break;
        
    case 'clear':
        $_SESSION['cart'] = [];
        echo json_encode(['success' => true, 'message' => 'Cart cleared']);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
