<?php
require_once '../config.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

// Check if user is logged in
if(!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to use wishlist', 'login_required' => true]);
    exit;
}

// CSRF Protection (except for read-only operations)
if($action !== 'count' && $action !== 'check') {
    $token = $_POST['csrf_token'] ?? '';
    if(!verifyCSRFToken($token)) {
        echo json_encode(['success' => false, 'message' => 'Invalid security token']);
        exit;
    }
}

$user_id = $_SESSION['user_id'];

// Initialize wishlist table if not exists
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'wishlist'");
    if($stmt->rowCount() === 0) {
        // Create wishlist table automatically
        $createTableSQL = "CREATE TABLE IF NOT EXISTS wishlist (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            product_id INT UNSIGNED NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_user_product (user_id, product_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        $pdo->exec($createTableSQL);
    }
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Wishlist system not initialized']);
    error_log("Wishlist Table Creation Error: " . $e->getMessage());
    exit;
}

switch($action) {
    case 'add':
        try {
            $product_id = (int)$_POST['product_id'];
            
            // Check if product exists and is active
            $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ? AND status = 1");
            $stmt->execute([$product_id]);
            if(!$stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Product not found or unavailable']);
                exit;
            }
            
            // Check if already in wishlist
            $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$user_id, $product_id]);
            
            if($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Already in wishlist', 'in_wishlist' => true]);
            } else {
                // Add to wishlist
                $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
                $stmt->execute([$user_id, $product_id]);
                echo json_encode(['success' => true, 'message' => 'Added to wishlist', 'in_wishlist' => true]);
            }
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error occurred']);
            error_log("Wishlist Add Error: " . $e->getMessage());
        }
        break;
        
    case 'remove':
        try {
            $product_id = (int)$_POST['product_id'];
            
            $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$user_id, $product_id]);
            
            if($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Removed from wishlist', 'in_wishlist' => false]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Product not in wishlist']);
            }
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error occurred']);
            error_log("Wishlist Remove Error: " . $e->getMessage());
        }
        break;
        
    case 'toggle':
        try {
            $product_id = (int)$_POST['product_id'];
            
            // Verify product exists and is active
            $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ? AND status = 1");
            $stmt->execute([$product_id]);
            if(!$stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Product not found or unavailable']);
                exit;
            }
            
            // Check if in wishlist
            $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$user_id, $product_id]);
            
            if($stmt->fetch()) {
                // Remove from wishlist
                $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
                $stmt->execute([$user_id, $product_id]);
                
                // Get updated count
                $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
                $stmt->execute([$user_id]);
                $count = $stmt->fetch()['count'];
                
                echo json_encode([
                    'success' => true, 
                    'status' => 'removed',
                    'message' => 'Removed from wishlist', 
                    'in_wishlist' => false,
                    'count' => $count
                ]);
            } else {
                // Add to wishlist (UNIQUE constraint prevents duplicates)
                try {
                    $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
                    $stmt->execute([$user_id, $product_id]);
                    
                    // Get updated count
                    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                    $count = $stmt->fetch()['count'];
                    
                    echo json_encode([
                        'success' => true, 
                        'status' => 'added',
                        'message' => 'Added to wishlist', 
                        'in_wishlist' => true,
                        'count' => $count
                    ]);
                } catch(PDOException $e) {
                    // Handle duplicate entry error
                    if($e->getCode() == 23000) {
                        echo json_encode(['success' => false, 'message' => 'Already in wishlist']);
                    } else {
                        throw $e; // Re-throw to outer catch
                    }
                }
            }
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error occurred']);
            error_log("Wishlist Toggle Error: " . $e->getMessage());
        }
        break;
        
    case 'count':
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $result = $stmt->fetch();
            echo json_encode(['count' => $result['count']]);
        } catch(PDOException $e) {
            echo json_encode(['count' => 0]);
            error_log("Wishlist Count Error: " . $e->getMessage());
        }
        break;
        
    case 'check':
        try {
            $product_id = (int)$_POST['product_id'];
            $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$user_id, $product_id]);
            echo json_encode(['in_wishlist' => $stmt->fetch() ? true : false]);
        } catch(PDOException $e) {
            echo json_encode(['in_wishlist' => false]);
            error_log("Wishlist Check Error: " . $e->getMessage());
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
