<?php
require_once 'config.php';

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

$page_title = 'Order Confirmation';
include 'includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card text-center">
                <div class="mb-4">
                    <i class="fas fa-check-circle" style="font-size: 5rem; color: var(--emerald-green);"></i>
                </div>
                
                <h2 style="color: var(--emerald-green);">Order Placed Successfully!</h2>
                <p class="lead">Thank you for your order</p>
                
                <div class="alert alert-success mt-4">
                    <h5>Order #<?php echo $order_id; ?></h5>
                    <p class="mb-0">Total Amount: <strong style="color: var(--gold);"><?php echo formatPriceIndian($order['total_amount']); ?></strong></p>
                </div>
                
                <p class="text-muted">
                    A confirmation email has been sent to your email address.<br>
                    You can track your order status from your dashboard.
                </p>
                
                <div class="mt-4">
                    <a href="orders.php" class="btn btn-luxury me-2">
                        <i class="fas fa-box"></i> View Orders
                    </a>
                    <a href="shop.php" class="btn btn-luxury-outline">
                        <i class="fas fa-shopping-bag"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
