

USE university_db;

/*
 * Query 1: All Students
 * Description: Retrieves every column from the students table to inspect the complete
 *              student list.
 * Expected Output: 5 rows; columns id, full_name, email, gpa.
 */
SELECT *
FROM students
ORDER BY id;

/*
 * Expected output:
 * +----+---------------+--------------------+------+
 * | id | full_name     | email              | gpa  |
 * +----+---------------+--------------------+------+
 * | 1  | Nguyen Van An | an.nguyen@univ.edu | 3.65 |
 * | 2  | Tran Thi Bich | bich.tran@univ.edu | 3.82 |
 * | 3  | Le Hoang Nam  | nam.le@univ.edu    | 2.90 |
 * | 4  | Pham Minh Duc | duc.pham@univ.edu  | 3.15 |
 * | 5  | Do Thu Trang  | trang.do@univ.edu  | 3.40 |
 * +----+---------------+--------------------+------+
 * (5 rows)
 */

/*
 * Query 2: Students with GPA Above 3.00
 * Description: Filters students whose cumulative GPA is strictly greater than 3.00.
 * Expected Output: 4 rows; columns id, full_name, gpa.
 */
SELECT id, full_name, gpa
FROM students
WHERE gpa > 3.00
ORDER BY id;

/*
 * Expected output:
 * +----+---------------+------+
 * | id | full_name     | gpa  |
 * +----+---------------+------+
 * | 1  | Nguyen Van An | 3.65 |
 * | 2  | Tran Thi Bich | 3.82 |
 * | 4  | Pham Minh Duc | 3.15 |
 * | 5  | Do Thu Trang  | 3.40 |
 * +----+---------------+------+
 * (4 rows)
 */

/*
 * Query 3: CS or Business Courses with at Least 3 Credits
 * Description: Uses OR to select departments 1 or 2, and AND to require at least 3
 *              credits. The parentheses apply the credit condition to both departments.
 * Expected Output: 6 rows; columns course_code, title, department_id, credits.
 */
SELECT course_code, title, department_id, credits
FROM courses
WHERE (department_id = 1 OR department_id = 2)
  AND credits >= 3
ORDER BY course_code;

/*
 * Expected output:
 * +-------------+-----------------------------+---------------+---------+
 * | course_code | title                       | department_id | credits |
 * +-------------+-----------------------------+---------------+---------+
 * | BUS101      | Introduction to Business    | 2             | 3       |
 * | BUS205      | Marketing Principles        | 2             | 3       |
 * | BUS301      | Corporate Finance           | 2             | 3       |
 * | CS101       | Introduction to Programming | 1             | 4       |
 * | CS201       | Data Structures             | 1             | 4       |
 * | CS305       | Database Management Systems | 1             | 3       |
 * +-------------+-----------------------------+---------------+---------+
 * (6 rows)
 */

/*
 * Query 4: Students Ordered by Full Name
 * Description: Sorts students alphabetically by their stored full_name, using id to break
 *              any ties.
 * Expected Output: 5 rows; columns id, full_name, gpa.
 */
SELECT id, full_name, gpa
FROM students
ORDER BY full_name ASC, id ASC;

/*
 * Expected output:
 * +----+---------------+------+
 * | id | full_name     | gpa  |
 * +----+---------------+------+
 * | 5  | Do Thu Trang  | 3.40 |
 * | 3  | Le Hoang Nam  | 2.90 |
 * | 1  | Nguyen Van An | 3.65 |
 * | 4  | Pham Minh Duc | 3.15 |
 * | 2  | Tran Thi Bich | 3.82 |
 * +----+---------------+------+
 * (5 rows)
 */

/*
 * Query 5: Three Highest Graded Enrollments
 * Description: Returns the three highest non-NULL numeric grades, using enrollment id to
 *              break ties.
 * Expected Output: 3 rows; columns enrollment_id, student_id, course_id, numeric_grade, letter_grade.
 */
SELECT id AS enrollment_id,
       student_id,
       course_id,
       numeric_grade,
       letter_grade
FROM enrollments
WHERE numeric_grade IS NOT NULL
ORDER BY numeric_grade DESC, id ASC
LIMIT 3;

/*
 * Expected output:
 * +---------------+------------+-----------+---------------+--------------+
 * | enrollment_id | student_id | course_id | numeric_grade | letter_grade |
 * +---------------+------------+-----------+---------------+--------------+
 * | 4             | 2          | 3         | 98.5          | A+           |
 * | 1             | 1          | 1         | 95.0          | A            |
 * | 7             | 5          | 2         | 92.0          | A-           |
 * +---------------+------------+-----------+---------------+--------------+
 * (3 rows)
 */

/*
 * Query 6: Course Titles Containing Introduction
 * Description: Uses LIKE with percent wildcards to find titles containing Introduction
 *              anywhere in the text.
 * Expected Output: 2 rows; columns course_code, title.
 */
SELECT course_code, title
FROM courses
WHERE title LIKE '%Introduction%'
ORDER BY course_code;

/*
 * Expected output:
 * +-------------+-----------------------------+
 * | course_code | title                       |
 * +-------------+-----------------------------+
 * | BUS101      | Introduction to Business    |
 * | CS101       | Introduction to Programming |
 * +-------------+-----------------------------+
 * (2 rows)
 */

/*
 * Query 7: Number of Courses and Total Credits
 * Description: Uses COUNT to count all catalog courses and SUM to calculate their total
 *              credits.
 * Expected Output: 1 row; columns course_count, total_credits.
 */
SELECT COUNT(*) AS course_count,
       SUM(credits) AS total_credits
FROM courses;

/*
 * Expected output:
 * +--------------+---------------+
 * | course_count | total_credits |
 * +--------------+---------------+
 * | 8            | 26            |
 * +--------------+---------------+
 * (1 row)
 */

/*
 * Query 8: Departments Offering More Than Two Courses
 * Description: Groups courses by department and uses HAVING to keep only departments
 *              offering more than two courses.
 * Expected Output: 2 rows; columns department_name, course_count.
 */
SELECT d.name AS department_name,
       COUNT(c.id) AS course_count
FROM departments AS d
JOIN courses AS c ON c.department_id = d.id
GROUP BY d.id, d.name
HAVING COUNT(c.id) > 2
ORDER BY d.id;

/*
 * Expected output:
 * +-------------------------+--------------+
 * | department_name         | course_count |
 * +-------------------------+--------------+
 * | Computer Science        | 3            |
 * | Business Administration | 3            |
 * +-------------------------+--------------+
 * (2 rows)
 */

/*
 * Query 9: Courses with Instructor Names
 * Description: Joins the courses and instructors tables through instructor_id to show the
 *              instructor assigned to each course.
 * Expected Output: 8 rows; columns course_code, course_title, instructor_name.
 */
SELECT c.course_code,
       c.title AS course_title,
       CONCAT(i.first_name, ' ', i.last_name) AS instructor_name
FROM courses AS c
JOIN instructors AS i ON c.instructor_id = i.id
ORDER BY c.course_code;

/*
 * Expected output:
 * +-------------+-----------------------------+-----------------+
 * | course_code | course_title                | instructor_name |
 * +-------------+-----------------------------+-----------------+
 * | BUS101      | Introduction to Business    | Nguyen Van Minh |
 * | BUS205      | Marketing Principles        | Nguyen Van Minh |
 * | BUS301      | Corporate Finance           | Nguyen Van Minh |
 * | CS101       | Introduction to Programming | Tran Quoc Bao   |
 * | CS201       | Data Structures             | Tran Quoc Bao   |
 * | CS305       | Database Management Systems | Pham Thi Mai    |
 * | ENG101      | Basic English Communication | Le Thi Hoa      |
 * | ENG102      | Academic Writing            | Le Thi Hoa      |
 * +-------------+-----------------------------+-----------------+
 * (8 rows)
 */

/*
 * Query 10: Enrollment Details Across Four Tables
 * Description: Joins enrollments, students, courses, and semesters to show each student,
 *              course title, semester, numeric grade, and letter grade.
 * Expected Output: 7 rows; columns enrollment_id, student_name, course_title, semester_name, numeric_grade, letter_grade.
 */
SELECT e.id AS enrollment_id,
       s.full_name AS student_name,
       c.title AS course_title,
       sem.semester_name,
       e.numeric_grade,
       e.letter_grade
FROM enrollments AS e
JOIN students AS s ON e.student_id = s.id
JOIN courses AS c ON e.course_id = c.id
JOIN semesters AS sem ON e.semester_id = sem.id
ORDER BY e.id;

/*
 * Expected output:
 * +---------------+---------------+-----------------------------+---------------+---------------+--------------+
 * | enrollment_id | student_name  | course_title                | semester_name | numeric_grade | letter_grade |
 * +---------------+---------------+-----------------------------+---------------+---------------+--------------+
 * | 1             | Nguyen Van An | Introduction to Programming | Fall 2026     | 95.0          | A            |
 * | 2             | Nguyen Van An | Database Management Systems | Spring 2027   | 84.0          | B+           |
 * | 3             | Tran Thi Bich | Introduction to Programming | Fall 2026     | 91.0          | A-           |
 * | 4             | Tran Thi Bich | Database Management Systems | Spring 2027   | 98.5          | A+           |
 * | 5             | Le Hoang Nam  | Introduction to Programming | Fall 2026     | 68.0          | C            |
 * | 6             | Pham Minh Duc | Introduction to Business    | Fall 2026     | 80.0          | B            |
 * | 7             | Do Thu Trang  | Data Structures             | Fall 2026     | 92.0          | A-           |
 * +---------------+---------------+-----------------------------+---------------+---------------+--------------+
 * (7 rows)
 */
