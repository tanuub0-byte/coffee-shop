<?php
// Start session first before any output
session_start();

// If already logged in as admin, redirect to dashboard
if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: index.php");
    exit();
}

// Include config after session start
require_once '../config.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        
        if($admin && password_verify($password, $admin['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_name'] = $admin['name'];
            $_SESSION['user_email'] = $admin['email'];
            $_SESSION['role'] = $admin['role'];
            
            // Redirect to admin dashboard
            header("Location: index.php");
            exit();
        } else {
            $error = 'Invalid email or password, or you are not an admin.';
        }
    } catch(PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - COFFEE HEAVEN LOUNGE</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #014421, #111111);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            width: 100%;
        }
        .admin-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .admin-logo h2 {
            font-family: 'Playfair Display', serif;
            color: #014421;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .admin-logo p {
            color: #C6A961;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="admin-login-card">
    <div class="admin-logo">
        <i class="fas fa-shield-alt" style="font-size: 3rem; color: #C6A961;"></i>
        <h2>COFFEE HEAVEN</h2>
        <p>Admin Panel Login</p>
    </div>
    
    <?php if($error): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">
                <i class="fas fa-envelope"></i> Email Address
            </label>
            <input type="email" name="email" class="form-control" required autofocus 
                   placeholder="admin@coffeeheaven.com">
        </div>
        
        <div class="mb-3">
            <label class="form-label">
                <i class="fas fa-lock"></i> Password
            </label>
            <input type="password" name="password" class="form-control" required 
                   placeholder="Enter your password" >
        </div>
        
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember">Remember me</label>
        </div>
        
        <button type="submit" class="btn btn-luxury w-100 mb-3">
            <i class="fas fa-sign-in-alt"></i> Login to Admin Panel
        </button>
        
        <hr>
        
        <div class="text-center">
            <a href="../index.php" style="color: #014421; text-decoration: none;">
                <i class="fas fa-home"></i> Back to Website
            </a>
        </div>
    </form>
    
    <div class="alert alert-info mt-4">
        <strong>Default Admin Credentials:</strong><br>
        Email: admin@coffeeheaven.com<br>
        Password: admin123
    </div>
</div>

</body>
</html>
