<div class="admin-sidebar">
    <div class="sidebar-header">
        <h4>COFFEE HEAVEN</h4>
        <p class="mb-0">Admin Panel</p>
    </div>
    
    <ul class="sidebar-menu">
        <li>
            <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        
        <li class="menu-title">Products</li>
        <li>
            <a href="products.php">
                <i class="fas fa-box"></i> All Products
            </a>
        </li>
        <li>
            <a href="add-product.php">
                <i class="fas fa-plus-circle"></i> Add Product
            </a>
        </li>
        <li>
            <a href="categories.php">
                <i class="fas fa-tags"></i> Categories
            </a>
        </li>
        
        <li class="menu-title">Orders</li>
        <li>
            <a href="orders.php">
                <i class="fas fa-shopping-cart"></i> All Orders
            </a>
        </li>
        
        <li class="menu-title">Users</li>
        <li>
            <a href="users.php">
                <i class="fas fa-users"></i> All Users
            </a>
        </li>
        
        <li class="menu-title">Reviews</li>
        <li>
            <a href="reviews.php">
                <i class="fas fa-star"></i> Manage Reviews
            </a>
        </li>
        
        <li class="menu-title">Marketing</li>
        <li>
            <a href="coupons.php">
                <i class="fas fa-ticket-alt"></i> Coupons
            </a>
        </li>
        <li>
            <a href="newsletter.php">
                <i class="fas fa-envelope"></i> Newsletter
            </a>
        </li>
        
        <li class="menu-title">Settings</li>
        <li>
            <a href="settings.php">
                <i class="fas fa-cog"></i> Site Settings
            </a>
        </li>
        
        <li class="menu-title">Account</li>
        <li>
            <a href="<?php echo SITE_URL; ?>">
                <i class="fas fa-home"></i> View Site
            </a>
        </li>
        <li>
            <a href="<?php echo SITE_URL; ?>/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>
