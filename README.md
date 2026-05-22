# AURÉLIA COFFEE LOUNGE - Premium E-Commerce Website

A luxury coffee shop e-commerce platform built with PHP, MySQL, and modern web technologies.

## 🎨 Features

### User Features
- ✅ User Registration & Login with secure password hashing
- ✅ Product browsing with advanced filters (category, price, search)
- ✅ Product details with image gallery and reviews
- ✅ Shopping cart with quantity management
- ✅ Coupon code system
- ✅ Multiple payment methods (Stripe, PayPal, Cash on Delivery)
- ✅ Order tracking and history
- ✅ User dashboard and profile management
- ✅ Wishlist functionality
- ✅ Newsletter subscription
- ✅ Dark/Light theme toggle
- ✅ Responsive design for all devices

### Admin Features
- ✅ Admin dashboard with statistics
- ✅ Product management (Add, Edit, Delete)
- ✅ Category management
- ✅ Order management with status updates
- ✅ User management
- ✅ Review approval system
- ✅ Coupon management
- ✅ Low stock alerts
- ✅ Newsletter subscriber management

## 🛠️ Technology Stack

- **Backend:** PHP (Core PHP, no framework)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **CSS Framework:** Bootstrap 5
- **JavaScript Libraries:** jQuery, AJAX
- **Fonts:** Playfair Display, Poppins
- **Icons:** Font Awesome 6
- **Notifications:** Toastr.js
- **Payment:** Stripe & PayPal (Sandbox)
- **Server:** XAMPP

## 🎨 Design Theme

- **Colors:**
  - Emerald Green: #014421
  - Matte Black: #111111
  - Gold: #C6A961
  - Cream: #F8F5F0

- **Typography:**
  - Headings: Playfair Display
  - Body: Poppins

- **UI Elements:**
  - Glassmorphism cards
  - Smooth animations
  - Luxury gradient buttons
  - Premium hover effects

## 📦 Installation

### Prerequisites
- XAMPP (or any PHP/MySQL server)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Setup Instructions

1. **Download and Install XAMPP**
   - Download from: https://www.apachefriends.org/
   - Install and start Apache and MySQL services

2. **Clone/Copy Project**
   ```bash
   # Copy the coffee-shop folder to:
   C:\xampp\htdocs\coffee-shop
   ```

3. **Create Database**
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Create a new database named `aurelia_coffee`
   - Import the `database.sql` file from the project root

4. **Configure Database Connection**
   - Open `config.php`
   - Update database credentials if needed (default: root/no password)

5. **Set Up Payment Gateways (Optional)**
   - For Stripe: Add your Stripe API keys in `config.php`
   - For PayPal: Add your PayPal credentials in `config.php`
   - Note: Sandbox mode is enabled by default

6. **Access the Website**
   - Frontend: http://localhost/coffee-shop
   - Admin Panel: http://localhost/coffee-shop/admin

## 👤 Default Login Credentials

### Admin Account
- Email: admin@aureliacoffee.com
- Password: admin123

### Test User (Create your own via registration)
- Register at: http://localhost/coffee-shop/register.php

## 📁 Project Structure

```
coffee-shop/
├── admin/                  # Admin panel
│   ├── includes/          # Admin includes
│   └── index.php          # Admin dashboard
├── ajax/                  # AJAX handlers
│   ├── cart.php
│   ├── coupon.php
│   ├── newsletter.php
│   ├── theme.php
│   └── wishlist.php
├── assets/
│   ├── css/
│   │   ├── style.css      # Main styles
│   │   └── admin.css      # Admin styles
│   ├── js/
│   │   └── main.js        # Main JavaScript
│   └── images/            # Images and media
├── includes/
│   ├── header.php
│   └── footer.php
├── payment/               # Payment integration
│   ├── stripe.php
│   └── paypal.php
├── uploads/               # Product images
├── config.php             # Configuration
├── database.sql           # Database schema
├── index.php              # Homepage
├── shop.php               # Shop page
├── product.php            # Product details
├── cart.php               # Shopping cart
├── checkout.php           # Checkout
├── login.php              # Login
├── register.php           # Registration
├── dashboard.php          # User dashboard
├── orders.php             # Order history
├── profile.php            # User profile
└── README.md              # This file
```

## 🔒 Security Features

- ✅ Password hashing with bcrypt
- ✅ CSRF token protection
- ✅ SQL injection prevention (PDO prepared statements)
- ✅ XSS protection (input sanitization)
- ✅ Session management
- ✅ Admin route protection

## 💳 Payment Integration

### Stripe (Sandbox)
- Test Card: 4242 4242 4242 4242
- Any future expiry date
- Any 3-digit CVV

### PayPal (Sandbox)
- Use PayPal sandbox credentials
- Test mode enabled by default

### Cash on Delivery
- Available for all orders
- Payment collected upon delivery

## 🎯 Key Features Explained

### Shopping Cart
- Session-based cart system
- Real-time quantity updates
- Automatic price calculation
- Coupon code support

### Coupon System
- Percentage-based discounts
- Expiry date support
- Usage limit tracking
- Sample coupons included:
  - WELCOME10 (10% off)
  - LUXURY20 (20% off)
  - GOLD25 (25% off)

### Order Management
- Order status tracking
- Email notifications
- Invoice generation
- Payment status tracking

### Product Reviews
- Star rating system
- Admin approval required
- Image upload support
- User verification

## 🎨 Customization

### Changing Colors
Edit `assets/css/style.css` and update CSS variables:
```css
:root {
    --emerald-green: #014421;
    --matte-black: #111111;
    --gold: #C6A961;
    --cream: #F8F5F0;
}
```

### Adding Products
1. Login to admin panel
2. Go to Products > Add Product
3. Fill in product details
4. Upload images
5. Set pricing and stock

### Managing Categories
1. Admin Panel > Categories
2. Add/Edit/Delete categories
3. Assign products to categories

## 📱 Responsive Design

- Mobile-first approach
- Breakpoints:
  - Mobile: < 768px
  - Tablet: 768px - 1024px
  - Desktop: > 1024px

## 🐛 Troubleshooting

### Database Connection Error
- Check XAMPP MySQL is running
- Verify database credentials in `config.php`
- Ensure database `aurelia_coffee` exists

### Images Not Loading
- Check `uploads/` folder permissions
- Verify image paths in database
- Use placeholder images if needed

### Payment Not Working
- Verify API keys in `config.php`
- Check sandbox mode is enabled
- Use test credentials provided

## 📧 Support

For issues or questions:
- Check the code comments
- Review database.sql for schema
- Verify XAMPP services are running

## 📄 License

This project is created for educational and demonstration purposes.

## 🎉 Credits

- Design inspired by premium coffee shop aesthetics
- Icons: Font Awesome
- Fonts: Google Fonts
- Framework: Bootstrap 5

---

**Developed with ☕ by AURÉLIA COFFEE LOUNGE Team**

Enjoy your premium coffee e-commerce experience!
