<?php
require_once '../config.php';

if(!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$success = '';
$error = '';

// Get categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Protection
    if(!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $price = (float)$_POST['price'];
        $discount_price = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : NULL;
        $stock_quantity = (int)$_POST['stock_quantity'];
        $category_id = (int)$_POST['category_id'];
        $featured = $_POST['featured'] ?? 'no';
        
        // Validate prices
        if($price < 0) {
            $error = 'Price cannot be negative';
        } elseif($discount_price !== NULL && $discount_price < 0) {
            $error = 'Discount price cannot be negative';
        } elseif($discount_price !== NULL && $discount_price >= $price) {
            $error = 'Discount price must be less than regular price';
        } elseif($stock_quantity < 0) {
            $error = 'Stock quantity cannot be negative';
        } else {
            try {
                // Insert product
                $stmt = $pdo->prepare("INSERT INTO products (name, description, price, discount_price, stock_quantity, category_id, featured) 
                                       VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $description, $price, $discount_price, $stock_quantity, $category_id, $featured]);
                
                $product_id = $pdo->lastInsertId();
                
                // Handle image upload
                if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] === 0) {
                    $upload_dir = '../uploads/products/';
                    if(!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_extension = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
                    $new_filename = 'product_' . $product_id . '_' . time() . '.' . $file_extension;
                    $upload_path = $upload_dir . $new_filename;
                    
                    if(move_uploaded_file($_FILES['product_image']['tmp_name'], $upload_path)) {
                        $image_path = 'uploads/products/' . $new_filename;
                        $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, 1)")
                            ->execute([$product_id, $image_path]);
                    }
                }
                
                $success = 'Product added successfully!';
            } catch(PDOException $e) {
                $error = 'Failed to add product: ' . $e->getMessage();
            }
        }
    }
}

$page_title = 'Add Product';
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Add New Product</h2>
            <a href="products.php" class="btn btn-luxury-outline">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>
        
        <?php if($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="glass-card">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Product Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Category *</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Stock Quantity *</label>
                                <input type="number" name="stock_quantity" class="form-control" min="0" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Regular Price (₹) *</label>
                                <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Discount Price (₹)</label>
                                <input type="number" name="discount_price" class="form-control" step="0.01" min="0">
                                <small class="text-muted">Leave empty if no discount</small>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="4"></textarea>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Product Image</label>
                                <input type="file" name="product_image" class="form-control" accept="image/*">
                                <small class="text-muted">Recommended: 800x800px, JPG or PNG</small>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-check">
                                    <input type="checkbox" name="featured" value="yes" class="form-check-input" id="featured">
                                    <label class="form-check-label" for="featured">
                                        Mark as Featured Product
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn btn-luxury">
                                    <i class="fas fa-plus"></i> Add Product
                                </button>
                                <a href="products.php" class="btn btn-luxury-outline ms-2">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="glass-card">
                    <h5 style="color: var(--emerald-green); margin-bottom: 20px;">
                        <i class="fas fa-info-circle"></i> Tips
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Use clear, descriptive product names</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Add detailed descriptions</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Upload high-quality images</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Set competitive prices</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Keep stock quantities updated</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
