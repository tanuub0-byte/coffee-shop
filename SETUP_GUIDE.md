# AURÉLIA COFFEE LOUNGE - Quick Setup Guide

## 🚀 Quick Start (5 Minutes)

### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP to `C:\xampp` (Windows) or `/Applications/XAMPP` (Mac)
3. Start Apache and MySQL from XAMPP Control Panel

### Step 2: Copy Project Files
1. Copy the entire `coffee-shop` folder to:
   - Windows: `C:\xampp\htdocs\coffee-shop`
   - Mac: `/Applications/XAMPP/htdocs/coffee-shop`

### Step 3: Create Database
1. Open your browser and go to: http://localhost/phpmyadmin
2. Click "New" to create a new database
3. Name it: `aurelia_coffee`
4. Click "Create"
5. Select the `aurelia_coffee` database
6. Click "Import" tab
7. Choose file: `coffee-shop/database.sql`
8. Click "Go" to import

### Step 4: Configure (Optional)
Open `coffee-shop/config.php` and verify these settings:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Leave empty for default XAMPP
define('DB_NAME', 'aurelia_coffee');
```

### Step 5: Access Website
- **Frontend**: http://localhost/coffee-shop
- **Admin Panel**: http://localhost/coffee-shop/admin

## 🔐 Login Credentials

### Admin Login
- URL: http://localhost/coffee-shop/admin
- Email: `admin@aureliacoffee.com`
- Password: `admin123`

### Create User Account
- Go to: http://localhost/coffee-shop/register.php
- Fill in the registration form
- Login with your credentials

## 📦 Sample Data Included

The database comes pre-loaded with:
- ✅ 1 Admin account
- ✅ 6 Product categories
- ✅ 10 Sample products
- ✅ 3 Active coupons (WELCOME10, LUXURY20, GOLD25)
- ✅ Product images (placeholders)

## 🎨 Adding Product Images

### Method 1: Using Admin Panel
1. Login to admin panel
2. Go to Products > Edit Product
3. Upload product images
4. Images will be saved to `uploads/` folder

### Method 2: Manual Upload
1. Place your images in `coffee-shop/uploads/` folder
2. Update image paths in database:
   ```sql
   UPDATE product_images SET image_path = 'uploads/your-image.jpg' WHERE id = 1;
   ```

## 🧪 Testing Features

### Test Shopping Cart
1. Browse products at http://localhost/coffee-shop/shop.php
2. Click "Add to Cart" on any product
3. View cart at http://localhost/coffee-shop/cart.php
4. Apply coupon code: `WELCOME10`
5. Proceed to checkout

### Test Payment (Sandbox)
1. Complete checkout form
2. Select payment method:
   - **Stripe**: Use card `4242 4242 4242 4242`
   - **PayPal**: Click to simulate payment
   - **COD**: Order placed immediately
3. View order confirmation

### Test Admin Features
1. Login to admin panel
2. Dashboard shows statistics
3. Manage products, orders, users
4. Create coupons
5. Update order status

## 🔧 Troubleshooting

### Problem: "Connection failed"
**Solution**: 
- Make sure MySQL is running in XAMPP
- Check database name is `aurelia_coffee`
- Verify credentials in `config.php`

### Problem: "Page not found"
**Solution**:
- Ensure project is in `htdocs/coffee-shop`
- Access via http://localhost/coffee-shop (not file://)
- Check Apache is running

### Problem: Images not showing
**Solution**:
- Create `uploads/` folder if missing
- Set folder permissions (777 on Linux/Mac)
- Use placeholder images initially
- Upload images via admin panel

### Problem: Session errors
**Solution**:
- Check PHP session is enabled
- Clear browser cookies
- Restart Apache in XAMPP

### Problem: CSS not loading
**Solution**:
- Clear browser cache (Ctrl+F5)
- Check file paths in header.php
- Verify Bootstrap CDN is accessible

## 📱 Testing Responsive Design

1. Open website in browser
2. Press F12 to open Developer Tools
3. Click device toolbar icon (or Ctrl+Shift+M)
4. Test different screen sizes:
   - Mobile: 375px
   - Tablet: 768px
   - Desktop: 1920px

## 🎯 Key URLs Reference

### Frontend
- Home: http://localhost/coffee-shop
- Shop: http://localhost/coffee-shop/shop.php
- Cart: http://localhost/coffee-shop/cart.php
- Login: http://localhost/coffee-shop/login.php
- Register: http://localhost/coffee-shop/register.php
- Dashboard: http://localhost/coffee-shop/dashboard.php

### Admin Panel
- Dashboard: http://localhost/coffee-shop/admin
- Products: http://localhost/coffee-shop/admin/products.php
- Orders: http://localhost/coffee-shop/admin/orders.php
- Coupons: http://localhost/coffee-shop/admin/coupons.php

## 💡 Tips for Development

### Enable Error Display
Add to top of `config.php` for debugging:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Database Backup
Regularly backup your database:
1. Go to phpMyAdmin
2. Select `aurelia_coffee` database
3. Click "Export"
4. Choose "Quick" method
5. Click "Go"

### Testing Email Features
For email testing, configure PHPMailer in `config.php`:
```php
// Use a service like Mailtrap.io for testing
define('SMTP_HOST', 'smtp.mailtrap.io');
define('SMTP_PORT', 2525);
define('SMTP_USER', 'your-username');
define('SMTP_PASS', 'your-password');
```

## 🎨 Customization Quick Tips

### Change Site Name
Edit `config.php`:
```php
define('SITE_NAME', 'Your Coffee Shop Name');
```

### Change Colors
Edit `assets/css/style.css`:
```css
:root {
    --emerald-green: #014421;  /* Change this */
    --gold: #C6A961;           /* Change this */
}
```

### Add New Category
1. Admin Panel > Categories
2. Click "Add Category"
3. Enter category name
4. Assign products to category

## 📊 Performance Tips

1. **Optimize Images**: Compress images before upload
2. **Enable Caching**: Add caching headers in `.htaccess`
3. **Minify CSS/JS**: Use minified versions for production
4. **Database Indexing**: Already optimized in schema

## 🔒 Security Checklist

- ✅ Passwords are hashed with bcrypt
- ✅ SQL injection protected (PDO)
- ✅ XSS protection enabled
- ✅ CSRF tokens implemented
- ✅ Session security configured
- ✅ Admin routes protected

## 📞 Need Help?

1. Check README.md for detailed documentation
2. Review code comments in PHP files
3. Check database.sql for schema details
4. Verify XAMPP services are running
5. Clear browser cache and try again

## 🎉 You're All Set!

Your premium coffee shop e-commerce website is now ready to use!

**Next Steps:**
1. Customize the design and colors
2. Add your own product images
3. Update product descriptions
4. Configure payment gateways
5. Test all features thoroughly

**Happy Coding! ☕**
