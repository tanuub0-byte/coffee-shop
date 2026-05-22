<?php
require_once '../config.php';

header('Content-Type: application/json');

$code = strtoupper(sanitize($_POST['code'] ?? ''));

if(!$code) {
    echo json_encode(['success' => false, 'message' => 'Please enter a coupon code']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND (expiry_date IS NULL OR expiry_date >= CURDATE())");
$stmt->execute([$code]);
$coupon = $stmt->fetch();

if(!$coupon) {
    echo json_encode(['success' => false, 'message' => 'Invalid or expired coupon code']);
    exit;
}

if($coupon['usage_limit'] && $coupon['times_used'] >= $coupon['usage_limit']) {
    echo json_encode(['success' => false, 'message' => 'Coupon usage limit reached']);
    exit;
}

$_SESSION['coupon'] = [
    'code' => $coupon['code'],
    'discount_percent' => $coupon['discount_percent']
];

echo json_encode([
    'success' => true, 
    'message' => 'Coupon applied! You get ' . $coupon['discount_percent'] . '% discount',
    'discount' => $coupon['discount_percent']
]);
?>
