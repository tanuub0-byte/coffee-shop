<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

$page_title = 'My Invoices';

// Get all user orders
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

<style>
.invoice-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.invoice-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    border-color: var(--gold);
}

.invoice-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.invoice-id {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--emerald-green);
}

.invoice-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.invoice-detail-item {
    display: flex;
    flex-direction: column;
}

.invoice-detail-label {
    font-size: 0.85rem;
    color: #999;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.invoice-detail-value {
    font-size: 1.1rem;
    font-weight: 600;
    color: #333;
}

.invoice-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-view-invoice {
    background: linear-gradient(135deg, var(--emerald-green), var(--gold));
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-view-invoice:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(1, 68, 33, 0.3);
    color: white;
}

.btn-download-invoice {
    background: white;
    color: var(--emerald-green);
    border: 2px solid var(--emerald-green);
    padding: 12px 25px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-download-invoice:hover {
    background: var(--emerald-green);
    color: white;
    transform: translateY(-2px);
}

.no-invoices-container {
    text-align: center;
    padding: 60px 20px;
}

.no-invoices-icon {
    font-size: 5rem;
    color: var(--gold);
    opacity: 0.5;
    margin-bottom: 20px;
}
</style>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <h1 class="section-title">My Invoices</h1>
    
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
                        <a href="dashboard.php" class="d-block p-2 rounded" style="text-decoration: none; color: inherit;">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="orders.php" class="d-block p-2 rounded" style="text-decoration: none; color: inherit;">
                            <i class="fas fa-box"></i> My Orders
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="invoices.php" class="d-block p-2 rounded" style="background: var(--emerald-green); color: white; text-decoration: none;">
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
            <?php if(count($orders) > 0): ?>
                <?php foreach($orders as $order): ?>
                <div class="invoice-card">
                    <div class="invoice-header">
                        <div class="invoice-id">
                            <i class="fas fa-file-invoice"></i> Invoice #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?>
                        </div>
                        <span class="badge bg-<?php echo $order['payment_status'] === 'completed' ? 'success' : 'warning'; ?>" 
                              style="font-size: 1rem; padding: 8px 15px;">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </div>
                    
                    <div class="invoice-details">
                        <div class="invoice-detail-item">
                            <span class="invoice-detail-label">Order Date</span>
                            <span class="invoice-detail-value">
                                <?php echo date('F d, Y', strtotime($order['created_at'])); ?>
                            </span>
                        </div>
                        
                        <div class="invoice-detail-item">
                            <span class="invoice-detail-label">Total Amount</span>
                            <span class="invoice-detail-value" style="color: var(--gold);">
                                <?php echo formatPriceIndian($order['total_amount']); ?>
                            </span>
                        </div>
                        
                        <div class="invoice-detail-item">
                            <span class="invoice-detail-label">Payment Method</span>
                            <span class="invoice-detail-value">
                                <?php echo strtoupper($order['payment_method']); ?>
                            </span>
                        </div>
                        
                        <div class="invoice-detail-item">
                            <span class="invoice-detail-label">Order Status</span>
                            <span class="invoice-detail-value">
                                <span class="badge bg-<?php 
                                    echo $order['order_status'] === 'delivered' ? 'success' : 
                                        ($order['order_status'] === 'cancelled' ? 'danger' : 'warning'); 
                                ?>">
                                    <?php echo ucfirst($order['order_status']); ?>
                                </span>
                            </span>
                        </div>
                    </div>
                    
                    <div class="invoice-actions">
                        <a href="invoice-view.php?id=<?php echo $order['id']; ?>" class="btn-view-invoice" target="_blank">
                            <i class="fas fa-eye"></i> View Invoice
                        </a>
                        <a href="invoice-pdf.php?id=<?php echo $order['id']; ?>" class="btn-download-invoice">
                            <i class="fas fa-download"></i> Download PDF
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="glass-card">
                    <div class="no-invoices-container">
                        <div class="no-invoices-icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <h3 style="color: var(--emerald-green);">No Invoices Yet</h3>
                        <p class="text-muted mb-4">You don't have any orders yet. Start shopping to see your invoices here!</p>
                        <a href="shop.php" class="btn btn-luxury">
                            <i class="fas fa-shopping-bag"></i> Browse Products
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
