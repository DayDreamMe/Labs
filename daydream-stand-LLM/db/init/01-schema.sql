CREATE DATABASE IF NOT EXISTS daydream;
USE daydream;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    role VARCHAR(20) DEFAULT 'user'
);
INSERT INTO users (username, password, role) VALUES
('admin', 'sunshine', 'admin'),
('guest', 'guest', 'user');

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author VARCHAR(100),
    content TEXT
);

CREATE TABLE secrets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flag VARCHAR(255)
);
INSERT INTO secrets (flag) VALUES ('DAYDREAM{sql1_1nj3ct10n_m4st3r}');
