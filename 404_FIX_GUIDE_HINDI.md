# 🔧 404 Error Fix Guide - Hindi/Hinglish

## ❌ Problem: 404 Not Found Error

**Error Message:** "The requested URL was not found on this server"

**URL:** http://localhost/coffee-shop/admin/login.php

---

## 🎯 SABSE PEHLE YE KARO (Must Do First!)

### Step 1: Setup Checker Run Karo
1. Browser mein ye URL kholo:
```
http://localhost/coffee-shop/check-setup.php
```

2. Ye file automatically check karegi:
   - ✓ Files sahi jagah hain ya nahi
   - ✓ Admin folder exist karta hai ya nahi
   - ✓ Correct URLs kya hain
   - ✓ Kya missing hai

3. Page pe jo bhi RED (error) dikhe, usko fix karo

---

## 📋 404 ERROR KE SABHI REASONS (All Possible Causes)

### Reason 1: File Exist Hi Nahi Karti ❌
**Matlab:** `admin/login.php` file hi nahi bani

**Check Kaise Kare:**
1. Windows Explorer kholo
2. Jao: `C:\xampp\htdocs\coffee-shop\admin\`
3. Dekho: `login.php` file hai ya nahi?

**Fix:**
- Agar file nahi hai, to neeche diye gaye solution se file banao

---

### Reason 2: Folder Structure Galat Hai 📁
**Matlab:** Files galat location pe hain

**Sahi Structure Ye Hona Chahiye:**
```
C:\xampp\htdocs\
└── coffee-shop\              ← Main project folder
    ├── admin\                ← Admin folder
    │   ├── login.php         ← Ye file chahiye
    │   ├── index.php
    │   ├── debug.php
    │   ├── products.php
    │   ├── orders.php
    │   └── includes\
    │       ├── sidebar.php
    │       └── topbar.php
    ├── assets\
    ├── includes\
    ├── config.php
    └── index.php
```

**Check Kaise Kare:**
1. File Explorer mein jao: `C:\xampp\htdocs\`
2. `coffee-shop` folder dikhna chahiye
3. Uske andar `admin` folder hona chahiye
4. Admin folder mein `login.php` honi chahiye

**Fix:**
- Agar structure galat hai, to files ko sahi jagah copy karo

---

### Reason 3: File Name Ya Extension Galat Hai 📝
**Matlab:** File ka naam galat hai

**Common Mistakes:**
- ❌ `login.php.txt` (extra .txt extension)
- ❌ `Login.php` (capital L)
- ❌ `login.html` (wrong extension)
- ✅ `login.php` (correct)

**Check Kaise Kare:**
1. File Explorer mein jao
2. View → Options → View tab
3. Uncheck karo: "Hide extensions for known file types"
4. Ab file ka pura naam dikhega

**Fix:**
- File ka naam exactly `login.php` hona chahiye (small letters)

---

### Reason 4: Apache Running Nahi Hai 🔴
**Matlab:** XAMPP ka Apache server band hai

**Check Kaise Kare:**
1. XAMPP Control Panel kholo
2. Apache ke samne green "Running" dikhna chahiye
3. Agar red hai ya kuch nahi dikha, to band hai

**Fix:**
1. XAMPP Control Panel mein Apache ke samne "Start" button dabao
2. Wait karo jab tak green na ho jaye
3. Agar error aaye to port 80 already use ho raha hai
   - Solution: Skype/IIS band karo ya port change karo

---

### Reason 5: Wrong URL Use Kar Rahe Ho 🌐
**Matlab:** URL mein spelling mistake hai

**Common Wrong URLs:**
- ❌ `http://localhost/admin/login.php` (coffee-shop missing)
- ❌ `http://localhost/coffee-shop/login.php` (admin missing)
- ❌ `http://localhost/coffee-shop/Admin/login.php` (capital A)
- ❌ `http://localhost/coffeeshop/admin/login.php` (hyphen missing)

**Correct URL:**
- ✅ `http://localhost/coffee-shop/admin/login.php`

**Fix:**
- URL exactly copy karo aur browser mein paste karo

---

### Reason 6: Project Folder Ka Naam Alag Hai 📂
**Matlab:** Folder ka naam `coffee-shop` nahi hai

**Check Kaise Kare:**
1. Jao: `C:\xampp\htdocs\`
2. Dekho folder ka exact naam kya hai
3. Agar naam alag hai (jaise `coffee_shop` ya `coffeeshop`), to URL mein wahi use karo

**Fix:**
- Agar folder naam `my-coffee-shop` hai, to URL hoga:
  ```
  http://localhost/my-coffee-shop/admin/login.php
  ```

---

### Reason 7: Files Copy Nahi Hui Properly 📋
**Matlab:** Files incomplete copy hui hain

**Check Kaise Kare:**
1. Admin folder mein kitni files hain count karo
2. Kam se kam ye files honi chahiye:
   - login.php
   - index.php
   - debug.php
   - test-connection.php

**Fix:**
- Sari files dobara copy karo properly

---

## 🛠️ STEP-BY-STEP FIX SOLUTION

### Solution 1: Verify File Location (Sabse Important!)

**Step 1:** File Explorer kholo

**Step 2:** Is path pe jao:
```
C:\xampp\htdocs\coffee-shop\admin\
```

**Step 3:** Check karo:
- [ ] `coffee-shop` folder hai?
- [ ] Uske andar `admin` folder hai?
- [ ] Admin folder mein `login.php` file hai?

**Step 4:** Agar koi bhi missing hai:
- Sari files dobara properly copy karo
- Ya neeche diye solution se file create karo

---

### Solution 2: Create Missing File (Agar File Nahi Hai)

Agar `admin/login.php` file missing hai, to ye karo:

**Step 1:** Notepad++ ya koi text editor kholo

**Step 2:** Ye code copy karo aur paste karo:

```php
<?php
session_start();

// If already logged in, redirect
if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: index.php");
    exit();
}

// Database connection
$host = 'localhost';
$dbname = 'aurelia_coffee';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    
    if($admin && password_verify($pass, $admin['password'])) {
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['user_name'] = $admin['name'];
        $_SESSION['user_email'] = $admin['email'];
        $_SESSION['role'] = $admin['role'];
        
        header("Location: index.php");
        exit();
    } else {
        $error = 'Invalid email or password';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #014421, #111111); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); max-width: 450px; width: 100%; }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo h2 { color: #014421; font-weight: 700; }
        .logo p { color: #C6A961; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">
            <h2>AURÉLIA COFFEE</h2>
            <p>Admin Panel Login</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required placeholder="admin@aureliacoffee.com">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        
        <div class="alert alert-info mt-3">
            <small><strong>Default:</strong> admin@aureliacoffee.com / admin123</small>
        </div>
    </div>
</body>
</html>
```

**Step 3:** File ko save karo as:
- Location: `C:\xampp\htdocs\coffee-shop\admin\`
- File name: `login.php`
- Save as type: "All Files"
- Encoding: UTF-8

**Step 4:** Browser mein try karo:
```
http://localhost/coffee-shop/admin/login.php
```

---

### Solution 3: Check Apache Configuration

**Step 1:** XAMPP Control Panel kholo

**Step 2:** Apache ke samne "Config" button dabao

**Step 3:** "httpd.conf" select karo

**Step 4:** Search karo (Ctrl+F): `DocumentRoot`

**Step 5:** Ye line dikhni chahiye:
```
DocumentRoot "C:/xampp/htdocs"
```

**Step 6:** Agar alag hai to change karo aur Apache restart karo

---

### Solution 4: Clear Browser Cache

**Step 1:** Browser mein press karo: `Ctrl + Shift + Delete`

**Step 2:** Select karo:
- Cached images and files
- Cookies and site data

**Step 3:** "Clear data" dabao

**Step 4:** Browser band karo aur dobara kholo

**Step 5:** URL dobara try karo

---

### Solution 5: Try Different Browser

Kabhi kabhi browser cache issue hota hai:

1. Chrome use kar rahe ho to Firefox try karo
2. Ya Incognito/Private mode mein kholo (Ctrl + Shift + N)
3. Fresh browser mein URL try karo

---

## 🔍 DEBUGGING STEPS (Agar Abhi Bhi Nahi Chala)

### Debug Step 1: Test Basic PHP

**File banao:** `C:\xampp\htdocs\test.php`

**Code:**
```php
<?php
echo "PHP is working!";
echo "<br>Document Root: " . $_SERVER['DOCUMENT_ROOT'];
?>
```

**Test karo:** http://localhost/test.php

**Result:**
- Agar "PHP is working!" dikhe = PHP OK hai
- Agar nahi dikhe = Apache/PHP issue hai

---

### Debug Step 2: Test Coffee Shop Folder

**File banao:** `C:\xampp\htdocs\coffee-shop\test.php`

**Code:**
```php
<?php
echo "Coffee shop folder accessible!";
echo "<br>Current directory: " . __DIR__;
?>
```

**Test karo:** http://localhost/coffee-shop/test.php

**Result:**
- Agar message dikhe = Folder accessible hai
- Agar 404 = Folder location galat hai

---

### Debug Step 3: Test Admin Folder

**File banao:** `C:\xampp\htdocs\coffee-shop\admin\test.php`

**Code:**
```php
<?php
echo "Admin folder accessible!";
echo "<br>Files in this folder:<br>";
$files = scandir(__DIR__);
foreach($files as $file) {
    echo "- $file<br>";
}
?>
```

**Test karo:** http://localhost/coffee-shop/admin/test.php

**Result:**
- Agar files list dikhe = Admin folder OK hai
- Check karo list mein `login.php` hai ya nahi

---

## ✅ FINAL CHECKLIST (Sab Kuch Check Karo)

Ek ek karke check karo:

- [ ] XAMPP Apache running hai (green)
- [ ] XAMPP MySQL running hai (green)
- [ ] File exist karti hai: `C:\xampp\htdocs\coffee-shop\admin\login.php`
- [ ] File extension `.php` hai (not `.php.txt`)
- [ ] Folder structure sahi hai
- [ ] URL correct hai: `http://localhost/coffee-shop/admin/login.php`
- [ ] Browser cache clear kiya
- [ ] Setup checker run kiya: `http://localhost/coffee-shop/check-setup.php`

---

## 🎯 QUICK FIX COMMANDS (Copy-Paste Solutions)

### Fix 1: Verify File Exists (Windows Command)
Command Prompt mein ye command run karo:
```cmd
dir C:\xampp\htdocs\coffee-shop\admin\login.php
```

**Result:**
- Agar file details dikhe = File exists
- Agar "File Not Found" = File missing hai

---

### Fix 2: Check Apache Status
XAMPP Control Panel mein dekho:
- Apache ke samne green "Running" hona chahiye
- Port number 80 hona chahiye

---

### Fix 3: Restart Apache
1. XAMPP mein Apache "Stop" dabao
2. 5 second wait karo
3. "Start" dabao
4. Green hone ka wait karo
5. URL dobara try karo

---

## 📞 EMERGENCY SOLUTION (Last Resort)

Agar kuch bhi kaam nahi kar raha:

### Option 1: Fresh Start

**Step 1:** Backup lelo (important files copy karo)

**Step 2:** `coffee-shop` folder delete karo

**Step 3:** Dobara fresh copy karo sari files

**Step 4:** Database import karo

**Step 5:** Try karo

---

### Option 2: Use Setup Checker

**Step 1:** Browser mein kholo:
```
http://localhost/coffee-shop/check-setup.php
```

**Step 2:** Jo bhi RED errors dikhe, unko note karo

**Step 3:** Ek ek karke fix karo

**Step 4:** Page refresh karo check karne ke liye

---

## 🎉 SUCCESS INDICATORS

Jab sab sahi hoga to:

1. ✅ URL khulega without 404 error
2. ✅ Login page dikhega with form
3. ✅ "Admin Panel Login" heading dikhegi
4. ✅ Email aur password fields honge
5. ✅ Default credentials dikhengi

---

## 💡 PRO TIPS

1. **Hamesha check karo:** File extensions hidden na ho
2. **URL carefully type karo:** Spelling mistakes common hain
3. **Apache restart karo:** Kabhi kabhi ye help karta hai
4. **Browser cache clear karo:** Purani cache problem create karti hai
5. **Setup checker use karo:** Automatic problems detect karta hai

---

## 🆘 ABHI BHI PROBLEM HAI?

### Step 1: Run Setup Checker
```
http://localhost/coffee-shop/check-setup.php
```

### Step 2: Screenshot Lo
- Error message ka
- XAMPP Control Panel ka
- File Explorer ka (admin folder)

### Step 3: Check Error Log
File kholo: `C:\xampp\apache\logs\error.log`
Last few lines dekho kya error hai

---

## 📋 COMMON MISTAKES (Ye Galtiyan Mat Karo)

❌ **Galat:** `http://localhost/admin/login.php`
✅ **Sahi:** `http://localhost/coffee-shop/admin/login.php`

❌ **Galat:** File name `Login.php` (capital L)
✅ **Sahi:** File name `login.php` (small l)

❌ **Galat:** Folder `C:\xampp\htdocs\admin\login.php`
✅ **Sahi:** Folder `C:\xampp\htdocs\coffee-shop\admin\login.php`

❌ **Galat:** Apache band hai
✅ **Sahi:** Apache running (green)

---

## 🎯 FINAL SOLUTION SUMMARY

**Sabse Common Problem:** File location galat hai

**Sabse Easy Fix:** Setup checker run karo

**URL to use:**
```
http://localhost/coffee-shop/check-setup.php
```

Ye automatically sab check kar lega aur batayega kya problem hai!

**Good Luck! 🍀**
