<?php
/**
 * Add Book to Database
 * POST: title, author, category, quantity
 */

header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $title = sanitize($_POST['title'] ?? '');
    $author = sanitize($_POST['author'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);

    // Validate input
    if (empty($title) || empty($author) || empty($category) || $quantity < 1) {
        echo jsonResponse(false, 'All fields are required and quantity must be at least 1');
        exit;
    }

    // Check if book already exists
    $check_query = "SELECT id FROM books WHERE title = '$title' AND author = '$author'";
    $check_result = $conn->query($check_query);

    if ($check_result->num_rows > 0) {
        echo jsonResponse(false, 'This book already exists in the library');
        exit;
    }

    // Insert book
    $insert_query = "INSERT INTO books (title, author, category, quantity, created_at) 
                     VALUES ('$title', '$author', '$category', $quantity, NOW())";

    if ($conn->query($insert_query) === TRUE) {
        echo jsonResponse(true, 'Book added successfully', ['book_id' => $conn->insert_id]);
    } else {
        logError("Add book error: " . $conn->error);
        echo jsonResponse(false, 'Error adding book: ' . $conn->error);
    }
} else {
    echo jsonResponse(false, 'Invalid request method');
}

$conn->close();
?>
