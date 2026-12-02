<?php
// UPDATE operation: edit an existing book
include 'auth_check.php';
include 'db.php';
$message = "";

// ---------- Step B: form submitted → UPDATE ----------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id        = $_POST['id'];   // comes from the hidden input
    $title     = trim($_POST['title']);
    $isbn      = trim($_POST['isbn']);
    $year      = $_POST['year'] != "" ? $_POST['year'] : null;
    $category  = trim($_POST['category']);
    $edition   = trim($_POST['edition']);
    $status    = $_POST['status'];
    $publisher = $_POST['publisher_id'] != "" ? $_POST['publisher_id'] : null;

    $sql = "UPDATE Book SET Title = ?, ISBN = ?, Publication_Year = ?, Category = ?,
                   Edition = ?, Availability_Status = ?, Publisher_ID = ?
            WHERE Book_ID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssisssii", $title, $isbn, $year, $category, $edition, $status, $publisher, $id);

    try {
        mysqli_stmt_execute($stmt);
        header("Location: books.php?msg=Book updated successfully");
        exit();
    } catch (mysqli_sql_exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// ---------- Step A: page opened from Edit button → READ the row ----------
$id = isset($_GET['id']) ? $_GET['id'] : ($_POST['id'] ?? null);
if (!$id) {
    header("Location: books.php");
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT * FROM Book WHERE Book_ID = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$book = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$book) {
    header("Location: books.php?msg=Book not found");
    exit();
}

$publishers = mysqli_query($conn, "SELECT Publisher_ID, Publisher_Name FROM Publisher");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4" style="max-width: 600px;">
    <h3>Edit Book #<?php echo $book['Book_ID']; ?></h3>

    <?php if ($message != "") { ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
    <?php } ?>

    <!-- Form is pre-filled with the existing data -->
    <form method="POST" action="update_book.php">
        <!-- ID is hidden: primary key must not be edited -->
        <input type="hidden" name="id" value="<?php echo $book['Book_ID']; ?>">

        <div class="mb-2"><label>Title</label>
            <input type="text" name="title" class="form-control" required
                   value="<?php echo htmlspecialchars($book['Title']); ?>"></div>
        <div class="mb-2"><label>ISBN</label>
            <input type="text" name="isbn" class="form-control" required
                   value="<?php echo htmlspecialchars($book['ISBN']); ?>"></div>
        <div class="mb-2"><label>Publication Year</label>
            <input type="number" name="year" class="form-control" min="1901" max="2155"
                   value="<?php echo $book['Publication_Year']; ?>"></div>
        <div class="mb-2"><label>Category</label>
            <input type="text" name="category" class="form-control"
                   value="<?php echo htmlspecialchars($book['Category']); ?>"></div>
        <div class="mb-2"><label>Edition</label>
            <input type="text" name="edition" class="form-control"
                   value="<?php echo htmlspecialchars($book['Edition']); ?>"></div>
        <div class="mb-2"><label>Availability Status</label>
            <select name="status" class="form-select">
                <option value="Available" <?php if ($book['Availability_Status'] == 'Available') echo 'selected'; ?>>Available</option>
                <option value="Borrowed"  <?php if ($book['Availability_Status'] == 'Borrowed')  echo 'selected'; ?>>Borrowed</option>
            </select></div>
        <div class="mb-3"><label>Publisher</label>
            <select name="publisher_id" class="form-select">
                <option value="">-- None --</option>
                <?php while ($p = mysqli_fetch_assoc($publishers)) { ?>
                    <option value="<?php echo $p['Publisher_ID']; ?>"
                        <?php if ($p['Publisher_ID'] == $book['Publisher_ID']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($p['Publisher_Name']); ?>
                    </option>
                <?php } ?>
            </select></div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="books.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
