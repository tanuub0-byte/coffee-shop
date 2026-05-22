<?php
require_once 'config.php';
$page_title = 'Home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Premium Luxury Coffee</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="home-page">
    
<?php include 'includes/header.php'; ?>

<!-- Hero Slideshow Section -->
<section class="hero-slideshow">
    <div class="slideshow-container">
        <!-- Slide 1: Signature Espresso -->
        <div class="slide fade-slide active">
            <div class="slide-image" style="background: linear-gradient(rgba(1, 68, 33, 0.4), rgba(0, 0, 0, 0.6)), url('assets/images/slide-espressso.png') center/cover;"></div>
            <div class="slide-content">
                <span class="slide-badge">Best Seller</span>
                <h1 class="slide-title">Signature Espresso</h1>
                <p class="slide-description">Rich, bold, and perfectly balanced. Experience the finest Italian espresso crafted with premium Arabica beans.</p>
                <div class="slide-price">Starting at <?php echo formatPriceIndian(299); ?></div>
                <div class="slide-actions">
                    <a href="shop.php" class="btn btn-luxury btn-lg">
                        <i class="fas fa-shopping-bag"></i> Order Now
                    </a>
                    <a href="product.php?id=1" class="btn btn-luxury-outline btn-lg">
                        <i class="fas fa-info-circle"></i> Learn More
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 2: Seasonal Special -->
        <div class="slide fade-slide">
            <div class="slide-image" style="background: linear-gradient(rgba(139, 69, 19, 0.4), rgba(0, 0, 0, 0.6)), url('assets/images/slide-seasonall.png') center/cover;"></div>
            <div class="slide-content">
                <span class="slide-badge seasonal">Seasonal Special</span>
                <h1 class="slide-title">Caramel Macchiato</h1>
                <p class="slide-description">Indulge in our limited-time seasonal blend with hints of vanilla and caramel. A perfect treat for coffee lovers.</p>
                <div class="slide-price">Special Price <?php echo formatPriceIndian(399); ?></div>
                <div class="slide-actions">
                    <a href="shop.php?featured=seasonal" class="btn btn-luxury btn-lg">
                        <i class="fas fa-gift"></i> Try Now
                    </a>
                    <a href="about.php" class="btn btn-luxury-outline btn-lg">
                        <i class="fas fa-leaf"></i> Our Story
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 3: Cozy Atmosphere -->
        <div class="slide fade-slide">
            <div class="slide-image" style="background: linear-gradient(rgba(101, 67, 33, 0.4), rgba(0, 0, 0, 0.6)), url('assets/images/slide-lounge.jpg') center/cover;"></div>
            <div class="slide-content">
                <span class="slide-badge premium">Premium Experience</span>
                <h1 class="slide-title">Visit Our Lounge</h1>
                <p class="slide-description">Immerse yourself in luxury. Our cozy lounge offers the perfect ambiance for work, relaxation, or catching up with friends.</p>
                <div class="slide-price">Free WiFi • Comfortable Seating • Premium Service</div>
                <div class="slide-actions">
                    <a href="contact.php" class="btn btn-luxury btn-lg">
                        <i class="fas fa-map-marker-alt"></i> Find Us
                    </a>
                    <a href="shop.php" class="btn btn-luxury-outline btn-lg">
                        <i class="fas fa-coffee"></i> Browse Menu
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 4: Coffee Beans Collection -->
        <div class="slide fade-slide">
            <div class="slide-image" style="background: linear-gradient(rgba(52, 73, 94, 0.4), rgba(0, 0, 0, 0.6)), url('assets/images/slide-beans.jpg') center/cover;"></div>
            <div class="slide-content">
                <span class="slide-badge new">New Arrival</span>
                <h1 class="slide-title">Premium Coffee Beans</h1>
                <p class="slide-description">Freshly roasted, ethically sourced beans from the world's finest coffee regions. Brew perfection at home.</p>
                <div class="slide-price">From <?php echo formatPriceIndian(599); ?> per 250g</div>
                <div class="slide-actions">
                    <a href="shop.php?category=beans" class="btn btn-luxury btn-lg">
                        <i class="fas fa-shopping-cart"></i> Shop Beans
                    </a>
                    <a href="about.php#sustainability" class="btn btn-luxury-outline btn-lg">
                        <i class="fas fa-seedling"></i> Sustainability
                    </a>
                </div>
            </div>
        </div>

        <!-- Navigation Arrows -->
        <button class="slide-nav prev" onclick="changeSlide(-1)">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="slide-nav next" onclick="changeSlide(1)">
            <i class="fas fa-chevron-right"></i>
        </button>

        <!-- Slide Indicators -->
        <div class="slide-indicators">
            <span class="indicator active" onclick="goToSlide(0)"></span>
            <span class="indicator" onclick="goToSlide(1)"></span>
            <span class="indicator" onclick="goToSlide(2)"></span>
            <span class="indicator" onclick="goToSlide(3)"></span>
        </div>
    </div>
</section>

<!-- Mission & Values Section -->
<section class="section-padding mission-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="mission-image-wrapper">
                    <img src="assets/images/coffee-beans-hand.jpg" alt="Our Mission" class="img-fluid rounded-luxury">
                    <div class="mission-badge">
                        <i class="fas fa-award"></i>
                        <span>Award Winning</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="section-subtitle">Our Mission</span>
                <h2 class="section-title-alt">Quality, Community & Sustainability</h2>
                <p class="lead-text">At COFFEE HEAVEN LOUNGE, we're more than just a coffee shop. We're a community dedicated to excellence, sustainability, and creating memorable experiences.</p>
                
                <div class="value-item">
                    <div class="value-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <div class="value-content">
                        <h5>Premium Quality</h5>
                        <p>We source only the finest beans from ethical farms worldwide, ensuring every cup meets our exacting standards.</p>
                    </div>
                </div>

                <div class="value-item">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="value-content">
                        <h5>Community First</h5>
                        <p>Building connections through coffee. We support local communities and create spaces where people come together.</p>
                    </div>
                </div>

                <div class="value-item">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <div class="value-content">
                        <h5>Sustainable Practices</h5>
                        <p>From farm to cup, we're committed to environmental responsibility and supporting sustainable coffee farming.</p>
                    </div>
                </div>

                <a href="about.php" class="btn btn-luxury mt-4">
                    <i class="fas fa-arrow-right"></i> Discover Our Story
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="section-padding">
    <div class="container">
        <h2 class="section-title">Featured Collection</h2>
        <div class="row g-4">
            <?php
            $stmt = $pdo->prepare("SELECT p.*, pi.image_path FROM products p 
                                   LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                                   WHERE p.featured = 'yes' LIMIT 4");
            $stmt->execute();
            $featured = $stmt->fetchAll();
            
            foreach($featured as $product):
            ?>
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo $product['image_path'] ?? 'assets/images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php if($product['discount_price']): ?>
                            <span class="product-badge">SALE</span>
                        <?php endif; ?>
                        <div class="product-overlay">
                            <button class="btn" onclick="quickView(<?php echo $product['id']; ?>)" title="Quick View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn" onclick="addToCart(<?php echo $product['id']; ?>)" title="Add to Cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                            <button class="btn" onclick="addToWishlist(<?php echo $product['id']; ?>)" title="Add to Wishlist">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span>(4.5)</span>
                        </div>
                        <div class="product-price">
                            <?php echo formatPriceIndian($product['discount_price'] ?? $product['price']); ?>
                            <?php if($product['discount_price']): ?>
                                <span class="old-price"><?php echo formatPriceIndian($product['price']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section-padding" style="background: linear-gradient(135deg, var(--emerald-green), var(--matte-black)); color: white;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title text-white">Our Story</h2>
                <p class="lead">At COFFEE LOUNGE, we believe coffee is more than just a beverage—it's an experience, a ritual, a moment of luxury in your day.</p>
                <p>Founded with a passion for excellence, we source the finest beans from around the world and craft each cup with meticulous attention to detail. Our commitment to quality and sustainability ensures that every sip is not just delicious, but also ethically sourced.</p>
                <a href="about.php" class="btn btn-luxury mt-3">Learn More</a>
            </div>
            <div class="col-lg-6">
                <img src="assets/images/about-coffee.jpg" alt="About Us" class="img-fluid rounded" style="box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
            </div>
        </div>
    </div>
</section>

<!-- Best Sellers -->
<section class="section-padding">
    <div class="container">
        <h2 class="section-title">Best Sellers</h2>
        <div class="row g-4">
            <?php
            $stmt = $pdo->prepare("SELECT p.*, pi.image_path FROM products p 
                                   LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                                   ORDER BY p.created_at DESC LIMIT 6");
            $stmt->execute();
            $bestsellers = $stmt->fetchAll();
            
            foreach($bestsellers as $product):
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo $product['image_path'] ?? 'assets/images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="product-overlay">
                            <button class="btn" onclick="quickView(<?php echo $product['id']; ?>)">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn" onclick="addToCart(<?php echo $product['id']; ?>)">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                            <button class="btn" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <div class="product-price">
                            <?php echo formatPriceIndian($product['discount_price'] ?? $product['price']); ?>
                            <?php if($product['discount_price']): ?>
                                <span class="old-price"><?php echo formatPriceIndian($product['price']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section-padding testimonials-section">
    <div class="container">
        <span class="section-subtitle text-center">Customer Reviews</span>
        <h2 class="section-title">What Our Customers Say</h2>
        <p class="text-center text-muted mb-5">Join thousands of satisfied coffee lovers who trust AURÉLIA</p>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="assets/images/customer-1.jpg" alt="Sarah Johnson" class="testimonial-avatar">
                        <div>
                            <h6 class="testimonial-name">Sarah Johnson</h6>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="testimonial-text">"The best coffee I've ever tasted! The quality and presentation are absolutely exceptional. AURÉLIA has become my daily ritual."</p>
                    <div class="testimonial-footer">
                        <i class="fas fa-quote-right"></i>
                        <span class="testimonial-date">2 weeks ago</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="assets/images/customer-2.jpg" alt="Michael Chen" class="testimonial-avatar">
                        <div>
                            <h6 class="testimonial-name">Michael Chen</h6>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="testimonial-text">"AURÉLIA has become my daily ritual. The luxury experience is worth every penny! The ambiance and service are unmatched."</p>
                    <div class="testimonial-footer">
                        <i class="fas fa-quote-right"></i>
                        <span class="testimonial-date">1 month ago</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="assets/images/customer-3.jpg" alt="Emma Williams" class="testimonial-avatar">
                        <div>
                            <h6 class="testimonial-name">Emma Williams</h6>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="testimonial-text">"From the packaging to the taste, everything screams premium quality. Highly recommended! Their sustainability efforts are impressive too."</p>
                    <div class="testimonial-footer">
                        <i class="fas fa-quote-right"></i>
                        <span class="testimonial-date">3 weeks ago</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="assets/images/customer-4.jpg" alt="Raj Patel" class="testimonial-avatar">
                        <div>
                            <h6 class="testimonial-name">Raj Patel</h6>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="testimonial-text">"Perfect place for meetings and work. The WiFi is fast, the coffee is amazing, and the atmosphere is just right for productivity."</p>
                    <div class="testimonial-footer">
                        <i class="fas fa-quote-right"></i>
                        <span class="testimonial-date">1 week ago</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="assets/images/customer-5.jpg" alt="Lisa Anderson" class="testimonial-avatar">
                        <div>
                            <h6 class="testimonial-name">Lisa Anderson</h6>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                    </div>
                    <p class="testimonial-text">"Love their seasonal specials! Each visit is a new experience. The staff is knowledgeable and always ready to recommend something new."</p>
                    <div class="testimonial-footer">
                        <i class="fas fa-quote-right"></i>
                        <span class="testimonial-date">2 days ago</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="assets/images/customer-6.jpg" alt="David Kumar" class="testimonial-avatar">
                        <div>
                            <h6 class="testimonial-name">David Kumar</h6>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="testimonial-text">"The coffee beans I ordered online were fresh and aromatic. Brewing at home has never been this good. Will definitely order again!"</p>
                    <div class="testimonial-footer">
                        <i class="fas fa-quote-right"></i>
                        <span class="testimonial-date">5 days ago</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <p class="text-muted mb-3">
                <i class="fas fa-users"></i> Join over 10,000+ satisfied customers
            </p>
            <a href="shop.php" class="btn btn-luxury">
                <i class="fas fa-shopping-bag"></i> Start Your Coffee Journey
            </a>
        </div>
    </div>
</section>


        <!-- Newsletter Section -->
        <div class="newsletter-section">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="newsletter-content">
                        <span class="section-subtitle">Stay Connected</span>
                        <h2 class="section-title-alt">Join Our Coffee Community</h2>
                        <p class="lead-text">Subscribe to our newsletter and get exclusive offers, brewing tips, and be the first to know about new arrivals and seasonal specials.</p>
                        
                        <ul class="newsletter-benefits">
                            <li><i class="fas fa-check-circle"></i> Exclusive discounts & early access</li>
                            <li><i class="fas fa-check-circle"></i> Coffee brewing tips & recipes</li>
                            <li><i class="fas fa-check-circle"></i> New product announcements</li>
                            <li><i class="fas fa-check-circle"></i> Seasonal specials & promotions</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="newsletter-form-wrapper">
                        <form id="newsletterForm" class="newsletter-form">
                            <div class="form-group mb-3">
                                <input type="text" class="form-control form-control-lg" placeholder="Your Name" required>
                            </div>
                            <div class="form-group mb-3">
                                <input type="email" class="form-control form-control-lg" placeholder="Your Email Address" required>
                            </div>
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                                <label class="form-check-label" for="agreeTerms">
                                    I agree to receive marketing emails and accept the <a href="#">privacy policy</a>
                                </label>
                            </div>
                            <button type="submit" class="btn btn-luxury btn-lg w-100">
                                <i class="fas fa-envelope"></i> Subscribe Now
                            </button>
                        </form>
                        
                        <div class="newsletter-trust mt-4">
                            <p class="text-muted text-center">
                                <i class="fas fa-lock"></i> We respect your privacy. Unsubscribe anytime.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media Links -->
        <div class="social-media-section mt-5">
            <div class="text-center">
                <h5 class="mb-4">Connect With Us</h5>
                <div class="social-links">
                    <a href="https://facebook.com/aureliacoffee" target="_blank" class="social-link facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://instagram.com/aureliacoffee" target="_blank" class="social-link instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://twitter.com/aureliacoffee" target="_blank" class="social-link twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://youtube.com/aureliacoffee" target="_blank" class="social-link youtube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="https://pinterest.com/aureliacoffee" target="_blank" class="social-link pinterest">
                        <i class="fab fa-pinterest"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
