<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

$order_id = (int)($_GET['id'] ?? 0);

// Get order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if(!$order) {
    $_SESSION['error'] = 'Order not found';
    redirect(SITE_URL . '/orders.php');
}

// Get order items with product details
$stmt = $pdo->prepare("SELECT oi.*, p.name as product_name, p.image 
                       FROM order_items oi 
                       LEFT JOIN products p ON oi.product_id = p.id 
                       WHERE oi.order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();

// Decode shipping address
$shipping_info = json_decode($order['shipping_address'], true);

$page_title = 'Order Details #' . $order_id;
include 'includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <div class="mb-4">
        <a href="orders.php" class="btn btn-luxury-outline">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
    </div>
    
    <h1 class="section-title">Order #<?php echo $order['id']; ?></h1>
    
    <div class="row g-4">
        <!-- Order Information -->
        <div class="col-lg-8">
            <!-- Order Items -->
            <div class="glass-card mb-4">
                <h5 style="color: var(--emerald-green); margin-bottom: 20px;">
                    <i class="fas fa-box"></i> Order Items
                </h5>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($order_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if($item['image']): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px; margin-right: 15px;"
                                             onerror="this.src='assets/images/no-image.svg'">
                                        <?php endif; ?>
                                        <span><?php echo htmlspecialchars($item['product_name']); ?></span>
                                    </div>
                                </td>
                                <td><?php echo formatPriceIndian($item['price']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><strong style="color: var(--gold);"><?php echo formatPriceIndian($item['price'] * $item['quantity']); ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Shipping Address -->
            <div class="glass-card">
                <h5 style="color: var(--emerald-green); margin-bottom: 20px;">
                    <i class="fas fa-shipping-fast"></i> Shipping Address
                </h5>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <strong>Name:</strong><br>
                        <?php echo htmlspecialchars($shipping_info['name'] ?? 'N/A'); ?>
                    </div>
                    <div class="col-md-6">
                        <strong>Email:</strong><br>
                        <?php echo htmlspecialchars($shipping_info['email'] ?? 'N/A'); ?>
                    </div>
                    <div class="col-md-6">
                        <strong>Phone:</strong><br>
                        <?php echo htmlspecialchars($shipping_info['phone'] ?? 'N/A'); ?>
                    </div>
                    <div class="col-md-6">
                        <strong>Country:</strong><br>
                        <?php echo htmlspecialchars($shipping_info['country'] ?? 'N/A'); ?>
                    </div>
                    <div class="col-12">
                        <strong>Address:</strong><br>
                        <?php echo htmlspecialchars($shipping_info['address'] ?? 'N/A'); ?><br>
                        <?php echo htmlspecialchars($shipping_info['city'] ?? ''); ?>, 
                        <?php echo htmlspecialchars($shipping_info['state'] ?? ''); ?> 
                        <?php echo htmlspecialchars($shipping_info['zip'] ?? ''); ?>
                    </div>
                    <?php if(!empty($shipping_info['notes'])): ?>
                    <div class="col-12">
                        <strong>Order Notes:</strong><br>
                        <?php echo nl2br(htmlspecialchars($shipping_info['notes'])); ?>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($shipping_info['upi_id'])): ?>
                    <div class="col-12">
                        <strong>UPI ID:</strong><br>
                        <code><?php echo htmlspecialchars($shipping_info['upi_id']); ?></code>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="glass-card">
                <h5 style="color: var(--emerald-green); margin-bottom: 20px;">
                    <i class="fas fa-receipt"></i> Order Summary
                </h5>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Order ID:</span>
                        <strong>#<?php echo $order['id']; ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Order Date:</span>
                        <strong><?php echo date('M d, Y', strtotime($order['created_at'])); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Payment Method:</span>
                        <strong><?php echo strtoupper($order['payment_method']); ?></strong>
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Payment Status:</span>
                        <span class="badge bg-<?php echo $order['payment_status'] === 'completed' ? 'success' : 'warning'; ?>">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Order Status:</span>
                        <span class="badge bg-<?php 
                            echo $order['order_status'] === 'delivered' ? 'success' : 
                                ($order['order_status'] === 'cancelled' ? 'danger' : 'warning'); 
                        ?>">
                            <?php echo ucfirst($order['order_status']); ?>
                        </span>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-between mb-3">
                    <h5>Total Amount:</h5>
                    <h5 style="color: var(--gold);"><?php echo formatPriceIndian($order['total_amount']); ?></h5>
                </div>
                
                <?php if($order['payment_status'] === 'pending' && $order['payment_method'] === 'upi'): ?>
                <div class="alert alert-warning">
                    <small><i class="fas fa-exclamation-triangle"></i> Please complete your UPI payment to confirm this order.</small>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
