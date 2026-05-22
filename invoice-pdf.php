<?php
require_once 'config.php';

// Import DomPDF classes at the top level (required by PHP)
if(file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

use Dompdf\Dompdf;
use Dompdf\Options;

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

// Check if DomPDF classes are available
$use_dompdf = class_exists('Dompdf\Dompdf');

if($use_dompdf) {
    // Use DomPDF if available
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    
    $dompdf = new Dompdf($options);
    
    // Generate HTML for PDF
    ob_start();
    include 'invoice-pdf-template.php';
    $html = ob_get_clean();
    
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    $filename = 'invoice-' . str_pad($order_id, 6, '0', STR_PAD_LEFT) . '.pdf';
    $dompdf->stream($filename, ['Attachment' => true]);
    
} else {
    // Fallback: Use browser print to PDF
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Download Invoice</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body {
                font-family: Arial, sans-serif;
                padding: 40px;
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            }
            .message-box {
                max-width: 600px;
                margin: 100px auto;
                background: white;
                padding: 40px;
                border-radius: 15px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
                text-align: center;
            }
            .icon {
                font-size: 4rem;
                color: #C6A961;
                margin-bottom: 20px;
            }
            .btn-custom {
                background: linear-gradient(135deg, #014421, #C6A961);
                color: white;
                border: none;
                padding: 12px 30px;
                border-radius: 25px;
                font-weight: 600;
                text-decoration: none;
                display: inline-block;
                margin: 10px;
            }
            .btn-custom:hover {
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(1, 68, 33, 0.3);
            }
        </style>
    </head>
    <body>
        <div class="message-box">
            <div class="icon">
                <i class="fas fa-file-pdf"></i>
            </div>
            <h3 style="color: #014421; margin-bottom: 20px;">Download Invoice as PDF</h3>
            <p style="color: #666; margin-bottom: 30px;">
                To download this invoice as PDF, please open the invoice view and use your browser's "Print to PDF" feature.
            </p>
            <div>
                <a href="invoice-view.php?id=<?php echo $order_id; ?>" target="_blank" class="btn-custom">
                    <i class="fas fa-eye"></i> Open Invoice
                </a>
                <a href="invoices.php" class="btn-custom" style="background: white; color: #014421; border: 2px solid #014421;">
                    <i class="fas fa-arrow-left"></i> Back to Invoices
                </a>
            </div>
            <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px; text-align: left;">
                <h6 style="color: #014421; margin-bottom: 15px;"><i class="fas fa-info-circle"></i> How to Save as PDF:</h6>
                <ol style="color: #666; font-size: 0.9rem; margin: 0;">
                    <li>Click "Open Invoice" button above</li>
                    <li>Press Ctrl+P (Windows) or Cmd+P (Mac)</li>
                    <li>Select "Save as PDF" as the printer</li>
                    <li>Click "Save" and choose your location</li>
                </ol>
            </div>
            <div style="margin-top: 20px; padding: 15px; background: #fff3cd; border-radius: 10px; border-left: 4px solid #ffc107;">
                <p style="margin: 0; color: #856404; font-size: 0.9rem;">
                    <i class="fas fa-lightbulb"></i> <strong>Note:</strong> To enable automatic PDF generation, install DomPDF library using Composer: <code>composer require dompdf/dompdf</code>
                </p>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>
