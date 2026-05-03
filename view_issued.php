<?php
/**
 * View Issued Books
 * GET: Display all issued books with return status
 */

require_once 'db.php';

// Get all issued books with student and book details
$query = "SELECT 
            ib.id,
            ib.issue_date,
            ib.return_date,
            ib.late_days,
            s.name as student_name,
            s.student_id,
            b.title as book_title,
            b.id as book_id
        FROM issued_books ib
        JOIN students s ON ib.student_id = s.id
        JOIN books b ON ib.book_id = b.id
        ORDER BY ib.issue_date DESC";

$result = $conn->query($query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Issued Books - Digital Library</title>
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
                <a href="view_books.php" class="nav-link">📖 View Books</a>
                <a href="view_issued.php" class="nav-link active">📋 View Issued</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <h1>📋 Issued Books</h1>
                <p>Track all book issues and returns</p>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h2>All Issues (<?php echo $result->num_rows; ?>)</h2>
                    <a href="../issue_book.html" class="btn btn-success">📤 Issue Book</a>
                </div>

                <?php if ($result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Issue ID</th>
                                <th>Student Name</th>
                                <th>Student ID</th>
                                <th>Book Title</th>
                                <th>Issue Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                                <th>Late Days</th>
                                <th>Fine (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): 
                                $is_returned = !empty($row['return_date']);
                                $late_days = intval($row['late_days'] ?? 0);
                                $fine = $late_days * 5;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['issue_date'])); ?></td>
                                <td>
                                    <?php 
                                    echo $is_returned 
                                        ? date('d M Y', strtotime($row['return_date']))
                                        : '<span class="badge badge-warning">Not Returned</span>';
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($is_returned) {
                                        if ($late_days > 0) {
                                            echo '<span class="badge badge-danger">Returned (Late)</span>';
                                        } else {
                                            echo '<span class="badge badge-success">Returned</span>';
                                        }
                                    } else {
                                        echo '<span class="badge badge-warning">Issued</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($late_days > 0) {
                                        echo '<span style="color: #ef4444; font-weight: 600;">' . $late_days . ' days</span>';
                                    } else {
                                        echo $late_days;
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($fine > 0) {
                                        echo '<span style="color: #ef4444; font-weight: 600;">₹' . $fine . '</span>';
                                    } else {
                                        echo '₹0';
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="no-data">
                    <p>No issued books found. <a href="../issue_book.html" class="btn btn-success" style="margin-top: 15px;">📤 Issue Book</a></p>
                </div>
                <?php endif; ?>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <a href="../index.html" class="btn btn-secondary">← Back to Dashboard</a>
                <a href="../return_book.html" class="btn btn-info">📥 Return Book</a>
            </div>
        </main>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>

<?php
$conn->close();
?>
