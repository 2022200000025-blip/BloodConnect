
CREATE DATABASE IF NOT EXISTS bloodconnect
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE bloodconnect;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    blood_group ENUM(
        'A+', 'A-', 'B+', 'B-',
        'AB+', 'AB-', 'O+', 'O-'
    ),
    phone VARCHAR(20),
    location VARCHAR(150),
    is_donor BOOLEAN DEFAULT FALSE,
    availability BOOLEAN DEFAULT FALSE,
share_phone TINYINT(1) NOT NULL DEFAULT 0,
role ENUM('user', 'admin') DEFAULT 'user',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
last_donation_date DATE DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS blood_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    patient_name VARCHAR(100) NOT NULL,
    blood_group ENUM(
        'A+', 'A-', 'B+', 'B-',
        'AB+', 'AB-', 'O+', 'O-'
    ) NOT NULL,
    units INT NOT NULL CHECK (units > 0),
    hospital VARCHAR(150) NOT NULL,
    location VARCHAR(150) NOT NULL,
    required_date DATE NOT NULL,
    contact_phone VARCHAR(20) NOT NULL,
    status ENUM(
        'pending', 'accepted', 'completed'
    ) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
ALTER TABLE users
ADD COLUMN last_donation_date DATE DEFAULT NULL;