# 🛍️ ShopEase — Modern E-Commerce Website

<p align="center">
  <strong>A simple, elegant and responsive online shopping platform built with PHP and MySQL.</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-5.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/HTML5-Frontend-E34F26?style=for-the-badge&logo=html5&logoColor=white" />
  <img src="https://img.shields.io/badge/CSS3-Styling-1572B6?style=for-the-badge&logo=css3&logoColor=white" />
  <img src="https://img.shields.io/badge/JavaScript-Interactions-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" />
</p>

---

## 📌 About The Project

**ShopEase** is a PHP and MySQL-based e-commerce web application designed to provide a simple and convenient online shopping experience.

The platform allows customers to browse products, search for items, manage their shopping carts, place orders and track their purchases.

It also includes an admin dashboard to manage products, inventory and customer orders.

The application features a clean, minimal white interface with subtle green accents for a modern shopping experience.

## ✨ Key Features

### 🛒 Customer Features
- Browse and explore available products.
- Search products by name.
- Filter products by category.
- View individual product details.
- Register and log in securely.
- Add products to the shopping cart.
- Update product quantities and remove items.
- Place orders using Cash on Delivery.
- View personal order history.

### ⚙️ Admin Features
- Admin authentication.
- Dashboard with store statistics.
- Add new products.
- Edit existing product details.
- Delete products.
- Manage product stock.
- View customer orders.
- Update order status.

## 🖥️ Tech Stack

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive design |
| JavaScript | Frontend interactions |
| PHP | Backend development |
| MySQL | Database management |
| WAMP Server | Local development environment |

## 📂 Project Structure

```text
ShopEase/
│
├── admin/
│   ├── dashboard.php
│   ├── products.php
│   └── orders.php
│
├── assets/
│   └── style.css
│
├── includes/
│   ├── db.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
│
├── database.sql
├── index.php
├── products.php
├── product.php
├── cart.php
├── checkout.php
├── login.php
├── register.php
├── logout.php
├── my-orders.php
├── order-success.php
└── README.md
```

## 🚀 Getting Started

Follow these steps to run ShopEase locally.

### Prerequisites

- WAMP Server
- PHP
- MySQL
- Web browser

### 1. Clone the Repository

```bash
git clone https://github.com/skarthikeyan2679/ShopEase-PHP-Ecommerce.git
```

### 2. Move Project to WAMP

Copy the project folder into your WAMP `www` directory.

```text
C:\wamp\www\shopease
```

### 3. Start WAMP Server

Start Apache and MySQL services.

### 4. Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Import the `database.sql` file into a database named:

```text
shopease
```

### 5. Configure Database Connection

Open:

```text
includes/db.php
```

Configure your MySQL credentials:

```php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'shopease';
```

### 6. Launch the Website

Open your browser:

```text
http://localhost/shopease/
```

## 🔐 Demo Admin Account

| Field | Value |
|---|---|
| Email | admin@shopease.local |
| Password | admin123 |

**Note:** These are local demo credentials. Change the password before any shared or public deployment.

## 📸 Screenshots

Add screenshots of the application here.

| Homepage | Products |
|---|---|
| Add homepage screenshot | Add products screenshot |

| Shopping Cart | Admin Dashboard |
|---|---|
| Add cart screenshot | Add admin screenshot |

## 🔮 Future Improvements

- Online payment gateway integration.
- Product reviews and ratings.
- Wishlist functionality.
- Order tracking.
- Product image uploads.
- Email order notifications.
- Improved security and authentication.

## 🎯 Project Objective

This project was developed to gain practical experience in PHP backend development, MySQL database integration, session management, CRUD operations and full-stack web application development.

## 👨‍💻 Developer

**Karthikeyan S**

- GitHub: [@skarthikeyan2679](https://github.com/skarthikeyan2679)

---

<p align="center">
  ⭐ If you like this project, consider giving it a star!
  <br><br>
  <strong>ShopEase — Good finds. Great prices. Easy shopping.</strong>
</p>
