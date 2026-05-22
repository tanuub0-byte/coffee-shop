# 🔧 ADMIN PANEL TROUBLESHOOTING GUIDE

## Problem: Admin Panel Not Opening

This guide will help you fix common admin panel issues step by step.

---

## 🎯 QUICK FIX (Try This First!)

### Step 1: Use the Debug Tool
1. Open your browser
2. Go to: **http://localhost/coffee-shop/admin/debug.php**
3. This will automatically check all common issues
4. Follow any error messages shown

### Step 2: Access Admin Login
1. Go to: **http://localhost/coffee-shop/admin/login.php**
2. Use these credentials:
   - **Email:** admin@aureliacoffee.com
   - **Password:** admin123
3. Click "Login to Admin Panel"

---

## 🔍 COMMON ISSUES & SOLUTIONS

### Issue 1: Blank White Page

**Cause:** PHP errors are hidden

**Solution:**
1. Open `coffee-shop/config.php`
2. Add these lines at the very top (after `<?php`):
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```
3. Refresh the page to see actual errors
4. Fix the errors shown

---

### Issue 2: "Connection failed" Error

**Cause:** Database not connected

**Solution:**

**Step 1:** Check if MySQL is running
- Open XAMPP Control Panel
- Make sure MySQL has a green "Running" status
- If not, click "Start" next to MySQL

**Step 2:** Check if database exists
1. Go to: http://localhost/phpmyadmin
2. Look for database named `aurelia_coffee`
3. If missing, create it:
   - Click "New" 
   - Name: `aurelia_coffee`
   - Click "Create"
4. Import the database:
   - Select `aurelia_coffee` database
   - Click "Import" tab
   - Choose file: `coffee-shop/database.sql`
   - Click "Go"

**Step 3:** Verify database credentials
Open `coffee-shop/config.php` and check:
```php
define('DB_HOST', 'localhost');     // Should be 'localhost'
define('DB_USER', 'root');          // Default XAMPP user
define('DB_PASS', '');              // Empty for XAMPP
define('DB_NAME', 'aurelia_coffee'); // Your database name
```

---

### Issue 3: "404 Not Found" Error

**Cause:** Wrong file path or file doesn't exist

**Solution:**

**Check 1:** Verify file location
- Your project should be at: `C:\xampp\htdocs\coffee-shop`
- Admin files should be at: `C:\xampp\htdocs\coffee-shop\admin\`

**Check 2:** Use correct URL
- ❌ Wrong: `http://localhost/admin`
- ✅ Correct: `http://localhost/coffee-shop/admin/login.php`

**Check 3:** Check if files exist
Make sure these files exist:
- `coffee-shop/admin/login.php` ✓
- `coffee-shop/admin/index.php` ✓
- `coffee-shop/config.php` ✓

---

### Issue 4: Redirect Loop (Page keeps refreshing)

**Cause:** Session issues or missing admin user

**Solution:**

**Step 1:** Clear browser data
1. Press `Ctrl + Shift + Delete`
2. Select "Cookies and other site data"
3. Click "Clear data"
4. Close and reopen browser

**Step 2:** Check if admin user exists
1. Go to: http://localhost/phpmyadmin
2. Select `aurelia_coffee` database
3. Click on `users` table
4. Look for a user with `role = 'admin'`
5. If missing, run this SQL:
```sql
INSERT INTO users (name, email, password, role) 
VALUES ('Admin', 'admin@aureliacoffee.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
```

**Step 3:** Delete session files
1. Go to: `C:\xampp\tmp\`
2. Delete all files starting with `sess_`
3. Restart Apache in XAMPP

---

### Issue 5: "Access Denied" or Redirects to User Login

**Cause:** Not logged in as admin or wrong role

**Solution:**

**Step 1:** Use admin login page
- Don't use the regular user login
- Use: http://localhost/coffee-shop/admin/login.php

**Step 2:** Verify admin role in database
1. Go to phpMyAdmin
2. Open `users` table
3. Find your admin user
4. Make sure `role` column = `'admin'` (not 'user')
5. If wrong, click "Edit" and change it to `admin`

---

### Issue 6: "Headers already sent" Error

**Cause:** Output before header() function

**Solution:**

**Check 1:** No spaces before `<?php`
- Open `config.php`
- Make sure `<?php` is on line 1 with NO spaces before it
- No blank lines before `<?php`

**Check 2:** No echo/print before redirect
- Don't use `echo` before `header()` calls
- Don't use `print_r()` before redirects

**Check 3:** Check file encoding
- Save all PHP files as "UTF-8 without BOM"
- In Notepad++: Encoding → UTF-8 without BOM

---

### Issue 7: CSS/Styles Not Loading

**Cause:** Wrong file paths

**Solution:**

**Check 1:** Verify CSS files exist
- `coffee-shop/assets/css/style.css` ✓
- `coffee-shop/assets/css/admin.css` ✓

**Check 2:** Clear browser cache
- Press `Ctrl + F5` to hard refresh
- Or press `Ctrl + Shift + Delete` and clear cache

**Check 3:** Check file paths in admin pages
Open `admin/index.php` and verify:
```php
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin.css">
```
Note the `../` which means "go up one folder"

---

## 🛠️ STEP-BY-STEP DEBUGGING PROCESS

### Step 1: Run Debug Tool
```
http://localhost/coffee-shop/admin/debug.php
```
This will show you exactly what's wrong.

### Step 2: Check XAMPP Services
1. Open XAMPP Control Panel
2. Apache should be green (running)
3. MySQL should be green (running)
4. If not, click "Start"

### Step 3: Verify Database
1. Go to: http://localhost/phpmyadmin
2. Check if `aurelia_coffee` database exists
3. Check if it has tables (users, products, orders, etc.)
4. Check if admin user exists in `users` table

### Step 4: Test Admin Login
1. Go to: http://localhost/coffee-shop/admin/login.php
2. Enter: admin@aureliacoffee.com
3. Password: admin123
4. Click Login

### Step 5: Check Error Logs
If still not working, check:
- `C:\xampp\apache\logs\error.log`
- Look for recent errors related to your site

---

## 🔐 ADMIN LOGIN CREDENTIALS

### Default Admin Account
- **URL:** http://localhost/coffee-shop/admin/login.php
- **Email:** admin@aureliacoffee.com
- **Password:** admin123

### Create New Admin User (via phpMyAdmin)
```sql
INSERT INTO users (name, email, password, role) 
VALUES (
    'Your Name', 
    'youremail@example.com', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    'admin'
);
```
This creates an admin with password: `admin123`

### Change Admin Password (via phpMyAdmin)
1. Go to phpMyAdmin
2. Select `aurelia_coffee` database
3. Click `users` table
4. Find your admin user
5. Click "Edit"
6. In `password` field, enter:
```
$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
```
7. Click "Go"
8. Now password is: `admin123`

---

## 📝 MANUAL FIX: Create Admin Login Page

If `admin/login.php` is missing, create it:

1. Create file: `coffee-shop/admin/login.php`
2. Copy this code:

```php
<?php
session_start();
require_once '../config.php';

if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: index.php");
    exit();
}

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
        $_SESSION['user_email'] = $admin['email'];
        $_SESSION['role'] = $admin['role'];
        
        header("Location: index.php");
        exit();
    } else {
        $error = 'Invalid credentials or not an admin';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Admin Login</h3>
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                        <div class="alert alert-info mt-3">
                            <small>Default: admin@aureliacoffee.com / admin123</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
```

3. Save and access: http://localhost/coffee-shop/admin/login.php

---

## ✅ VERIFICATION CHECKLIST

After fixing, verify these:

- [ ] XAMPP Apache is running (green)
- [ ] XAMPP MySQL is running (green)
- [ ] Database `aurelia_coffee` exists
- [ ] Database has tables (users, products, orders, etc.)
- [ ] Admin user exists with role = 'admin'
- [ ] Can access: http://localhost/coffee-shop/admin/login.php
- [ ] Can login with: admin@aureliacoffee.com / admin123
- [ ] After login, redirects to admin dashboard
- [ ] Dashboard shows statistics
- [ ] Sidebar menu is visible
- [ ] Can navigate to Products, Orders, etc.

---

## 🆘 STILL NOT WORKING?

### Last Resort Solutions:

**Option 1: Re-import Database**
1. Go to phpMyAdmin
2. Drop `aurelia_coffee` database
3. Create new `aurelia_coffee` database
4. Import `database.sql` again

**Option 2: Check Apache Error Log**
1. Open: `C:\xampp\apache\logs\error.log`
2. Look for recent errors
3. Search for errors related to your site

**Option 3: Restart Everything**
1. Stop Apache and MySQL in XAMPP
2. Close XAMPP
3. Restart your computer
4. Start XAMPP again
5. Start Apache and MySQL
6. Try again

**Option 4: Check PHP Version**
1. Create file: `test.php` in `htdocs`
2. Add: `<?php phpinfo(); ?>`
3. Access: http://localhost/test.php
4. Check PHP version (should be 7.4+)

---

## 📞 QUICK REFERENCE

### Important URLs
- Admin Login: http://localhost/coffee-shop/admin/login.php
- Admin Dashboard: http://localhost/coffee-shop/admin/index.php
- Debug Tool: http://localhost/coffee-shop/admin/debug.php
- phpMyAdmin: http://localhost/phpmyadmin

### Default Credentials
- Email: admin@aureliacoffee.com
- Password: admin123

### Important Files
- Config: `coffee-shop/config.php`
- Admin Login: `coffee-shop/admin/login.php`
- Admin Dashboard: `coffee-shop/admin/index.php`
- Database: `coffee-shop/database.sql`

---

## 🎉 SUCCESS!

Once you can login and see the admin dashboard with statistics, your admin panel is working correctly!

**Next Steps:**
1. Change the default admin password
2. Add products via admin panel
3. Manage orders and users
4. Configure site settings

**Need more help?** Run the debug tool: http://localhost/coffee-shop/admin/debug.php
