<?php
// ============================================================================
// ADMIN PASSWORD RESET TOOL
// ============================================================================
// Use this tool to reset admin password if you forgot it
// ============================================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = '';
$success = false;

// Database connection
try {
    $pdo = new PDO("mysql:host=localhost;dbname=aurelia_coffee", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if($new_password !== $confirm_password) {
        $message = "Passwords do not match!";
    } else if(strlen($new_password) < 6) {
        $message = "Password must be at least 6 characters!";
    } else {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND role = 'admin'");
        $stmt->execute([$email]);
        
        if($stmt->fetch()) {
            // Update password
            $password_hash = password_hash($new_password, PASSWORD_BCRYPT);
            $update = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
            $update->execute([$password_hash, $email]);
            
            $message = "Password reset successfully! You can now login with your new password.";
            $success = true;
        } else {
            $message = "Admin user with this email not found!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Admin Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #014421, #111111);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .reset-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
        }
        .reset-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .reset-header i {
            font-size: 3rem;
            color: #C6A961;
        }
        .reset-header h2 {
            color: #014421;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="reset-card">
    <div class="reset-header">
        <i class="fas fa-key"></i>
        <h2>Reset Admin Password</h2>
        <p class="text-muted">Enter your admin email and new password</p>
    </div>
    
    <?php if($message): ?>
        <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>">
            <i class="fas fa-<?php echo $success ? 'check-circle' : 'exclamation-circle'; ?>"></i>
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div class="text-center">
            <a href="login.php" class="btn btn-success btn-lg">
                <i class="fas fa-sign-in-alt"></i> Go to Login
            </a>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-envelope"></i> Admin Email
                </label>
                <input type="email" name="email" class="form-control" required 
                       placeholder="admin@aureliacoffee.com" value="admin@aureliacoffee.com">
            </div>
            
            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-lock"></i> New Password
                </label>
                <input type="password" name="new_password" class="form-control" required 
                       placeholder="Enter new password" minlength="6">
                <small class="text-muted">Minimum 6 characters</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-lock"></i> Confirm Password
                </label>
                <input type="password" name="confirm_password" class="form-control" required 
                       placeholder="Confirm new password" minlength="6">
            </div>
            
            <button type="submit" class="btn btn-primary w-100 mb-3">
                <i class="fas fa-save"></i> Reset Password
            </button>
            
            <div class="text-center">
                <a href="login.php" class="text-decoration-none">
                    <i class="fas fa-arrow-left"></i> Back to Login
                </a>
            </div>
        </form>
    <?php endif; ?>
    
    <hr class="my-4">
    
    <div class="alert alert-info mb-0">
        <strong>Default Credentials:</strong><br>
        Email: admin@aureliacoffee.com<br>
        Password: admin123
    </div>
</div>

</body>
</html>
