<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

$order_id = (int)($_GET['id'] ?? 0);

// Get order details - ensure user owns this order
try {
    $stmt = $pdo->prepare("SELECT o.*, u.name as customer_name, u.email as customer_email 
                           FROM orders o 
                           JOIN users u ON o.user_id = u.id 
                           WHERE o.id = ? AND o.user_id = ?");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    $order = $stmt->fetch();
    
    if(!$order) {
        $_SESSION['error'] = 'Invoice not found';
        redirect(SITE_URL . '/invoices.php');
    }
    
    // Get order items
    $stmt = $pdo->prepare("SELECT oi.*, p.name as product_name 
                           FROM order_items oi 
                           JOIN products p ON oi.product_id = p.id 
                           WHERE oi.order_id = ?");
    $stmt->execute([$order_id]);
    $order_items = $stmt->fetchAll();
    
} catch(PDOException $e) {
    error_log("Invoice fetch error: " . $e->getMessage());
    $_SESSION['error'] = 'Failed to load invoice';
    redirect(SITE_URL . '/invoices.php');
}

// Calculate subtotal
$subtotal = 0;
foreach($order_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$page_title = 'Invoice #' . str_pad($order_id, 6, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Coffee Heaven</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --emerald-green: #014421;
            --gold: #C6A961;
            --matte-black: #1a1a1a;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 40px 0;
        }
        
        .invoice-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            border-radius: 15px;
            overflow: hidden;
        }
        
        .invoice-header {
            background: linear-gradient(135deg, var(--emerald-green), var(--matte-black));
            color: white;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }
        
        .invoice-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: var(--gold);
            opacity: 0.1;
            border-radius: 50%;
        }
        
        .invoice-logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 10px;
        }
        
        .invoice-title {
            font-size: 1.8rem;
            font-weight: 600;
            margin-top: 20px;
        }
        
        .invoice-body {
            padding: 40px;
        }
        
        .invoice-info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid var(--gold);
        }
        
        .info-box h6 {
            color: var(--emerald-green);
            font-weight: 700;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }
        
        .info-box p {
            margin-bottom: 5px;
            color: #666;
        }
        
        .invoice-table {
            width: 100%;
            margin-bottom: 30px;
        }
        
        .invoice-table thead {
            background: var(--emerald-green);
            color: white;
        }
        
        .invoice-table th {
            padding: 15px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .invoice-table td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .invoice-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .invoice-summary {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .summary-row:last-child {
            border-bottom: none;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid var(--emerald-green);
        }
        
        .summary-row.total {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--emerald-green);
        }
        
        .invoice-footer {
            background: var(--emerald-green);
            color: white;
            padding: 30px 40px;
            text-align: center;
        }
        
        .invoice-footer h5 {
            color: var(--gold);
            margin-bottom: 15px;
        }
        
        .print-button {
            background: linear-gradient(135deg, var(--gold), #d4af37);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        
        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(198, 169, 97, 0.4);
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .invoice-container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .print-button {
                display: none;
            }
        }
        
        @media (max-width: 768px) {
            .invoice-info-section {
                grid-template-columns: 1fr;
            }
            
            .invoice-header, .invoice-body, .invoice-footer {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center mb-4">
            <button onclick="window.print()" class="print-button">
                <i class="fas fa-print"></i> Print Invoice
            </button>
        </div>
        
        <div class="invoice-container">
            <!-- Invoice Header -->
            <div class="invoice-header">
                <div class="invoice-logo">
                    <i class="fas fa-coffee"></i> Coffee Heaven
                </div>
                <p style="margin: 0; opacity: 0.9;">Premium Coffee Experience</p>
                <div class="invoice-title">
                    INVOICE #<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?>
                </div>
            </div>
            
            <!-- Invoice Body -->
            <div class="invoice-body">
                <!-- Invoice Info Section -->
                <div class="invoice-info-section">
                    <div class="info-box">
                        <h6><i class="fas fa-building"></i> From</h6>
                        <p><strong>Coffee Heaven</strong></p>
                        <p>Mumbai, India</p>
                        <p>Phone: +91 1234567890</p>
                        <p>Email: admin@coffeeheaven.com</p>
                    </div>
                    
                    <div class="info-box">
                        <h6><i class="fas fa-user"></i> Bill To</h6>
                        <p><strong><?php echo htmlspecialchars($order['customer_name']); ?></strong></p>
                        <p><?php echo htmlspecialchars($order['customer_email']); ?></p>
                        <p><strong>Order Date:</strong> <?php echo date('F d, Y', strtotime($order['created_at'])); ?></p>
                        <p><strong>Payment Status:</strong> 
                            <span style="color: <?php echo $order['payment_status'] === 'completed' ? '#28a745' : '#ffc107'; ?>; font-weight: 600;">
                                <?php echo ucfirst($order['payment_status']); ?>
                            </span>
                        </p>
                    </div>
                </div>
                
                <!-- Order Items Table -->
                <table class="invoice-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th style="text-align: center;">Quantity</th>
                            <th style="text-align: right;">Price</th>
                            <th style="text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($order_items as $index => $item): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><strong><?php echo htmlspecialchars($item['product_name']); ?></strong></td>
                            <td style="text-align: center;"><?php echo $item['quantity']; ?></td>
                            <td style="text-align: right;"><?php echo formatPriceIndian($item['price']); ?></td>
                            <td style="text-align: right;"><strong><?php echo formatPriceIndian($item['price'] * $item['quantity']); ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <!-- Invoice Summary -->
                <div class="invoice-summary">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span><strong><?php echo formatPriceIndian($subtotal); ?></strong></span>
                    </div>
                    
                    <?php if(isset($order['tax_amount']) && $order['tax_amount'] > 0): ?>
                    <div class="summary-row">
                        <span>Tax (<?php echo TAX_RATE; ?>%):</span>
                        <span><strong><?php echo formatPriceIndian($order['tax_amount']); ?></strong></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if(isset($order['shipping_charge']) && $order['shipping_charge'] > 0): ?>
                    <div class="summary-row">
                        <span>Shipping Charge:</span>
                        <span><strong><?php echo formatPriceIndian($order['shipping_charge']); ?></strong></span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="summary-row total">
                        <span>TOTAL AMOUNT:</span>
                        <span><?php echo formatPriceIndian($order['total_amount']); ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Invoice Footer -->
            <div class="invoice-footer">
                <h5><i class="fas fa-heart"></i> Thank You for Your Order!</h5>
                <p style="margin: 0; opacity: 0.9;">We appreciate your business and hope you enjoy your premium coffee experience.</p>
                <p style="margin-top: 15px; margin-bottom: 0; font-size: 0.9rem;">
                    <i class="fas fa-phone"></i> +91 1234567890 | 
                    <i class="fas fa-envelope"></i> support@coffeeheaven.com | 
                    <i class="fas fa-globe"></i> www.coffeeheaven.com
                </p>
            </div>
        </div>
    </div>
</body>
</html>
