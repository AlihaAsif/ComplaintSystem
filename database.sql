-- =====================================================
-- Campus Complaint & Maintenance Management System
-- Database: complaint_system  (4 tables, limit is 5)
-- How to use: open phpMyAdmin > Import > choose this file > Go
-- =====================================================

CREATE DATABASE IF NOT EXISTS complaint_system;
USE complaint_system;

-- -----------------------------------------------------
-- Table 1: users
-- Stores both roles: 'student' and 'admin'
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    reg_no      VARCHAR(30)  NULL,
    password    VARCHAR(255) NOT NULL,              -- stored as a hash, never plain text
    role        ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------------
-- Table 2: categories
-- Facility types a complaint can belong to.
-- color = pastel tag colour shown in the UI
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    name   VARCHAR(50) NOT NULL UNIQUE,
    color  VARCHAR(7)  NOT NULL DEFAULT '#FFF3B0'
);

-- -----------------------------------------------------
-- Table 3: complaints
-- One row per complaint submitted by a student
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS complaints (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT NOT NULL,
    category_id   INT NOT NULL,
    location      VARCHAR(100) NOT NULL,
    description   TEXT NOT NULL,
    priority      ENUM('Low', 'Medium', 'High') NOT NULL DEFAULT 'Medium',
    status        ENUM('Pending', 'In Progress', 'Resolved', 'Rejected') NOT NULL DEFAULT 'Pending',
    admin_remark  TEXT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- -----------------------------------------------------
-- Table 4: status_logs
-- History of every status change made by the admin
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS status_logs (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id  INT NOT NULL,
    old_status    VARCHAR(20) NOT NULL,
    new_status    VARCHAR(20) NOT NULL,
    remark        TEXT NULL,
    changed_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE
);

-- -----------------------------------------------------
-- Starting data
-- -----------------------------------------------------

-- The 5 facility categories from the project statement
INSERT IGNORE INTO categories (name, color) VALUES
('Classroom',   '#FFF3B0'),
('Laboratory',  '#C7F2E3'),
('Furniture',   '#FFD6E0'),
('Electricity', '#FFE0B2'),
('Internet',    '#DCD6FF');

-- Default admin account
-- Email: admin@cuisahiwal.edu.pk   Password: admin123
INSERT IGNORE INTO users (name, email, reg_no, password, role) VALUES
('Administrator', 'admin@cuisahiwal.edu.pk', NULL,
 '$2y$10$yLWWgsWBet6s7d.5WW1zk.bJiZJ1avMCIq.tKc8v0lu6uOoI0W/Ji', 'admin');
