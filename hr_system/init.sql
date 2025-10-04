-- init.sql: create DB and sample data for HR System
CREATE DATABASE IF NOT EXISTS hr_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hr_system;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','employee') DEFAULT 'employee'
);
INSERT INTO users (username,password,role) VALUES
('admin','1234','admin'),
('hr','hr123','admin'),
('employee1','emp123','employee');

DROP TABLE IF EXISTS departments;
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100)
);
INSERT INTO departments (name) VALUES ('HR'),('IT'),('Finance');

DROP TABLE IF EXISTS employees;
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    department_id INT,
    salary DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO employees (name,email,phone,department_id,salary) VALUES
('Anas','anas@example.com','0790000001',1,1000),
('Sara','sara@example.com','0790000002',2,1200),
('Omar','omar@example.com','0790000003',3,1100);

DROP TABLE IF EXISTS attendance;
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT,
    date DATE,
    status ENUM('Present','Absent') DEFAULT 'Absent'
);
INSERT INTO attendance (employee_id,date,status) VALUES
(1,'2025-09-01','Present'),
(2,'2025-09-01','Absent'),
(3,'2025-09-01','Present');

DROP TABLE IF EXISTS leaves;
CREATE TABLE leaves (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT,
    start_date DATE,
    end_date DATE,
    status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending'
);
INSERT INTO leaves (employee_id,start_date,end_date,status) VALUES
(1,'2025-09-10','2025-09-12','Pending'),
(2,'2025-09-15','2025-09-18','Approved');

DROP TABLE IF EXISTS payroll;
CREATE TABLE payroll (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT,
    basic_salary DECIMAL(10,2),
    month VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO payroll (employee_id,basic_salary,month) VALUES
(1,1000,'2025-09'),
(2,1200,'2025-09');
