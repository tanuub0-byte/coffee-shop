<?php
require_once '../config.php';

header('Content-Type: application/json');

$email = sanitize($_POST['email'] ?? '');

if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO newsletter (email) VALUES (?)");
    $stmt->execute([$email]);
    
    echo json_encode(['success' => true, 'message' => 'Thank you for subscribing!']);
} catch(PDOException $e) {
    if($e->getCode() == 23000) {
        echo json_encode(['success' => false, 'message' => 'Email already subscribed']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Subscription failed']);
    }
}
?>
