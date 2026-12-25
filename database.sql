CREATE DATABASE IF NOT EXISTS shopease CHARACTER SET utf8;
USE shopease;

CREATE TABLE IF NOT EXISTS users (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password_hash CHAR(64) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS products (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  category VARCHAR(80) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  image_url VARCHAR(500) DEFAULT '',
  stock INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS orders (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  address TEXT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS order_items (
  id INT NOT NULL AUTO_INCREMENT,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(150) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  PRIMARY KEY (id),
  KEY order_id_idx (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO users (name,email,password_hash,role)
SELECT 'ShopEase Admin','admin@shopease.local',SHA2('admin123',256),'admin'
WHERE NOT EXISTS (SELECT id FROM users WHERE email='admin@shopease.local');

INSERT INTO products (name,category,description,price,image_url,stock) VALUES
('Wireless Headphones','Electronics','Enjoy clear sound and comfortable ear cushions for music, calls and everyday use.',1499,'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=900',18),
('Classic Wrist Watch','Accessories','A clean everyday watch with a timeless design. A great choice for work and weekends.',1899,'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=900',12),
('Everyday Backpack','Accessories','A practical backpack with plenty of space for your daily essentials.',999,'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=900',24),
('Running Sneakers','Fashion','Lightweight everyday sneakers designed for comfort on the move.',2199,'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=900',15),
('Modern Sunglasses','Fashion','A versatile frame to complete your everyday look.',799,'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=900',20),
('Minimal Desk Lamp','Home','A simple desk lamp for your study table or workspace.',699,'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=900',10),
('Bluetooth Speaker','Electronics','Compact speaker for music at home, outdoors and on the go.',1299,'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=900',14),
('Travel Bottle','Home','Reusable bottle for your daily commute, gym and trips.',399,'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=900',30);
