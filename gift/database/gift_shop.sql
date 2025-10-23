-- Create database
CREATE DATABASE IF NOT EXISTS gift_shop;
USE gift_shop;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255),
    city VARCHAR(100),
    postal_code VARCHAR(20),
    country VARCHAR(100),
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Create categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    featured BOOLEAN DEFAULT 0,
    stock INT DEFAULT 0,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10, 2) NOT NULL,
    shipping_address TEXT,
    billing_address TEXT,
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Create order_items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Create reviews table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    user_id INT,
    rating INT NOT NULL,
    comment TEXT,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Create cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT NOT NULL DEFAULT 1,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert admin user
INSERT INTO users (first_name, last_name, email, password, role) VALUES
('Admin', 'User', 'admin@giftshop.com', '$2y$10$8SOl8DPYVQn4O1BqLCfzT.x6RwNPo0/5z4hGgU9ZVfzFrpTCJDJy.', 'admin');
-- Password is 'admin123'

-- Insert sample categories
INSERT INTO categories (name, description, image) VALUES
('Birthday Gifts', 'Perfect gifts for birthdays', 'birthday.jpg'),
('Anniversary Gifts', 'Celebrate special moments', 'anniversary.jpg'),
('Wedding Gifts', 'Gifts for the newlyweds', 'wedding.jpg'),
('Corporate Gifts', 'Professional gifting solutions', 'corporate.jpg'),
('Personalized Gifts', 'Add a personal touch', 'personalized.jpg'),
('Holiday Gifts', 'Seasonal gift ideas', 'holiday.jpg');

-- Insert sample products
INSERT INTO products (name, description, price, category_id, image, featured, stock) VALUES
('Personalized Photo Frame', 'Beautiful wooden frame with custom engraving', 29.99, 5, 'photo-frame.jpg', 1, 50),
('Luxury Chocolate Box', 'Assortment of premium chocolates', 39.99, 1, 'chocolate-box.jpg', 1, 100),
('Scented Candle Set', 'Set of 3 aromatherapy candles', 24.99, 2, 'candle-set.jpg', 1, 75),
('Crystal Wine Glasses', 'Set of 2 elegant crystal wine glasses', 49.99, 3, 'wine-glasses.jpg', 1, 30),
('Leather Notebook', 'Handcrafted leather-bound notebook', 19.99, 4, 'notebook.jpg', 0, 60),
('Custom Name Necklace', 'Sterling silver personalized name necklace', 59.99, 5, 'necklace.jpg', 1, 25),
('Gourmet Gift Basket', 'Basket filled with gourmet treats', 79.99, 6, 'gift-basket.jpg', 1, 20),
('Spa Gift Set', 'Complete relaxation package', 44.99, 1, 'spa-set.jpg', 1, 40),
('Smart Plant Pot', 'Self-watering pot with moisture sensor', 34.99, 3, 'plant-pot.jpg', 0, 15),
('Bluetooth Speaker', 'Portable wireless speaker with premium sound', 69.99, 4, 'speaker.jpg', 1, 35),
('Custom Star Map', 'Personalized star map of a special date', 49.99, 2, 'star-map.jpg', 0, 50),
('Whiskey Stones Set', 'Set of 8 whiskey stones with glasses', 29.99, 3, 'whiskey-set.jpg', 0, 45);