<?php
require_once '../config.php';

if(!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle status update
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = sanitize($_POST['order_status']);
    $pdo->prepare("UPDATE orders SET order_status = ? WHERE id = ?")->execute([$new_status, $order_id]);
    $_SESSION['success'] = "Order status updated successfully!";
    redirect('order-details.php?id=' . $order_id);
}

// Get order details
$order = $pdo->prepare("SELECT o.*, u.name as user_name, u.email as user_email, u.phone as user_phone 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        WHERE o.id = ?");
$order->execute([$order_id]);
$order = $order->fetch();

if(!$order) {
    $_SESSION['error'] = "Order not found!";
    redirect('orders.php');
}

// Get order items
$items = $pdo->prepare("SELECT oi.*, p.name as product_name, p.image 
                        FROM order_items oi 
                        JOIN products p ON oi.product_id = p.id 
                        WHERE oi.order_id = ?");
$items->execute([$order_id]);
$items = $items->fetchAll();

$page_title = 'Order Details';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="admin-content">
    <?php include 'includes/topbar.php'; ?>
    
    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Order #<?php echo $order['id']; ?></h2>
            <div>
                <a href="orders.php" class="btn btn-luxury-outline">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
                <button onclick="window.print()" class="btn btn-luxury">
                    <i class="fas fa-print"></i> Print Invoice
                </button>
            </div>
        </div>
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row g-4">
            <!-- Order Information -->
            <div class="col-lg-8">
                <div class="glass-card mb-4">
                    <h5 class="mb-3" style="color: var(--emerald-green);">Order Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
                            <p><strong>Order Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></p>
                            <p><strong>Payment Method:</strong> <?php echo ucfirst($order['payment_method']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Payment Status:</strong> 
                                <span class="badge bg-<?php echo $order['payment_status'] === 'completed' ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </p>
                            <p><strong>Order Status:</strong> 
                                <span class="badge bg-<?php echo $order['order_status'] === 'delivered' ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($order['order_status']); ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Customer Information -->
                <div class="glass-card mb-4">
                    <h5 class="mb-3" style="color: var(--emerald-green);">Customer Information</h5>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($order['user_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['user_phone']); ?></p>
                </div>
                
                <!-- Shipping Address -->
                <div class="glass-card mb-4">
                    <h5 class="mb-3" style="color: var(--emerald-green);">Shipping Address</h5>
<?php 
    // Convert the JSON string into a PHP Associative Array
    $addressData = json_decode($order['shipping_address'], true); 

    // Check if decoding was successful to avoid errors
    if ($addressData) {
        echo "<strong>Name:</strong> " . $addressData['name'] . "<br>";
        echo "<strong>Phone:</strong> " . $addressData['phone'] . "<br>";
        echo "<strong>Address:</strong> " . $addressData['address'] . ", " . $addressData['city'] . ", " . $addressData['state'] . " - " . $addressData['zip'];
        echo "<br><strong>Country:</strong> " . $addressData['country'];
    } else {
        // Fallback if the data wasn't JSON
        echo $order['shipping_address'];
    }
?>                </div>
                
                <!-- Order Items -->
                <div class="glass-card">
                    <h5 class="mb-3" style="color: var(--emerald-green);">Order Items</h5>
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
                                <?php foreach($items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <strong><?php echo htmlspecialchars($item['product_name']); ?></strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo formatPriceIndian($item['price']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo formatPriceIndian($item['price'] * $item['quantity']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary & Actions -->
            <div class="col-lg-4">
                <div class="glass-card mb-4">
                    <h5 class="mb-3" style="color: var(--emerald-green);">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong><?php echo formatPriceIndian($order['total_amount']); ?></strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong style="color: var(--emerald-green);"><?php echo formatPriceIndian($order['total_amount']); ?></strong>
                    </div>
                </div>
                
                <!-- Update Status -->
                <div class="glass-card">
                    <h5 class="mb-3" style="color: var(--emerald-green);">Update Order Status</h5>
                    <form method="POST">
                        <div class="mb-3">
                            <select name="order_status" class="form-select" required>
                                <option value="pending" <?php echo $order['order_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="processing" <?php echo $order['order_status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                <option value="shipped" <?php echo $order['order_status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                <option value="delivered" <?php echo $order['order_status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="cancelled" <?php echo $order['order_status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" name="update_status" class="btn btn-luxury w-100">
                            <i class="fas fa-save"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
