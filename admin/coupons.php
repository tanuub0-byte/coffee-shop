<?php
require_once '../config.php';

if(!isAdmin()) {
    redirect(SITE_URL . '/login.php');
}

$success = '';
$error = '';

// Handle add coupon
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_coupon'])) {
    $code = strtoupper(sanitize($_POST['code']));
    $discount = (int)$_POST['discount_percent'];
    $expiry = sanitize($_POST['expiry_date']);
    $limit = (int)$_POST['usage_limit'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO coupons (code, discount_percent, expiry_date, usage_limit) VALUES (?, ?, ?, ?)");
        $stmt->execute([$code, $discount, $expiry, $limit]);
        $success = 'Coupon added successfully';
    } catch(PDOException $e) {
        $error = 'Failed to add coupon. Code may already exist.';
    }
}

// Handle delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM coupons WHERE id = ?")->execute([$id]);
    redirect('coupons.php');
}

// Get all coupons
$coupons = $pdo->query("SELECT * FROM coupons ORDER BY created_at DESC")->fetchAll();

$page_title = 'Manage Coupons';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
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
        <h2 class="mb-4">Manage Coupons</h2>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="row g-4">
            <!-- Add Coupon Form -->
            <div class="col-lg-4">
                <div class="glass-card">
                    <h5 style="color: var(--emerald-green); margin-bottom: 20px;">Add New Coupon</h5>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Coupon Code</label>
                            <input type="text" name="code" class="form-control" required placeholder="e.g., SAVE20">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Discount Percent</label>
                            <input type="number" name="discount_percent" class="form-control" required min="1" max="100" placeholder="e.g., 20">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Usage Limit</label>
                            <input type="number" name="usage_limit" class="form-control" placeholder="Leave empty for unlimited">
                        </div>
                        
                        <button type="submit" name="add_coupon" class="btn btn-luxury w-100">
                            <i class="fas fa-plus"></i> Add Coupon
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Coupons List -->
            <div class="col-lg-8">
                <div class="glass-card">
                    <h5 style="color: var(--emerald-green); margin-bottom: 20px;">All Coupons</h5>
                    
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Discount</th>
                                    <th>Expiry</th>
                                    <th>Usage</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($coupons as $coupon): ?>
                                <?php 
                                $is_expired = $coupon['expiry_date'] && strtotime($coupon['expiry_date']) < time();
                                $is_limit_reached = $coupon['usage_limit'] && $coupon['times_used'] >= $coupon['usage_limit'];
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($coupon['code']); ?></strong></td>
                                    <td><?php echo $coupon['discount_percent']; ?>%</td>
                                    <td><?php echo $coupon['expiry_date'] ? date('M d, Y', strtotime($coupon['expiry_date'])) : 'No expiry'; ?></td>
                                    <td>
                                        <?php echo $coupon['times_used']; ?> / 
                                        <?php echo $coupon['usage_limit'] ?? '∞'; ?>
                                    </td>
                                    <td>
                                        <?php if($is_expired || $is_limit_reached): ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="?delete=<?php echo $coupon['id']; ?>" class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Delete this coupon?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
