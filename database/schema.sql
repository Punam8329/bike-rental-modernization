CREATE DATABASE bike_rental;

USE bike_rental;

CREATE TABLE users (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(255),

    email VARCHAR(255),

    password VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bikes (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(255),

    price DECIMAL(10,2),

    image TEXT,

    description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(255),

    email VARCHAR(255),

    bike_name VARCHAR(255),

    rental_date DATE,

    rental_duration VARCHAR(50),

    notes TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users
(
    name,
    email,
    password
)

VALUES
(
    'Admin',
    'admin@gmail.com',
    MD5('123456')
);

