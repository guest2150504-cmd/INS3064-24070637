CREATE DATABASE IF NOT EXISTS ins3064_hw14 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ins3064_hw14;
CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 description TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(200) NOT NULL,
 description TEXT,
 price DECIMAL(10,2) NOT NULL,
 category_id INT,
 image VARCHAR(255),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;
INSERT INTO categories(name,description) VALUES
('Lighting','Desk, floor and wall lights'),('Furniture','Seating and tables'),('Objects','Everyday accessories');
INSERT INTO products(name,description,price,category_id) VALUES
('Cove lamp','Warm light for a reading corner',25.50,1),
('Nest lamp','Soft curves and a matte finish',28.50,1),
('Pine lamp','Compact design for small spaces',31.50,1),
('Ember lamp','Warm light for a reading corner',34.50,1),
('Wave lamp','Soft curves and a matte finish',37.50,1),
('Frost lamp','Compact design for small spaces',40.50,1),
('Beam lamp','Warm light for a reading corner',43.50,1),
('Luna lamp','Soft curves and a matte finish',46.50,1),
('Clay lamp','Compact design for small spaces',49.50,1),
('Peak lamp','Warm light for a reading corner',52.50,1),
('Muse lamp','Soft curves and a matte finish',55.50,1),
('Oak stool','Compact design for small spaces',58.50,2),
('Dune chair','Warm light for a reading corner',61.50,2),
('Arch table','Soft curves and a matte finish',64.50,2),
('Maple bench','Compact design for small spaces',67.50,2),
('Stone tray','Warm light for a reading corner',70.50,3),
('Loop vase','Soft curves and a matte finish',73.50,3),
('Grid clock','Compact design for small spaces',76.50,3),
('Paper lamp','Warm light for a reading corner',79.50,1),
('Cloud lamp','Soft curves and a matte finish',82.50,1),
('Reed chair','Compact design for small spaces',85.50,2),
('Fold mirror','Warm light for a reading corner',88.50,3),
('Halo lamp','Soft curves and a matte finish',91.50,1);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) DEFAULT NULL,
    remember_expires BIGINT DEFAULT NULL,
    auth_version INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE login_attempts (
    ip VARCHAR(45) CHARACTER SET ascii PRIMARY KEY,
    failures VARCHAR(128) NOT NULL DEFAULT '[]',
    updated_at BIGINT NOT NULL,
    INDEX (updated_at)
) ENGINE=InnoDB;
