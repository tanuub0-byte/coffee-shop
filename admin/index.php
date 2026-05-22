<?php
require_once '../config.php';

if(!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

// Get statistics
$total_sales = $pdo->query("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'completed'")->fetch()['total'] ?? 0;
$total_orders = $pdo->query("SELECT COUNT(*) as count FROM orders")->fetch()['count'];
$total_users = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch()['count'];
$total_products = $pdo->query("SELECT COUNT(*) as count FROM products")->fetch()['count'];

// Recent orders
$recent_orders = $pdo->query("SELECT o.*, u.name as user_name FROM orders o 
                              JOIN users u ON o.user_id = u.id 
                              ORDER BY o.created_at DESC LIMIT 10")->fetchAll();

// Low stock products
$low_stock = $pdo->query("SELECT * FROM products WHERE stock_quantity < 10 ORDER BY stock_quantity ASC")->fetchAll();

$page_title = 'Admin Dashboard';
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
        <h2 class="mb-4">Dashboard</h2>
        
        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="glass-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Sales</h6>
                            <h3 style="color: var(--emerald-green);"><?php echo formatPriceIndian($total_sales); ?></h3>
                        </div>
                        <div>
                            <i class="fas fa-dollar-sign" style="font-size: 3rem; color: var(--gold); opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="glass-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Orders</h6>
                            <h3 style="color: var(--emerald-green);"><?php echo $total_orders; ?></h3>
                        </div>
                        <div>
                            <i class="fas fa-shopping-cart" style="font-size: 3rem; color: var(--gold); opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="glass-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Users</h6>
                            <h3 style="color: var(--emerald-green);"><?php echo $total_users; ?></h3>
                        </div>
                        <div>
                            <i class="fas fa-users" style="font-size: 3rem; color: var(--gold); opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="glass-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Products</h6>
                            <h3 style="color: var(--emerald-green);"><?php echo $total_products; ?></h3>
                        </div>
                        <div>
                            <i class="fas fa-box" style="font-size: 3rem; color: var(--gold); opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Recent Orders -->
            <div class="col-lg-8">
                <div class="glass-card">
                    <h5 class="mb-3" style="color: var(--emerald-green);">Recent Orders</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                                    <td><?php echo formatPriceIndian($order['total_amount']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $order['order_status'] === 'delivered' ? 'success' : 'warning'; ?>">
                                            <?php echo ucfirst($order['order_status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-luxury-outline">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Low Stock Alert -->
            <div class="col-lg-4">
                <div class="glass-card">
                    <h5 class="mb-3" style="color: var(--emerald-green);">Low Stock Alert</h5>
                    <?php if(count($low_stock) > 0): ?>
                        <div class="list-group">
                            <?php foreach($low_stock as $product): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0"><?php echo htmlspecialchars($product['name']); ?></h6>
                                    <small class="text-danger">Stock: <?php echo $product['stock_quantity']; ?></small>
                                </div>
                                <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-luxury-outline">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">All products are well stocked!</p>
                    <?php endif; ?>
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
