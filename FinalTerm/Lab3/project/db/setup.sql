CREATE TABLE users (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    name   VARCHAR(100) NOT NULL,
    email   VARCHAR(100) NOT NULL,
    role VARCHAR(50)  NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users (name, email, role, password) VALUES
('ABC', 'abc@example.com', 'student', 'password123');
INSERT INTO users (name, email, role, password) VALUES
('XYZ', 'xyz@example.com', 'student', 'password456');