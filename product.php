<?php
require_once 'config.php';

$product_id = (int)($_GET['id'] ?? 0);

// Validate product exists and is active
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p 
                       LEFT JOIN categories c ON p.category_id = c.id 
                       WHERE p.id = ? AND p.status = 1");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if(!$product) {
    $_SESSION['error'] = 'Product not found';
    redirect(SITE_URL . '/shop.php');
}

// Get product images
$images = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC");
$images->execute([$product_id]);
$product_images = $images->fetchAll();

// Get reviews
$reviews = $pdo->prepare("SELECT r.*, u.name as user_name FROM reviews r 
                          JOIN users u ON r.user_id = u.id 
                          WHERE r.product_id = ? 
                          ORDER BY r.created_at DESC");
$reviews->execute([$product_id]);
$product_reviews = $reviews->fetchAll();

// Calculate average rating
$avg_rating = $pdo->prepare("SELECT AVG(rating) as avg FROM reviews WHERE product_id = ?");
$avg_rating->execute([$product_id]);
$average = $avg_rating->fetch()['avg'] ?? 0;

// Check if user already reviewed this product
$user_has_reviewed = false;
if(isLoggedIn()) {
    $check_review = $pdo->prepare("SELECT id FROM reviews WHERE product_id = ? AND user_id = ?");
    $check_review->execute([$product_id, $_SESSION['user_id']]);
    $user_has_reviewed = $check_review->fetch() ? true : false;
}

// Related products - only show active products
$related = $pdo->prepare("SELECT p.*, pi.image_path FROM products p 
                          LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                          WHERE p.category_id = ? AND p.id != ? AND p.status = 1 LIMIT 4");
$related->execute([$product['category_id'], $product_id]);
$related_products = $related->fetchAll();

$page_title = $product['name'];
include 'includes/header.php';
?>

<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
/* Premium Product Detail Page Styles */
.product-detail-section {
    margin-top: 120px;
    margin-bottom: 80px;
}

.product-image-container {
    position: relative;
    overflow: hidden;
    border-radius: 25px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    background: white;
    padding: 0;
    height: 650px;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 10px;
}

.product-main-image:hover {
    transform: scale(1.05);
}

.product-thumbnails {
    display: flex;
    gap: 15px;
    margin-top: 20px;
    flex-wrap: wrap;
    padding: 0 15px;
}

.product-thumbnail {
    width: calc(25% - 12px);
    height: 120px;
    object-fit: cover;
    border-radius: 15px;
    cursor: pointer;
    border: 3px solid transparent;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.product-thumbnail:hover {
    border-color: var(--gold);
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.product-thumbnail.active {
    border-color: var(--emerald-green);
}

.product-info-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    position: sticky;
    top: 100px;
    height: fit-content;
}

.product-category-badge {
    display: inline-block;
    background: linear-gradient(135deg, var(--emerald-green), var(--gold));
    color: white;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 0.85rem;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 15px;
}

.product-detail-title {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    color: var(--emerald-green);
    font-weight: 700;
    margin-bottom: 20px;
    line-height: 1.3;
}

.product-rating-wrapper {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}

.product-stars {
    color: var(--gold);
    font-size: 1.2rem;
}

.product-rating-text {
    color: #666;
    font-size: 0.95rem;
}

.product-price-section {
    background: linear-gradient(135deg, #f8f9fa, #ffffff);
    padding: 25px;
    border-radius: 20px;
    margin-bottom: 30px;
    border: 2px solid var(--gold);
}

.product-current-price {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--gold);
    margin-bottom: 10px;
}

.product-original-price {
    font-size: 1.3rem;
    color: #999;
    text-decoration: line-through;
    margin-right: 15px;
}

.product-discount-badge {
    display: inline-block;
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    padding: 8px 20px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1rem;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.product-description {
    color: #666;
    line-height: 1.8;
    font-size: 1.05rem;
    margin-bottom: 25px;
}

.product-stock-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    border-radius: 25px;
    font-weight: 600;
    margin-bottom: 25px;
}

.product-stock-badge.in-stock {
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    color: white;
}

.product-stock-badge.out-of-stock {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
}

.quantity-label {
    font-weight: 600;
    color: var(--emerald-green);
    font-size: 1.1rem;
}

.quantity-controls {
    display: flex;
    align-items: center;
    background: white;
    border: 2px solid var(--emerald-green);
    border-radius: 50px;
    overflow: hidden;
}

.quantity-btn {
    background: transparent;
    border: none;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--emerald-green);
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.quantity-btn:hover {
    background: var(--emerald-green);
    color: white;
}

.quantity-input {
    border: none;
    width: 60px;
    text-align: center;
    font-weight: 600;
    font-size: 1.1rem;
    color: var(--emerald-green);
}

.product-actions {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn-add-cart {
    flex: 1;
    background: linear-gradient(135deg, var(--emerald-green), var(--gold));
    color: white;
    border: none;
    padding: 18px 35px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    transition: all 0.4s ease;
    box-shadow: 0 10px 30px rgba(1, 68, 33, 0.3);
    position: relative;
    overflow: hidden;
}

.btn-add-cart::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--gold), var(--emerald-green));
    transition: left 0.4s ease;
}

.btn-add-cart:hover::before {
    left: 0;
}

.btn-add-cart span, .btn-add-cart i {
    position: relative;
    z-index: 1;
}

.btn-add-cart:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(1, 68, 33, 0.4);
}

.btn-wishlist {
    background: white;
    color: var(--emerald-green);
    border: 2px solid var(--emerald-green);
    padding: 18px 30px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.btn-wishlist:hover {
    background: var(--emerald-green);
    color: white;
    transform: translateY(-3px);
}

.product-features {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-top: 30px;
    padding-top: 30px;
    border-top: 2px solid #f0f0f0;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 15px;
    transition: all 0.3s ease;
}

.feature-item:hover {
    background: var(--emerald-green);
    color: white;
    transform: translateX(5px);
}

.feature-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--emerald-green), var(--gold));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
}

.feature-item:hover .feature-icon {
    background: white;
    color: var(--emerald-green);
}

.no-image-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 650px;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 25px;
}

.no-image-placeholder i {
    font-size: 5rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

@media (max-width: 992px) {
    .product-info-card {
        position: static;
        margin-top: 30px;
    }
    
    .product-detail-title {
        font-size: 2rem;
    }
    
    .product-current-price {
        font-size: 2rem;
    }
    
    .product-image-container {
        height: 500px;
    }
}

@media (max-width: 768px) {
    .product-thumbnail {
        width: calc(33.333% - 10px);
    }
    
    .product-actions {
        flex-direction: column;
    }
    
    .btn-add-cart, .btn-wishlist {
        width: 100%;
    }
    
    .product-features {
        grid-template-columns: 1fr;
    }
    
    .product-image-container {
        height: 400px;
    }
}
</style>

<div class="container product-detail-section">
    <div class="row g-4">
        <!-- Product Images -->
        <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
            <div class="product-image-container">
                <?php if(count($product_images) > 0): ?>
                    <?php 
                    $mainImage = getProductImage($product_images[0]['image_path'] ?? '', 'assets/images/no-image.svg');
                    ?>
                    <img src="<?php echo htmlspecialchars($mainImage); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="product-main-image" 
                         id="mainProductImage"
                         onerror="this.src='assets/images/no-image.svg'">
                <?php else: ?>
                    <div class="no-image-placeholder">
                        <i class="fas fa-image"></i>
                        <p class="text-muted">No image available</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if(count($product_images) > 1): ?>
            <div class="product-thumbnails">
                <?php foreach($product_images as $index => $img): ?>
                    <?php 
                    $thumbImage = getProductImage($img['image_path'] ?? '', '');
                    if($thumbImage): 
                    ?>
                    <img src="<?php echo htmlspecialchars($thumbImage); ?>" 
                         alt="Product thumbnail" 
                         class="product-thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" 
                         onclick="changeMainImage(this, '<?php echo htmlspecialchars($thumbImage); ?>')"
                         onerror="this.style.display='none'">
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Product Info -->
        <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
            <div class="product-info-card">
                <span class="product-category-badge">
                    <i class="fas fa-tag"></i> <?php echo htmlspecialchars($product['category_name']); ?>
                </span>
                
                <h1 class="product-detail-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="product-rating-wrapper">
                    <div class="product-stars">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star<?php echo $i <= round($average) ? '' : '-o'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <span class="product-rating-text">
                        <?php echo number_format($average, 1); ?> (<?php echo count($product_reviews); ?> reviews)
                    </span>
                </div>
                
                <div class="product-price-section">
                    <div class="product-current-price">
                        <?php echo formatPriceIndian($product['discount_price'] ?? $product['price']); ?>
                    </div>
                    <?php if($product['discount_price']): ?>
                        <div>
                            <span class="product-original-price">
                                <?php echo formatPriceIndian($product['price']); ?>
                            </span>
                            <span class="product-discount-badge">
                                <i class="fas fa-fire"></i> <?php echo getDiscountPercent($product['price'], $product['discount_price']); ?>% OFF
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="product-description">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </div>
                
                <div>
                    <?php if($product['stock_quantity'] > 0): ?>
                        <span class="product-stock-badge in-stock">
                            <i class="fas fa-check-circle"></i> In Stock (<?php echo $product['stock_quantity']; ?> available)
                        </span>
                    <?php else: ?>
                        <span class="product-stock-badge out-of-stock">
                            <i class="fas fa-times-circle"></i> Out of Stock
                        </span>
                    <?php endif; ?>
                </div>
                
                <?php if($product['stock_quantity'] > 0): ?>
                <div class="quantity-selector">
                    <span class="quantity-label">Quantity:</span>
                    <div class="quantity-controls">
                        <button class="quantity-btn" onclick="decreaseQuantity()">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" id="productQuantity" class="quantity-input" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" readonly>
                        <button class="quantity-btn" onclick="increaseQuantity(<?php echo $product['stock_quantity']; ?>)">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                
                <div class="product-actions">
                    <button class="btn-add-cart" onclick="addToCart(<?php echo $product_id; ?>, document.getElementById('productQuantity').value)">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Add to Cart</span>
                    </button>
                    <button class="btn-wishlist" onclick="addToWishlist(<?php echo $product_id; ?>)">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>
                
                <div class="product-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <span>Free Shipping</span>
                    </div>
                    <div class="feature-item feature-brew-guide" onclick="openBrewGuide()" style="cursor: pointer;">
                        <div class="feature-icon">
                            <i class="fas fa-coffee"></i>
                        </div>
                        <span>Brew Guide</span>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <span>Secure Payment</span>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <span>Premium Quality</span>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

   
    <!-- Reviews Section -->
    <div class="row mt-5" data-aos="fade-up" data-aos-duration="1000">
        <div class="col-12">
            <div class="glass-card">
                <h4 style="color: var(--emerald-green); margin-bottom: 30px;">
                    <i class="fas fa-star" style="color: var(--gold);"></i> Customer Reviews
                </h4>
                
                <!-- Review Submission Form -->
                <?php if(isLoggedIn()): ?>
                    <?php if(!$user_has_reviewed): ?>
                    <div class="review-form-container mb-4 pb-4 border-bottom">
                        <h5 style="color: var(--emerald-green); margin-bottom: 20px;">Write a Review</h5>
                        <form id="reviewForm">
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label" style="font-weight: 600;">Your Rating</label>
                                <div class="star-rating-input">
                                    <input type="radio" name="rating" value="5" id="star5" required>
                                    <label for="star5"><i class="fas fa-star"></i></label>
                                    <input type="radio" name="rating" value="4" id="star4">
                                    <label for="star4"><i class="fas fa-star"></i></label>
                                    <input type="radio" name="rating" value="3" id="star3">
                                    <label for="star3"><i class="fas fa-star"></i></label>
                                    <input type="radio" name="rating" value="2" id="star2">
                                    <label for="star2"><i class="fas fa-star"></i></label>
                                    <input type="radio" name="rating" value="1" id="star1">
                                    <label for="star1"><i class="fas fa-star"></i></label>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="review_text" class="form-label" style="font-weight: 600;">Your Review</label>
                                <textarea class="form-control" id="review_text" name="review_text" rows="4" 
                                          placeholder="Share your experience with this product..." 
                                          required minlength="10"></textarea>
                                <small class="text-muted">Minimum 10 characters</small>
                            </div>
                            
                            <button type="submit" class="btn btn-luxury">
                                <i class="fas fa-paper-plane"></i> Submit Review
                            </button>
                        </form>
                        <div id="reviewMessage" class="mt-3"></div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle"></i> You have already reviewed this product. 
                        <a href="my-reviews.php" style="color: var(--emerald-green); font-weight: 600;">View your reviews</a>
                    </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-warning mb-4">
                        <i class="fas fa-sign-in-alt"></i> Please <a href="login.php" style="color: var(--emerald-green); font-weight: 600;">login</a> to write a review
                    </div>
                <?php endif; ?>
                
                <!-- Display Reviews -->
                <h5 style="color: var(--emerald-green); margin-bottom: 20px; margin-top: 30px;">
                    All Reviews (<?php echo count($product_reviews); ?>)
                </h5>
                
                <?php if(count($product_reviews) > 0): ?>
                    <?php foreach($product_reviews as $index => $review): ?>
                    <div class="review-item mb-4 pb-4 border-bottom" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6><?php echo htmlspecialchars($review['user_name']); ?></h6>
                                <div class="product-rating">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star<?php echo $i <= $review['rating'] ? '' : '-o'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <small class="text-muted"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></small>
                        </div>
                        <p class="mt-2"><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No reviews yet. Be the first to review this product!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    <?php if(count($related_products) > 0): ?>
    <div class="row mt-5" data-aos="fade-up" data-aos-duration="1000">
        <div class="col-12">
            <h3 class="section-title">You May Also Like</h3>
            <div class="row g-4">
                <?php foreach($related_products as $index => $rel): ?>
                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="<?php echo $index * 100; ?>">
                    <div class="product-card">
                        <div class="product-image">
                            <?php 
                            $relImagePath = getProductImage($rel['image_path'] ?? '', 'assets/images/no-image.svg');
                            ?>
                            <img src="<?php echo htmlspecialchars($relImagePath); ?>" 
                                 alt="<?php echo htmlspecialchars($rel['name']); ?>"
                                 onerror="this.src='assets/images/no-image.svg'">
                            <div class="product-overlay">
                                <button class="btn" onclick="window.location.href='product.php?id=<?php echo $rel['id']; ?>'">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="product-info">
                            <h5 class="product-title"><?php echo htmlspecialchars($rel['name']); ?></h5>
                            <div class="product-price">
                                <?php echo formatPriceIndian($rel['discount_price'] ?? $rel['price']); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Brew Guide Modal -->
<div class="modal fade" id="brewGuideModal" tabindex="-1" aria-labelledby="brewGuideModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content brew-modal">
            <div class="modal-header brew-modal-header">
                <h3 class="modal-title" id="brewGuideModalLabel">
                    <i class="fas fa-coffee"></i> Perfect Brew Guide
                </h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body brew-modal-body">
                <div class="brew-intro">
                    <p class="lead">Unlock the full potential of <strong><?php echo htmlspecialchars($product['name']); ?></strong> with our expert brewing tips.</p>
                </div>
                
                <div class="row g-4 mt-3">
                    <!-- French Press -->
                    <div class="col-md-6">
                        <div class="brew-method-card">
                            <div class="brew-method-icon">
                                <i class="fas fa-mug-hot"></i>
                            </div>
                            <h5>French Press</h5>
                            <ul class="brew-steps">
                                <li><strong>Ratio:</strong> 1:15 (coffee to water)</li>
                                <li><strong>Grind:</strong> Coarse</li>
                                <li><strong>Water Temp:</strong> 195-205°F (90-96°C)</li>
                                <li><strong>Brew Time:</strong> 4 minutes</li>
                                <li><strong>Tip:</strong> Stir after 1 minute for even extraction</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Pour Over -->
                    <div class="col-md-6">
                        <div class="brew-method-card">
                            <div class="brew-method-icon">
                                <i class="fas fa-filter"></i>
                            </div>
                            <h5>Pour Over</h5>
                            <ul class="brew-steps">
                                <li><strong>Ratio:</strong> 1:16 (coffee to water)</li>
                                <li><strong>Grind:</strong> Medium-fine</li>
                                <li><strong>Water Temp:</strong> 200°F (93°C)</li>
                                <li><strong>Brew Time:</strong> 2.5-3 minutes</li>
                                <li><strong>Tip:</strong> Bloom for 30 seconds first</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Espresso -->
                    <div class="col-md-6">
                        <div class="brew-method-card">
                            <div class="brew-method-icon">
                                <i class="fas fa-coffee"></i>
                            </div>
                            <h5>Espresso</h5>
                            <ul class="brew-steps">
                                <li><strong>Dose:</strong> 18-20g for double shot</li>
                                <li><strong>Grind:</strong> Fine</li>
                                <li><strong>Water Temp:</strong> 195-205°F (90-96°C)</li>
                                <li><strong>Brew Time:</strong> 25-30 seconds</li>
                                <li><strong>Tip:</strong> Aim for 2:1 brew ratio</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Cold Brew -->
                    <div class="col-md-6">
                        <div class="brew-method-card">
                            <div class="brew-method-icon">
                                <i class="fas fa-glass-whiskey"></i>
                            </div>
                            <h5>Cold Brew</h5>
                            <ul class="brew-steps">
                                <li><strong>Ratio:</strong> 1:8 (coffee to water)</li>
                                <li><strong>Grind:</strong> Extra coarse</li>
                                <li><strong>Water Temp:</strong> Room temperature</li>
                                <li><strong>Brew Time:</strong> 12-24 hours</li>
                                <li><strong>Tip:</strong> Dilute concentrate 1:1 with water</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="brew-tips mt-4">
                    <h5><i class="fas fa-lightbulb"></i> Pro Tips</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="tip-card">
                                <i class="fas fa-thermometer-half"></i>
                                <p><strong>Water Quality:</strong> Use filtered water for best taste</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="tip-card">
                                <i class="fas fa-clock"></i>
                                <p><strong>Freshness:</strong> Grind just before brewing</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="tip-card">
                                <i class="fas fa-balance-scale"></i>
                                <p><strong>Precision:</strong> Use a scale for consistency</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer brew-modal-footer">
                <button type="button" class="btn btn-luxury-outline" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn btn-luxury" onclick="addToCart(<?php echo $product_id; ?>, document.getElementById('productQuantity').value); $('#brewGuideModal').modal('hide');">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Brew Guide Modal Styles */
.brew-modal {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    border: 2px solid var(--gold);
    border-radius: 25px;
    overflow: hidden;
}

.brew-modal-header {
    background: linear-gradient(135deg, var(--emerald-green), var(--matte-black));
    border-bottom: 2px solid var(--gold);
    padding: 25px 30px;
}

.brew-modal-header .modal-title {
    color: var(--gold);
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    font-weight: 700;
}

.brew-modal-header .modal-title i {
    margin-right: 10px;
    animation: steamRise 2s ease-in-out infinite;
}

@keyframes steamRise {
    0%, 100% { transform: translateY(0); opacity: 1; }
    50% { transform: translateY(-5px); opacity: 0.7; }
}

.brew-modal-body {
    padding: 35px;
    color: #e0e0e0;
}

.brew-intro {
    text-align: center;
    margin-bottom: 20px;
    padding: 20px;
    background: rgba(198, 169, 97, 0.1);
    border-radius: 15px;
    border-left: 4px solid var(--gold);
}

.brew-intro .lead {
    color: #f0f0f0;
    margin: 0;
    font-size: 1.1rem;
}

.brew-intro strong {
    color: var(--gold);
}

.brew-method-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(198, 169, 97, 0.3);
    border-radius: 20px;
    padding: 25px;
    transition: all 0.3s ease;
    height: 100%;
}

.brew-method-card:hover {
    transform: translateY(-5px);
    border-color: var(--gold);
    box-shadow: 0 10px 30px rgba(198, 169, 97, 0.3);
}

.brew-method-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--gold), #d4af37);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 1.8rem;
    color: var(--matte-black);
}

.brew-method-card h5 {
    color: var(--gold);
    text-align: center;
    margin-bottom: 20px;
    font-weight: 600;
    font-size: 1.3rem;
}

.brew-steps {
    list-style: none;
    padding: 0;
    margin: 0;
}

.brew-steps li {
    padding: 10px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    color: #d0d0d0;
    font-size: 0.95rem;
}

.brew-steps li:last-child {
    border-bottom: none;
}

.brew-steps li strong {
    color: var(--gold);
    margin-right: 5px;
}

.brew-tips {
    background: rgba(1, 68, 33, 0.2);
    border-radius: 20px;
    padding: 25px;
    border: 2px solid rgba(1, 68, 33, 0.4);
}

.brew-tips h5 {
    color: var(--gold);
    margin-bottom: 20px;
    font-size: 1.3rem;
}

.brew-tips h5 i {
    margin-right: 10px;
    color: #ffd700;
}

.tip-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(198, 169, 97, 0.3);
    border-radius: 15px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
}

.tip-card:hover {
    background: rgba(198, 169, 97, 0.1);
    transform: translateY(-3px);
}

.tip-card i {
    font-size: 2rem;
    color: var(--gold);
    margin-bottom: 10px;
    display: block;
}

.tip-card p {
    margin: 0;
    color: #d0d0d0;
    font-size: 0.9rem;
}

.tip-card strong {
    color: var(--gold);
    display: block;
    margin-bottom: 5px;
}

.brew-modal-footer {
    background: rgba(0, 0, 0, 0.3);
    border-top: 2px solid rgba(198, 169, 97, 0.3);
    padding: 20px 30px;
}

.brew-modal-footer .btn {
    padding: 12px 30px;
    font-weight: 600;
}

.feature-brew-guide {
    position: relative;
}

.feature-brew-guide::after {
    content: 'Click to view';
    position: absolute;
    bottom: -25px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 0.75rem;
    color: var(--gold);
    opacity: 0;
    transition: opacity 0.3s ease;
    white-space: nowrap;
}

.feature-brew-guide:hover::after {
    opacity: 1;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .brew-modal-body {
        padding: 20px;
    }
    
    .brew-method-card {
        margin-bottom: 15px;
    }
    
    .brew-modal-header .modal-title {
        font-size: 1.4rem;
    }
}
</style>

<!-- AOS Animation Library JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
// Initialize AOS
AOS.init({
    duration: 1000,
    once: true,
    offset: 100
});

// Change main product image
function changeMainImage(thumbnail, imagePath) {
    const mainImage = document.getElementById('mainProductImage');
    mainImage.src = imagePath;
    
    // Update active thumbnail
    document.querySelectorAll('.product-thumbnail').forEach(thumb => {
        thumb.classList.remove('active');
    });
    thumbnail.classList.add('active');
}

// Quantity controls
function increaseQuantity(max) {
    const input = document.getElementById('productQuantity');
    const currentValue = parseInt(input.value);
    if(currentValue < max) {
        input.value = currentValue + 1;
    }
}

function decreaseQuantity() {
    const input = document.getElementById('productQuantity');
    const currentValue = parseInt(input.value);
    if(currentValue > 1) {
        input.value = currentValue - 1;
    }
}

// Legacy function for compatibility
function changeProductImage(imagePath) {
    const mainImage = document.getElementById('mainProductImage');
    if(mainImage) {
        mainImage.src = imagePath;
    }
}

// Open Brew Guide Modal
function openBrewGuide() {
    const modal = new bootstrap.Modal(document.getElementById('brewGuideModal'));
    modal.show();
}

// Review Form Submission
document.addEventListener('DOMContentLoaded', function() {
    const reviewForm = document.getElementById('reviewForm');
    if(reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(reviewForm);
            const messageDiv = document.getElementById('reviewMessage');
            
            fetch('ajax/review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    messageDiv.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> ' + data.message + '</div>';
                    reviewForm.reset();
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    messageDiv.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> ' + data.message + '</div>';
                }
            })
            .catch(error => {
                messageDiv.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> An error occurred. Please try again.</div>';
            });
        });
    }
});
</script>

<style>
/* Star Rating Input Styles */
.star-rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
}

.star-rating-input input[type="radio"] {
    display: none;
}

.star-rating-input label {
    cursor: pointer;
    font-size: 2rem;
    color: #ddd;
    transition: color 0.2s ease;
}

.star-rating-input label:hover,
.star-rating-input label:hover ~ label,
.star-rating-input input[type="radio"]:checked ~ label {
    color: var(--gold);
}

.review-form-container {
    background: rgba(1, 68, 33, 0.05);
    padding: 25px;
    border-radius: 15px;
}
</style>

<?php include 'includes/footer.php'; ?>
