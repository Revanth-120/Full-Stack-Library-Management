<?php
/**
 * Get Dashboard Statistics
 * Returns JSON with dashboard data
 */

header('Content-Type: application/json');
require_once 'db.php';

// Total books
$total_books_query = "SELECT COUNT(*) as count FROM books";
$total_books_result = $conn->query($total_books_query)->fetch_assoc();
$totalBooks = $total_books_result['count'];

// Total issued books (currently issued/not returned)
$issued_books_query = "SELECT COUNT(*) as count FROM issued_books WHERE return_date IS NULL";
$issued_books_result = $conn->query($issued_books_query)->fetch_assoc();
$issuedBooks = $issued_books_result['count'];

// Returned books
$returned_books_query = "SELECT COUNT(*) as count FROM issued_books WHERE return_date IS NOT NULL";
$returned_books_result = $conn->query($returned_books_query)->fetch_assoc();
$returnedBooks = $returned_books_result['count'];

// Late returns
$late_returns_query = "SELECT COUNT(*) as count FROM issued_books WHERE late_days > 0";
$late_returns_result = $conn->query($late_returns_query)->fetch_assoc();
$lateReturns = $late_returns_result['count'];

// Recent activity (last 5 records)
$activity_query = "SELECT 
                    CONCAT(s.name, ' - ', b.title) as text,
                    ib.issue_date as time
                FROM issued_books ib
                JOIN students s ON ib.student_id = s.id
                JOIN books b ON ib.book_id = b.id
                ORDER BY ib.issue_date DESC
                LIMIT 5";

$activity_result = $conn->query($activity_query);
$recentActivity = [];

while ($row = $activity_result->fetch_assoc()) {
    $recentActivity[] = [
        'text' => $row['text'],
        'time' => date('d M, H:i', strtotime($row['time']))
    ];
}

// Return JSON response
$response = [
    'totalBooks' => intval($totalBooks),
    'issuedBooks' => intval($issuedBooks),
    'returnedBooks' => intval($returnedBooks),
    'lateReturns' => intval($lateReturns),
    'recentActivity' => $recentActivity
];

echo json_encode($response);

$conn->close();
?>
