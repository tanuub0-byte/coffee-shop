    <!-- Footer -->
    <footer class="footer-luxury">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <img src="<?php echo SITE_URL; ?>/assets/images/logo1.jpg" alt="COFFEE HEAVEN" class="footer-logo">
                        <h3 class="brand-text-footer">COFFEE HEAVEN LOUNGE</h3>
                        <p class="footer-desc">Experience the finest luxury coffee crafted with passion and precision.</p>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shop.php">Shop</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/about.php">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Store Hours</h5>
                    <ul class="footer-hours">
                        <li><span>Monday - Friday:</span> 7:00 AM - 9:00 PM</li>
                        <li><span>Saturday:</span> 8:00 AM - 10:00 PM</li>
                        <li><span>Sunday:</span> 8:00 AM - 8:00 PM</li>
                    </ul>
                    <div class="footer-contact mt-3">
                        <p><i class="fas fa-phone"></i> +91 9510377825</p>
                        <p><i class="fas fa-envelope"></i> info@coffeeheaven.com</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Newsletter</h5>
                    <p class="footer-newsletter-text">Subscribe for exclusive offers and updates</p>
                    <form id="newsletterForm" class="newsletter-form">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your email" required>
                            <button class="btn btn-luxury" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                    <div class="footer-address mt-3">
                        <p><i class="fas fa-map-marker-alt"></i> 123 Luxury Avenue, Rajkot, RJK 360007</p>
                    </div>
                </div>
            </div>
            
            <hr class="footer-divider">
            
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="footer-copyright">&copy; 2026 COFFEE HEAVEN LOUNGE. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <ul class="footer-legal">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Refund Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    
    <script>
        // Newsletter Subscription
        $('#newsletterForm').on('submit', function(e) {
            e.preventDefault();
            const email = $(this).find('input[type="email"]').val();
            
            $.ajax({
                url: '<?php echo SITE_URL; ?>/ajax/newsletter.php',
                method: 'POST',
                data: { email: email },
                success: function(response) {
                    const data = JSON.parse(response);
                    if(data.success) {
                        toastr.success(data.message);
                        $('#newsletterForm')[0].reset();
                    } else {
                        toastr.error(data.message);
                    }
                }
            });
        });
    </script>
</body>
</html>
