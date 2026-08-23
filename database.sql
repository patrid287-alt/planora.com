CREATE DATABASE IF NOT EXISTS study_planner;
USE study_planner;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role ENUM('admin', 'teacher', 'student') NOT NULL,
    status ENUM('pending', 'approved') DEFAULT 'approved'
);

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    deadline DATE NOT NULL,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS task_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    student_id INT NOT NULL,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    UNIQUE KEY unique_task_student (task_id, student_id),
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS pyq (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    year VARCHAR(20) NOT NULL,
    file VARCHAR(255) NOT NULL,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    year VARCHAR(20) NOT NULL,
    file VARCHAR(255) NOT NULL,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS personal_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    deadline DATE NOT NULL,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password, role, status)
SELECT 'Admin', 'admin@gmail.com', 'admin123', 'admin', 'approved'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE email = 'admin@gmail.com'
);

INSERT INTO users (name, email, password, role, status)
SELECT 'Teacher1', 't1@gmail.com', '123', 'teacher', 'approved'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE email = 't1@gmail.com'
);

INSERT INTO users (name, email, password, role, status)
SELECT 'Teacher2', 't2@gmail.com', '123', 'teacher', 'approved'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE email = 't2@gmail.com'
);

INSERT INTO users (name, email, password, role, status)
SELECT 'Teacher3', 't3@gmail.com', '123', 'teacher', 'approved'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE email = 't3@gmail.com'
);

INSERT INTO users (name, email, password, role, status)
SELECT 'Teacher4', 't4@gmail.com', '123', 'teacher', 'approved'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE email = 't4@gmail.com'
);

INSERT INTO users (name, email, password, role, status)
SELECT 'Teacher5', 't5@gmail.com', '123', 'teacher', 'approved'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE email = 't5@gmail.com'
);
