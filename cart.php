<?php
require_once 'config.php';
$page_title = 'Shopping Cart';

$cart_items = [];
$subtotal = 0;

if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($product_ids) - 1) . '?';
    
    // Only get active products
    $stmt = $pdo->prepare("SELECT p.*, pi.image_path FROM products p 
                           LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                           WHERE p.id IN ($placeholders) AND p.status = 1");
    $stmt->execute($product_ids);
    
    while($product = $stmt->fetch()) {
        $quantity = $_SESSION['cart'][$product['id']];
        $price = $product['discount_price'] ?? $product['price'];
        $item_total = $price * $quantity;
        $subtotal += $item_total;
        
        $cart_items[] = [
            'product' => $product,
            'quantity' => $quantity,
            'price' => $price,
            'total' => $item_total
        ];
    }
}

// Calculate totals
$discount = 0;
if(isset($_SESSION['coupon'])) {
    $discount = ($subtotal * $_SESSION['coupon']['discount_percent']) / 100;
}

$tax = ($subtotal - $discount) * (TAX_RATE / 100);
$shipping = $subtotal > 0 ? SHIPPING_CHARGE : 0;
$grand_total = $subtotal - $discount + $tax + $shipping;

include 'includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <h1 class="section-title">Shopping Cart</h1>
    
    <?php if(empty($cart_items)): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart" style="font-size: 5rem; color: var(--gold); opacity: 0.5;"></i>
            <h3 class="mt-4">Your cart is empty</h3>
            <p class="text-muted">Add some products to get started</p>
            <a href="shop.php" class="btn btn-luxury mt-3">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="glass-card">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($cart_items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php 
                                            $cartImage = getProductImage($item['product']['image_path'] ?? '', 'assets/images/no-image.svg');
                                            ?>
                                            <img src="<?php echo htmlspecialchars($cartImage); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['product']['name']); ?>" 
                                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px; margin-right: 15px;"
                                                 onerror="this.src='assets/images/no-image.svg'">
                                            <div>
                                                <h6 class="mb-0"><?php echo htmlspecialchars($item['product']['name']); ?></h6>
                                                <small class="text-muted">Stock: <?php echo $item['product']['stock_quantity']; ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <strong style="color: var(--gold);"><?php echo formatPriceIndian($item['price']); ?></strong>
                                    </td>
                                    <td class="align-middle">
                                        <div class="input-group" style="width: 130px;">
                                            <button class="btn btn-sm btn-luxury-outline quantity-btn quantity-minus" 
                                                    onclick="updateCartQuantity(<?php echo $item['product']['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" class="form-control text-center" value="<?php echo $item['quantity']; ?>" readonly>
                                            <button class="btn btn-sm btn-luxury-outline quantity-btn quantity-plus" 
                                                    onclick="updateCartQuantity(<?php echo $item['product']['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <strong style="color: var(--emerald-green);"><?php echo formatPriceIndian($item['total']); ?></strong>
                                    </td>
                                    <td class="align-middle">
                                        <button class="btn btn-sm btn-danger" onclick="removeFromCart(<?php echo $item['product']['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-3">
                    <a href="shop.php" class="btn btn-luxury-outline">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="glass-card">
                    <h5 style="color: var(--emerald-green); margin-bottom: 20px;">Order Summary</h5>
                    
                    <!-- Coupon Code -->
                    <div class="mb-3">
                        <label class="form-label">Have a coupon?</label>
                        <div class="input-group">
                            <input type="text" id="couponCode" class="form-control" placeholder="Enter code" 
                                   value="<?php echo $_SESSION['coupon']['code'] ?? ''; ?>">
                            <button class="btn btn-luxury-outline" onclick="applyCoupon()">Apply</button>
                        </div>
                        <?php if(isset($_SESSION['coupon'])): ?>
                            <small class="text-success">
                                <i class="fas fa-check-circle"></i> Coupon applied: <?php echo $_SESSION['coupon']['discount_percent']; ?>% off
                            </small>
                        <?php endif; ?>
                    </div>
                    
                    <hr>
                    
                    <!-- Price Breakdown -->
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
                        <span>Tax (<?php echo TAX_RATE; ?>% GST):</span>
                        <strong><?php echo formatPriceIndian($tax); ?></strong>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <strong><?php echo formatPriceIndian($shipping); ?></strong>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <h5>Grand Total:</h5>
                        <h5 style="color: var(--gold);"><?php echo formatPriceIndian($grand_total); ?></h5>
                    </div>
                    
                    <a href="checkout.php" class="btn btn-luxury w-100">
                        Proceed to Checkout <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <!-- Trust Badges -->
                <div class="glass-card mt-3">
                    <div class="text-center">
                        <i class="fas fa-shield-alt" style="font-size: 2rem; color: var(--emerald-green);"></i>
                        <p class="mb-0 mt-2"><small>Secure Checkout</small></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
