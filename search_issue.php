<?php
/**
 * Search Issue Records
 * GET: q (query parameter - Issue ID)
 * Returns JSON with matching issues
 */

header('Content-Type: application/json');
require_once 'db.php';

$query = intval($_GET['q'] ?? 0);

if ($query < 1) {
    echo json_encode([]);
    exit;
}

// Search by issue ID and not returned
$search_query = "SELECT 
                ib.id,
                s.name as studentName,
                b.title as bookTitle,
                ib.issue_date as issueDate
            FROM issued_books ib
            JOIN students s ON ib.student_id = s.id
            JOIN books b ON ib.book_id = b.id
            WHERE ib.id = $query AND ib.return_date IS NULL
            LIMIT 10";

$result = $conn->query($search_query);
$issues = [];

while ($row = $result->fetch_assoc()) {
    $issues[] = [
        'id' => $row['id'],
        'studentName' => $row['studentName'],
        'bookTitle' => $row['bookTitle'],
        'issueDate' => $row['issueDate']
    ];
}

echo json_encode($issues);

$conn->close();
?>
