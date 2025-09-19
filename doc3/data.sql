CREATE DATABASE fiverr_clone;
USE fiverr_clone;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(255),
    role ENUM('client', 'freelancer', 'fiverr_administrator') DEFAULT 'client'
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE subcategories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE proposals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    freelancer_id INT,
    title VARCHAR(255),
    description TEXT,
    category_id INT,
    subcategory_id INT,
    FOREIGN KEY (freelancer_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(id)
);

CREATE TABLE offers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    proposal_id INT,
    message TEXT,
    FOREIGN KEY (client_id) REFERENCES users(id),
    FOREIGN KEY (proposal_id) REFERENCES proposals(id),
    UNIQUE KEY unique_offer (client_id, proposal_id)
);

-- Example Users
INSERT INTO users (username, password, role) VALUES
('admin', MD5('admin123'), 'fiverr_administrator'),
('john_client', MD5('client123'), 'client'),
('anna_freelancer', MD5('freelancer123'), 'freelancer');
