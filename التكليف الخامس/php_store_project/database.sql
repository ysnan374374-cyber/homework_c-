CREATE DATABASE IF NOT EXISTS php_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_store;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 username VARCHAR(80) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','user') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(180) NOT NULL,
 price DECIMAL(10,2) NOT NULL DEFAULT 0,
 discount DECIMAL(5,2) NOT NULL DEFAULT 0,
 remaining INT NOT NULL DEFAULT 0,
 image VARCHAR(255) DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- كلمة مرور admin123 مشفرة باستخدام password_hash في PHP
INSERT IGNORE INTO users (name, username, password, role)
VALUES ('مدير النظام', 'admin', '$2y$12$l/f54ThFjPQdu.kwpCREDe4qQwfgwsG.13HyqmzZmQDuT5FoJ0q.i', 'admin');
