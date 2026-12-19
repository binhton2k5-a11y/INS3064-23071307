/*
 * Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Assignment: Week 05 - Homework 05: Introduction to SQL
 * Date: 2026-10-12
 * Database: university_db (created by week-04/homework/university_db.sql)
 * Note: Import week-04/homework/university_db.sql first, then run this script
 *       from top to bottom in phpMyAdmin.
 */

USE university_db;

/*
 * Query 1: Basic SELECT - All Semesters
 * Description: Retrieves every column from the semesters table to show all academic terms.
 * Expected Output: Five semesters ordered by id (Fall 2024 through Spring 2026).
 */
SELECT *
FROM semesters
ORDER BY id;

/*
 * +----+---------------+------------+------------+---------------------+
 * | id | semester_name | start_date | end_date   | created_at          |
 * +----+---------------+------------+------------+---------------------+
 * | 1  | Fall 2024     | 2024-09-01 | 2024-12-31 | <timestamp>         |
 * | 2  | Spring 2025   | 2025-01-15 | 2025-05-30 | <timestamp>         |
 * | 3  | Summer 2025   | 2025-06-10 | 2025-08-15 | <timestamp>         |
 * | 4  | Fall 2025     | 2025-09-01 | 2025-12-31 | <timestamp>         |
 * | 5  | Spring 2026   | 2026-01-15 | 2026-05-30 | <timestamp>         |
 * +----+---------------+------------+------------+---------------------+
 * (5 rows)
 */

/*
 * Query 2: WHERE with Comparison - Grades Above 3.50
 * Description: Filters enrollments to completed records with a grade strictly greater than 3.50.
 *              NULL grades are automatically excluded by the comparison.
 * Expected Output: Four enrollments with grades 3.80, 4.00, 3.70, and 3.60, ordered by id.
 */
SELECT
    id AS enrollment_id,
    student_id,
    course_id,
    grade
FROM enrollments
WHERE grade > 3.50
ORDER BY id;

/*
 * +---------------+------------+-----------+-------+
 * | enrollment_id | student_id | course_id | grade |
 * +---------------+------------+-----------+-------+
 * | 1             | 1          | 1         | 3.80  |
 * | 3             | 2          | 1         | 4.00  |
 * | 4             | 2          | 2         | 3.70  |
 * | 9             | 5          | 5         | 3.60  |
 * +---------------+------------+-----------+-------+
 * (4 rows)
 */

/*
 * Query 3: WHERE with AND - Information Technology Courses with >= 3 Credits
 * Description: Finds courses in department 1 (Faculty of Information Technology)
 *              that carry at least 3 credits. Both conditions must be satisfied.
 * Expected Output: One course: INS3141, Transmission of Information, 3 credits.
 */
SELECT
    course_code,
    title AS course_title,
    credits,
    department_id
FROM courses
WHERE department_id = 1 AND credits >= 3
ORDER BY course_code;

/*
 * +-------------+-----------------------------+---------+---------------+
 * | course_code | course_title                | credits | department_id |
 * +-------------+-----------------------------+---------+---------------+
 * | INS3141     | Transmission of Information | 3       | 1             |
 * +-------------+-----------------------------+---------+---------------+
 * (1 row)
 */

/*
 * Query 4: ORDER BY - Students in Descending Student Code Order
 * Description: Lists all students sorted by student_code from highest to lowest.
 * Expected Output: Five students from SV2024005 down to SV2024001.
 */
SELECT
    student_code,
    name AS student_name,
    gpa
FROM students
ORDER BY student_code DESC;

/*
 * +--------------+-----------------+------+
 * | student_code | student_name    | gpa  |
 * +--------------+-----------------+------+
 * | SV2024005    | Do Huu Hiep     | 3.40 |
 * | SV2024004    | Le Minh Duong   | 2.95 |
 * | SV2024003    | Cao Hoang Anh   | 3.20 |
 * | SV2024002    | Nguyen Tien Dat | 3.80 |
 * | SV2024001    | Hoang Hoa Binh  | 3.65 |
 * +--------------+-----------------+------+
 * (5 rows)
 */

/*
 * Query 5: LIMIT - Top Three Graded Enrollments
 * Description: Excludes ungraded (NULL) enrollments, sorts by grade descending,
 *              and returns the top three rows. Enrollment ID breaks any ties.
 * Expected Output: Enrollment IDs 3, 1, and 4 with grades 4.00, 3.80, and 3.70.
 */
SELECT
    id AS enrollment_id,
    student_id,
    course_id,
    grade
FROM enrollments
WHERE grade IS NOT NULL
ORDER BY grade DESC, id ASC
LIMIT 3;

/*
 * +---------------+------------+-----------+-------+
 * | enrollment_id | student_id | course_id | grade |
 * +---------------+------------+-----------+-------+
 * | 3             | 2          | 1         | 4.00  |
 * | 1             | 1          | 1         | 3.80  |
 * | 4             | 2          | 2         | 3.70  |
 * +---------------+------------+-----------+-------+
 * (3 rows)
 */

/*
 * Query 6: LIKE - Courses Containing "Systems"
 * Description: Searches for course titles containing the substring "Systems" anywhere in the title.
 * Expected Output: One course: INS3181, Embedded Systems and Microcontrollers, 3 credits.
 */
SELECT
    course_code,
    title AS course_title,
    credits
FROM courses
WHERE title LIKE '%Systems%'
ORDER BY course_code;

/*
 * +-------------+---------------------------------------+---------+
 * | course_code | course_title                          | credits |
 * +-------------+---------------------------------------+---------+
 * | INS3181     | Embedded Systems and Microcontrollers | 3       |
 * +-------------+---------------------------------------+---------+
 * (1 row)
 */

/*
 * Query 7: COUNT and SUM - Course Totals
 * Description: Counts all courses in the catalog and sums their total credit hours.
 * Expected Output: One summary row with total_courses = 5 and total_credits = 15.
 */
SELECT
    COUNT(*) AS total_courses,
    SUM(credits) AS total_credits
FROM courses;

/*
 * +---------------+---------------+
 * | total_courses | total_credits |
 * +---------------+---------------+
 * | 5             | 15            |
 * +---------------+---------------+
 * (1 row)
 */

/*
 * Query 8: GROUP BY and HAVING - Courses with At Least Two Enrollments
 * Description: Groups enrollment records by course_id and retains courses
 *              that have 2 or more enrolled students (including ungraded rows).
 * Expected Output: Courses 1 (4 enrollments), 2 (2 enrollments), and 5 (2 enrollments).
 */
SELECT
    course_id,
    COUNT(*) AS enrollment_count
FROM enrollments
GROUP BY course_id
HAVING COUNT(*) >= 2
ORDER BY enrollment_count DESC, course_id ASC;

/*
 * +-----------+------------------+
 * | course_id | enrollment_count |
 * +-----------+------------------+
 * | 1         | 4                |
 * | 2         | 2                |
 * | 5         | 2                |
 * +-----------+------------------+
 * (3 rows)
 */

/*
 * Query 9: Two-Table JOIN - Courses and Instructors
 * Description: Joins courses to instructors using the instructor_id foreign key
 *              to display the instructor assigned to each course.
 * Expected Output: Five courses paired with their instructors, ordered by course id.
 */
SELECT
    c.course_code,
    c.title AS course_title,
    i.name AS instructor_name
FROM courses AS c
JOIN instructors AS i
    ON c.instructor_id = i.id
ORDER BY c.id;

/*
 * +-------------+---------------------------------------+-------------------------+
 * | course_code | course_title                          | instructor_name         |
 * +-------------+---------------------------------------+-------------------------+
 * | INS3141     | Transmission of Information           | Dr. Dinh Van Linh       |
 * | INS3135     | Simulation of Digital Circuits        | Dr. Pham Thi Viet Huong |
 * | INS3155     | Computer Vision                       | Dr. Kim Dinh Thai       |
 * | INS3109     | Networks and Telecommunications       | Dr. Nguyen Ngoc Tan     |
 * | INS3181     | Embedded Systems and Microcontrollers | Dr. Duong Quang Khanh   |
 * +-------------+---------------------------------------+-------------------------+
 * (5 rows)
 */

/*
 * Query 10: Four-Table JOIN - Full Enrollment Details
 * Description: Joins enrollments, students, courses, and semesters through their foreign keys.
 *              Each row shows one registration with student name, course title, semester, and grade.
 *              NULL indicates that the grade has not yet been posted.
 * Expected Output: Ten enrollment rows ordered by enrollment_id; row 10 has a NULL grade.
 */
SELECT
    e.id AS enrollment_id,
    s.name AS student_name,
    c.title AS course_title,
    sem.semester_name,
    e.grade
FROM enrollments AS e
JOIN students AS s ON e.student_id = s.id
JOIN courses AS c ON e.course_id = c.id
JOIN semesters AS sem ON e.semester_id = sem.id
ORDER BY e.id;

/*
 * +---------------+-----------------+---------------------------------------+---------------+-------+
 * | enrollment_id | student_name    | course_title                          | semester_name | grade |
 * +---------------+-----------------+---------------------------------------+---------------+-------+
 * | 1             | Hoang Hoa Binh  | Transmission of Information           | Fall 2024     | 3.80  |
 * | 2             | Hoang Hoa Binh  | Simulation of Digital Circuits        | Fall 2024     | 3.50  |
 * | 3             | Nguyen Tien Dat | Transmission of Information           | Fall 2024     | 4.00  |
 * | 4             | Nguyen Tien Dat | Simulation of Digital Circuits        | Fall 2024     | 3.70  |
 * | 5             | Cao Hoang Anh   | Transmission of Information           | Fall 2024     | 3.20  |
 * | 6             | Cao Hoang Anh   | Embedded Systems and Microcontrollers | Fall 2024     | 3.00  |
 * | 7             | Le Minh Duong   | Computer Vision                       | Fall 2024     | 2.80  |
 * | 8             | Le Minh Duong   | Networks and Telecommunications       | Fall 2024     | 3.10  |
 * | 9             | Do Huu Hiep     | Embedded Systems and Microcontrollers | Fall 2024     | 3.60  |
 * | 10            | Do Huu Hiep     | Transmission of Information           | Spring 2025   | NULL  |
 * +---------------+-----------------+---------------------------------------+---------------+-------+
 * (10 rows)
 */
