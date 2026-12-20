CREATE DATABASE IF NOT EXISTS greenleaf
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE greenleaf;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    dob DATE NOT NULL,
    address VARCHAR(200) NOT NULL,
    city VARCHAR(100) NOT NULL,
    account_type ENUM('customer', 'staff') NOT NULL,
    preferred_contact ENUM('email', 'phone', 'SMS') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS plants (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    plant_name VARCHAR(100) NOT NULL,
    botanical_name VARCHAR(100) NOT NULL,
    plant_category VARCHAR(50) NOT NULL,
    selling_price DECIMAL(10, 2) NOT NULL,
    available_quantity INT UNSIGNED NOT NULL,
    sunlight_requirement VARCHAR(50) NOT NULL,
    watering_frequency VARCHAR(50) NOT NULL,
    supplier_email VARCHAR(254) NOT NULL,
    added_date DATE NOT NULL
);
