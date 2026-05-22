<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

$page_title = 'My Orders';

// Get all user orders with error handling
try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $orders = $stmt->fetchAll();
} catch(PDOException $e) {
    error_log("Orders fetch error: " . $e->getMessage());
    $orders = [];
}

include 'includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <h1 class="section-title">My Orders</h1>
    
    <?php if(count($orders) > 0): ?>
    <div class="glass-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Payment Method</th>
                        <th>Payment Status</th>
                        <th>Order Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                    <tr>
                        <td><strong>#<?php echo $order['id']; ?></strong></td>
                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        <td><strong style="color: var(--gold);"><?php echo formatPriceIndian($order['total_amount']); ?></strong></td>
                        <td><?php echo strtoupper($order['payment_method']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $order['payment_status'] === 'completed' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($order['payment_status']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?php 
                                echo $order['order_status'] === 'delivered' ? 'success' : 
                                    ($order['order_status'] === 'cancelled' ? 'danger' : 'warning'); 
                            ?>">
                                <?php echo ucfirst($order['order_status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-luxury-outline" title="View Order Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="invoice-view.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-luxury-outline" target="_blank" title="View Invoice">
                                <i class="fas fa-file-invoice"></i>
                            </a>
                            <a href="invoice-pdf.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-luxury-outline" title="Download PDF">
                                <i class="fas fa-download"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-box-open" style="font-size: 5rem; color: var(--gold); opacity: 0.5;"></i>
        <h3 class="mt-4">No orders yet</h3>
        <p class="text-muted">Start shopping to see your orders here</p>
        <a href="shop.php" class="btn btn-luxury mt-3">Browse Products</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
