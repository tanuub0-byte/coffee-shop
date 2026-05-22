<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect(SITE_URL . '/login.php?redirect=checkout');
}

if(empty($_SESSION['cart'])) {
    redirect(SITE_URL . '/cart.php');
}

$page_title = 'Checkout';

// Calculate cart totals
$cart_items = [];
$subtotal = 0;

$product_ids = array_keys($_SESSION['cart']);
$placeholders = str_repeat('?,', count($product_ids) - 1) . '?';

$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($product_ids);

while($product = $stmt->fetch()) {
    $quantity = $_SESSION['cart'][$product['id']];
    $price = $product['discount_price'] ?? $product['price'];
    $subtotal += $price * $quantity;
    $cart_items[] = ['product' => $product, 'quantity' => $quantity, 'price' => $price];
}

$discount = 0;
if(isset($_SESSION['coupon'])) {
    $discount = ($subtotal * $_SESSION['coupon']['discount_percent']) / 100;
}

$tax = ($subtotal - $discount) * (TAX_RATE / 100);
$shipping = SHIPPING_CHARGE;
$grand_total = $subtotal - $discount + $tax + $shipping;

// Get user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

include 'includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <h1 class="section-title">Checkout</h1>
    
    <form id="checkoutForm" method="POST" action="process-order.php">
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Billing Details -->
                <div class="glass-card mb-4">
                    <h5 style="color: var(--emerald-green); margin-bottom: 20px;">Billing Details</h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Country *</label>
                            <input type="text" name="country" class="form-control" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Address *</label>
                            <input type="text" name="address" class="form-control" placeholder="Street address" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">City *</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">State / Province *</label>
                            <input type="text" name="state" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">ZIP / Postal Code *</label>
                            <input type="text" name="zip" class="form-control" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Order Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Notes about your order, e.g. special delivery instructions"></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div class="glass-card">
                    <h5 style="color: var(--emerald-green); margin-bottom: 20px;">
                        <i class="fas fa-credit-card"></i> Payment Method
                    </h5>
                    
                    <!-- Stripe Payment -->
                    <div class="payment-option mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="stripe" value="stripe" checked>
                            <label class="form-check-label payment-label" for="stripe">
                                <i class="fab fa-cc-stripe"></i> Credit / Debit Card (Stripe)
                            </label>
                        </div>
                        <div id="stripe-details" class="payment-details mt-2">
                            <div class="alert alert-info">
                                <small><i class="fas fa-info-circle"></i> You will be redirected to Stripe for secure payment</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- UPI Payment -->
                    <div class="payment-option mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="upi" value="upi">
                            <label class="form-check-label payment-label" for="upi">
                                <i class="fas fa-mobile-alt"></i> UPI Payment
                            </label>
                        </div>
                        <div id="upi-details" class="payment-details mt-2" style="display: none;">
                            <div class="upi-input-section">
                                <label class="form-label">Enter UPI ID *</label>
                                <input type="text" name="upi_id" id="upi_id" class="form-control" placeholder="username@upi" pattern="[a-zA-Z0-9._-]+@[a-zA-Z]+" title="Enter valid UPI ID (e.g., username@upi)">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> Example: yourname@paytm, yourname@googlepay, yourname@phonepe
                                </small>
                            </div>
                            <div class="alert alert-warning mt-3">
                                <small><i class="fas fa-exclamation-triangle"></i> Your order will be placed with "Pending Payment" status. Please complete the payment to confirm your order.</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cash on Delivery -->
                    <div class="payment-option mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod">
                            <label class="form-check-label payment-label" for="cod">
                                <i class="fas fa-money-bill-wave"></i> Cash on Delivery
                            </label>
                        </div>
                        <div id="cod-details" class="payment-details mt-2" style="display: none;">
                            <div class="alert alert-warning">
                                <small><i class="fas fa-hand-holding-usd"></i> Pay with cash upon delivery. Additional charges may apply.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="glass-card">
                    <h5 style="color: var(--emerald-green); margin-bottom: 20px;">Order Summary</h5>
                    
                    <div class="mb-3">
                        <?php foreach($cart_items as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><?php echo htmlspecialchars($item['product']['name']); ?> × <?php echo $item['quantity']; ?></span>
                            <strong><?php echo formatPriceIndian($item['price'] * $item['quantity']); ?></strong>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong><?php echo formatPriceIndian($subtotal); ?></strong>
                    </div>
                    
                    <?php if($discount > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Discount:</span>
                        <strong>-<?php echo formatPriceIndian($discount); ?></strong>
                    </div>
                    <?php endif; ?>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (GST):</span>
                        <strong><?php echo formatPriceIndian($tax); ?></strong>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <strong><?php echo formatPriceIndian($shipping); ?></strong>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <h5>Total:</h5>
                        <h5 style="color: var(--gold);"><?php echo formatPriceIndian($grand_total); ?></h5>
                    </div>
                    
                    <button type="submit" class="btn btn-luxury w-100">
                        <i class="fas fa-lock"></i> Place Order
                    </button>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt"></i> Your payment information is secure
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
/* Premium Payment Options Styling */
.payment-option {
    background: rgba(255, 255, 255, 0.5);
    border: 2px solid transparent;
    border-radius: 15px;
    padding: 15px;
    transition: all 0.3s ease;
}

.payment-option:hover {
    background: rgba(255, 255, 255, 0.8);
    border-color: var(--gold);
    transform: translateX(5px);
}

.payment-option .form-check-input:checked ~ .payment-label {
    color: var(--emerald-green);
    font-weight: 600;
}

.payment-label {
    font-size: 1.05rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
}

.payment-label i {
    font-size: 1.3rem;
    color: var(--gold);
}

.payment-details {
    margin-left: 30px;
    padding: 15px;
    background: rgba(248, 249, 250, 0.8);
    border-radius: 10px;
}

.upi-input-section {
    background: white;
    padding: 20px;
    border-radius: 12px;
    border: 2px solid var(--emerald-green);
}

.upi-input-section .form-control {
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    padding: 12px 15px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.upi-input-section .form-control:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 0.2rem rgba(198, 169, 97, 0.25);
}

.upi-input-section .form-label {
    font-weight: 600;
    color: var(--emerald-green);
    margin-bottom: 10px;
}

.form-check-input:checked {
    background-color: var(--emerald-green);
    border-color: var(--emerald-green);
}

.alert-info {
    background: linear-gradient(135deg, rgba(52, 152, 219, 0.1), rgba(41, 128, 185, 0.1));
    border-left: 4px solid #3498db;
    color: #2c3e50;
}

.alert-warning {
    background: linear-gradient(135deg, rgba(243, 156, 18, 0.1), rgba(230, 126, 34, 0.1));
    border-left: 4px solid #f39c12;
    color: #2c3e50;
}
</style>

<script>
// Payment method toggle
$('input[name="payment_method"]').on('change', function() {
    $('.payment-details').slideUp(300);
    $('#' + $(this).val() + '-details').slideDown(300);
    
    // Make UPI ID required only when UPI is selected
    if($(this).val() === 'upi') {
        $('#upi_id').attr('required', true);
    } else {
        $('#upi_id').attr('required', false);
    }
});

// Form validation
$('#checkoutForm').on('submit', function(e) {
    const paymentMethod = $('input[name="payment_method"]:checked').val();
    
    if(paymentMethod === 'upi') {
        const upiId = $('#upi_id').val().trim();
        
        if(!upiId) {
            e.preventDefault();
            toastr.error('Please enter your UPI ID');
            $('#upi_id').focus();
            return false;
        }
        
        // Validate UPI ID format
        const upiPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z]+$/;
        if(!upiPattern.test(upiId)) {
            e.preventDefault();
            toastr.error('Please enter a valid UPI ID (e.g., username@upi)');
            $('#upi_id').focus();
            return false;
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>
