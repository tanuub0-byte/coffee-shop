<?php
require_once '../config.php';

if(!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$product_id = (int)($_GET['id'] ?? 0);
$success = '';
$error = '';

// Get product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if(!$product) {
    redirect('products.php');
}

// Get categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Get product images
$images = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
$images->execute([$product_id]);
$product_images = $images->fetchAll();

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
        $remove_image = isset($_POST['remove_image']) ? true : false;
        
        try {
            // Update product details
            $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, discount_price = ?, 
                                   stock_quantity = ?, category_id = ?, featured = ? WHERE id = ?");
            $stmt->execute([$name, $description, $price, $discount_price, $stock_quantity, $category_id, $featured, $product_id]);
            
            // Handle image removal
            if($remove_image) {
                // Get all images for this product
                $stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
                $stmt->execute([$product_id]);
                $images_to_delete = $stmt->fetchAll();
                
                // Delete image files from server
                foreach($images_to_delete as $img) {
                    $file_path = '../' . $img['image_path'];
                    if(!empty($img['image_path']) && file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
                
                // Delete image records from database
                $pdo->prepare("DELETE FROM product_images WHERE product_id = ?")
                    ->execute([$product_id]);
                
                $success = 'Product updated and images removed successfully!';
            }
            
            // Handle new image upload
            if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] === 0) {
                // Validate file type
                $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
                $file_type = $_FILES['product_image']['type'];
                
                if(!in_array($file_type, $allowed_types)) {
                    $error = 'Invalid file type. Only JPG, PNG, WEBP, and GIF are allowed.';
                } else {
                    // Validate file size (max 5MB)
                    $max_size = 5 * 1024 * 1024; // 5MB
                    if($_FILES['product_image']['size'] > $max_size) {
                        $error = 'File size too large. Maximum 5MB allowed.';
                    } else {
                        $upload_dir = '../uploads/products/';
                        if(!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0777, true);
                        }
                        
                        // Sanitize filename to prevent path traversal
                        $file_extension = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
                        $new_filename = 'product_' . $product_id . '_' . time() . '.' . $file_extension;
                        $upload_path = $upload_dir . $new_filename;
                        
                        if(move_uploaded_file($_FILES['product_image']['tmp_name'], $upload_path)) {
                            $image_path = 'uploads/products/' . $new_filename;
                            
                            // Delete old images if not already removed
                            if(!$remove_image) {
                                $stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
                                $stmt->execute([$product_id]);
                                $old_images = $stmt->fetchAll();
                                
                                foreach($old_images as $old_img) {
                                    $old_file_path = '../' . $old_img['image_path'];
                                    if(!empty($old_img['image_path']) && file_exists($old_file_path)) {
                                        unlink($old_file_path);
                                    }
                                }
                                
                                // Delete old image records
                                $pdo->prepare("DELETE FROM product_images WHERE product_id = ?")
                                    ->execute([$product_id]);
                            }
                            
                            // Insert new primary image
                            $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, 1)")
                                ->execute([$product_id, $image_path]);
                            
                            $success = 'Product updated and new image uploaded successfully!';
                        } else {
                            $error = 'Failed to upload image. Please try again.';
                        }
                    }
                }
            } elseif(!$remove_image && empty($error)) {
                $success = 'Product updated successfully!';
            }
            
            // Refresh product data
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            
            // Refresh product images
            $images = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
            $images->execute([$product_id]);
            $product_images = $images->fetchAll();
            
        } catch(PDOException $e) {
            $error = 'Failed to update product: ' . $e->getMessage();
        }
    }
}

$page_title = 'Edit Product';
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
            <h2>Edit Product</h2>
            <a href="products.php" class="btn btn-luxury-outline">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>
        
        <?php if($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="glass-card">
                    <form method="POST" enctype="multipart/form-data" id="editProductForm">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Product Name *</label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Category *</label>
                                <select name="category_id" class="form-select" required>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>" <?php echo $cat['id'] == $product['category_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Stock Quantity *</label>
                                <input type="number" name="stock_quantity" class="form-control" value="<?php echo $product['stock_quantity']; ?>" min="0" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Regular Price (₹) *</label>
                                <input type="number" name="price" class="form-control" value="<?php echo $product['price']; ?>" step="0.01" min="0" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Discount Price (₹)</label>
                                <input type="number" name="discount_price" class="form-control" value="<?php echo $product['discount_price']; ?>" step="0.01" min="0">
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
                            </div>
                            
                            <?php if(count($product_images) > 0): ?>
                            <div class="col-12">
                                <label class="form-label">Current Images</label>
                                <div class="row g-3 mb-3">
                                    <?php foreach($product_images as $img): ?>
                                    <div class="col-md-4">
                                        <div class="image-preview-card">
                                            <img src="../<?php echo $img['image_path']; ?>" class="img-fluid rounded" alt="Product">
                                            <?php if($img['is_primary']): ?>
                                                <span class="badge bg-success position-absolute top-0 start-0 m-2">Primary</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="alert alert-warning d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <div class="form-check mb-0">
                                        <input type="checkbox" name="remove_image" value="1" class="form-check-input" id="removeImage">
                                        <label class="form-check-label" for="removeImage">
                                            <strong>Remove all current images</strong>
                                            <small class="d-block text-muted">Check this box to delete all existing product images</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <div class="col-12">
                                <label class="form-label">
                                    <?php echo count($product_images) > 0 ? 'Upload New Image (Replace Current)' : 'Upload Product Image'; ?>
                                </label>
                                <input type="file" name="product_image" class="form-control" accept="image/jpeg,image/jpg,image/png,image/webp,image/gif" id="productImage">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> 
                                    Allowed: JPG, PNG, WEBP, GIF | Max size: 5MB
                                    <?php if(count($product_images) > 0): ?>
                                        | Leave empty to keep current image
                                    <?php endif; ?>
                                </small>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-check">
                                    <input type="checkbox" name="featured" value="yes" class="form-check-input" id="featured" 
                                           <?php echo $product['featured'] === 'yes' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="featured">
                                        Mark as Featured Product
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn btn-luxury">
                                    <i class="fas fa-save"></i> Update Product
                                </button>
                                <a href="products.php" class="btn btn-luxury-outline ms-2">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="glass-card">
                    <h5 style="color: var(--emerald-green);">Product Info</h5>
                    <p><strong>Product ID:</strong> <?php echo $product['id']; ?></p>
                    <p><strong>Created:</strong> <?php echo date('M d, Y', strtotime($product['created_at'])); ?></p>
                    <p><strong>Status:</strong> 
                        <?php if($product['stock_quantity'] > 0): ?>
                            <span class="badge bg-success">In Stock</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Out of Stock</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Confirmation before removing images
document.getElementById('removeImage')?.addEventListener('change', function() {
    if(this.checked) {
        if(!confirm('Are you sure you want to remove all current images? This action cannot be undone.')) {
            this.checked = false;
        }
    }
});

// Form submission confirmation
document.getElementById('editProductForm')?.addEventListener('submit', function(e) {
    const removeImage = document.getElementById('removeImage');
    const newImage = document.getElementById('productImage');
    
    if(removeImage && removeImage.checked && (!newImage.files || newImage.files.length === 0)) {
        if(!confirm('You are removing all images without uploading a new one. The product will have no images. Continue?')) {
            e.preventDefault();
            return false;
        }
    }
});

// Image preview
document.getElementById('productImage')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if(file) {
        // Validate file size (5MB)
        if(file.size > 5 * 1024 * 1024) {
            alert('File size too large! Maximum 5MB allowed.');
            this.value = '';
            return;
        }
        
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
        if(!allowedTypes.includes(file.type)) {
            alert('Invalid file type! Only JPG, PNG, WEBP, and GIF are allowed.');
            this.value = '';
            return;
        }
        
        // Show preview (optional)
        const reader = new FileReader();
        reader.onload = function(e) {
            // You can add preview functionality here if needed
            console.log('Image selected:', file.name);
        };
        reader.readAsDataURL(file);
    }
});
</script>

<style>
.image-preview-card {
    position: relative;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 10px;
    transition: all 0.3s ease;
}

.image-preview-card:hover {
    border-color: var(--gold);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.image-preview-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.alert-warning {
    background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%);
    border: 2px solid #ffc107;
}

.alert-warning .form-check-input:checked {
    background-color: #dc3545;
    border-color: #dc3545;
}

.alert-warning .form-check-label strong {
    color: #dc3545;
}
</style>

</body>
</html>
