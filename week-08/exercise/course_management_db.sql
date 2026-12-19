-- =============================================================================
-- INS3064 - Week 08 - Exercise C: Online Course Management DB Design (Bonus)
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- =============================================================================

DROP DATABASE IF EXISTS online_course_db;
CREATE DATABASE online_course_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE online_course_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'instructor') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    instructor_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (price >= 0),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_oc_courses_instructor FOREIGN KEY (instructor_id)
        REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at DATE NOT NULL,
    status ENUM('active', 'completed', 'dropped') NOT NULL DEFAULT 'active',
    UNIQUE KEY uq_student_course (student_id, course_id),
    CONSTRAINT fk_oc_enroll_student FOREIGN KEY (student_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_oc_enroll_course FOREIGN KEY (course_id)
        REFERENCES courses(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    content TEXT NOT NULL,
    position_order INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_oc_lessons_course FOREIGN KEY (course_id)
        REFERENCES courses(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_review_student_course (student_id, course_id),
    CONSTRAINT fk_oc_reviews_student FOREIGN KEY (student_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_oc_reviews_course FOREIGN KEY (course_id)
        REFERENCES courses(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Sample data: 2 instructors, 3 students, 2 courses, 4 enrollments, 4 lessons, 3 reviews
INSERT INTO users (full_name, email, password_hash, role) VALUES
('Dr. Dinh Van Linh',       'linh@courses.edu.vn',  '$2y$10$hashinstructor1', 'instructor'),
('Dr. Pham Thi Viet Huong', 'huong@courses.edu.vn', '$2y$10$hashinstructor2', 'instructor'),
('Hoang Hoa Binh',          'binh@student.edu.vn',  '$2y$10$hashstudent1',    'student'),
('Nguyen Tien Dat',         'dat@student.edu.vn',   '$2y$10$hashstudent2',    'student'),
('Cao Hoang Anh',           'anh@student.edu.vn',   '$2y$10$hashstudent3',    'student');

INSERT INTO courses (instructor_id, title, description, price) VALUES
(1, 'PHP & MySQL Web Development', 'Build dynamic full-stack web apps with PHP and MySQL.', 49.99),
(2, 'Relational Database Design',  'Master ER modeling, 3NF normalization, and advanced SQL.', 39.99);

INSERT INTO enrollments (student_id, course_id, enrolled_at, status) VALUES
(3, 1, '2026-09-01', 'active'),
(3, 2, '2026-09-02', 'completed'),
(4, 1, '2026-09-05', 'active'),
(5, 2, '2026-09-10', 'active');

INSERT INTO lessons (course_id, title, content, position_order) VALUES
(1, 'Introduction to PHP',      'PHP syntax, variables, and Apache setup.', 1),
(1, 'Working with Forms & PDO', 'Validating user input and prepared statements.', 2),
(2, 'ER Diagrams & Keys',       'Entities, attributes, primary and foreign keys.', 1),
(2, 'Normalization to 3NF',     'Eliminating partial and transitive dependencies.', 2);

INSERT INTO reviews (student_id, course_id, rating, comment) VALUES
(3, 1, 5, 'Very clear hands-on examples!'),
(4, 1, 4, 'Great structure and practical exercises.'),
(3, 2, 5, 'Normalization finally makes complete sense.');

-- Verification Query 1: Students enrolled in course 1
SELECT u.full_name, u.email, e.status, e.enrolled_at
FROM enrollments e
INNER JOIN users u ON e.student_id = u.id
WHERE e.course_id = 1;

-- Verification Query 2: Average rating per course
SELECT c.title, ROUND(AVG(r.rating), 2) AS avg_rating, COUNT(r.id) AS review_count
FROM courses c
LEFT JOIN reviews r ON c.id = r.course_id
GROUP BY c.id, c.title;

-- Verification Query 3: Courses with lesson count
SELECT c.title, COUNT(l.id) AS lesson_count
FROM courses c
LEFT JOIN lessons l ON c.id = l.course_id
GROUP BY c.id, c.title;
