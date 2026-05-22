<?php
require_once 'config.php';

header('Content-Type: application/json');

if(!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to submit a review']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);
    $review_text = trim($_POST['review_text'] ?? '');
    $user_id = $_SESSION['user_id'];
    
    // Validate inputs
    if($product_id <= 0) {
        throw new Exception('Invalid product');
    }
    
    if($rating < 1 || $rating > 5) {
        throw new Exception('Rating must be between 1 and 5');
    }
    
    if(empty($review_text)) {
        throw new Exception('Review text is required');
    }
    
    if(strlen($review_text) < 10) {
        throw new Exception('Review must be at least 10 characters');
    }
    
    // Check if product exists
    $check = $pdo->prepare("SELECT id FROM products WHERE id = ? AND status = 1");
    $check->execute([$product_id]);
    if(!$check->fetch()) {
        throw new Exception('Product not found');
    }
    
    // Check if user already reviewed this product
    $existing = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
    $existing->execute([$user_id, $product_id]);
    if($existing->fetch()) {
        throw new Exception('You have already reviewed this product');
    }
    
    // Insert review
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, product_id, rating, review_text, status, created_at) 
                          VALUES (?, ?, ?, ?, 'pending', NOW())");
    $stmt->execute([$user_id, $product_id, $rating, sanitize($review_text)]);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you! Your review has been submitted and is pending approval.'
    ]);
    
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
