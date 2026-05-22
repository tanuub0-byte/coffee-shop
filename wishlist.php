<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect(SITE_URL . '/login.php?redirect=wishlist');
}

$page_title = 'My Wishlist';
$user_id = $_SESSION['user_id'];

// Initialize wishlist system
$wishlist_error = null;
$wishlist_items = [];

try {
    // Check if wishlist table exists, create if not
    $stmt = $pdo->query("SHOW TABLES LIKE 'wishlist'");
    if($stmt->rowCount() === 0) {
        // Create wishlist table automatically
        $createTableSQL = "CREATE TABLE IF NOT EXISTS wishlist (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            product_id INT UNSIGNED NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_user_product (user_id, product_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        $pdo->exec($createTableSQL);
    }
    
    // Get wishlist items - only show active products
    $stmt = $pdo->prepare("SELECT w.*, p.*, pi.image_path, c.name as category_name 
                           FROM wishlist w
                           JOIN products p ON w.product_id = p.id
                           LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                           LEFT JOIN categories c ON p.category_id = c.id
                           WHERE w.user_id = ? AND p.status = 1
                           ORDER BY w.created_at DESC");
    $stmt->execute([$user_id]);
    $wishlist_items = $stmt->fetchAll();
    
} catch(PDOException $e) {
    // Handle database errors gracefully
    $wishlist_error = "Wishlist system not initialized. Please contact administrator.";
    error_log("Wishlist Error: " . $e->getMessage());
}

include 'includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <h1 class="section-title">
        <i class="fas fa-heart" style="color: var(--gold);"></i> My Wishlist
    </h1>
    
    <?php if($wishlist_error): ?>
        <div class="alert alert-warning text-center py-5">
            <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #ff9800;"></i>
            <h3 class="mt-4"><?php echo htmlspecialchars($wishlist_error); ?></h3>
            <p class="text-muted">The wishlist feature is temporarily unavailable.</p>
            <a href="shop.php" class="btn btn-luxury mt-3">
                <i class="fas fa-shopping-bag"></i> Continue Shopping
            </a>
        </div>
    <?php elseif(empty($wishlist_items)): ?>
        <div class="text-center py-5">
            <i class="fas fa-heart-broken" style="font-size: 5rem; color: var(--gold); opacity: 0.5;"></i>
            <h3 class="mt-4">Your wishlist is empty</h3>
            <p class="text-muted">Save your favorite products here</p>
            <a href="shop.php" class="btn btn-luxury mt-3">
                <i class="fas fa-shopping-bag"></i> Start Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach($wishlist_items as $item): ?>
            <div class="col-lg-3 col-md-6" id="wishlist-item-<?php echo $item['product_id']; ?>">
                <div class="product-card">
                    <div class="product-image">
                        <?php 
                        $wishlistImage = getProductImage($item['image_path'] ?? '', 'assets/images/no-image.svg');
                        ?>
                        <img src="<?php echo htmlspecialchars($wishlistImage); ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             onerror="this.src='assets/images/no-image.svg'">
                        
                        <?php if($item['discount_price']): ?>
                            <span class="product-badge">
                                <?php echo getDiscountPercent($item['price'], $item['discount_price']); ?>% OFF
                            </span>
                        <?php endif; ?>
                        
                        <?php if($item['stock_quantity'] <= 0): ?>
                            <span class="product-badge" style="background: #d32f2f;">Out of Stock</span>
                        <?php endif; ?>
                        
                        <button class="wishlist-heart active" 
                                onclick="removeFromWishlist(<?php echo $item['product_id']; ?>)" 
                                title="Remove from Wishlist">
                            <i class="fas fa-heart"></i>
                        </button>
                        
                        <div class="product-overlay">
                            <button class="btn" onclick="window.location.href='product.php?id=<?php echo $item['id']; ?>'" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <?php if($item['stock_quantity'] > 0): ?>
                                <button class="btn" onclick="addToCartFromWishlist(<?php echo $item['product_id']; ?>)" title="Add to Cart">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="product-info">
                        <small class="text-muted"><?php echo htmlspecialchars($item['category_name']); ?></small>
                        <h5 class="product-title">
                            <a href="product.php?id=<?php echo $item['id']; ?>" style="text-decoration: none; color: inherit;">
                                <?php echo htmlspecialchars($item['name']); ?>
                            </a>
                        </h5>
                        
                        <div class="product-rating mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        
                        <div class="product-price mb-3">
                            <?php echo formatPriceIndian($item['discount_price'] ?? $item['price']); ?>
                            <?php if($item['discount_price']): ?>
                                <span class="old-price"><?php echo formatPriceIndian($item['price']); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <?php if($item['stock_quantity'] > 0): ?>
                                <button class="btn btn-luxury btn-sm w-100" onclick="addToCartFromWishlist(<?php echo $item['product_id']; ?>)">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm w-100" disabled>
                                    Out of Stock
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <p class="text-muted">
                <i class="fas fa-info-circle"></i> 
                You have <?php echo count($wishlist_items); ?> item<?php echo count($wishlist_items) != 1 ? 's' : ''; ?> in your wishlist
            </p>
        </div>
    <?php endif; ?>
</div>

<style>
.wishlist-heart {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(255, 255, 255, 0.9);
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 10;
}

.wishlist-heart i {
    font-size: 1.2rem;
    color: #ccc;
}

.wishlist-heart.active i {
    color: #e74c3c;
}

.wishlist-heart:hover {
    transform: scale(1.1);
    background: white;
}
</style>

<script>
function addToCartFromWishlist(productId) {
    addToCart(productId, 1);
}

function removeFromWishlist(productId) {
    if(confirm('Remove this item from your wishlist?')) {
        $.ajax({
            url: 'ajax/wishlist.php',
            method: 'POST',
            data: {
                action: 'remove',
                product_id: productId
            },
            success: function(response) {
                const data = JSON.parse(response);
                if(data.success) {
                    toastr.success(data.message);
                    $('#wishlist-item-' + productId).fadeOut(300, function() {
                        $(this).remove();
                        
                        // Check if wishlist is empty
                        if($('.product-card').length === 0) {
                            location.reload();
                        }
                    });
                    updateWishlistCount();
                } else {
                    toastr.error(data.message);
                }
            }
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>
