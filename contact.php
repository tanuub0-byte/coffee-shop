<?php
require_once 'config.php';
$page_title = 'Contact Us';

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    // Here you would typically send an email or save to database
    // For now, we'll just show a success message
    $success = 'Thank you for contacting us! We will get back to you soon.';
}

include 'includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <h1 class="section-title">Contact Us</h1>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card">
                <h4 style="color: var(--emerald-green); margin-bottom: 20px;">Send us a Message</h4>
                
                <form method="POST" action="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Your Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="6" required></textarea>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-luxury">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="glass-card">
                <h4 style="color: var(--emerald-green); margin-bottom: 20px;">Get in Touch</h4>
                
                <div class="mb-4">
                    <h6><i class="fas fa-map-marker-alt" style="color: var(--gold);"></i> Address</h6>
                    <p>123 Luxury Avenue<br>Rajkot, RJK 360007<br>Gujrat</p>
                </div>
                
                <div class="mb-4">
                    <h6><i class="fas fa-phone" style="color: var(--gold);"></i> Phone</h6>
                    <p>+91 9235667309</p>
                </div>
                
                <div class="mb-4">
                    <h6><i class="fas fa-envelope" style="color: var(--gold);"></i> Email</h6>
                    <p>info@coffeeheaven.com<br>support@coffeeheaven.com</p>
                </div>
                
                <div class="mb-4">
                    <h6><i class="fas fa-clock" style="color: var(--gold);"></i> Business Hours</h6>
                    <p>
                        Monday - Friday: 7:00 AM - 9:00 PM<br>
                        Saturday: 8:00 AM - 10:00 PM<br>
                        Sunday: 8:00 AM - 8:00 PM
                    </p>
                </div>
                
                <div>
                    <h6 style="color: var(--emerald-green);">Follow Us</h6>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
