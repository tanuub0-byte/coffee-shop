# Coffee Shop - Currency & Wishlist Update Guide

## 🎯 Overview
This guide covers the complete implementation of:
1. Currency conversion from USD ($) to Indian Rupees (₹)
2. Complete wishlist system with database integration
3. UI improvements with heart icons and AJAX functionality

---

## 📋 STEP 1: Database Setup

### Create Wishlist Table
Run this SQL in phpMyAdmin:

```sql
-- Import the wishlist table
SOURCE wishlist.sql;

-- OR manually run:
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wishlist (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## 💰 STEP 2: Currency Changes

### What Changed:

#### 1. Config.php Updates
- Added `CURRENCY` constant: `₹`
- Added `CURRENCY_NAME` constant: `INR`
- Changed `TAX_RATE` from 10% to 18% (GST for India)
- Changed `SHIPPING_CHARGE` from $5 to ₹50
- Added `formatPrice()` function
- Added `formatPriceIndian()` function for Indian number formatting

#### 2. Price Display Format
**Old Format:** $1,200.00
**New Format:** ₹1,200.00 or ₹12,000.00 (Indian comma system)

#### 3. Files Updated with INR:
- ✅ index.php (home page)
- ✅ shop.php (product listing)
- ✅ product.php (product details)
- ✅ cart.php (shopping cart)
- ✅ checkout.php (checkout page)
- ✅ orders.php (order history)
- ✅ dashboard.php (user dashboard)
- ✅ order-success.php (order confirmation)
- ✅ admin/index.php (admin dashboard)
- ✅ admin/products.php (product management)
- ✅ admin/add-product.php (add product form)
- ✅ admin/edit-product.php (edit product form)
- ✅ admin/orders.php (order management)
- ✅ admin/order-details.php (order details)
- ✅ payment/stripe.php (Stripe payment)
- ✅ payment/paypal.php (PayPal payment)

---

## ❤️ STEP 3: Wishlist System

### Features Implemented:

#### 1. Database-Driven Wishlist
- Persistent storage (not session-based)
- User-specific wishlists
- Prevents duplicate entries
- Automatic cleanup on user/product deletion

#### 2. Wishlist Page (`wishlist.php`)
**Features:**
- Display all wishlist items
- Product image, name, price in ₹
- Add to Cart button
- Remove from Wishlist button
- Heart icon indicator
- Empty state message
- Stock status display
- Discount badge

**Access:** `http://localhost/coffee-shop/wishlist.php`

#### 3. Header Integration
- Wishlist icon with count badge
- Shows only for logged-in users
- Real-time count updates
- Located between theme toggle and cart icon

#### 4. AJAX Functionality (`ajax/wishlist.php`)
**Actions:**
- `add` - Add product to wishlist
- `remove` - Remove product from wishlist
- `toggle` - Smart toggle (add if not exists, remove if exists)
- `count` - Get wishlist item count
- `check` - Check if product is in wishlist

**Security:**
- Login required
- User ID validation
- Duplicate prevention
- SQL injection protection

#### 5. JavaScript Updates (`main.js`)
**New Functions:**
- `addToWishlist(productId)` - Toggle wishlist with AJAX
- `updateWishlistCount()` - Update header badge
- `removeFromWishlist(productId)` - Remove with confirmation
- `addToCartFromWishlist(productId)` - Add to cart from wishlist

**Features:**
- No page reload (AJAX)
- Toast notifications
- Heart icon animation
- Login redirect if not authenticated

---

## 🎨 STEP 4: UI Improvements

### Heart Icon Implementation

#### Product Cards
```html
<button class="btn" onclick="addToWishlist(<?php echo $product['id']; ?>)" 
        title="Add to Wishlist">
    <i class="fas fa-heart"></i>
</button>
```

#### Wishlist Page
```html
<button class="wishlist-heart active" 
        onclick="removeFromWishlist(<?php echo $product_id; ?>)">
    <i class="fas fa-heart"></i>
</button>
```

### Styling
- Heart icon in top-right corner of product images
- Red color when in wishlist
- Gray color when not in wishlist
- Smooth hover animations
- Scale effect on hover

---

## 🚀 STEP 5: Testing Checklist

### Currency Testing
- [ ] Home page shows ₹ prices
- [ ] Shop page shows ₹ prices
- [ ] Product detail page shows ₹ prices
- [ ] Cart shows ₹ prices with GST (18%)
- [ ] Checkout shows ₹ prices
- [ ] Order confirmation shows ₹ prices
- [ ] Admin panel shows ₹ prices
- [ ] Admin add/edit product forms show ₹ labels
- [ ] Order history shows ₹ prices
- [ ] Dashboard shows ₹ total spent

### Wishlist Testing
- [ ] Login required message appears for guests
- [ ] Add to wishlist works from product cards
- [ ] Add to wishlist works from product page
- [ ] Wishlist count updates in header
- [ ] Wishlist page displays all items
- [ ] Remove from wishlist works
- [ ] Add to cart from wishlist works
- [ ] Heart icon shows active state
- [ ] Empty wishlist shows message
- [ ] No duplicate entries allowed

### AJAX Testing
- [ ] No page reload on wishlist actions
- [ ] Toast notifications appear
- [ ] Heart icon toggles correctly
- [ ] Count badge updates automatically
- [ ] Login redirect works for guests

---

## 📝 Usage Instructions

### For Users:

#### Adding to Wishlist
1. Browse products on home or shop page
2. Click heart icon on product card
3. Or click "Add to Wishlist" on product page
4. Toast notification confirms addition

#### Viewing Wishlist
1. Click heart icon in header (shows count)
2. View all saved products
3. See prices in ₹
4. Check stock availability

#### Managing Wishlist
1. Click "Add to Cart" to purchase
2. Click heart icon to remove
3. Confirm removal in popup
4. Item fades out smoothly

### For Admins:

#### Adding Products
1. Go to Admin Panel → Products → Add New
2. Enter product name
3. Select category
4. Enter price in ₹ (not $)
5. Enter discount price in ₹ (optional)
6. Add stock quantity
7. Upload image
8. Mark as featured (optional)
9. Click "Add Product"

#### Viewing Orders
- All prices display in ₹
- GST (18%) calculated automatically
- Shipping charge: ₹50

---

## 🔧 Configuration

### Currency Settings (config.php)
```php
define('CURRENCY', '₹');
define('CURRENCY_NAME', 'INR');
define('TAX_RATE', 18); // 18% GST for India
define('SHIPPING_CHARGE', 50.00); // ₹50
```

### Price Formatting Functions
```php
// Simple format
formatPrice($price) // Returns: ₹1200.00

// Indian number system
formatPriceIndian($price) // Returns: ₹1,200.00 or ₹12,00,000.00
```

---

## 🐛 Troubleshooting

### Wishlist Not Working
1. Check if wishlist table exists in database
2. Verify user is logged in
3. Check browser console for JavaScript errors
4. Verify AJAX path is correct

### Prices Showing $
1. Clear browser cache
2. Check if formatPriceIndian() is used
3. Verify config.php has CURRENCY constant
4. Restart Apache server

### Heart Icon Not Showing
1. Check Font Awesome is loaded
2. Verify CSS is not blocking icons
3. Check browser console for errors
4. Clear cache and reload

### Count Badge Not Updating
1. Check updateWishlistCount() is called
2. Verify AJAX response is successful
3. Check user_id in session
4. Verify database connection

---

## 📊 Database Schema

### Wishlist Table Structure
```
wishlist
├── id (INT, PRIMARY KEY, AUTO_INCREMENT)
├── user_id (INT, FOREIGN KEY → users.id)
├── product_id (INT, FOREIGN KEY → products.id)
└── created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)

UNIQUE KEY: (user_id, product_id)
```

---

## 🎯 Key Features Summary

### Currency System
✅ Complete USD to INR conversion
✅ Indian number formatting (lakhs/crores)
✅ GST (18%) instead of generic tax
✅ Rupee symbol (₹) everywhere
✅ Admin forms updated
✅ Payment pages updated

### Wishlist System
✅ Database-driven (persistent)
✅ User-specific wishlists
✅ AJAX-powered (no reload)
✅ Heart icon indicators
✅ Count badge in header
✅ Dedicated wishlist page
✅ Add to cart from wishlist
✅ Login protection
✅ Duplicate prevention
✅ Toast notifications

### UI Improvements
✅ Heart icons on product cards
✅ Active/inactive states
✅ Smooth animations
✅ Responsive design
✅ Empty state messages
✅ Stock indicators
✅ Discount badges

---

## 📞 Support

If you encounter any issues:
1. Check this guide thoroughly
2. Verify database setup
3. Clear browser cache
4. Check browser console for errors
5. Verify all files are uploaded
6. Restart XAMPP services

---

## ✨ Completed Tasks

✅ Currency changed from $ to ₹
✅ Indian number formatting implemented
✅ Tax changed to 18% GST
✅ Shipping charge updated to ₹50
✅ Wishlist database table created
✅ Wishlist page created
✅ AJAX wishlist handlers implemented
✅ Header wishlist icon added
✅ Heart icons on product cards
✅ JavaScript functions updated
✅ All price displays converted
✅ Admin panel updated
✅ Payment pages updated
✅ Order pages updated
✅ Dashboard updated

---

**Last Updated:** February 2026
**Version:** 2.0
**Status:** Production Ready ✅
