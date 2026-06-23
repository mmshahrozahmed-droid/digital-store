CREATE DATABASE IF NOT EXISTS digital_store;
USE digital_store;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) DEFAULT '',
    last_name VARCHAR(50) DEFAULT '',
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'seller', 'buyer') DEFAULT 'buyer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin: admin / password (you should change this)
INSERT INTO users (username, email, password_hash, role) VALUES 
('admin', 'admin@digitalstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE id=id;

-- ── Products Table ──────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category ENUM('Software','Ebooks','Music','Graphics','Video','Templates','Courses','Other') DEFAULT 'Other',
    price DECIMAL(10,2) DEFAULT 0.00,
    file_name VARCHAR(255) DEFAULT '',
    thumbnail VARCHAR(255) DEFAULT 'default_thumb.png',
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_category (category)
);

-- Sample approved products (optional demo data)
INSERT INTO products (seller_id, title, description, category, price, status) 
SELECT id, 'Sample Ebook: PHP Mastery', 'A complete guide to modern PHP development, covering OOP, design patterns, and best practices.', 'Ebooks', 0.00, 'approved'
FROM users WHERE role='admin' LIMIT 1;

INSERT INTO products (seller_id, title, description, category, price, status) 
SELECT id, 'UI Design Template Pack', 'Professional Figma templates for dashboards, landing pages, and mobile apps.', 'Templates', 9.99, 'approved'
FROM users WHERE role='admin' LIMIT 1;

-- ── Allow custom categories (change ENUM to VARCHAR) ────────────────────────
ALTER TABLE products MODIFY COLUMN category VARCHAR(100) DEFAULT 'Other';

-- ── Add sub_category column (run once on existing DBs) ───────────────────────
ALTER TABLE products ADD COLUMN IF NOT EXISTS sub_category VARCHAR(100) DEFAULT '' AFTER category;

-- ── Orders Table (Stripe Payments) ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    buyer_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stripe_payment_intent_id VARCHAR(255) DEFAULT NULL,
    status ENUM('pending','completed','failed','refunded') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_buyer (buyer_id),
    INDEX idx_status (status)
);
