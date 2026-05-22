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

// Stripe integration would go here
// For sandbox/demo purposes, we'll simulate payment

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulate successful payment
    $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'completed', order_status = 'processing' WHERE id = ?");
    $stmt->execute([$order_id]);
    
    redirect(SITE_URL . '/order-success.php?order_id=' . $order_id);
}

$page_title = 'Stripe Payment';
include '../includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="glass-card">
                <h3 class="text-center mb-4" style="color: var(--emerald-green);">
                    <i class="fab fa-cc-stripe"></i> Stripe Payment
                </h3>
                
                <div class="alert alert-info">
                    <strong>Order #<?php echo $order_id; ?></strong><br>
                    Amount: <strong style="color: var(--gold);"><?php echo formatPriceIndian($order['total_amount']); ?></strong>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i> This is a sandbox environment. Use test card: 4242 4242 4242 4242
                </div>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Card Number</label>
                        <input type="text" class="form-control" placeholder="4242 4242 4242 4242" value="4242 4242 4242 4242" readonly>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Expiry Date</label>
                            <input type="text" class="form-control" placeholder="MM/YY" value="12/25" readonly>
                        </div>
                        <div class="col-6">
                            <label class="form-label">CVV</label>
                            <input type="text" class="form-control" placeholder="123" value="123" readonly>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-luxury w-100">
                        <i class="fas fa-lock"></i> Pay <?php echo formatPriceIndian($order['total_amount']); ?>
                    </button>
                    
                    <div class="text-center mt-3">
                        <a href="<?php echo SITE_URL; ?>/checkout.php" class="text-muted">Cancel Payment</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
