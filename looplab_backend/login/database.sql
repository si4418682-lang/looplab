
CREATE DATABASE looplab_db;
USE looplab_db;

CREATE TABLE students (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100) UNIQUE,
password VARCHAR(255),
course VARCHAR(100),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50),
password VARCHAR(255)
);

CREATE TABLE classes (
id INT AUTO_INCREMENT PRIMARY KEY,
course VARCHAR(100),
class_title VARCHAR(200),
class_date DATE
);

INSERT INTO admins (username,password)
VALUES ('admin', MD5('admin123'));

INSERT INTO classes (course,class_title,class_date) VALUES
('AI Automation','Intro to AI Automation','2026-03-20'),
('AI Automation','ChatGPT for Business','2026-03-25'),
('Graphic Design','Photoshop Basics','2026-03-21'),
('Graphic Design','Advanced Branding','2026-03-26');
