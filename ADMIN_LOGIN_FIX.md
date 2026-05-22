# 🔐 ADMIN LOGIN FIX GUIDE
## Complete Solution for Admin Panel Login Issues

---

## 📋 QUICK FIX STEPS

### Step 1: Run Diagnostic Tool
1. Open your browser
2. Go to: `http://localhost/coffee-shop/admin/login-test.php`
3. This will automatically:
   - Test database connection
   - Check if admin user exists
   - Create admin user if missing
   - Verify password hash
   - Fix any issues found

### Step 2: Login to Admin Panel
1. Go to: `http://localhost/coffee-shop/admin/login.php`
2. Use these credentials:
   - **Email:** admin@aureliacoffee.com
   - **Password:** admin123

---

## 🔍 COMMON ISSUES & SOLUTIONS

### Issue 1: "Invalid email or password"
**Cause:** Password hash doesn't match or admin user doesn't exist

**Solution:**
```sql
-- Run this in phpMyAdmin SQL tab:
UPDATE users 
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE email = 'admin@aureliacoffee.com';
```
This sets password to: `admin123`

### Issue 2: Admin user doesn't exist
**Solution:**
```sql
-- Run this in phpMyAdmin SQL tab:
INSERT INTO users (name, email, password, role) 
VALUES (
    'Admin User',
    'admin@aureliacoffee.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin'
);
```

### Issue 3: Database connection error
**Solution:**
Check `config.php` settings:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Usually empty for XAMPP
define('DB_NAME', 'aurelia_coffee');
```

### Issue 4: Session not working
**Solution:**
1. Check if `session_start()` is called before any output
2. Clear browser cookies
3. Try incognito/private mode

---

## 📁 CORRECT FOLDER STRUCTURE

```
coffee-shop/
├── admin/
│   ├── login.php          ← Admin login page
│   ├── index.php          ← Admin dashboard
│   ├── login-test.php     ← Diagnostic tool
│   ├── products.php
│   ├── orders.php
│   └── includes/
│       ├── sidebar.php
│       └── topbar.php
├── config.php             ← Database connection
├── index.php              ← Main website
└── assets/
```

---

## 🧪 MANUAL TESTING

### Test 1: Check Database
```sql
-- Run in phpMyAdmin:
SELECT * FROM users WHERE email = 'admin@aureliacoffee.com';
```
Should return 1 row with role = 'admin'

### Test 2: Test Password
```php
<?php
// Create test.php in coffee-shop folder:
$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
if(password_verify('admin123', $hash)) {
    echo "Password correct!";
} else {
    echo "Password wrong!";
}
?>
```

---

## 💻 COMPLETE WORKING CODE

### 1. config.php (Database Connection)
```php
<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aurelia_coffee');
define('SITE_URL', 'http://localhost/coffee-shop');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}
?>
```

### 2. admin/login.php (Login Page)
```php
<?php
session_start();

if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: index.php");
    exit();
}

require_once '../config.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    
    if($admin && password_verify($password, $admin['password'])) {
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['user_name'] = $admin['name'];
        $_SESSION['role'] = $admin['role'];
        
        header("Location: index.php");
        exit();
    } else {
        $error = 'Invalid credentials or not an admin';
    }
}
?>
<!-- HTML form here -->
```

### 3. admin/index.php (Dashboard)
```php
<?php
require_once '../config.php';

if(!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

// Dashboard code here
?>
```

### 4. logout.php (Logout)
```php
<?php
session_start();
session_destroy();
header("Location: index.php");
exit();
?>
```

---

## 🔐 DEFAULT CREDENTIALS

```
Email: admin@aureliacoffee.com
Password: admin123
```

**⚠️ IMPORTANT:** Change the password after first login!

---

## 🚀 QUICK START

1. **Start XAMPP:**
   - Start Apache
   - Start MySQL

2. **Import Database:**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Import `database_fresh.sql`

3. **Run Diagnostic:**
   - Go to: `http://localhost/coffee-shop/admin/login-test.php`

4. **Login:**
   - Go to: `http://localhost/coffee-shop/admin/login.php`
   - Use credentials above

---

## 📞 TROUBLESHOOTING CHECKLIST

- [ ] XAMPP Apache is running
- [ ] XAMPP MySQL is running
- [ ] Database `aurelia_coffee` exists
- [ ] Table `users` exists
- [ ] Admin user exists in database
- [ ] Password is hashed with bcrypt
- [ ] `config.php` has correct database credentials
- [ ] Sessions are enabled in PHP
- [ ] No output before `session_start()`
- [ ] Browser cookies are enabled

---

## ✅ SUCCESS INDICATORS

After login, you should:
1. Be redirected to `admin/index.php`
2. See the admin dashboard
3. See your name in the top bar
4. Have access to all admin menu items

---

## 🆘 STILL NOT WORKING?

1. Clear browser cache and cookies
2. Try incognito/private mode
3. Check browser console for JavaScript errors
4. Check Apache error logs in XAMPP
5. Run the diagnostic tool again

---

**Created:** 2026
**For:** AURÉLIA COFFEE LOUNGE Admin Panel
