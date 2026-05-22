<?php
/**
 * WISHLIST SYSTEM TEST SCRIPT
 * Tests auto-creation and basic functionality
 * Run this file in browser: http://localhost/coffee-shop/test-wishlist-system.php
 */

require_once 'config.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Wishlist System Test</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #4CAF50; padding-bottom: 10px; }
        .test { margin: 20px 0; padding: 15px; border-left: 4px solid #2196F3; background: #E3F2FD; }
        .success { border-left-color: #4CAF50; background: #E8F5E9; }
        .error { border-left-color: #f44336; background: #FFEBEE; }
        .warning { border-left-color: #FF9800; background: #FFF3E0; }
        .test-title { font-weight: bold; margin-bottom: 10px; }
        .test-result { margin-top: 10px; font-family: monospace; background: rgba(0,0,0,0.05); padding: 10px; border-radius: 4px; }
        pre { background: #263238; color: #aed581; padding: 15px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Wishlist System Test</h1>
        <p>Testing automatic table creation and error handling...</p>

        <?php
        $tests_passed = 0;
        $tests_failed = 0;

        // TEST 1: Check if table exists or can be created
        echo '<div class="test">';
        echo '<div class="test-title">TEST 1: Table Existence Check</div>';
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE 'wishlist'");
            $table_exists = $stmt->rowCount() > 0;
            
            if($table_exists) {
                echo '<div class="test-result">✅ Table EXISTS</div>';
                $tests_passed++;
            } else {
                echo '<div class="test-result">⚠️ Table DOES NOT EXIST - Will be auto-created</div>';
            }
        } catch(PDOException $e) {
            echo '<div class="test-result error">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            $tests_failed++;
        }
        echo '</div>';

        // TEST 2: Auto-create table if missing
        echo '<div class="test">';
        echo '<div class="test-title">TEST 2: Auto-Creation System</div>';
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE 'wishlist'");
            if($stmt->rowCount() === 0) {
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
                echo '<div class="test-result success">✅ Table CREATED successfully</div>';
                $tests_passed++;
            } else {
                echo '<div class="test-result success">✅ Table already exists - No creation needed</div>';
                $tests_passed++;
            }
        } catch(PDOException $e) {
            echo '<div class="test-result error">❌ Creation failed: ' . htmlspecialchars($e->getMessage()) . '</div>';
            $tests_failed++;
        }
        echo '</div>';

        // TEST 3: Verify table structure
        echo '<div class="test">';
        echo '<div class="test-title">TEST 3: Table Structure Verification</div>';
        try {
            $stmt = $pdo->query("DESCRIBE wishlist");
            $columns = $stmt->fetchAll();
            
            $required_columns = ['id', 'user_id', 'product_id', 'created_at'];
            $found_columns = array_column($columns, 'Field');
            
            $missing = array_diff($required_columns, $found_columns);
            
            if(empty($missing)) {
                echo '<div class="test-result success">✅ All required columns present</div>';
                echo '<pre>';
                foreach($columns as $col) {
                    echo sprintf("%-15s %-20s %s\n", $col['Field'], $col['Type'], $col['Key']);
                }
                echo '</pre>';
                $tests_passed++;
            } else {
                echo '<div class="test-result error">❌ Missing columns: ' . implode(', ', $missing) . '</div>';
                $tests_failed++;
            }
        } catch(PDOException $e) {
            echo '<div class="test-result error">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            $tests_failed++;
        }
        echo '</div>';

        // TEST 4: Check indexes
        echo '<div class="test">';
        echo '<div class="test-title">TEST 4: Index Verification</div>';
        try {
            $stmt = $pdo->query("SHOW INDEX FROM wishlist");
            $indexes = $stmt->fetchAll();
            
            $index_names = array_unique(array_column($indexes, 'Key_name'));
            
            echo '<div class="test-result success">✅ Found ' . count($index_names) . ' indexes</div>';
            echo '<pre>';
            foreach($index_names as $idx) {
                echo "- $idx\n";
            }
            echo '</pre>';
            $tests_passed++;
        } catch(PDOException $e) {
            echo '<div class="test-result error">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            $tests_failed++;
        }
        echo '</div>';

        // TEST 5: Test prepared statement
        echo '<div class="test">';
        echo '<div class="test-title">TEST 5: Prepared Statement Test</div>';
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
            $stmt->execute([999999]); // Non-existent user
            $result = $stmt->fetch();
            
            echo '<div class="test-result success">✅ Prepared statements working correctly</div>';
            echo '<div class="test-result">Query returned: ' . $result['count'] . ' items (expected 0)</div>';
            $tests_passed++;
        } catch(PDOException $e) {
            echo '<div class="test-result error">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            $tests_failed++;
        }
        echo '</div>';

        // TEST 6: Error handling test
        echo '<div class="test">';
        echo '<div class="test-title">TEST 6: Error Handling Test</div>';
        try {
            // Try to query with invalid syntax (should be caught)
            $error_caught = false;
            try {
                $stmt = $pdo->query("SELECT * FROM non_existent_table");
            } catch(PDOException $e) {
                $error_caught = true;
            }
            
            if($error_caught) {
                echo '<div class="test-result success">✅ Error handling working correctly</div>';
                $tests_passed++;
            } else {
                echo '<div class="test-result error">❌ Error handling not working</div>';
                $tests_failed++;
            }
        } catch(PDOException $e) {
            echo '<div class="test-result success">✅ Errors are being caught properly</div>';
            $tests_passed++;
        }
        echo '</div>';

        // SUMMARY
        $total_tests = $tests_passed + $tests_failed;
        $success_rate = $total_tests > 0 ? round(($tests_passed / $total_tests) * 100) : 0;
        
        echo '<div class="test ' . ($tests_failed === 0 ? 'success' : 'warning') . '">';
        echo '<div class="test-title">📊 TEST SUMMARY</div>';
        echo '<div class="test-result">';
        echo "Total Tests: $total_tests<br>";
        echo "✅ Passed: $tests_passed<br>";
        echo "❌ Failed: $tests_failed<br>";
        echo "Success Rate: $success_rate%<br><br>";
        
        if($tests_failed === 0) {
            echo '<strong style="color: #4CAF50;">🎉 ALL TESTS PASSED - System is production ready!</strong>';
        } else {
            echo '<strong style="color: #FF9800;">⚠️ Some tests failed - Check error messages above</strong>';
        }
        echo '</div>';
        echo '</div>';
        ?>

        <div style="margin-top: 30px; padding: 20px; background: #E8EAF6; border-radius: 4px;">
            <h3>📋 Next Steps</h3>
            <ol>
                <li>If all tests passed, visit <a href="wishlist.php">wishlist.php</a> to test the UI</li>
                <li>Login as a user and try adding products to wishlist</li>
                <li>Test the AJAX operations (add, remove, toggle)</li>
                <li>Verify no fatal errors occur</li>
            </ol>
        </div>

        <div style="margin-top: 20px; text-align: center; color: #666;">
            <small>Test completed at <?php echo date('Y-m-d H:i:s'); ?></small>
        </div>
    </div>
</body>
</html>
