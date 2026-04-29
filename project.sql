CREATE DATABASE event_management;
USE event_management;

-- USERS TABLE
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(50),
    role ENUM('admin','user') DEFAULT 'user'
);

-- INSERT ADMIN
INSERT INTO users (name, email, password, role)
VALUES ('Admin', 'admin', 'admin123', 'admin');

-- EVENTS TABLE
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    description TEXT,
    price INT,
    event_date DATE
);

-- BOOKINGS TABLE
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    event_id INT,
    booking_date DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- SYSTEM LOGS TABLE
CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user VARCHAR(100),
    action TEXT,
    log_time DATETIME DEFAULT CURRENT_TIMESTAMP
);
