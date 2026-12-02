<?php
// CREATE operation: add a new book
include 'auth_check.php';
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Catch form data with POST and store in variables
    $title     = trim($_POST['title']);
    $isbn      = trim($_POST['isbn']);
    $year      = $_POST['year'] != "" ? $_POST['year'] : null;
    $category  = trim($_POST['category']);
    $edition   = trim($_POST['edition']);
    $status    = $_POST['status'];
    $publisher = $_POST['publisher_id'] != "" ? $_POST['publisher_id'] : null;

    // 2. INSERT INTO ... VALUES (...) — column order matches value order
    $sql = "INSERT INTO Book (Title, ISBN, Publication_Year, Category, Edition, Availability_Status, Publisher_ID)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssisssi", $title, $isbn, $year, $category, $edition, $status, $publisher);

    try {
        mysqli_stmt_execute($stmt);
        header("Location: books.php?msg=Book added successfully");
        exit();
    } catch (mysqli_sql_exception $e) {
        $message = "Error: " . $e->getMessage();   // e.g. duplicate ISBN
    }
}

// Publishers for the dropdown (foreign key)
$publishers = mysqli_query($conn, "SELECT Publisher_ID, Publisher_Name FROM Publisher");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4" style="max-width: 600px;">
    <h3>Add New Book</h3>

    <?php if ($message != "") { ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
    <?php } ?>

    <form method="POST" action="add_book.php">
        <div class="mb-2"><label>Title</label>
            <input type="text" name="title" class="form-control" required></div>
        <div class="mb-2"><label>ISBN</label>
            <input type="text" name="isbn" class="form-control" required></div>
        <div class="mb-2"><label>Publication Year</label>
            <input type="number" name="year" class="form-control" min="1901" max="2155"></div>
        <div class="mb-2"><label>Category</label>
            <input type="text" name="category" class="form-control"></div>
        <div class="mb-2"><label>Edition</label>
            <input type="text" name="edition" class="form-control"></div>
        <div class="mb-2"><label>Availability Status</label>
            <select name="status" class="form-select">
                <option value="Available">Available</option>
                <option value="Borrowed">Borrowed</option>
            </select></div>
        <div class="mb-3"><label>Publisher</label>
            <select name="publisher_id" class="form-select">
                <option value="">-- None --</option>
                <?php while ($p = mysqli_fetch_assoc($publishers)) { ?>
                    <option value="<?php echo $p['Publisher_ID']; ?>"><?php echo htmlspecialchars($p['Publisher_Name']); ?></option>
                <?php } ?>
            </select></div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="books.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
