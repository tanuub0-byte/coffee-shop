# Coffee Heaven - New Features Implementation Guide

## 📋 Overview
This guide provides step-by-step instructions to implement the Review System and Invoice System for Coffee Heaven website.

---

## 🎯 Features Added

### 1. User Review System
- Users can add reviews for products
- Users can view all their reviews in "My Reviews" section
- Users can delete their own reviews
- Reviews display on product detail pages
- Star rating system (1-5 stars)
- One review per user per product

### 2. Invoice System
- Users can view invoices for all orders
- Professional invoice layout with Coffee Heaven branding
- View invoice in browser
- Download invoice as PDF
- Invoice buttons in "My Orders" page

---

## 📦 Files Created/Modified

### New Files Created:
1. `database_new_features.sql` - Database schema for reviews table
2. `ajax/review.php` - AJAX handler for review submission
3. `my-reviews.php` - User reviews management page
4. `invoices.php` - Invoice listing page
5. `invoice-view.php` - Invoice view page
6. `invoice-pdf.php` - PDF download handler
7. `invoice-pdf-template.php` - PDF template
8. `IMPLEMENTATION_GUIDE.md` - This file

### Files Modified:
1. `product.php` - Added review form and updated review display
2. `dashboard.php` - Added new menu items
3. `orders.php` - Added invoice action buttons

---

## 🚀 Installation Steps

### Step 1: Database Setup

1. Open phpMyAdmin
2. Select your database: `aurelia_coffee`
3. Go to SQL tab
4. Copy and paste the contents of `database_new_features.sql`
5. Click "Go" to execute

**SQL to execute:**
```sql
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `rating` TINYINT NOT NULL CHECK (rating >= 1 AND rating <= 5),
  `review_text` TEXT NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_user_product_review` (`user_id`, `product_id`),
  INDEX `idx_product` (`product_id`),
  INDEX `idx_user` (`user_id`),
  INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Step 2: Verify File Structure

Ensure all new files are in the correct locations:

```
coffee-shop/
├── ajax/
│   └── review.php (NEW)
├── database_new_features.sql (NEW)
├── my-reviews.php (NEW)
├── invoices.php (NEW)
├── invoice-view.php (NEW)
├── invoice-pdf.php (NEW)
├── invoice-pdf-template.php (NEW)
├── product.php (MODIFIED)
├── dashboard.php (MODIFIED)
├── orders.php (MODIFIED)
└── IMPLEMENTATION_GUIDE.md (NEW)
```

### Step 3: Test the Features

#### Testing Review System:

1. **Login as a user**
   - Go to: `http://localhost/coffee-shop/login.php`
   - Login with user credentials

2. **Add a Review**
   - Navigate to any product page
   - Scroll to the "Customer Reviews" section
   - Fill in the review form:
     - Select star rating (1-5)
     - Write review text (minimum 10 characters)
   - Click "Submit Review"
   - You should see a success message

3. **View Your Reviews**
   - Go to Dashboard
   - Click "My Reviews" in the sidebar
   - You should see all your submitted reviews

4. **Delete a Review**
   - In "My Reviews" page
   - Click "Delete Review" button
   - Confirm deletion
   - Review should be removed

#### Testing Invoice System:

1. **View Invoices List**
   - Login as a user
   - Go to Dashboard
   - Click "My Invoices" in the sidebar
   - You should see all your orders as invoices

2. **View Invoice**
   - Click "View Invoice" button
   - Invoice opens in new tab
   - Verify all order details are correct

3. **Download PDF**
   - Click "Download PDF" button
   - If DomPDF is installed: PDF downloads automatically
   - If not installed: Instructions page appears

---

## 🔧 Optional: Enable PDF Generation

### Method 1: Using Composer (Recommended)

If you have Composer installed:

```bash
cd /path/to/coffee-shop
composer require dompdf/dompdf
```

### Method 2: Manual Installation

1. Download DomPDF from: https://github.com/dompdf/dompdf/releases
2. Extract to `coffee-shop/vendor/dompdf/`
3. Ensure autoload.php exists at: `coffee-shop/vendor/autoload.php`

### Method 3: Browser Print to PDF (No Installation)

Users can use browser's built-in print to PDF:
1. Open invoice view
2. Press Ctrl+P (Windows) or Cmd+P (Mac)
3. Select "Save as PDF"
4. Save the file

---

## 🎨 Design Features

### Review System Design:
- ⭐ Interactive star rating input
- 📝 Clean review form with validation
- 🎨 Matches Coffee Heaven theme colors
- 📱 Fully responsive design
- ✨ Smooth animations and transitions

### Invoice Design:
- 🏢 Professional business invoice layout
- ☕ Coffee Heaven branding
- 📊 Clear order details table
- 💰 Detailed price breakdown
- 🖨️ Print-friendly design
- 📱 Mobile responsive

---

## 🔒 Security Features

### Review System:
- ✅ Login required to submit reviews
- ✅ User can only review each product once
- ✅ User can only delete their own reviews
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS protection (htmlspecialchars)
- ✅ Input validation (rating 1-5, minimum text length)

### Invoice System:
- ✅ Login required to view invoices
- ✅ Users can only view their own invoices
- ✅ Order ownership verification
- ✅ SQL injection prevention
- ✅ XSS protection

---

## 📱 User Navigation

### Updated Dashboard Menu:
1. Dashboard
2. My Orders (with invoice buttons)
3. **My Invoices** ← NEW
4. **My Reviews** ← NEW
5. Edit Profile
6. Wishlist
7. Logout

### Product Page:
- Review form (for logged-in users)
- Display all reviews
- Star ratings
- User names and dates

### My Orders Page:
- View Details button
- **View Invoice button** ← NEW
- **Download PDF button** ← NEW

---

## 🐛 Troubleshooting

### Issue: Reviews not submitting
**Solution:**
- Check if `reviews` table exists in database
- Verify user is logged in
- Check browser console for JavaScript errors
- Ensure `ajax/review.php` file exists

### Issue: Invoice not found
**Solution:**
- Verify order belongs to logged-in user
- Check order ID in URL
- Ensure orders table has data

### Issue: PDF download not working
**Solution:**
- Install DomPDF using Composer
- Or use browser print to PDF feature
- Check file permissions on vendor folder

### Issue: Star rating not working
**Solution:**
- Clear browser cache
- Check if Font Awesome is loading
- Verify CSS is properly loaded

---

## 📊 Database Schema

### Reviews Table Structure:
```
reviews
├── id (INT, PRIMARY KEY, AUTO_INCREMENT)
├── user_id (INT, FOREIGN KEY to users.id)
├── product_id (INT, FOREIGN KEY to products.id)
├── rating (TINYINT, 1-5)
├── review_text (TEXT)
└── created_at (DATETIME)

Indexes:
- UNIQUE (user_id, product_id) - One review per user per product
- INDEX (product_id) - Fast product review lookup
- INDEX (user_id) - Fast user review lookup
```

### Existing Tables Used:
- `orders` - For invoice data
- `order_items` - For invoice line items
- `users` - For customer information
- `products` - For product details

---

## ✅ Testing Checklist

### Review System:
- [ ] User can submit review on product page
- [ ] Star rating works correctly
- [ ] Review appears on product page immediately
- [ ] User cannot submit duplicate review
- [ ] User can view all reviews in "My Reviews"
- [ ] User can delete own reviews
- [ ] Non-logged-in users see login prompt
- [ ] Review count updates correctly

### Invoice System:
- [ ] "My Invoices" menu appears in dashboard
- [ ] Invoice list shows all user orders
- [ ] Invoice view displays correct order details
- [ ] Invoice shows all order items
- [ ] Total calculations are correct
- [ ] PDF download works (or shows instructions)
- [ ] Invoice buttons work in "My Orders" page
- [ ] Users cannot view other users' invoices

---

## 🎉 Success Indicators

After successful implementation, you should see:

1. ✅ "My Reviews" link in user dashboard sidebar
2. ✅ "My Invoices" link in user dashboard sidebar
3. ✅ Review form on product detail pages
4. ✅ Reviews displaying under products
5. ✅ Invoice buttons in "My Orders" page
6. ✅ Professional invoice view page
7. ✅ PDF download functionality

---

## 📞 Support

If you encounter any issues:

1. Check the troubleshooting section above
2. Verify all files are in correct locations
3. Check database table was created successfully
4. Review browser console for JavaScript errors
5. Check PHP error logs for server-side issues

---

## 🔄 Future Enhancements (Optional)

Possible improvements you can add later:

### Review System:
- Review moderation (admin approval)
- Review images upload
- Helpful/Not helpful voting
- Review replies from admin
- Review filtering and sorting

### Invoice System:
- Email invoice to customer
- Invoice templates selection
- Multi-currency support
- Tax calculation customization
- Discount codes display

---

## 📝 Notes

- All new features maintain existing Coffee Heaven design
- No existing functionality has been modified or removed
- All code follows existing project structure
- Security best practices implemented
- Mobile responsive design included
- Cross-browser compatible

---

## ✨ Conclusion

You have successfully implemented:
1. ✅ Complete Review System
2. ✅ Complete Invoice System
3. ✅ User Dashboard Integration
4. ✅ Security Features
5. ✅ Professional Design

The Coffee Heaven website now has a complete review and invoice management system!

---

**Implementation Date:** March 8, 2026
**Version:** 1.0
**Status:** Complete and Ready for Production
