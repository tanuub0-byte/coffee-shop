<?php
require_once 'config.php';

if(isLoggedIn()) {
    redirect(SITE_URL . '/dashboard.php');
}

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            redirect(SITE_URL . '/dashboard.php');
        } else {
            $error = 'Invalid email or password';
        }
    }
}

$page_title = 'Login';
include 'includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="glass-card">
                <h2 class="text-center mb-4" style="color: var(--emerald-green);">Welcome Back</h2>
                
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    
                    <button type="submit" class="btn btn-luxury w-100 mb-3">Login</button>
                    
                    <div class="text-center">
                        <a href="forgot-password.php" style="color: var(--gold);">Forgot Password?</a>
                    </div>
                    
                    <hr>
                    
                    <div class="text-center">
                        <p>Don't have an account? <a href="register.php" style="color: var(--emerald-green); font-weight: 600;">Register Now</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
