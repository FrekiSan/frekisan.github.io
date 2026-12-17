CREATE DATABASE IF NOT EXISTS keolis;
USE keolis;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    code CHAR(16) UNIQUE NOT NULL
);
CREATE TABLE preferences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    ligne_preferee VARCHAR(50),
    indisponibilites TEXT,
    email VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE plannings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    jour DATE,
    ligne VARCHAR(50),
    debut TIME,
    fin TIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
