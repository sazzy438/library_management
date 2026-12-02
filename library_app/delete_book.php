<?php
// DELETE operation: remove a book
include 'auth_check.php';
include 'db.php';

if (isset($_GET['id'])) {
    // 1. Catch the ID sent from the Delete button with GET
    $book_id = $_GET['id'];

    // 2. DELETE FROM ... WHERE primary key = id
    $stmt = mysqli_prepare($conn, "DELETE FROM Book WHERE Book_ID = ?");
    mysqli_stmt_bind_param($stmt, "i", $book_id);
    mysqli_stmt_execute($stmt);
}

header("Location: books.php?msg=Book deleted successfully");
exit();
?>
