# 🗄️ Database Setup Guide - Fresh Installation

## 📋 What's Included

This fresh database includes:

### 👥 **User Accounts**

#### Admin Account
- **Email:** admin@aureliacoffee.com
- **Password:** admin123
- **Role:** admin
- **Access:** Full admin panel access

#### Test User Accounts
All users have password: **admin123**

1. **John Doe**
   - Email: john@example.com
   - Role: user

2. **Jane Smith**
   - Email: jane@example.com
   - Role: user

3. **Mike Johnson**
   - Email: mike@example.com
   - Role: user

4. **Sarah Williams**
   - Email: sarah@example.com
   - Role: user

---

## 🚀 Installation Steps

### Method 1: Using phpMyAdmin (Recommended)

**Step 1:** Open phpMyAdmin
```
http://localhost/phpmyadmin
```

**Step 2:** Import Database
1. Click on "Import" tab
2. Click "Choose File"
3. Select: `database_fresh.sql`
4. Click "Go" at the bottom
5. Wait for success message

**Step 3:** Verify Installation
1. Click on `aurelia_coffee` database in left sidebar
2. You should see all tables listed
3. Click on `users` table
4. You should see 5 users (1 admin + 4 regular users)

---

### Method 2: Using MySQL Command Line

**Step 1:** Open Command Prompt

**Step 2:** Navigate to project folder
```cmd
cd C:\xampp\htdocs\coffee-shop
```

**Step 3:** Run MySQL command
```cmd
C:\xampp\mysql\bin\mysql -u root -p < database_fresh.sql
```

**Step 4:** Press Enter (no password for default XAMPP)

---

### Method 3: Using XAMPP Shell

**Step 1:** Open XAMPP Control Panel

**Step 2:** Click "Shell" button

**Step 3:** Run command
```bash
mysql -u root < /xampp/htdocs/coffee-shop/database_fresh.sql
```

---

## ✅ Verification Checklist

After installation, verify:

- [ ] Database `aurelia_coffee` exists
- [ ] 11 tables created successfully
- [ ] 5 users in `users` table (1 admin + 4 users)
- [ ] 6 categories in `categories` table
- [ ] 25 products in `products` table
- [ ] 25 product images in `product_images` table
- [ ] 5 coupons in `coupons` table
- [ ] 7 reviews in `reviews` table
- [ ] 9 settings in `settings` table

---

## 🔐 Login Credentials

### Admin Panel Login
```
URL: http://localhost/coffee-shop/admin/login.php
Email: admin@aureliacoffee.com
Password: admin123
```

### User Login (Frontend)
```
URL: http://localhost/coffee-shop/login.php
Email: john@example.com (or any other test user)
Password: admin123
```

---

## 📊 Database Structure

### Tables Created:

1. **users** - User accounts (admin & customers)
2. **categories** - Product categories
3. **products** - All products
4. **product_images** - Product image gallery
5. **cart** - Shopping cart items
6. **orders** - Customer orders
7. **order_items** - Order line items
8. **reviews** - Product reviews
9. **coupons** - Discount coupons
10. **newsletter** - Newsletter subscribers
11. **settings** - Site configuration

### Views Created:

1. **v_active_products** - Products with stock and category info
2. **v_order_summary** - Order summary with customer details

### Stored Procedures:

1. **sp_get_product_details** - Get product with ratings
2. **sp_get_user_orders** - Get user order history

---

## 🎯 Sample Data Included

### Categories (6)
- Espresso
- Cold Brew
- Specialty Coffee
- Coffee Beans
- Merchandise
- Pastries

### Products (25)
- 5 Espresso drinks
- 4 Cold brew drinks
- 4 Specialty coffees
- 4 Coffee bean varieties
- 4 Merchandise items
- 4 Pastries

### Coupons (5)
- **WELCOME10** - 10% off (expires 2026-12-31)
- **LUXURY20** - 20% off (expires 2026-06-30)
- **GOLD25** - 25% off (expires 2026-03-31)
- **NEWUSER15** - 15% off (expires 2026-12-31)
- **FREESHIP** - 100% off shipping (expires 2026-12-31)

---

## 🧪 Testing the Setup

### Test 1: Admin Login
1. Go to: http://localhost/coffee-shop/admin/login.php
2. Login with: admin@aureliacoffee.com / admin123
3. You should see admin dashboard

### Test 2: User Login
1. Go to: http://localhost/coffee-shop/login.php
2. Login with: john@example.com / admin123
3. You should see user dashboard

### Test 3: Browse Products
1. Go to: http://localhost/coffee-shop/shop.php
2. You should see 25 products
3. Filter by category should work

### Test 4: Add to Cart
1. Click on any product
2. Click "Add to Cart"
3. Go to cart page
4. Product should be in cart

### Test 5: Apply Coupon
1. Add products to cart
2. Go to checkout
3. Enter coupon: WELCOME10
4. 10% discount should apply

---

## 🔄 Reset Database

If you need to reset the database:

**Option 1: Re-import**
1. Go to phpMyAdmin
2. Select `aurelia_coffee` database
3. Click "Operations" tab
4. Click "Drop the database"
5. Re-import `database_fresh.sql`

**Option 2: SQL Command**
```sql
DROP DATABASE IF EXISTS aurelia_coffee;
```
Then re-import the SQL file.

---

## 🛠️ Customization

### Change Admin Password

**Method 1: Via phpMyAdmin**
1. Go to `users` table
2. Find admin user
3. Click "Edit"
4. In password field, enter new hash
5. To generate hash, use: https://bcrypt-generator.com/
6. Or use PHP: `password_hash('your_password', PASSWORD_BCRYPT)`

**Method 2: Via SQL**
```sql
UPDATE users 
SET password = '$2y$10$your_new_hash_here' 
WHERE email = 'admin@aureliacoffee.com';
```

### Add More Users

```sql
INSERT INTO users (name, email, password, phone, role) 
VALUES ('Your Name', 'your@email.com', '$2y$10$hash_here', '+1-555-0000', 'user');
```

### Add More Products

```sql
INSERT INTO products (name, description, price, stock_quantity, category_id, featured) 
VALUES ('Product Name', 'Description', 9.99, 50, 1, 'no');
```

---

## 📞 Quick Reference

### Database Info
- **Name:** aurelia_coffee
- **Host:** localhost
- **Port:** 3306
- **Username:** root
- **Password:** (empty)

### Important URLs
- phpMyAdmin: http://localhost/phpmyadmin
- Admin Login: http://localhost/coffee-shop/admin/login.php
- User Login: http://localhost/coffee-shop/login.php
- Shop: http://localhost/coffee-shop/shop.php

### Config File
Location: `coffee-shop/config.php`

Update if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aurelia_coffee');
```

---

## 🆘 Troubleshooting

### Error: "Database already exists"
**Solution:** Drop existing database first
```sql
DROP DATABASE IF EXISTS aurelia_coffee;
```

### Error: "Access denied"
**Solution:** Check MySQL is running in XAMPP

### Error: "Table already exists"
**Solution:** The script drops and recreates everything. Make sure you're using `database_fresh.sql`

### Error: "Cannot connect to database"
**Solution:** 
1. Check MySQL is running
2. Verify credentials in config.php
3. Check port 3306 is not blocked

---

## 💡 Pro Tips

1. **Backup regularly:** Export database before making changes
2. **Use test accounts:** Don't use admin account for testing purchases
3. **Check error logs:** If issues occur, check `C:\xampp\mysql\data\mysql_error.log`
4. **Update passwords:** Change default passwords in production
5. **Add real images:** Replace placeholder image paths with actual images

---

## 🎉 Success Indicators

Database is properly set up when:

✅ Can login to admin panel
✅ Can see all products in shop
✅ Can add products to cart
✅ Can apply coupons
✅ Can place orders
✅ Admin can manage products
✅ Admin can view orders
✅ Reviews are visible on products

---

## 📚 Additional Resources

- **Full Documentation:** README.md
- **Setup Guide:** SETUP_GUIDE.md
- **Admin Panel Fix:** ADMIN_PANEL_FIX_GUIDE.md
- **phpMyAdmin Fix:** PHPMYADMIN_FIX_GUIDE.md

---

**Database setup complete! Happy coding! ☕**
