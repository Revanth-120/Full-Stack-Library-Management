<?php
/**
 * Issue Book to Student
 * POST: studentId, bookId, issueDate
 */

header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $studentId = sanitize($_POST['studentId'] ?? '');
    $bookId = sanitize($_POST['bookId'] ?? '');
    $issueDate = sanitize($_POST['issueDate'] ?? '');

    // Validate input
    if (empty($studentId) || empty($bookId) || empty($issueDate)) {
        echo jsonResponse(false, 'All fields are required');
        exit;
    }

    // Check if student exists
    $student_query = "SELECT id FROM students WHERE id = $studentId";
    $student_result = $conn->query($student_query);

    if ($student_result->num_rows === 0) {
        echo jsonResponse(false, 'Student not found');
        exit;
    }

    // Check if book exists and has available quantity
    $book_query = "SELECT id, quantity FROM books WHERE id = $bookId AND quantity > 0";
    $book_result = $conn->query($book_query);

    if ($book_result->num_rows === 0) {
        echo jsonResponse(false, 'Book not available or out of stock');
        exit;
    }

    // Check if student has already issued this book (not returned)
    $issued_query = "SELECT id FROM issued_books WHERE student_id = $studentId AND book_id = $bookId AND return_date IS NULL";
    $issued_result = $conn->query($issued_query);

    if ($issued_result->num_rows > 0) {
        echo jsonResponse(false, 'Student has already issued this book');
        exit;
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Insert issued book record
        $insert_issue = "INSERT INTO issued_books (book_id, student_id, issue_date) 
                        VALUES ($bookId, $studentId, '$issueDate')";

        if (!$conn->query($insert_issue)) {
            throw new Exception('Error issuing book: ' . $conn->error);
        }

        // Decrease book quantity
        $update_book = "UPDATE books SET quantity = quantity - 1 WHERE id = $bookId";
        
        if (!$conn->query($update_book)) {
            throw new Exception('Error updating book quantity: ' . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        echo jsonResponse(true, 'Book issued successfully', ['issue_id' => $conn->insert_id]);

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        logError("Issue book error: " . $e->getMessage());
        echo jsonResponse(false, $e->getMessage());
    }
} else {
    echo jsonResponse(false, 'Invalid request method');
}

$conn->close();
?>
