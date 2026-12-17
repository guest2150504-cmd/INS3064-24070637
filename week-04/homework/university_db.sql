-- Nguyen Duc Thinh | 24070637 | Homework 4: University registration | 2026-12-17
-- Running this assignment resets the university_db course database.
DROP DATABASE IF EXISTS university_db;
CREATE DATABASE university_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_db;
DROP TABLE IF EXISTS enrollments, courses, students, instructors, semesters, departments;
-- Departments own courses and majors. Instructors teach courses. Enrollments
-- connect a student and a course in a semester; the composite key prevents repeat registration.
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2026 at 07:20 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `university_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `title` varchar(150) NOT NULL,
  `credits` int(11) NOT NULL DEFAULT 3,
  `department_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_code`, `title`, `credits`, `department_id`, `instructor_id`) VALUES
(1, 'INS3064', 'Web Development', 3, 1, 1),
(2, 'INT2204', 'Data Structures and Algorithms', 4, 1, 3),
(3, 'MGT1001', 'Principles of Management', 3, 2, 2),
(4, 'ENG2001', 'Academic English', 2, 4, 4),
(5, 'ECO1001', 'Microeconomics', 3, 5, 5);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `code` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `code`, `name`, `created_at`) VALUES
(1, 'FIT', 'Faculty of Information Technology', '2026-10-06 00:19:03'),
(2, 'FBA', 'Faculty of Business Administration', '2026-10-06 00:19:03'),
(3, 'FED', 'Faculty of Educational Sciences', '2026-10-06 00:19:03'),
(4, 'FLL', 'Faculty of Languages and Linguistics', '2026-10-06 00:19:03'),
(5, 'FEC', 'Faculty of Economics', '2026-10-06 00:19:03');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `semester_id` int(11) NOT NULL,
  `grade` decimal(4,2) DEFAULT NULL,
  `letter_grade` enum('A','B','C','D','F') DEFAULT NULL,
  `enrollment_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `student_id`, `course_id`, `semester_id`, `grade`, `letter_grade`, `enrollment_date`) VALUES
(1, 1, 1, 1, 8.50, 'B', '2026-10-06 00:19:03'),
(2, 1, 2, 1, 9.00, 'A', '2026-10-06 00:19:03'),
(3, 2, 1, 1, 9.50, 'A', '2026-10-06 00:19:03'),
(4, 2, 3, 1, 8.00, 'B', '2026-10-06 00:19:03'),
(5, 3, 3, 1, 7.00, 'C', '2026-10-06 00:19:03'),
(6, 3, 5, 2, 8.20, 'B', '2026-10-06 00:19:03'),
(7, 4, 4, 1, 9.00, 'A', '2026-10-06 00:19:03'),
(8, 4, 3, 2, 7.50, 'B', '2026-10-06 00:19:03'),
(9, 5, 5, 1, 8.80, 'A', '2026-10-06 00:19:03'),
(10, 5, 1, 2, 6.50, 'C', '2026-10-06 00:19:03');

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `id` int(11) NOT NULL,
  `instructor_code` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `gender` enum('male','female','other') DEFAULT 'other',
  `department_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`id`, `instructor_code`, `full_name`, `email`, `gender`, `department_id`, `created_at`) VALUES
(1, 'GV001', 'Nguyen Van A', 'nguyenvana@vnu.edu.vn', 'male', 1, '2026-10-06 00:19:03'),
(2, 'GV002', 'Tran Thi B', 'tranthib@vnu.edu.vn', 'female', 2, '2026-10-06 00:19:03'),
(3, 'GV003', 'Le Van C', 'levanc@vnu.edu.vn', 'male', 1, '2026-10-06 00:19:03'),
(4, 'GV004', 'Pham Thi D', 'phamthid@vnu.edu.vn', 'female', 4, '2026-10-06 00:19:03'),
(5, 'GV005', 'Hoang Van E', 'hoangvane@vnu.edu.vn', 'male', 5, '2026-10-06 00:19:03');

-- --------------------------------------------------------

--
-- Table structure for table `semesters`
--

CREATE TABLE `semesters` (
  `id` int(11) NOT NULL,
  `semester_code` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `semesters`
--

INSERT INTO `semesters` (`id`, `semester_code`, `name`, `start_date`, `end_date`) VALUES
(1, 'FALL2024', 'Fall Semester 2024', '2024-09-01', '2024-12-31'),
(2, 'SPRING2025', 'Spring Semester 2025', '2025-01-15', '2025-05-30'),
(3, 'SUMMER2025', 'Summer Semester 2025', '2025-06-15', '2025-08-15'),
(4, 'FALL2025', 'Fall Semester 2025', '2025-09-01', '2025-12-31'),
(5, 'SPRING2026', 'Spring Semester 2026', '2026-01-15', '2026-05-30');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_code` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `gender` enum('male','female','other') DEFAULT 'other',
  `gpa` decimal(3,2) DEFAULT 0.00,
  `department_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_code`, `full_name`, `email`, `dob`, `gender`, `gpa`, `department_id`, `created_at`) VALUES
(1, '22020001', 'Dang Minh Quan', 'quan.dm@vnu.edu.vn', '2004-03-12', 'male', 3.45, 1, '2026-10-06 00:19:03'),
(2, '22020002', 'Nguyen Thi Mai', 'mai.nt@vnu.edu.vn', '2004-07-25', 'female', 3.82, 1, '2026-10-06 00:19:03'),
(3, '22020003', 'Pham Duc Thang', 'thang.pd@vnu.edu.vn', '2004-11-05', 'male', 2.95, 2, '2026-10-06 00:19:03'),
(4, '22020004', 'Le Thu Huong', 'huong.lt@vnu.edu.vn', '2004-01-19', 'female', 3.60, 4, '2026-10-06 00:19:03'),
(5, '22020005', 'Vu Tuan Kiet', 'kiet.vt@vnu.edu.vn', '2004-09-30', 'male', 3.10, 5, '2026-10-06 00:19:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_code` (`course_code`),
  ADD KEY `fk_courses_department` (`department_id`),
  ADD KEY `fk_courses_instructor` (`instructor_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_course_semester` (`student_id`,`course_id`,`semester_id`),
  ADD KEY `fk_enrollments_course` (`course_id`),
  ADD KEY `fk_enrollments_semester` (`semester_id`);

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `instructor_code` (`instructor_code`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_instructors_department` (`department_id`);

--
-- Indexes for table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `semester_code` (`semester_code`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_code` (`student_code`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_students_department` (`department_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_courses_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_courses_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `fk_enrollments_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_enrollments_semester` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_enrollments_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `instructors`
--
ALTER TABLE `instructors`
  ADD CONSTRAINT `fk_instructors_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_students_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

ALTER TABLE enrollments ADD CHECK (grade BETWEEN 0 AND 10);
ALTER TABLE students ADD CHECK (gpa BETWEEN 0 AND 4);
ALTER TABLE semesters ADD CHECK (end_date >= start_date);
ALTER TABLE courses ADD CHECK (credits > 0);
