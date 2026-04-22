# WT Shop (PHP + MySQL)

A full-stack web app where users can browse products, add to cart, checkout, and view order history. Includes an admin panel for product and order management.

## Tech Stack
- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL
- Server: XAMPP / WAMP

## Setup
1. Copy this folder to your web root (for XAMPP: `htdocs/wt_project`).
2. Start Apache and MySQL.
3. Create database and tables by running `schema.sql` in phpMyAdmin.
4. Open `includes/config.php` and verify:
   - DB credentials (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`)
   - `APP_BASE_PATH` matches folder URL path (default `/wt_project/`)
5. Open in browser:
   - `http://localhost/wt_project/`

## How to Run (XAMPP / WAMP)
1. Put project folder in web root:
   - XAMPP: `C:\xampp\htdocs\wt_project`
   - WAMP: `C:\wamp64\www\wt_project`
2. Start server services:
   - Apache
   - MySQL
3. Open phpMyAdmin:
   - `http://localhost/phpmyadmin`
4. Import database:
   - Create or select database `wt_shop`
   - Import file `schema.sql`
5. Check app config in `includes/config.php`:
   - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
   - `APP_BASE_PATH` should be `/wt_project/` if your folder name is `wt_project`
6. Open app:
   - `http://localhost/wt_project/`

## Admin Product Images
- In Add Product page, admin can either:
  - Upload an image file (jpg, jpeg, png, webp, gif, up to 3 MB), or
  - Provide an image URL/path manually
- Uploaded files are stored in `uploads/products/` and saved into the `products.image` field.

## Required Pages Included
- Home: `index.php`
- Register: `register.php`
- Login: `login.php`
- Products: `products.php`
- Product Details: `product.php`
- Cart: `cart.php`
- Checkout: `checkout.php`
- User Profile: `profile.php`
- Order History: `orders.php`
- Admin Login: `admin/login.php`
- Admin Dashboard: `admin/dashboard.php`
- Add Product: `admin/add_product.php`

## Admin Access
- Email: `admin@shop.local`
- Password: `admin123`

These are set in `includes/config.php` and can be changed.
