CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT DEFAULT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'parent') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (email, password, role)
VALUES ('admin@schoolmo.ng', MD5('password123'), 'admin');

CREATE TABLE classrooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    level VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE academic_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_name VARCHAR(50) NOT NULL,
    term VARCHAR(20) NOT NULL,
    start_date DATE NULL,
    end_date DATE NULL,
    status ENUM('Active','Inactive') DEFAULT 'Inactive',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    birthdate DATE,
    address TEXT,
    religion VARCHAR(50),
    class_id INT,
    session_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

