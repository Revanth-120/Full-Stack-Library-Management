<?php
/**
 * Add Student to Database
 * POST: studentId, name, email, phone
 */

header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $studentId = sanitize($_POST['studentId'] ?? '');
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');

    // Validate input
    if (empty($studentId) || empty($name) || empty($email)) {
        echo jsonResponse(false, 'Student ID, Name, and Email are required');
        exit;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo jsonResponse(false, 'Invalid email format');
        exit;
    }

    // Check if student already exists
    $check_query = "SELECT id FROM students WHERE student_id = '$studentId'";
    $check_result = $conn->query($check_query);

    if ($check_result->num_rows > 0) {
        echo jsonResponse(false, 'Student ID already registered');
        exit;
    }

    // Check if email already exists
    $email_check = "SELECT id FROM students WHERE email = '$email'";
    $email_result = $conn->query($email_check);

    if ($email_result->num_rows > 0) {
        echo jsonResponse(false, 'Email already registered');
        exit;
    }

    // Insert student
    $insert_query = "INSERT INTO students (student_id, name, email, phone, registered_at) 
                     VALUES ('$studentId', '$name', '$email', '$phone', NOW())";

    if ($conn->query($insert_query) === TRUE) {
        echo jsonResponse(true, 'Student registered successfully', ['student_id' => $conn->insert_id]);
    } else {
        logError("Add student error: " . $conn->error);
        echo jsonResponse(false, 'Error registering student: ' . $conn->error);
    }
} else {
    echo jsonResponse(false, 'Invalid request method');
}

$conn->close();
?>
