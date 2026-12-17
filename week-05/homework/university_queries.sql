-- Nguyen Duc Thinh | 24070637 | Homework 5 | 2026-12-17
USE university_db;

/* Query 1: All students
 * Description: List each complete student record in stable ID order.
 * Expected output: 5 rows from the Homework 4 sample database.
 */
SELECT *
FROM students
ORDER BY id;
/*
| id | student_code | full_name | email | dob | gender | gpa | department_id | created_at |
| 1 | 22020001 | Dang Minh Quan | quan.dm@vnu.edu.vn | 2004-03-12 | male | 3.45 | 1 | 2026-10-06 00:19:03 |
| 2 | 22020002 | Nguyen Thi Mai | mai.nt@vnu.edu.vn | 2004-07-25 | female | 3.82 | 1 | 2026-10-06 00:19:03 |
| 3 | 22020003 | Pham Duc Thang | thang.pd@vnu.edu.vn | 2004-11-05 | male | 2.95 | 2 | 2026-10-06 00:19:03 |
| 4 | 22020004 | Le Thu Huong | huong.lt@vnu.edu.vn | 2004-01-19 | female | 3.60 | 4 | 2026-10-06 00:19:03 |
| 5 | 22020005 | Vu Tuan Kiet | kiet.vt@vnu.edu.vn | 2004-09-30 | male | 3.10 | 5 | 2026-10-06 00:19:03 |
*/

/* Query 2: Students above GPA 3.00
 * Description: Find students whose recorded GPA exceeds 3.00.
 * Expected output: 4 rows from the Homework 4 sample database.
 */
SELECT id, full_name, gpa
FROM students
WHERE gpa > 3.00
ORDER BY id;
/*
| id | full_name | gpa |
| 1 | Dang Minh Quan | 3.45 |
| 2 | Nguyen Thi Mai | 3.82 |
| 4 | Le Thu Huong | 3.60 |
| 5 | Vu Tuan Kiet | 3.10 |
*/

/* Query 3: Three-credit courses in departments 1 or 2
 * Description: List courses carrying at least three credits in either of the first two departments.
 * Expected output: 3 rows from the Homework 4 sample database.
 */
SELECT course_code, title, department_id, credits
FROM courses
WHERE (department_id = 1 OR department_id = 2)
  AND credits >= 3
ORDER BY course_code;
/*
| course_code | title | department_id | credits |
| INS3064 | Web Development | 1 | 3 |
| INT2204 | Data Structures and Algorithms | 1 | 4 |
| MGT1001 | Principles of Management | 2 | 3 |
*/

/* Query 4: Directory in name order
 * Description: Sort the student directory alphabetically, using the ID to resolve ties.
 * Expected output: 5 rows from the Homework 4 sample database.
 */
SELECT id, full_name, gpa
FROM students
ORDER BY full_name ASC, id ASC;
/*
| id | full_name | gpa |
| 1 | Dang Minh Quan | 3.45 |
| 4 | Le Thu Huong | 3.60 |
| 2 | Nguyen Thi Mai | 3.82 |
| 3 | Pham Duc Thang | 2.95 |
| 5 | Vu Tuan Kiet | 3.10 |
*/

/* Query 5: Highest three recorded grades
 * Description: Rank graded registrations from highest to lowest and return the first three.
 * Expected output: 3 rows from the Homework 4 sample database.
 */
SELECT id AS enrollment_id,
       student_id,
       course_id,
       grade,
       letter_grade
FROM enrollments
WHERE grade IS NOT NULL
ORDER BY grade DESC, id ASC
LIMIT 3;
/*
| enrollment_id | student_id | course_id | grade | letter_grade |
| 3 | 2 | 1 | 9.50 | A |
| 2 | 1 | 2 | 9.00 | A |
| 7 | 4 | 4 | 9.00 | A |
*/

/* Query 6: Course titles containing Data
 * Description: Find courses with Data anywhere in the title.
 * Expected output: 1 rows from the Homework 4 sample database.
 */
SELECT course_code, title
FROM courses
WHERE title LIKE '%Data%'
ORDER BY course_code;
/*
| course_code | title |
| INT2204 | Data Structures and Algorithms |
*/

/* Query 7: Course count and total credits
 * Description: Calculate how many courses are offered and the sum of their credits.
 * Expected output: 1 rows from the Homework 4 sample database.
 */
SELECT COUNT(*) AS course_count,
       SUM(credits) AS total_credits
FROM courses;
/*
| course_count | total_credits |
| 5 | 15 |
*/

/* Query 8: Departments offering at least two courses
 * Description: Count courses per department and keep departments offering at least two.
 * Expected output: 1 rows from the Homework 4 sample database.
 */
SELECT d.name AS department_name,
       COUNT(c.id) AS course_count
FROM departments AS d
JOIN courses AS c ON c.department_id = d.id
GROUP BY d.id, d.name
HAVING COUNT(c.id) >= 2
ORDER BY d.id;
/*
| department_name | course_count |
| Faculty of Information Technology | 2 |
*/

/* Query 9: Courses with instructor names
 * Description: Match each course to its assigned instructor using the instructor ID.
 * Expected output: 5 rows from the Homework 4 sample database.
 */
SELECT c.course_code,
       c.title AS course_title,
       i.full_name AS instructor_name
FROM courses AS c
JOIN instructors AS i ON c.instructor_id = i.id
ORDER BY c.course_code;
/*
| course_code | course_title | instructor_name |
| ECO1001 | Microeconomics | Hoang Van E |
| ENG2001 | Academic English | Pham Thi D |
| INS3064 | Web Development | Nguyen Van A |
| INT2204 | Data Structures and Algorithms | Le Van C |
| MGT1001 | Principles of Management | Tran Thi B |
*/

/* Query 10: Registration details by semester
 * Description: Join registrations to students, courses and semesters to report each recorded grade.
 * Expected output: 10 rows from the Homework 4 sample database.
 */
SELECT e.id AS enrollment_id,
       s.full_name AS student_name,
       c.title AS course_title,
       sem.name AS semester_name,
       e.grade,
       e.letter_grade
FROM enrollments AS e
JOIN students AS s ON e.student_id = s.id
JOIN courses AS c ON e.course_id = c.id
JOIN semesters AS sem ON e.semester_id = sem.id
ORDER BY e.id;
/*
| enrollment_id | student_name | course_title | semester_name | grade | letter_grade |
| 1 | Dang Minh Quan | Web Development | Fall Semester 2024 | 8.50 | B |
| 2 | Dang Minh Quan | Data Structures and Algorithms | Fall Semester 2024 | 9.00 | A |
| 3 | Nguyen Thi Mai | Web Development | Fall Semester 2024 | 9.50 | A |
| 4 | Nguyen Thi Mai | Principles of Management | Fall Semester 2024 | 8.00 | B |
| 5 | Pham Duc Thang | Principles of Management | Fall Semester 2024 | 7.00 | C |
| 6 | Pham Duc Thang | Microeconomics | Spring Semester 2025 | 8.20 | B |
| 7 | Le Thu Huong | Academic English | Fall Semester 2024 | 9.00 | A |
| 8 | Le Thu Huong | Principles of Management | Spring Semester 2025 | 7.50 | B |
| 9 | Vu Tuan Kiet | Microeconomics | Fall Semester 2024 | 8.80 | A |
| 10 | Vu Tuan Kiet | Web Development | Spring Semester 2025 | 6.50 | C |
*/
