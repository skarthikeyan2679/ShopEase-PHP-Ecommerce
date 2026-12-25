SHOPEASE - PHP + MySQL E-COMMERCE WEBSITE
========================================

IMPORTANT: Your screenshot shows an older WAMP installation:
- PHP 5.3.5
- MySQL 5.5.8
- mysqli extension enabled

This project therefore uses mysqli and PHP 5.3-compatible syntax.

INSTALLATION
1. Extract the ZIP.
2. Copy the "shopease" folder into your WAMP www folder.
   Example: C:\wamp\www\shopease\
3. Start WAMP. Apache and MySQL should be running.
4. Open http://localhost/phpmyadmin
5. Click the Import tab.
6. Choose shopease/database.sql and click Go.
   (The SQL file creates the database and sample products.)
7. Check shopease/includes/db.php:
   host = localhost, user = root, password = blank, database = shopease.
   If your MySQL root account has a password, update $db_pass.
8. Open http://localhost/shopease/

ADMIN LOGIN
Email: admin@shopease.local
Password: admin123

CUSTOMER
Register a new account from the website.

FEATURES
- Responsive white-theme storefront
- Product search and category filtering
- Product detail page
- Registration and login
- Session shopping cart (add, update, remove)
- Checkout with Cash on Delivery
- Customer order history
- Admin dashboard
- Admin add/edit/delete products
- Admin view orders and update order status

NOTES
- This is a learning/demo project for localhost.
- Checkout is Cash on Delivery only; no real payment gateway.
- PHP 5.3 is very old and unsupported. Use this project only for local learning.
  Do not expose this old WAMP/PHP version to the public internet.
- The demo password uses SHA-256 for compatibility with old PHP. For a real
  deployment, upgrade PHP and use password_hash/password_verify, CSRF protection,
  HTTPS, validation, rate limiting and a proper payment gateway.
