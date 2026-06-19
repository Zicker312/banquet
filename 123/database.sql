CREATE DATABASE banketam_net CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE banketam_net;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fio VARCHAR(120) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    login VARCHAR(50) UNIQUE NOT NULL,
    pass VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user'
);

CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    venue ENUM('hall','restaurant','summer_terrace','closed_terrace') NOT NULL,
    banquet_date DATE NOT NULL,
    pay ENUM('cash','card','transfer') NOT NULL,
    status ENUM('new','approved','done') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL UNIQUE,
    user_id INT NOT NULL,
    text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (fio,phone,email,login,pass,role) VALUES
('Администратор Системы','+7(999)-999-99-99','admin@banketam.net','Admin26',MD5('Demo20'),'admin');
