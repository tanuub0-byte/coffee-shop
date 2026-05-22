<?php
require_once '../config.php';

header('Content-Type: application/json');

if(!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to submit a review']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$product_id = (int)($_POST['product_id'] ?? 0);
$rating = (int)($_POST['rating'] ?? 0);
$review_text = trim($_POST['review_text'] ?? '');
$user_id = $_SESSION['user_id'];

// Validation
if($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit;
}

if($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Rating must be between 1 and 5 stars']);
    exit;
}

if(empty($review_text)) {
    echo json_encode(['success' => false, 'message' => 'Please write a review']);
    exit;
}

if(strlen($review_text) < 10) {
    echo json_encode(['success' => false, 'message' => 'Review must be at least 10 characters']);
    exit;
}

try {
    // Check if product exists
    $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ? AND status = 1");
    $stmt->execute([$product_id]);
    if(!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    // Check if user already reviewed this product
    $stmt = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    if($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'You have already reviewed this product']);
        exit;
    }
    
    // Insert review
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, product_id, rating, review_text, created_at) 
                           VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$user_id, $product_id, $rating, $review_text]);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you! Your review has been submitted successfully'
    ]);
    
} catch(PDOException $e) {
    error_log("Review submission error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to submit review. Please try again']);
}
?>
