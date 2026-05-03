<?php
/**
 * Return Issued Book
 * POST: issueId, returnDate, lateDays
 */

header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $issueId = intval($_POST['issueId'] ?? 0);
    $returnDate = sanitize($_POST['returnDate'] ?? '');
    $lateDays = intval($_POST['lateDays'] ?? 0);

    // Validate input
    if ($issueId <= 0 || empty($returnDate)) {
        echo jsonResponse(false, 'Issue ID and return date are required');
        exit;
    }

    // Check if issue exists and not already returned
    $issue_query = "SELECT book_id, student_id FROM issued_books WHERE id = $issueId AND return_date IS NULL";
    $issue_result = $conn->query($issue_query);

    if ($issue_result->num_rows === 0) {
        echo jsonResponse(false, 'Issue record not found or already returned');
        exit;
    }

    $issue_row = $issue_result->fetch_assoc();
    $bookId = $issue_row['book_id'];

    // Start transaction
    $conn->begin_transaction();

    try {
        // Update issued book record with return date and late days
        $update_issue = "UPDATE issued_books 
                        SET return_date = '$returnDate', late_days = $lateDays 
                        WHERE id = $issueId";

        if (!$conn->query($update_issue)) {
            throw new Exception('Error updating return record: ' . $conn->error);
        }

        // Increase book quantity
        $update_book = "UPDATE books SET quantity = quantity + 1 WHERE id = $bookId";
        
        if (!$conn->query($update_book)) {
            throw new Exception('Error updating book quantity: ' . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        $fine = $lateDays > 0 ? $lateDays * 5 : 0;
        echo jsonResponse(true, 'Book returned successfully', [
            'late_days' => $lateDays,
            'fine' => $fine
        ]);

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        logError("Return book error: " . $e->getMessage());
        echo jsonResponse(false, $e->getMessage());
    }
} else {
    echo jsonResponse(false, 'Invalid request method');
}

$conn->close();
?>
