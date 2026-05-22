<?php
require_once '../config.php';

if(!isLoggedIn() || !isset($_GET['order_id'])) {
    redirect(SITE_URL);
}

$order_id = (int)$_GET['order_id'];

// Get order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if(!$order) {
    redirect(SITE_URL);
}

// PayPal integration would go here
// For sandbox/demo purposes, we'll simulate payment

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulate successful payment
    $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'completed', order_status = 'processing' WHERE id = ?");
    $stmt->execute([$order_id]);
    
    redirect(SITE_URL . '/order-success.php?order_id=' . $order_id);
}

$page_title = 'PayPal Payment';
include '../includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="glass-card text-center">
                <h3 class="mb-4" style="color: var(--emerald-green);">
                    <i class="fab fa-paypal"></i> PayPal Payment
                </h3>
                
                <div class="alert alert-info">
                    <strong>Order #<?php echo $order_id; ?></strong><br>
                    Amount: <strong style="color: var(--gold);"><?php echo formatPriceIndian($order['total_amount']); ?></strong>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i> This is a sandbox environment. Click below to simulate PayPal payment.
                </div>
                
                <form method="POST" action="">
                    <button type="submit" class="btn btn-luxury btn-lg">
                        <i class="fab fa-paypal"></i> Pay with PayPal
                    </button>
                    
                    <div class="mt-3">
                        <a href="<?php echo SITE_URL; ?>/checkout.php" class="text-muted">Cancel Payment</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
