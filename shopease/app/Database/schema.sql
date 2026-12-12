CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(100) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, role ENUM('admin','customer','operator') DEFAULT 'customer',
 phone VARCHAR(20), address TEXT,
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS categories (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, slug VARCHAR(120) UNIQUE,
 description TEXT, created_at DATETIME DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS products (
 id INT AUTO_INCREMENT PRIMARY KEY, category_id INT NOT NULL, name VARCHAR(150) NOT NULL, description TEXT,
 slug VARCHAR(180) NOT NULL, UNIQUE KEY idx_shopease_product_slug (slug),
 price DECIMAL(12,2) NOT NULL, stock INT NOT NULL DEFAULT 0, image VARCHAR(255),
 status ENUM('active','inactive') DEFAULT 'active', created_at DATETIME DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL,
 FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS product_images (
 id INT AUTO_INCREMENT PRIMARY KEY, product_id INT NOT NULL, image VARCHAR(255) NOT NULL,
 is_primary TINYINT(1) NOT NULL DEFAULT 0, created_at DATETIME NULL,
 UNIQUE KEY idx_shopease_product_image (product_id, image),
 CONSTRAINT fk_shopease_product_image FOREIGN KEY (product_id) REFERENCES products(id)
 ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS addresses (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, recipient_name VARCHAR(100) NOT NULL,
 phone VARCHAR(25) NOT NULL, address VARCHAR(500) NOT NULL, city VARCHAR(100) NOT NULL,
 province VARCHAR(100) NOT NULL, postal_code VARCHAR(10) NOT NULL,
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS orders (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, order_number VARCHAR(50) UNIQUE NOT NULL,
 subtotal DECIMAL(12,2) NOT NULL, total DECIMAL(12,2) NOT NULL,
 order_status VARCHAR(30) DEFAULT 'pending_payment', created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS order_items (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NOT NULL, product_name VARCHAR(150) NOT NULL,
 price DECIMAL(12,2) NOT NULL, quantity INT NOT NULL, subtotal DECIMAL(12,2) NOT NULL,
 FOREIGN KEY (order_id) REFERENCES orders(id), FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS carts (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL UNIQUE, created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS cart_items (
 id INT AUTO_INCREMENT PRIMARY KEY, cart_id INT NOT NULL, product_id INT NOT NULL, quantity INT NOT NULL DEFAULT 1,
 FOREIGN KEY (cart_id) REFERENCES carts(id), FOREIGN KEY (product_id) REFERENCES products(id),
 UNIQUE KEY unique_cart_product (cart_id, product_id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS payments (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL UNIQUE, method VARCHAR(50) NOT NULL DEFAULT 'transfer_bank',
 amount DECIMAL(12,2) NOT NULL, proof_file VARCHAR(255),
 payment_status ENUM('unpaid','submitted','verified','rejected') DEFAULT 'unpaid',
 verified_by INT NULL, verified_at DATETIME NULL,
 FOREIGN KEY (order_id) REFERENCES orders(id), FOREIGN KEY (verified_by) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS shipments (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL UNIQUE, courier VARCHAR(100) NOT NULL,
 tracking_number VARCHAR(100) NOT NULL, shipment_status VARCHAR(30) NOT NULL,
 shipped_at DATETIME NULL, delivered_at DATETIME NULL,
 updated_by INT NULL, FOREIGN KEY (order_id) REFERENCES orders(id), FOREIGN KEY (updated_by) REFERENCES users(id)
) ENGINE=InnoDB;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS address_id INT NULL,
 ADD COLUMN IF NOT EXISTS shipping_cost DECIMAL(12,2) NOT NULL DEFAULT 0,
 ADD COLUMN IF NOT EXISTS notes VARCHAR(500) NULL,
 ADD COLUMN IF NOT EXISTS stock_reserved TINYINT(1) NOT NULL DEFAULT 0;
ALTER TABLE orders ADD CONSTRAINT fk_shopease_order_address FOREIGN KEY IF NOT EXISTS fk_shopease_order_address (address_id) REFERENCES addresses(id);
CREATE INDEX IF NOT EXISTS idx_shopease_product_catalog ON products (status, category_id);
CREATE INDEX IF NOT EXISTS idx_shopease_order_report ON orders (order_status, created_at);
