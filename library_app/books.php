<?php
// READ operation: show all books (only for logged-in users)
include 'auth_check.php';
include 'db.php';

// LEFT JOIN so we can show the publisher's name instead of just its ID
$sql = "SELECT b.Book_ID, b.Title, b.ISBN, b.Publication_Year, b.Category,
               b.Edition, b.Availability_Status, p.Publisher_Name
        FROM Book b
        LEFT JOIN Publisher p ON b.Publisher_ID = p.Publisher_ID
        ORDER BY b.Book_ID";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Management - University Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">University Library</span>
    <span class="text-white">
        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
        <a href="logout.php" class="btn btn-outline-light btn-sm ms-3">Logout</a>
    </span>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Book Records</h3>
        <a href="add_book.php" class="btn btn-success">+ Add Book</a>
    </div>

    <?php if (isset($_GET['msg'])) { ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php } ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Title</th><th>ISBN</th><th>Year</th><th>Category</th>
                <th>Edition</th><th>Status</th><th>Publisher</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            // Loop runs once per row, like in the class video
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <tr>
                <td><?php echo $row['Book_ID']; ?></td>
                <td><?php echo htmlspecialchars($row['Title']); ?></td>
                <td><?php echo htmlspecialchars($row['ISBN']); ?></td>
                <td><?php echo $row['Publication_Year']; ?></td>
                <td><?php echo htmlspecialchars($row['Category']); ?></td>
                <td><?php echo htmlspecialchars($row['Edition']); ?></td>
                <td><?php echo $row['Availability_Status']; ?></td>
                <td><?php echo htmlspecialchars($row['Publisher_Name'] ?? '—'); ?></td>
                <td>
                    <!-- Query parameter passing: send this row's ID to the next page -->
                    <a href="update_book.php?id=<?php echo $row['Book_ID']; ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="delete_book.php?id=<?php echo $row['Book_ID']; ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this book?');">Delete</a>
                </td>
            </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='9' class='text-center'>No books found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
