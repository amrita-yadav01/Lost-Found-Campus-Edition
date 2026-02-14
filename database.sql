CREATE DATABASE lost_found;
USE lost_found;

CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_type VARCHAR(10) NOT NULL,
    item_name VARCHAR(50) NOT NULL,
    category VARCHAR(30),
    location VARCHAR(50),
    item_date DATE,
    contact VARCHAR(10) NOT NULL,
    email VARCHAR(50) NOT NULL,
    description TEXT
);
