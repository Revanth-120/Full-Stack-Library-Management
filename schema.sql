-- Digital Library Issue & Return Management System
-- MySQL Database Schema
-- Created for XAMPP MySQL

-- Create Database
CREATE DATABASE IF NOT EXISTS `digital_library`;
USE `digital_library`;

-- Table: books
-- Stores all books in the library
CREATE TABLE IF NOT EXISTS `books` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `quantity` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_title` (`title`),
  INDEX `idx_author` (`author`),
  INDEX `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: students
-- Stores student/user information
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` VARCHAR(50) UNIQUE NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) UNIQUE NOT NULL,
  `phone` VARCHAR(20),
  `registered_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_student_id` (`student_id`),
  INDEX `idx_name` (`name`),
  INDEX `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: issued_books
-- Tracks book issuance and returns
CREATE TABLE IF NOT EXISTS `issued_books` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `book_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  `issue_date` DATE NOT NULL,
  `return_date` DATE,
  `late_days` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX `idx_book_id` (`book_id`),
  INDEX `idx_student_id` (`student_id`),
  INDEX `idx_issue_date` (`issue_date`),
  INDEX `idx_return_date` (`return_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Data (Optional - Comment out if you want to start fresh)

-- Insert sample books
INSERT INTO `books` (`title`, `author`, `category`, `quantity`) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', 3),
('To Kill a Mockingbird', 'Harper Lee', 'Fiction', 2),
('1984', 'George Orwell', 'Fiction', 4),
('Sapiens', 'Yuval Noah Harari', 'Non-Fiction', 2),
('Python Programming', 'Guido van Rossum', 'Technology', 3),
('The Catcher in the Rye', 'J.D. Salinger', 'Fiction', 2),
('Educated', 'Tara Westover', 'Biography', 1),
('The Alchemist', 'Paulo Coelho', 'Self-Help', 5),
('A Brief History of Time', 'Stephen Hawking', 'Science', 2),
('Hindu Mythology', 'Devdutt Pattanaik', 'History', 3);

-- Insert sample students
INSERT INTO `students` (`student_id`, `name`, `email`, `phone`) VALUES
('STU001', 'Rajesh Kumar', 'rajesh.kumar@example.com', '9876543210'),
('STU002', 'Priya Singh', 'priya.singh@example.com', '9876543211'),
('STU003', 'Amit Patel', 'amit.patel@example.com', '9876543212'),
('STU004', 'Neha Sharma', 'neha.sharma@example.com', '9876543213'),
('STU005', 'Rohan Gupta', 'rohan.gupta@example.com', '9876543214');

-- Insert sample issued books
INSERT INTO `issued_books` (`book_id`, `student_id`, `issue_date`, `return_date`, `late_days`) VALUES
(1, 1, '2026-03-03', '2026-03-10', 0),
(2, 2, '2026-03-05', NULL, 0),
(3, 3, '2026-02-22', '2026-03-05', 5),
(4, 4, '2026-02-28', '2026-03-07', 0);

-- Create Views (Optional - for easier data retrieval)

-- View: Book Issue Summary
CREATE OR REPLACE VIEW `vw_book_issue_summary` AS
SELECT 
    b.id,
    b.title,
    b.author,
    b.category,
    b.quantity,
    COUNT(CASE WHEN ib.return_date IS NULL THEN 1 END) as issued_count,
    COUNT(CASE WHEN ib.return_date IS NOT NULL THEN 1 END) as returned_count
FROM books b
LEFT JOIN issued_books ib ON b.id = ib.book_id
GROUP BY b.id, b.title, b.author, b.category, b.quantity;

-- View: Student Issue Summary
CREATE OR REPLACE VIEW `vw_student_issue_summary` AS
SELECT 
    s.id,
    s.student_id,
    s.name,
    s.email,
    COUNT(CASE WHEN ib.return_date IS NULL THEN 1 END) as currently_issued,
    COUNT(CASE WHEN ib.return_date IS NOT NULL THEN 1 END) as returned,
    COUNT(CASE WHEN ib.late_days > 0 THEN 1 END) as late_returns,
    SUM(CASE WHEN ib.late_days > 0 THEN ib.late_days * 5 ELSE 0 END) as total_fine
FROM students s
LEFT JOIN issued_books ib ON s.id = ib.student_id
GROUP BY s.id, s.student_id, s.name, s.email;

-- View: Late Returns
CREATE OR REPLACE VIEW `vw_late_returns` AS
SELECT 
    ib.id,
    ib.issue_date,
    ib.return_date,
    ib.late_days,
    (ib.late_days * 5) as fine,
    s.name as student_name,
    s.student_id,
    b.title as book_title
FROM issued_books ib
JOIN students s ON ib.student_id = s.id
JOIN books b ON ib.book_id = b.id
WHERE ib.late_days > 0
ORDER BY ib.late_days DESC;

-- Stored Procedures (Optional)

-- Procedure: Get Dashboard Statistics
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS sp_get_dashboard_stats()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM books) as total_books,
        (SELECT COUNT(*) FROM issued_books WHERE return_date IS NULL) as issued_books,
        (SELECT COUNT(*) FROM issued_books WHERE return_date IS NOT NULL) as returned_books,
        (SELECT COUNT(*) FROM issued_books WHERE late_days > 0) as late_returns;
END //
DELIMITER ;

-- Procedure: Get Late Charges Summary
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS sp_get_late_charges_summary()
BEGIN
    SELECT 
        s.student_id,
        s.name,
        COUNT(ib.id) as late_books,
        SUM(ib.late_days) as total_late_days,
        SUM(ib.late_days * 5) as total_fine
    FROM issued_books ib
    JOIN students s ON ib.student_id = s.id
    WHERE ib.late_days > 0
    GROUP BY s.id, s.student_id, s.name
    ORDER BY total_fine DESC;
END //
DELIMITER ;
