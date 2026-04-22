CREATE DATABASE IF NOT EXISTS wt_shop;
USE wt_shop;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    price DECIMAL(10,2),
    description TEXT,
    image VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10,2),
    address TEXT,
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT
);

INSERT INTO products (name, price, description, image)
SELECT 'Noise-Canceling Headphones', 129.99, 'Comfort-fit over-ear headphones with active noise cancellation and 30-hour battery life.', 'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=900&q=80'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Noise-Canceling Headphones');

INSERT INTO products (name, price, description, image)
SELECT 'Smart Fitness Watch', 89.50, 'Track daily activity, heart rate, sleep, and workouts with a bright AMOLED display.', 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Smart Fitness Watch');

INSERT INTO products (name, price, description, image)
SELECT 'Portable Bluetooth Speaker', 54.00, 'Water-resistant compact speaker with rich bass and up to 12 hours of playback.', 'https://images.unsplash.com/photo-1589003077984-894e133dabab?auto=format&fit=crop&w=900&q=80'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Portable Bluetooth Speaker');

INSERT INTO products (name, price, description, image)
SELECT 'Mechanical Keyboard', 72.00, 'Compact RGB mechanical keyboard with tactile switches and detachable USB-C cable.', 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?auto=format&fit=crop&w=900&q=80'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Mechanical Keyboard');

INSERT INTO products (name, price, description, image)
SELECT 'Wireless Ergonomic Mouse', 39.90, 'Silent-click ergonomic mouse with adjustable DPI and long battery life.', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=900&q=80'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Wireless Ergonomic Mouse');

INSERT INTO products (name, price, description, image)
SELECT 'USB-C Hub 7-in-1', 46.50, 'Aluminum USB-C hub with HDMI, SD card reader, USB 3.0 ports, and power delivery support.', 'https://images.unsplash.com/photo-1625842268584-8f3296236761?auto=format&fit=crop&w=900&q=80'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'USB-C Hub 7-in-1');
