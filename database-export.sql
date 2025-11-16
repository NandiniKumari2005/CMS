-- UIT Information System - Database Export for InfinityFree
-- ---------------------------------------------------------
-- This SQL file contains the database structure and sample data
-- for deploying the application on InfinityFree hosting.
--
-- Usage:
--   1. Log in to the InfinityFree control panel.
--   2. Open phpMyAdmin for your MySQL database.
--   3. Create a new database (if not already created).
--   4. Select the database and use the "Import" tab.
--   5. Upload this file (database-export.sql) and run the import.
--
-- Character set and collation are set to UTF-8 (utf8mb4) to support
-- all characters used by the application.

SET NAMES utf8mb4;
SET CHARACTER_SET_CLIENT = utf8mb4;
SET CHARACTER_SET_CONNECTION = utf8mb4;
SET CHARACTER_SET_RESULTS = utf8mb4;
SET COLLATION_CONNECTION = utf8mb4_unicode_ci;

-- Database creation (optional on InfinityFree)
CREATE DATABASE IF NOT EXISTS `uit_college` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `uit_college`;

-- --------------------------------------------------------
-- Table structure
-- --------------------------------------------------------

-- Table `admin`
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table `departments`
CREATE TABLE IF NOT EXISTS `departments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `hod` VARCHAR(100),
  `contact_email` VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table `courses`
CREATE TABLE IF NOT EXISTS `courses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `duration` VARCHAR(50) NOT NULL,
  `dept_id` INT,
  `eligibility` VARCHAR(255),
  CONSTRAINT `fk_courses_department` FOREIGN KEY (`dept_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table `students`
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `roll_no` VARCHAR(50) NOT NULL UNIQUE,
  `name` VARCHAR(150) NOT NULL,
  `course_id` INT,
  `email` VARCHAR(100),
  `phone` VARCHAR(20),
  CONSTRAINT `fk_students_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table `faculty`
CREATE TABLE IF NOT EXISTS `faculty` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `dept_id` INT,
  `qualification` VARCHAR(150),
  `email` VARCHAR(100),
  `phone` VARCHAR(20),
  CONSTRAINT `fk_faculty_department` FOREIGN KEY (`dept_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table `notices`
CREATE TABLE IF NOT EXISTS `notices` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `body` TEXT NOT NULL,
  `category` VARCHAR(100),
  `publish_date` DATE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table `documents`
CREATE TABLE IF NOT EXISTS `documents` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `filename` VARCHAR(255) NOT NULL,
  `uploaded_by` VARCHAR(100),
  `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Sample data
-- --------------------------------------------------------

-- Admin user
-- NOTE:
--   The password_hash value below is a placeholder. To set the real
--   password hash for admin123, deploy the site to InfinityFree and
--   access /admin/seed_admin.php once in your browser. That script uses
--   PHP's password_hash('admin123', PASSWORD_BCRYPT) and will create or
--   update the admin row with the correct bcrypt hash.
--   You can then log in with:
--     Email   : admin@uitkol.in
--     Password: admin123
INSERT INTO `admin` (`name`, `email`, `password_hash`) VALUES
('System Administrator', 'admin@uitkol.in', 'CHANGE_ME_RUN_seed_admin.php_TO_SET_REAL_HASH');

-- Departments
INSERT INTO `departments` (`name`, `hod`, `contact_email`) VALUES
('Computer Science and Engineering', 'Dr. S. Banerjee', 'cse@uitkol.in'),
('Electronics and Communication Engineering', 'Dr. R. Ghosh', 'ece@uitkol.in'),
('Information Technology', 'Dr. P. Sen', 'it@uitkol.in');

-- Courses
INSERT INTO `courses` (`name`, `duration`, `dept_id`, `eligibility`) VALUES
('B.Tech in Computer Science and Engineering', '4 Years', 1, 'Passed 10+2 with Physics, Chemistry, Mathematics'),
('B.Tech in Electronics and Communication Engineering', '4 Years', 2, 'Passed 10+2 with Physics, Chemistry, Mathematics'),
('B.Tech in Information Technology', '4 Years', 3, 'Passed 10+2 with Physics, Chemistry, Mathematics'),
('BCA', '3 Years', 3, 'Passed 10+2 with Mathematics'),
('M.Tech in Computer Science and Engineering', '2 Years', 1, 'B.Tech/B.E. in relevant discipline');

-- Faculty
INSERT INTO `faculty` (`name`, `dept_id`, `qualification`, `email`, `phone`) VALUES
('Prof. Ananya Roy', 1, 'M.Tech, Ph.D.', 'ananya.roy@uitkol.in', '+91 98740 10001'),
('Prof. Subhajit Das', 1, 'M.Tech', 'subhajit.das@uitkol.in', '+91 98740 10002'),
('Prof. Rituparna Bose', 2, 'M.Tech, Ph.D.', 'rituparna.bose@uitkol.in', '+91 98740 10003'),
('Prof. Kunal Mukherjee', 3, 'M.Tech', 'kunal.mukherjee@uitkol.in', '+91 98740 10004'),
('Prof. Megha Chatterjee', 3, 'MCA, M.Tech', 'megha.chatterjee@uitkol.in', '+91 98740 10005');

-- Students
INSERT INTO `students` (`roll_no`, `name`, `course_id`, `email`, `phone`) VALUES
('UITCSE23001', 'Arjun Sen', 1, 'arjun.sen@uitstudent.in', '+91 90070 20001'),
('UITCSE23002', 'Mitali Ghosh', 1, 'mitali.ghosh@uitstudent.in', '+91 90070 20002'),
('UITCSE23003', 'Rahul Sharma', 1, 'rahul.sharma@uitstudent.in', '+91 90070 20003'),
('UITECE23001', 'Sneha Roy', 2, 'sneha.roy@uitstudent.in', '+91 90070 20004'),
('UITECE23002', 'Abhishek Gupta', 2, 'abhishek.gupta@uitstudent.in', '+91 90070 20005'),
('UITIT23001', 'Priya Das', 3, 'priya.das@uitstudent.in', '+91 90070 20006'),
('UITIT23002', 'Sourav Pal', 3, 'sourav.pal@uitstudent.in', '+91 90070 20007'),
('UITBCA23001', 'Riya Chakraborty', 4, 'riya.chakraborty@uitstudent.in', '+91 90070 20008'),
('UITBCA23002', 'Ankit Verma', 4, 'ankit.verma@uitstudent.in', '+91 90070 20009'),
('UITMTECH23001', 'Shreya Mukherjee', 5, 'shreya.mukherjee@uitstudent.in', '+91 90070 20010');

-- Notices
INSERT INTO `notices` (`title`, `body`, `category`, `publish_date`) VALUES
('Odd Semester Class Commencement', 'Classes for the odd semester will commence from 10th July. Students are requested to follow the academic calendar.', 'Academic', '2025-07-01'),
('Laboratory Access Schedule', 'Laboratories will remain open from 9:00 AM to 6:00 PM on all working days. Students must carry their ID cards.', 'General', '2025-06-20'),
('Tech Fest Registration', 'Registrations for the annual technical fest will open from 1st August. Students are encouraged to participate in various events.', 'Event', '2025-07-15');

-- Documents
INSERT INTO `documents` (`title`, `filename`, `uploaded_by`) VALUES
('Academic Calendar 2025-26', 'academic_calendar_2025_26.pdf', 'Admin'),
('B.Tech CSE Timetable', 'timetable_btech_cse_sem1.pdf', 'Admin'),
('Examination Guidelines', 'exam_guidelines_2025.pdf', 'Admin');
