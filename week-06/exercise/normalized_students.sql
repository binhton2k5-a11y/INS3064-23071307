-- =============================================================================
-- INS3064 - Week 06 - Exercise C: Normalize This (3NF Decomposition - Bonus)
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
--
-- Normalization Analysis of raw_student_courses:
-- 1NF: Already satisfied (all cells hold atomic single values).
-- 2NF: Eliminated partial dependencies on composite key (student_id, course_code)
--      by moving student_name/student_email to students, and course_name/instructor
--      info to courses.
-- 3NF: Eliminated transitive dependency (course_code -> instructor_name -> instructor_email)
--      by extracting instructors into its own table referenced by courses.instructor_id.
-- =============================================================================

DROP DATABASE IF EXISTS normalized_courses_db;
CREATE DATABASE normalized_courses_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE normalized_courses_db;

CREATE TABLE students (
    student_id INT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE instructors (
    instructor_id INT AUTO_INCREMENT PRIMARY KEY,
    instructor_name VARCHAR(100) NOT NULL,
    instructor_email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE courses (
    course_code VARCHAR(20) PRIMARY KEY,
    course_name VARCHAR(120) NOT NULL,
    instructor_id INT NOT NULL,
    CONSTRAINT fk_norm_courses_instructor FOREIGN KEY (instructor_id)
        REFERENCES instructors(instructor_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE enrollments (
    student_id INT NOT NULL,
    course_code VARCHAR(20) NOT NULL,
    grade VARCHAR(5) NOT NULL,
    semester VARCHAR(20) NOT NULL,
    PRIMARY KEY (student_id, course_code),
    CONSTRAINT fk_norm_enroll_student FOREIGN KEY (student_id)
        REFERENCES students(student_id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_norm_enroll_course FOREIGN KEY (course_code)
        REFERENCES courses(course_code) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Populate normalized tables from the 5 denormalized rows
INSERT INTO students (student_id, student_name, student_email) VALUES
(1, 'An Nguyen',  'an@vnu.edu.vn'),
(2, 'Binh Tran',  'binh@vnu.edu.vn'),
(3, 'Chi Le',     'chi@vnu.edu.vn');

INSERT INTO instructors (instructor_id, instructor_name, instructor_email) VALUES
(1, 'Dr. Tuan', 'tuan@vnu.edu.vn'),
(2, 'Dr. Lan',  'lan@vnu.edu.vn'),
(3, 'Dr. Hung', 'hung@vnu.edu.vn');

INSERT INTO courses (course_code, course_name, instructor_id) VALUES
('CS101', 'Intro to CS',     1),
('MA201', 'Linear Algebra',  2),
('PH100', 'Physics I',       3);

INSERT INTO enrollments (student_id, course_code, grade, semester) VALUES
(1, 'CS101', 'A',  'Fall2024'),
(1, 'MA201', 'B+', 'Fall2024'),
(2, 'CS101', 'A-', 'Fall2024'),
(3, 'CS101', 'B',  'Fall2024'),
(3, 'PH100', 'A',  'Spr2025');

-- Verification JOIN: Reconstruct all 5 original rows exactly
SELECT
    s.student_id,
    s.student_name,
    s.student_email,
    c.course_code,
    c.course_name,
    i.instructor_name,
    i.instructor_email,
    e.grade,
    e.semester
FROM enrollments e
JOIN students s ON e.student_id = s.student_id
JOIN courses c ON e.course_code = c.course_code
JOIN instructors i ON c.instructor_id = i.instructor_id
ORDER BY s.student_id, c.course_code;
