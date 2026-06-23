# 🛒 Digital Store — PHP Marketplace Platform

A full-featured **digital products marketplace** built with **PHP (MVC)**, **MySQL**, and **Stripe Payments**. Users can register as Buyers, Sellers, or Admins — each with their own dashboard and permissions.

---

## 📌 Table of Contents

- [Live Demo](#live-demo)
- [Features Overview](#features-overview)
- [User Roles & Permissions](#user-roles--permissions)
  - [👤 Buyer](#-buyer)
  - [🏪 Seller](#-seller)
  - [🛡️ Admin](#️-admin)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Installation & Setup](#installation--setup)
- [URL Routes (Actions)](#url-routes-actions)
- [Payment Flow (Stripe)](#payment-flow-stripe)
- [Security Features](#security-features)
- [Screenshots](#screenshots)

---

## 🌐 Live Demo

> Run locally via XAMPP at: `http://localhost/digital store/index.php`
>
> **Default Admin Login:**
> - Email: `admin@digitalstore.com`
> - Password: `password`

---

## ✨ Features Overview

| Feature | Description |
|---|---|
| 🔐 Role-Based Auth | Three distinct roles: Admin, Seller, Buyer |
| 🛍️ Marketplace | Browse, search & filter approved digital products |
| 📦 Product Upload | Sellers upload products with files & thumbnails |
| ✅ Admin Review | Admin approves or rejects submitted products |
| 💳 Stripe Payments | Secure checkout for paid products via Stripe |
| 🆓 Free Downloads | Free products skip payment entirely |
| 📊 Admin Database | Admin views & exports all DB records as CSV |
| 🗑️ Product Deletion | Admin or owning Seller can delete any product |
| 🔍 Search & Filter | Search by title/description, filter by category |
| 📁 File Uploads | Supports PDF, ZIP, RAR, MP4, MP3, PSD, AI, PNG, JPG |

---

## 👥 User Roles & Permissions

The system has **three roles**. When registering, a user can choose their role. Each role has a completely different experience.

---

### 👤 Buyer

> **What a Buyer CAN do:**

| Action | Description |
|---|---|
| ✅ Register & Login | Sign up with name, email, username & password |
| ✅ Browse Marketplace | View all approved digital products |
| ✅ Search Products | Search products by title or description |
| ✅ Filter by Category | Filter products by category (Software, Ebooks, Music, etc.) |
| ✅ View Product Detail | See full description, price, seller name, thumbnail |
| ✅ Buy a Product | Go through Stripe checkout to purchase paid products |
| ✅ Get Free Products | Instantly claim free products without payment |
| ✅ Logout | Securely end their session |

> **What a Buyer CANNOT do:**

| Restriction |
|---|
| ❌ Cannot access the Admin/Seller Dashboard |
| ❌ Cannot upload or list products |
| ❌ Cannot approve, reject, or delete products |
| ❌ Cannot view the database panel |

> **After login**, Buyers are automatically redirected to the **Marketplace** page.

---

### 🏪 Seller

> **What a Seller CAN do:**

| Action | Description |
|---|---|
| ✅ Register & Login | Sign up choosing the "Seller" role |
| ✅ Access Dashboard | See their seller stats and navigation |
| ✅ Upload Products | Submit a new digital product with title, description, category, price, file, and thumbnail |
| ✅ Set Custom Category | Choose from preset categories or type a custom one |
| ✅ Upload Supported Files | PDF, ZIP, RAR, MP4, MP3, PSD, AI, PNG, JPG, JPEG |
| ✅ View My Products | See all their listed products with status (Pending / Approved / Rejected) |
| ✅ Delete Own Products | Remove any of their own product listings |
| ✅ Browse the Marketplace | Also shop as a buyer |
| ✅ Logout | Securely end their session |

> **What a Seller CANNOT do:**

| Restriction |
|---|
| ❌ Cannot approve or reject products (Admin-only) |
| ❌ Cannot delete another seller's products |
| ❌ Cannot access the Admin Database panel |

> **After login**, Sellers are redirected to the **Dashboard**.

> **Product Upload Flow:**
> 1. Seller fills in the upload form (title, description, category, price, file, thumbnail)
> 2. Product is saved with `status = pending`
> 3. Admin reviews and approves/rejects it
> 4. Once approved, it appears in the Marketplace

---

### 🛡️ Admin

> **What an Admin CAN do:**

| Action | Description |
|---|---|
| ✅ Login | Use the pre-seeded admin account or register with "Admin" role |
| ✅ Access Dashboard | View platform-wide stats (pending, approved, rejected counts) |
| ✅ Review All Products | See every product submitted by all sellers |
| ✅ Approve a Product | Make a product visible to all buyers in the marketplace |
| ✅ Reject a Product | Reject an inappropriate or low-quality product submission |
| ✅ Delete Any Product | Permanently remove any product from the platform |
| ✅ View Database | Browse the `users` and `products` tables in a visual panel |
| ✅ Export to CSV | Download any database table as a `.csv` file for Excel/reporting |
| ✅ Browse Marketplace | View the live marketplace as well |
| ✅ Logout | Securely end their session |

> **Admin-Exclusive Pages:**

| Page | URL |
|---|---|
| Review Products | `index.php?action=review_products` |
| View Database | `index.php?action=view_database&table=users` |
| Export CSV | `index.php?action=export_database&table=products` |

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | PHP 8+ (MVC Architecture) |
| **Database** | MySQL via PDO |
| **Frontend** | HTML5, CSS3 (Vanilla), JavaScript |
| **Payments** | Stripe PHP SDK (via Composer) |
| **Server** | Apache (XAMPP) |
| **Session** | PHP Native Sessions |
| **Password** | PHP `password_hash()` with BCRYPT |

---

## 📁 Project Structure

```
digital store/
│
├── index.php                  # 🚦 Main router (Front Controller)
│
├── config/
│   ├── database.php           # PDO database connection
│   └── stripe.php             # Stripe API key configuration
│
├── controllers/
│   ├── AuthController.php     # Login, Register, Logout
│   ├── ProductController.php  # Upload, Marketplace, Review, Delete
│   ├── AdminController.php    # Database viewer & CSV export
│   └── PaymentController.php  # Stripe checkout & payment processing
│
├── models/
│   ├── User.php               # User: register, login, emailExists
│   ├── Product.php            # Product: CRUD, filtering, status updates
│   └── Order.php              # Order: create, getById, updateStatus
│
├── views/
│   ├── login.php              # Login form
│   ├── register.php           # Registration form (with role selector)
│   ├── dashboard.php          # Admin/Seller dashboard with stats
│   ├── marketplace.php        # Product listing for Buyers
│   ├── product_detail.php     # Single product detail page
│   ├── upload_product.php     # Seller: product upload form
│   ├── my_products.php        # Seller: list of their own products
│   ├── review_products.php    # Admin: review all products
│   ├── admin_database.php     # Admin: database viewer
│   ├── checkout.php           # Stripe checkout page
│   ├── header.php             # Shared navigation header
│   └── footer.php             # Shared footer
│
├── public/
│   └── style.css              # Global stylesheet
│
├── uploads/
│   ├── products/              # Uploaded digital product files
│   └── thumbnails/            # Product thumbnail images
│
├── database.sql               # Full DB schema + seed data
└── vendor/                    # Composer dependencies (Stripe SDK)
```

---

## 🗄️ Database Schema

### `users` Table

| Column | Type | Description |
|---|---|---|
| `id` | INT (PK, AI) | Unique user ID |
| `first_name` | VARCHAR(50) | User's first name |
| `last_name` | VARCHAR(50) | User's last name |
| `username` | VARCHAR(50) UNIQUE | Public display name |
| `email` | VARCHAR(100) UNIQUE | Login email |
| `password_hash` | VARCHAR(255) | Bcrypt hashed password |
| `role` | ENUM('admin','seller','buyer') | User role/permission level |
| `created_at` | TIMESTAMP | Account creation time |

---

### `products` Table

| Column | Type | Description |
|---|---|---|
| `id` | INT (PK, AI) | Unique product ID |
| `seller_id` | INT (FK → users.id) | Who submitted this product |
| `title` | VARCHAR(200) | Product title |
| `description` | TEXT | Full product description |
| `category` | VARCHAR(100) | Product category |
| `price` | DECIMAL(10,2) | Price in USD (0.00 = free) |
| `file_name` | VARCHAR(255) | Uploaded file name in `/uploads/products/` |
| `thumbnail` | VARCHAR(255) | Thumbnail image name |
| `status` | ENUM('pending','approved','rejected') | Admin review status |
| `created_at` | TIMESTAMP | Submission timestamp |

---

### `orders` Table

| Column | Type | Description |
|---|---|---|
| `id` | INT (PK, AI) | Unique order ID |
| `product_id` | INT (FK → products.id) | Product purchased |
| `buyer_id` | INT (FK → users.id) | Who bought it |
| `amount` | DECIMAL(10,2) | Amount charged (USD) |
| `stripe_payment_intent_id` | VARCHAR(255) | Stripe reference ID |
| `status` | ENUM('pending','completed','failed','refunded') | Payment status |
| `created_at` | TIMESTAMP | Order creation time |
| `updated_at` | TIMESTAMP | Last status update |

---

## ⚙️ Installation & Setup

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (PHP 8+, MySQL, Apache)
- [Composer](https://getcomposer.org/) (for Stripe SDK)

### Step-by-Step Setup

**1. Clone / Copy Project**
```bash
# Place the project folder inside XAMPP's htdocs
C:\xampp\htdocs\digital store\
```

**2. Import the Database**
```sql
-- Open phpMyAdmin at http://localhost/phpmyadmin
-- Create a new database OR run:
SOURCE C:/xampp/htdocs/digital store/database.sql;
```

**3. Configure Database Connection**

Edit `config/database.php`:
```php
private $host     = "localhost";
private $db_name  = "digital_store";
private $username = "root";
private $password = "";   // your MySQL password
```

**4. Configure Stripe**

Edit `config/stripe.php`:
```php
define('STRIPE_SECRET_KEY', 'sk_test_YOUR_SECRET_KEY');
define('STRIPE_PUBLIC_KEY', 'pk_test_YOUR_PUBLIC_KEY');
```

**5. Install Stripe SDK via Composer**
```bash
cd "C:\xampp\htdocs\digital store"
composer require stripe/stripe-php
```

**6. Run the Application**
```
Open browser → http://localhost/digital%20store/index.php
```

---

## 🔗 URL Routes (Actions)

All pages are routed through `index.php?action=...`

| Action | Access | Description |
|---|---|---|
| `login` | Public | Show login form |
| `login_process` | Public (POST) | Process login credentials |
| `register` | Public | Show registration form |
| `register_process` | Public (POST) | Process new user registration |
| `logout` | Logged In | Destroy session & redirect |
| `dashboard` | Admin / Seller | Main dashboard with stats |
| `marketplace` | All Logged In | Browse approved products |
| `product&id=X` | All Logged In | View a single product detail |
| `upload_product` | Seller / Admin | Show product upload form |
| `upload_product_process` | Seller / Admin (POST) | Save new product listing |
| `my_products` | Seller / Admin | View seller's own products |
| `review_products` | Admin Only | Review all pending/approved products |
| `update_product_status` | Admin Only | Approve or reject a product |
| `delete_product&id=X` | Admin or Owner Seller | Permanently delete a product |
| `view_database&table=X` | Admin Only | View DB table records |
| `export_database&table=X` | Admin Only | Download DB table as CSV |
| `checkout&id=X` | Buyer | Show Stripe checkout page |
| `process_payment` | Buyer (AJAX POST) | Create Stripe PaymentIntent |

---

## 💳 Payment Flow (Stripe)

```
Buyer clicks "Buy Now"
        ↓
Checkout page loads (views/checkout.php)
        ↓
JavaScript calls process_payment via AJAX
        ↓
PaymentController creates a Stripe PaymentIntent
        ↓
Order saved in DB with status = 'pending'
        ↓
Stripe.js confirms payment on frontend
        ↓
On success → Order status updated to 'completed'
        ↓
Buyer gets confirmation message
```

> **Free Products:** Price = $0.00 → Stripe is skipped entirely → Order immediately marked `completed`.

---

## 🔒 Security Features

| Feature | Implementation |
|---|---|
| **Password Hashing** | `password_hash()` with `PASSWORD_BCRYPT` |
| **Session Management** | PHP native sessions with activity tracking |
| **Role-Based Access** | Every controller checks `$_SESSION['role']` before serving pages |
| **SQL Injection Prevention** | All queries use PDO prepared statements with bound parameters |
| **File Upload Validation** | Only whitelisted file extensions are accepted |
| **Admin Route Guards** | Admin-only pages immediately redirect unauthorized users |
| **CSRF Protection** | POST-only routes for all data mutations |

---

## 🖼️ Screenshots

> _Add screenshots of your marketplace, dashboard, checkout, and admin panel here._

```
screenshots/
├── marketplace.png
├── seller_dashboard.png
├── admin_review.png
└── checkout.png
```

---

## 👨‍💻 Author

**Shahroz Ahmed** — [@mmshahrozahmed](https://github.com/mmshahrozahmed)

> Built as a full-stack PHP MVC project demonstrating role-based access control, file uploads, and Stripe payment integration.

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
