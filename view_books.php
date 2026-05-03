<?php
/**
 * View All Books
 * GET: Display all books in table format
 */

require_once 'db.php';

// Get all books
$query = "SELECT * FROM books ORDER BY created_at DESC";
$result = $conn->query($query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books - Digital Library</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>📚 Digital Library</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="../index.html" class="nav-link">📊 Dashboard</a>
                <a href="../add_book.html" class="nav-link">➕ Add Book</a>
                <a href="../add_student.html" class="nav-link">👤 Add Student</a>
                <a href="../issue_book.html" class="nav-link">📤 Issue Book</a>
                <a href="../return_book.html" class="nav-link">📥 Return Book</a>
                <a href="view_books.php" class="nav-link active">📖 View Books</a>
                <a href="view_issued.php" class="nav-link">📋 View Issued</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <h1>📚 Library Books</h1>
                <p>Manage all books in the library</p>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h2>All Books (<?php echo $result->num_rows; ?>)</h2>
                    <a href="../add_book.html" class="btn btn-primary">+ Add New Book</a>
                </div>

                <?php if ($result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Added On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['author']); ?></td>
                                <td><span class="badge badge-info"><?php echo htmlspecialchars($row['category']); ?></span></td>
                                <td>
                                    <?php 
                                    $qty = $row['quantity'];
                                    if ($qty > 0) {
                                        echo '<span class="badge badge-success">' . $qty . ' Available</span>';
                                    } else {
                                        echo '<span class="badge badge-danger">Out of Stock</span>';
                                    }
                                    ?>
                                </td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="no-data">
                    <p>No books found. <a href="../add_book.html" class="btn btn-primary" style="margin-top: 15px;">Add First Book</a></p>
                </div>
                <?php endif; ?>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <a href="../index.html" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
        </main>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>

<?php
$conn->close();
?>
