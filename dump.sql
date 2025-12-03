CREATE DATABASE thrift_store_new;
USE thrift_store_new;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE TABLE cart (
  id int(11) NOT NULL,
  user_id int(11) NOT NULL,
  product_id int(11) NOT NULL,
  quantity int(11) DEFAULT 1,
  created_at timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE orders (
  id int(11) NOT NULL,
  user_id int(11) NOT NULL,
  total_amount decimal(10,2) NOT NULL,
  status enum('pending','confirmed','delivered') DEFAULT 'pending',
  created_at timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE order_items (
  id int(11) NOT NULL,
  order_id int(11) NOT NULL,
  product_id int(11) NOT NULL,
  quantity int(11) NOT NULL,
  price decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE products (
  id int(11) NOT NULL,
  name varchar(200) NOT NULL,
  description text DEFAULT NULL,
  price decimal(10,2) NOT NULL,
  stock int(11) DEFAULT 0,
  image varchar(255) DEFAULT NULL,
  delivery_date date DEFAULT NULL,
  delivery_time time DEFAULT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  status varchar(20) DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE users (
  id int(11) NOT NULL AUTO_INCREMENT,
  full_name varchar(100) NOT NULL,
  email varchar(100) NOT NULL,
  password varchar(255) NOT NULL,
  role enum('admin','customer') DEFAULT 'customer',
  status varchar(20) DEFAULT 'active',
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  updated_at timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE cart
  ADD PRIMARY KEY (id),
  ADD KEY user_id (user_id),
  ADD KEY product_id (product_id),
    ADD COLUMN updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at;


ALTER TABLE orders
  ADD PRIMARY KEY (id),
  ADD KEY user_id (user_id);

ALTER TABLE order_items
  ADD PRIMARY KEY (id),
  ADD KEY order_id (order_id),
  ADD KEY product_id (product_id);

ALTER TABLE products
  ADD PRIMARY KEY (id);

INSERT INTO users (full_name, email, password, role, status, created_at, updated_at)
VALUES
('Admin User', 'admin@thriftstore.com', '$2y$10$y.0jsgoVs5RLrrBh3LQ/Pe9d7Q0PSjDNsJIov6tS2pJHPyvkbrf/.', 'admin', 'active', NOW(), NOW()),
('Customer User', 'user@thriftstore.com', '$2y$10$Mx13cJOCzdFg2jz4W7FjjuToqzVT6cj0S2COmm50XVpXliG2Nw1kq', 'customer', 'active', NOW(), NOW());

-- Add category column to products table
ALTER TABLE products
  ADD category VARCHAR(100) DEFAULT 'general' AFTER name;

-- Update sample products with categories
INSERT INTO products (id, name, category, description, price, stock, image, delivery_date, delivery_time, created_at, status)
VALUES
(1, 'Vintage Jacket', 'Clothing', 'Classic denim jacket from the 90s', 49.99, 10, 'jacket.jpg', '2025-12-10', '14:00:00', NOW(), 'available'),
(2, 'Leather Boots', 'Footwear', 'Brown leather boots in good condition', 79.99, 5, 'boots.jpg', '2025-12-12', '10:00:00', NOW(), 'available'),
(3, 'Retro Lamp', 'Home Decor', 'Decorative lamp with retro design', 29.99, 8, 'lamp.jpg', '2025-12-15', '16:30:00', NOW(), 'available');
-- Insert sample orders
INSERT INTO orders (id, user_id, total_amount, status, created_at)
VALUES
(1, 2, 129.98, 'confirmed', NOW()),
(2, 2, 29.99, 'pending', NOW());

-- Insert sample order_items
INSERT INTO order_items (id, order_id, product_id, quantity, price)
VALUES
(1, 1, 1, 1, 49.99),   -- Jacket
(2, 1, 2, 1, 79.99),   -- Boots
(3, 2, 3, 1, 29.99);   -- Lamp

-- Insert sample cart items
INSERT INTO cart (id, user_id, product_id, quantity, created_at)
VALUES
(1, 2, 1, 1, NOW()),   -- Customer added Jacket
(2, 2, 3, 2, NOW());   -- Customer added 2 Lamps


COMMIT;
    