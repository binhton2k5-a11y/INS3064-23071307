-- =============================================================================
-- INS3064 - Week 04 - Exercise A: Student Management Database
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- =============================================================================

DROP DATABASE IF EXISTS student_management;
CREATE DATABASE student_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;

-- Create classes table first because students references it
CREATE TABLE classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    class_code VARCHAR(20) NOT NULL UNIQUE,
    class_name VARCHAR(100) NOT NULL,
    advisor_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Create students table with foreign key to classes (ON DELETE SET NULL)
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    gender ENUM('Male', 'Female', 'Other') NOT NULL DEFAULT 'Male',
    date_of_birth DATE,
    class_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_students_class FOREIGN KEY (class_id)
        REFERENCES classes(class_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Bonus: Insert 2 classes and 5 sample students
INSERT INTO classes (class_code, class_name, advisor_name) VALUES
('INS3064-01', 'Multimedia & Web Development 01', 'Dr. Dinh Van Linh'),
('INS3064-02', 'Information Systems 02', 'Dr. Pham Thi Viet Huong');

INSERT INTO students (full_name, email, gender, date_of_birth, class_id) VALUES
('Hoang Hoa Binh',  'binh.hoang@vnu.edu.vn',  'Male',   '2005-05-12', 1),
('Nguyen Tien Dat', 'dat.nguyen@vnu.edu.vn',  'Male',   '2005-03-19', 1),
('Cao Hoang Anh',   'anh.cao@vnu.edu.vn',     'Male',   '2005-07-24', 1),
('Le Minh Duong',   'duong.le@vnu.edu.vn',    'Male',   '2005-11-02', 2),
('Tran Thu Ha',     'ha.tran@vnu.edu.vn',     'Female', '2005-09-15', 2);

-- Verify table structures
DESCRIBE classes;
DESCRIBE students;
