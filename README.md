# Addressbook-WordPress-WooCommerce

### WordPress + WooCommerce Demo Project

## 📌 Overview

This repository contains **Address Book** application for WordPress with WooCommerce that shows design & coding practices followed by **[Differenz System](http://www.differenzsystem.com/)**.

This repository contains a fully functional **Organic Shop eCommerce
Website** built using **WordPress** and **WooCommerce**.

The project demonstrates how to create a modern, responsive, and
professional online store for organic products, grocery shops, or
health-based businesses.

The repository includes complete WordPress files along with a database
(`.sql`) file for easy local setup.

------------------------------------------------------------------------

## 🚀 Features

-   Modern Organic Store Design
-   WooCommerce Integration
-   Product Listing & Product Detail Pages
-   Shopping Cart & Checkout
-   Responsive Layout
-   About Us Page
-   Contact Page
-   WordPress Admin Dashboard
-   Database File Included for Quick Setup

------------------------------------------------------------------------

## 🛠 Tech Stack

-   WordPress
-   Elementor
-   WooCommerce
-   PHP
-   MySQL
-   HTML5
-   CSS3
-   JavaScript

------------------------------------------------------------------------

## 📂 Project Structure

    addressbook-wordpress-woocommerce/
    │
    ├── wp-admin/
    ├── wp-content/
    │   ├── themes/
    │   ├── plugins/
    │
    ├── wp-config.php
    ├── addressbook-wordpress-woocommerce.sql
    └── README.md

------------------------------------------------------------------------

## ⚙️ Local Installation Guide

### 1️⃣ Clone the Repository

``` bash
git clone https://github.com/differenz-system/Addressbook-WordPress-Woocommerce.git
```

------------------------------------------------------------------------

### 2️⃣ Move Project to Local Server

Place the folder inside:

-   XAMPP → `htdocs/`
-   WAMP → `www/`
-   MAMP → `htdocs/`

Example:

    htdocs/addressbook-wordpress-woocommerce

------------------------------------------------------------------------

### 3️⃣ Create Database

1.  Open **phpMyAdmin**
2.  Create a new database (example: `addressbook-wordpress-woocommerce`)
3.  Click **Import**
4.  Upload the provided `addressbook-wordpress-woocommerce.sql` file

------------------------------------------------------------------------

### 4️⃣ Update wp-config.php

Update the database configuration:

``` php
define('DB_NAME', 'addressbook-wordpress-woocommerce');
define('DB_USER', 'root');
define('DB_PASSWORD', 'DB_Password');
define('DB_HOST', 'localhost');
```

------------------------------------------------------------------------

### 5️⃣ Update Site URL (Important)

After importing the database:

Go to the `wp_options` table and update:

-   `siteurl`
-   `home`

Change them to:

    http://localhost/addressbook-wordpress-woocommerce

Or use WP CLI:

``` bash
wp search-replace 'old-domain.com' 'http://localhost/addressbook-wordpress-woocommerce'
```

------------------------------------------------------------------------

## 🔐 Admin Login (Demo)

    URL: http://localhost/addressbook-wordpress-woocommerce/wp-admin
    Username: admin@gmail.com
    Password: 123456

⚠️ It is recommended to change credentials after setup.

------------------------------------------------------------------------

## 💻 System Requirements

-   PHP 7.4+
-   MySQL 5.7+
-   WordPress 6.x
-   WooCommerce 7+
-   Local Development Environment (XAMPP / WAMP / MAMP)

------------------------------------------------------------------------

## 📸 Screenshots

### Home Page

![Homepage](screenshots/homepage.png)

### Shop Page

![Shop](screenshots/shop.png)

### Product Page

![Product](screenshots/product.png)

### Cart Page

![Cart](screenshots/cart.png)

### Checkout Page

![Checkout](screenshots/checkout.png)

### Contact Page

![Contact](screenshots/contact.png)

------------------------------------------------------------------------

## 🎧 Support

If you've found an error in this sample, please [report an issue](https://github.com/differenz-system/Addressbook-WordPress-Woocommerce/issues/new). You can also send your feedback and suggestions at info@differenzsystem.com

Happy coding!
