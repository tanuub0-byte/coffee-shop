<?php
require_once '../config.php';

if(!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    try {
        $site_name = sanitize($_POST['site_name']);
        $admin_email = sanitize($_POST['admin_email']);
        $tax_rate = sanitize($_POST['tax_rate']);
        $shipping_charge = sanitize($_POST['shipping_charge']);
        
        $settings = [
            'site_name' => $site_name,
            'admin_email' => $admin_email,
            'tax_rate' => $tax_rate,
            'shipping_charge' => $shipping_charge
        ];
        
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        
        foreach($settings as $key => $value) {
            $stmt->execute([$key, $value]);
        }
        
        $_SESSION['success'] = "Settings updated successfully!";
        redirect('settings.php');
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
}

$settings = [];
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch(PDOException $e) {
    $_SESSION['error'] = "Database error. Run REPAIR_SITE_SETTINGS.sql in phpMyAdmin.";
    $settings = [];
}

$page_title = 'Site Settings';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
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
        <h2 class="mb-4">Site Settings</h2>
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="glass-card mb-4">
                    <h5 class="mb-3" style="color: var(--emerald-green);">General Settings</h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Site Name</label>
                            <input type="text" name="site_name" class="form-control" 
                                   value="<?php echo htmlspecialchars($settings['site_name'] ?? SITE_NAME); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Admin Email</label>
                            <input type="email" name="admin_email" class="form-control" 
                                   value="<?php echo htmlspecialchars($settings['admin_email'] ?? ADMIN_EMAIL); ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tax Rate (%)</label>
                                <input type="number" name="tax_rate" class="form-control" step="0.01" 
                                       value="<?php echo htmlspecialchars($settings['tax_rate'] ?? TAX_RATE); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shipping Charge (₹)</label>
                                <input type="number" name="shipping_charge" class="form-control" step="0.01" 
                                       value="<?php echo htmlspecialchars($settings['shipping_charge'] ?? SHIPPING_CHARGE); ?>" required>
                            </div>
                        </div>
                        
                        <button type="submit" name="update_settings" class="btn btn-luxury">
                            <i class="fas fa-save"></i> Save Settings
                        </button>
                    </form>
                </div>
                
            
            </div>
            
            <div class="col-lg-4">
                <div class="glass-card mb-4">
                    <h5 class="mb-3" style="color: var(--emerald-green);">System Information</h5>
                    <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                    <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
                    <p><strong>Database:</strong> <?php echo DB_NAME; ?></p>
                    <p><strong>Site URL:</strong> <?php echo SITE_URL; ?></p>
                </div>
                
                <div class="glass-card">
                    <h5 class="mb-3" style="color: var(--emerald-green);">Quick Actions</h5>
                    <a href="<?php echo SITE_URL; ?>" class="btn btn-luxury-outline w-100 mb-2" target="_blank">
                        <i class="fas fa-external-link-alt"></i> View Site
                    </a>
                    <a href="<?php echo SITE_URL; ?>/logout.php" class="btn btn-luxury-outline w-100">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
