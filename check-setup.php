<?php
/**
 * SETUP CHECKER - Ye file check karegi ki sab kuch sahi jagah hai ya nahi
 * Access: http://localhost/coffee-shop/check-setup.php
 */

echo "<!DOCTYPE html>
<html>
<head>
    <title>Setup Checker</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .box { background: white; padding: 20px; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        .info { color: blue; }
        h1 { color: #014421; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; font-family: monospace; }
        .path { background: #e3f2fd; padding: 10px; border-left: 4px solid #2196f3; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>🔍 Setup Checker - File Location Detector</h1>";

// Current file location
echo "<div class='box'>";
echo "<h3>1. Current File Location</h3>";
echo "<p class='info'>Is file ka actual path:</p>";
echo "<div class='path'><code>" . __FILE__ . "</code></div>";
echo "<p class='info'>Document Root:</p>";
echo "<div class='path'><code>" . $_SERVER['DOCUMENT_ROOT'] . "</code></div>";
echo "<p class='info'>Current URL:</p>";
echo "<div class='path'><code>" . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}</code></div>";
echo "</div>";

// Check if we're in the right place
echo "<div class='box'>";
echo "<h3>2. Folder Structure Check</h3>";

$current_dir = __DIR__;
echo "<p class='info'>Current directory: <code>$current_dir</code></p>";

// Check if admin folder exists
if(is_dir($current_dir . '/admin')) {
    echo "<p class='success'>✓ admin folder EXISTS</p>";
    
    // Check for login.php
    if(file_exists($current_dir . '/admin/login.php')) {
        echo "<p class='success'>✓ admin/login.php EXISTS</p>";
        echo "<p class='info'>Full path: <code>" . $current_dir . "/admin/login.php</code></p>";
    } else {
        echo "<p class='error'>✗ admin/login.php NOT FOUND</p>";
        echo "<p class='warning'>File create karni padegi!</p>";
    }
    
    // Check other admin files
    $admin_files = ['index.php', 'debug.php', 'test-connection.php', 'products.php', 'orders.php'];
    echo "<p class='info'><strong>Other admin files:</strong></p>";
    echo "<ul>";
    foreach($admin_files as $file) {
        if(file_exists($current_dir . '/admin/' . $file)) {
            echo "<li class='success'>✓ admin/$file</li>";
        } else {
            echo "<li class='error'>✗ admin/$file (missing)</li>";
        }
    }
    echo "</ul>";
    
} else {
    echo "<p class='error'>✗ admin folder NOT FOUND</p>";
    echo "<p class='warning'>Admin folder banana padega!</p>";
}

// Check includes folder
if(is_dir($current_dir . '/admin/includes')) {
    echo "<p class='success'>✓ admin/includes folder EXISTS</p>";
} else {
    echo "<p class='error'>✗ admin/includes folder NOT FOUND</p>";
}

echo "</div>";

// List all files in admin folder
echo "<div class='box'>";
echo "<h3>3. Admin Folder Contents</h3>";
if(is_dir($current_dir . '/admin')) {
    $files = scandir($current_dir . '/admin');
    echo "<p class='info'>Admin folder mein ye files hain:</p>";
    echo "<ul>";
    foreach($files as $file) {
        if($file != '.' && $file != '..') {
            $full_path = $current_dir . '/admin/' . $file;
            if(is_dir($full_path)) {
                echo "<li>📁 <strong>$file/</strong> (folder)</li>";
            } else {
                echo "<li>📄 $file</li>";
            }
        }
    }
    echo "</ul>";
} else {
    echo "<p class='error'>Admin folder hi nahi hai!</p>";
}
echo "</div>";

// Check htdocs location
echo "<div class='box'>";
echo "<h3>4. XAMPP htdocs Check</h3>";
$doc_root = $_SERVER['DOCUMENT_ROOT'];
echo "<p class='info'>Apache Document Root: <code>$doc_root</code></p>";

// Expected path
$expected_path = $doc_root . '/coffee-shop';
echo "<p class='info'>Expected project path: <code>$expected_path</code></p>";

if(is_dir($expected_path)) {
    echo "<p class='success'>✓ Project folder sahi jagah hai!</p>";
} else {
    echo "<p class='error'>✗ Project folder expected location pe nahi hai</p>";
    echo "<p class='warning'>Actual location: <code>$current_dir</code></p>";
}
echo "</div>";

// Correct URLs
echo "<div class='box' style='background: #e8f5e9;'>";
echo "<h3>5. ✅ Correct URLs to Use</h3>";

// Detect the correct base URL
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$script_name = $_SERVER['SCRIPT_NAME'];
$base_url = $protocol . "://" . $host . dirname($script_name);

echo "<p><strong>Based on current location, use these URLs:</strong></p>";
echo "<ul>";
echo "<li>Homepage: <a href='$base_url/index.php' target='_blank'><code>$base_url/index.php</code></a></li>";
echo "<li>Admin Login: <a href='$base_url/admin/login.php' target='_blank'><code>$base_url/admin/login.php</code></a></li>";
echo "<li>Admin Dashboard: <a href='$base_url/admin/index.php' target='_blank'><code>$base_url/admin/index.php</code></a></li>";
echo "<li>Debug Tool: <a href='$base_url/admin/debug.php' target='_blank'><code>$base_url/admin/debug.php</code></a></li>";
echo "</ul>";
echo "</div>";

// Recommendations
echo "<div class='box' style='background: #fff3e0;'>";
echo "<h3>6. 🔧 What to Do Next</h3>";

if(file_exists($current_dir . '/admin/login.php')) {
    echo "<p class='success'><strong>GOOD NEWS!</strong> Admin login file exists!</p>";
    echo "<p>Try this URL:</p>";
    echo "<div class='path'><a href='$base_url/admin/login.php' target='_blank' style='font-size: 18px;'><strong>$base_url/admin/login.php</strong></a></div>";
    echo "<p>Click the link above to open admin login page.</p>";
} else {
    echo "<p class='error'><strong>PROBLEM:</strong> admin/login.php file missing hai!</p>";
    echo "<p><strong>Solution:</strong></p>";
    echo "<ol>";
    echo "<li>Make sure aapne sari files properly copy ki hain</li>";
    echo "<li>Check karo ki admin folder mein login.php file hai</li>";
    echo "<li>Agar nahi hai to file create karni padegi</li>";
    echo "</ol>";
}
echo "</div>";

// File permissions check (Windows)
echo "<div class='box'>";
echo "<h3>7. File Permissions</h3>";
if(file_exists($current_dir . '/admin/login.php')) {
    if(is_readable($current_dir . '/admin/login.php')) {
        echo "<p class='success'>✓ File readable hai (permission OK)</p>";
    } else {
        echo "<p class='error'>✗ File readable nahi hai (permission issue)</p>";
    }
} else {
    echo "<p class='warning'>File exist nahi karti, permission check nahi ho sakta</p>";
}
echo "</div>";

echo "</body></html>";
?>
