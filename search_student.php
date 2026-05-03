<?php
/**
 * Search Students
 * GET: q (query parameter)
 * Returns JSON with matching students
 */

header('Content-Type: application/json');
require_once 'db.php';

$query = sanitize($_GET['q'] ?? '');

if (strlen($query) < 1) {
    echo json_encode([]);
    exit;
}

// Search by student ID or name
$search_query = "SELECT id, student_id, name FROM students 
                WHERE LOWER(student_id) LIKE LOWER('%$query%') 
                OR LOWER(name) LIKE LOWER('%$query%')
                LIMIT 10";

$result = $conn->query($search_query);
$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'student_id' => $row['student_id']
    ];
}

echo json_encode($students);

$conn->close();
?>
