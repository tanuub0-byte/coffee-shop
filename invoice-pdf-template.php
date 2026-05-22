<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .invoice-header {
            background: #014421;
            color: white;
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .invoice-logo {
            font-size: 28px;
            font-weight: bold;
            color: #C6A961;
            margin-bottom: 5px;
        }
        
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            margin-top: 15px;
        }
        
        .invoice-info {
            margin-bottom: 30px;
        }
        
        .info-section {
            width: 48%;
            display: inline-block;
            vertical-align: top;
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .info-section h4 {
            color: #014421;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        
        .info-section p {
            margin: 5px 0;
            font-size: 12px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table thead {
            background: #014421;
            color: white;
        }
        
        table th {
            padding: 12px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
        }
        
        table td {
            padding: 12px;
            border-bottom: 1px solid #e9ecef;
            font-size: 12px;
        }
        
        table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .invoice-summary {
            width: 50%;
            margin-left: auto;
            background: #f8f9fa;
            padding: 20px;
            margin-top: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .summary-row.total {
            font-size: 18px;
            font-weight: bold;
            color: #014421;
            border-top: 2px solid #014421;
            border-bottom: none;
            margin-top: 10px;
            padding-top: 15px;
        }
        
        .invoice-footer {
            background: #014421;
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 40px;
        }
        
        .invoice-footer h4 {
            color: #C6A961;
            margin-bottom: 10px;
        }
        
        .invoice-footer p {
            margin: 5px 0;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <!-- Invoice Header -->
    <div class="invoice-header">
        <div class="invoice-logo">☕ Coffee Heaven</div>
        <div style="font-size: 12px; opacity: 0.9;">Premium Coffee Experience</div>
        <div class="invoice-title">INVOICE #<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></div>
    </div>
    
    <!-- Invoice Info -->
    <div class="invoice-info">
        <div class="info-section">
            <h4>From</h4>
            <p><strong>Coffee Heaven</strong></p>
            <p>Mumbai, India</p>
            <p>Phone: +91 1234567890</p>
            <p>Email: admin@coffeeheaven.com</p>
        </div>
        
        <div class="info-section" style="margin-left: 3%;">
            <h4>Bill To</h4>
            <p><strong><?php echo htmlspecialchars($order['customer_name']); ?></strong></p>
            <p><?php echo htmlspecialchars($order['customer_email']); ?></p>
            <p><strong>Order Date:</strong> <?php echo date('F d, Y', strtotime($order['created_at'])); ?></p>
            <p><strong>Payment Status:</strong> <?php echo ucfirst($order['payment_status']); ?></p>
        </div>
    </div>
    
    <!-- Order Items Table -->
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th class="text-center">Quantity</th>
                <th class="text-right">Price</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($order_items as $index => $item): ?>
            <tr>
                <td><?php echo $index + 1; ?></td>
                <td><strong><?php echo htmlspecialchars($item['product_name']); ?></strong></td>
                <td class="text-center"><?php echo $item['quantity']; ?></td>
                <td class="text-right"><?php echo formatPriceIndian($item['price']); ?></td>
                <td class="text-right"><strong><?php echo formatPriceIndian($item['price'] * $item['quantity']); ?></strong></td>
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
    
    <!-- Invoice Footer -->
    <div class="invoice-footer">
        <h4>❤ Thank You for Your Order!</h4>
        <p>We appreciate your business and hope you enjoy your premium coffee experience.</p>
        <p style="margin-top: 10px;">
            Phone: +91 1234567890 | Email: support@coffeeheaven.com | Web: www.coffeeheaven.com
        </p>
    </div>
</body>
</html>
