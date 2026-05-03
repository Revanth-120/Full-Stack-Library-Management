<?php
/**
 * Search Books
 * GET: q (query parameter)
 * Returns JSON with matching books
 */

header('Content-Type: application/json');
require_once 'db.php';

$query = sanitize($_GET['q'] ?? '');

if (strlen($query) < 1) {
    echo json_encode([]);
    exit;
}

// Search by book ID or title
$search_query = "SELECT id, title, author FROM books 
                WHERE LOWER(id) LIKE LOWER('%$query%') 
                OR LOWER(title) LIKE LOWER('%$query%')
                AND quantity > 0
                LIMIT 10";

$result = $conn->query($search_query);
$books = [];

while ($row = $result->fetch_assoc()) {
    $books[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'author' => $row['author']
    ];
}

echo json_encode($books);

$conn->close();
?>
