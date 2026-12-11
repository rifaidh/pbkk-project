CREATE DATABASE IF NOT EXISTS toko_online CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE toko_online;

CREATE TABLE IF NOT EXISTS shop_sessions (
    id VARCHAR(128) NOT NULL PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    timestamp TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data BLOB NOT NULL,
    INDEX idx_sessions_timestamp (timestamp)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(170) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    price INT UNSIGNED NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    version INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED DEFAULT NULL,
    invoice VARCHAR(18) NOT NULL UNIQUE,
    checkout_key CHAR(64) NOT NULL UNIQUE,
    recipient VARCHAR(100) NOT NULL,
    whatsapp VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    total BIGINT UNSIGNED NOT NULL,
    status ENUM('Pending','Processing','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_orders_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    unit_price INT UNSIGNED NOT NULL,
    quantity SMALLINT UNSIGNED NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id),
    UNIQUE (order_id, product_id)
) ENGINE=InnoDB;

INSERT IGNORE INTO categories (name, slug) VALUES
('Tas & Ransel', 'tas'), ('Botol Minum', 'botol'), ('Aksesori', 'aksesori');

INSERT IGNORE INTO products (category_id, name, slug, description, price, stock, image)
VALUES
((SELECT id FROM categories WHERE slug='tas'), 'Ransel Lintas 20L', 'ransel-lintas-20l', 'Ransel roll-top 20 liter untuk perjalanan harian atau jalan santai di alam. Tali bahu berbantalan dan kompartemen lapang memudahkanmu membawa perlengkapan.', 349000, 18, 'demo-ransel.webp'),
((SELECT id FROM categories WHERE slug='botol'), 'Botol Arus 650 ml', 'botol-arus-650ml', 'Botol stainless steel berkapasitas 650 ml dengan tutup berpegangan. Ukuran ramping pas di kantong samping ransel.', 159000, 26, 'demo-botol.webp'),
((SELECT id FROM categories WHERE slug='aksesori'), 'Topi Sore', 'topi-sore', 'Topi lima panel yang ringan dengan tali belakang yang dapat disesuaikan. Warna terakota untuk menemani aktivitas harian.', 119000, 13, 'demo-topi.webp'),
((SELECT id FROM categories WHERE slug='aksesori'), 'Pouch Jejak', 'pouch-jejak', 'Pouch ripstop dengan ritsleting untuk menyimpan kabel, kunci, dan barang kecil agar mudah dijangkau.', 89000, 32, 'demo-pouch.webp');

