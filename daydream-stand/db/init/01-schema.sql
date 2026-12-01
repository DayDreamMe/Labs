CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255), -- здесь будет храниться хеш, но для брутфорса можно plaintext или md5
    otp_seed INT DEFAULT NULL,
    role VARCHAR(20) DEFAULT 'user'
);

-- Админ с паролем из rockyou (например, "sunshine" или "princess")
INSERT INTO users (username, password, otp_seed, role) VALUES 
('admin', 'sunshine', 1234, 'admin');

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author VARCHAR(100),
    content TEXT
);

-- Флаг для пентестеров
CREATE TABLE secrets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flag VARCHAR(255)
);
INSERT INTO secrets (flag) VALUES ('DAYDREAM{sql1_1nj3ct10n_m4st3r}');
