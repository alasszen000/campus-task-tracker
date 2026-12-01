-- Campus Task Tracker schema (MariaDB)
CREATE DATABASE IF NOT EXISTS task_tracker CHARACTER SET utf8mb4;
USE task_tracker;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  due_date DATETIME NOT NULL,
  is_complete TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- App database user (change the password, and match it in db.php)
CREATE USER IF NOT EXISTS 'tracker_user'@'localhost' IDENTIFIED BY 'ChangeMe123!';
GRANT SELECT, INSERT, UPDATE, DELETE ON task_tracker.* TO 'tracker_user'@'localhost';
FLUSH PRIVILEGES;

-- Seed data: register an account in the app first, then run the optional
-- block below in phpMyAdmin (replace 1 with your student id) for demo data.
-- INSERT INTO courses (student_id, name) VALUES (1,'CMPSC 395'),(1,'MATH 201');
-- INSERT INTO assignments (course_id, title, description, due_date) VALUES
--  (1,'Project Check-In 1','Update README',DATE_ADD(NOW(), INTERVAL 1 DAY)),
--  (2,'Homework 5','Section 4.2 problems',DATE_ADD(NOW(), INTERVAL 5 DAY));
