<?php
require_once 'config.php';
$page_title = 'Shop';

// Get filters
$category = $_GET['category'] ?? 2;
print_r($category);
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'latest';
$min_price = $_GET['min_price'] ?? 0;
$max_price =  100000;

// Build query - only show active products
$query = "SELECT p.*, pi.image_path, c.name as category_name 
          FROM products p 
          LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
          LEFT JOIN categories c ON p.category_id = c.id
          WHERE p.status = 1";

$params = [];

if($category) {
    $query .= " AND p.category_id = ?";
    $params[] = $category;
}

if($search) {
    $query .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " AND (p.discount_price BETWEEN ? AND ? OR p.price BETWEEN ? AND ?)";
$params[] = $min_price;
$params[] = $max_price;
$params[] = $min_price;
$params[] = $max_price;

// Sorting
switch($sort) {
    case 'price_low':
        $query .= " ORDER BY COALESCE(p.discount_price, p.price) ASC";
        break;
    case 'price_high':
        $query .= " ORDER BY COALESCE(p.discount_price, p.price) DESC";
        break;
    case 'name':
        $query .= " ORDER BY p.name ASC";
        break;
    default:
        $query .= " ORDER BY p.created_at DESC";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();
// print_r($products);

// Get categories for filter
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

include 'includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <h1 class="section-title">Our Collection</h1>
    
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="glass-card">
                <h5 style="color: var(--emerald-green); margin-bottom: 20px;">Filters</h5>
                
                <form method="GET" action="" id="filterForm">
                    <!-- Search -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-select" id="categoryFilter">
                            <option value="">All Categories</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $category == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Price Range -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Price Range</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control" placeholder="Min" value="<?php echo $min_price; ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control" placeholder="Max" value="<?php echo $max_price; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sort -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Sort By</label>
                        <select name="sort" class="form-select" id="sortFilter">
                            <option value="latest" <?php echo $sort == 'latest' ? 'selected' : ''; ?>>Latest</option>
                            <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name: A-Z</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-luxury w-100">Apply Filters</button>
                    <a href="shop.php" class="btn btn-luxury-outline w-100 mt-2">Clear Filters</a>
                </form>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="col-lg-9">
            <div class="mb-3">
                <p class="text-muted">Showing <?php echo count($products); ?> products</p>
            </div>
            
            <?php if(count($products) > 0): ?>
                <div class="row g-4">
                    <?php foreach($products as $product): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="product-card">
                            <div class="product-image">
                                <?php 
                                $imagePath = getProductImage($product['image_path'] ?? '', 'assets/images/no-image.svg');
                                ?>
                                <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     onerror="this.src='assets/images/no-image.svg'">
                                <?php if($product['discount_price']): ?>
                                    <span class="product-badge">
                                        <?php echo getDiscountPercent($product['price'], $product['discount_price']); ?>% OFF
                                    </span>
                                <?php endif; ?>
                                <?php if($product['stock_quantity'] <= 0): ?>
                                    <span class="product-badge" style="background: #d32f2f;">Out of Stock</span>
                                <?php endif; ?>
                                <div class="product-overlay">
                                    <button class="btn" onclick="window.location.href='product.php?id=<?php echo $product['id']; ?>'" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <?php if($product['stock_quantity'] > 0): ?>
                                        <button class="btn" onclick="addToCart(<?php echo $product['id']; ?>)" title="Add to Cart">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    <?php endif; ?>
                                    <button class="btn" onclick="addToWishlist(<?php echo $product['id']; ?>)" title="Add to Wishlist">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="product-info">
                                <small class="text-muted"><?php echo htmlspecialchars($product['category_name']); ?></small>
                                <h5 class="product-title">
                                    <a href="product.php?id=<?php echo $product['id']; ?>" style="text-decoration: none; color: inherit;">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </h5>
                                <div class="product-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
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
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-search" style="font-size: 4rem; color: var(--gold); opacity: 0.5;"></i>
                    <h4 class="mt-3">No products found</h4>
                    <p class="text-muted">Try adjusting your filters</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
