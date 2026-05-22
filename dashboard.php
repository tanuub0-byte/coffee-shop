<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

// Get user orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$_SESSION['user_id']]);
$recent_orders = $stmt->fetchAll();

// Get order statistics
$total_orders = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE user_id = ?");
$total_orders->execute([$_SESSION['user_id']]);
$order_count = $total_orders->fetch()['count'];

$total_spent = $pdo->prepare("SELECT SUM(total_amount) as total FROM orders WHERE user_id = ? AND payment_status = 'completed'");
$total_spent->execute([$_SESSION['user_id']]);
$spent = $total_spent->fetch()['total'] ?? 0;

$page_title = 'Dashboard';
include 'includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <h1 class="section-title">My Dashboard</h1>
    
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="glass-card">
                <div class="text-center mb-3">
                    <i class="fas fa-user-circle" style="font-size: 4rem; color: var(--gold);"></i>
                    <h5 class="mt-2"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h5>
                    <small class="text-muted"><?php echo htmlspecialchars($_SESSION['user_email']); ?></small>
                </div>
                
                <hr>
                
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="dashboard.php" class="d-block p-2 rounded" style="background: var(--emerald-green); color: white; text-decoration: none;">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="orders.php" class="d-block p-2 rounded" style="text-decoration: none; color: inherit;">
                            <i class="fas fa-box"></i> My Orders
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="invoices.php" class="d-block p-2 rounded" style="text-decoration: none; color: inherit;">
                            <i class="fas fa-file-invoice"></i> My Invoices
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="my-reviews.php" class="d-block p-2 rounded" style="text-decoration: none; color: inherit;">
                            <i class="fas fa-star"></i> My Reviews
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="profile.php" class="d-block p-2 rounded" style="text-decoration: none; color: inherit;">
                            <i class="fas fa-user-edit"></i> Edit Profile
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="wishlist.php" class="d-block p-2 rounded" style="text-decoration: none; color: inherit;">
                            <i class="fas fa-heart"></i> Wishlist
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="logout.php" class="d-block p-2 rounded" style="text-decoration: none; color: inherit;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Statistics -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="glass-card text-center">
                        <i class="fas fa-shopping-cart" style="font-size: 2.5rem; color: var(--gold);"></i>
                        <h3 class="mt-3" style="color: var(--emerald-green);"><?php echo $order_count; ?></h3>
                        <p class="text-muted mb-0">Total Orders</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="glass-card text-center">
                        <i class="fas fa-rupee-sign" style="font-size: 2.5rem; color: var(--gold);"></i>
                        <h3 class="mt-3" style="color: var(--emerald-green);"><?php echo formatPriceIndian($spent); ?></h3>
                        <p class="text-muted mb-0">Total Spent</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="glass-card text-center">
                        <i class="fas fa-heart" style="font-size: 2.5rem; color: var(--gold);"></i>
                        <h3 class="mt-3" style="color: var(--emerald-green);"><?php echo count($_SESSION['wishlist'] ?? []); ?></h3>
                        <p class="text-muted mb-0">Wishlist Items</p>
                    </div>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="glass-card">
                <h5 style="color: var(--emerald-green); margin-bottom: 20px;">Recent Orders</h5>
                
                <?php if(count($recent_orders) > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_orders as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                <td><?php echo formatPriceIndian($order['total_amount']); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $order['order_status'] === 'delivered' ? 'success' : 
                                            ($order['order_status'] === 'cancelled' ? 'danger' : 'warning'); 
                                    ?>">
                                        <?php echo ucfirst($order['order_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-luxury-outline">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="text-center mt-3">
                    <a href="orders.php" class="btn btn-luxury-outline">View All Orders</a>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-box-open" style="font-size: 3rem; color: var(--gold); opacity: 0.5;"></i>
                    <p class="mt-3 text-muted">No orders yet</p>
                    <a href="shop.php" class="btn btn-luxury">Start Shopping</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
