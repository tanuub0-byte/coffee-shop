<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

$page_title = 'My Reviews';

// Handle review deletion
if(isset($_POST['delete_review'])) {
    $review_id = (int)$_POST['review_id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ? AND user_id = ?");
        $stmt->execute([$review_id, $_SESSION['user_id']]);
        $_SESSION['success'] = 'Review deleted successfully';
    } catch(PDOException $e) {
        error_log("Review deletion error: " . $e->getMessage());
        $_SESSION['error'] = 'Failed to delete review';
    }
    
    redirect(SITE_URL . '/my-reviews.php');
}

// Get user reviews with product details
try {
    $stmt = $pdo->prepare("SELECT r.*, p.name as product_name, p.id as product_id
                           FROM reviews r 
                           JOIN products p ON r.product_id = p.id 
                           WHERE r.user_id = ? 
                           ORDER BY r.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $reviews = $stmt->fetchAll();
} catch(PDOException $e) {
    error_log("Reviews fetch error: " . $e->getMessage());
    $reviews = [];
}

include 'includes/header.php';
?>

<style>
.review-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.review-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    border-color: var(--gold);
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.review-product-name {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--emerald-green);
    margin-bottom: 5px;
}

.review-stars {
    color: var(--gold);
    font-size: 1.2rem;
    margin-bottom: 10px;
}

.review-date {
    color: #999;
    font-size: 0.9rem;
}

.review-text {
    color: #666;
    line-height: 1.8;
    font-size: 1rem;
    margin-bottom: 15px;
}

.review-actions {
    display: flex;
    gap: 10px;
}

.btn-delete-review {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-delete-review:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
}

.btn-view-product {
    background: white;
    color: var(--emerald-green);
    border: 2px solid var(--emerald-green);
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
}

.btn-view-product:hover {
    background: var(--emerald-green);
    color: white;
    transform: translateY(-2px);
}

.no-reviews-container {
    text-align: center;
    padding: 60px 20px;
}

.no-reviews-icon {
    font-size: 5rem;
    color: var(--gold);
    opacity: 0.5;
    margin-bottom: 20px;
}
</style>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <h1 class="section-title">My Reviews</h1>
    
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
                        <a href="invoices.php" class="d-block p-2 rounded" style="text-decoration: none; color: inherit;">
                            <i class="fas fa-file-invoice"></i> My Invoices
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="my-reviews.php" class="d-block p-2 rounded" style="background: var(--emerald-green); color: white; text-decoration: none;">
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
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if(count($reviews) > 0): ?>
                <?php foreach($reviews as $review): ?>
                <div class="review-card">
                    <div class="review-header">
                        <div>
                            <h5 class="review-product-name"><?php echo htmlspecialchars($review['product_name']); ?></h5>
                            <div class="review-stars">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star<?php echo $i <= $review['rating'] ? '' : '-o'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <div class="review-date">
                                <i class="far fa-calendar"></i> <?php echo date('F d, Y', strtotime($review['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="review-text">
                        <?php echo nl2br(htmlspecialchars($review['review_text'])); ?>
                    </div>
                    
                    <div class="review-actions">
                        <a href="product.php?id=<?php echo $review['product_id']; ?>" class="btn-view-product">
                            <i class="fas fa-eye"></i> View Product
                        </a>
                        
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this review?');">
                            <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                            <button type="submit" name="delete_review" class="btn-delete-review">
                                <i class="fas fa-trash"></i> Delete Review
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="glass-card">
                    <div class="no-reviews-container">
                        <div class="no-reviews-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3 style="color: var(--emerald-green);">No Reviews Yet</h3>
                        <p class="text-muted mb-4">You haven't written any reviews yet. Share your experience with products you've purchased!</p>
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
