<?php
session_start();
include 'db.php';
$message = "";

// Already logged in? Go straight to the books page.
if (isset($_SESSION['user_id'])) {
    header("Location: books.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login']);   // username OR email
    $pass  = $_POST['password'];

    // 1. Find the user (prepared statement prevents SQL injection)
    $stmt = mysqli_prepare($conn, "SELECT User_ID, Username, Password FROM Users WHERE Username = ? OR Email = ?");
    mysqli_stmt_bind_param($stmt, "ss", $login, $login);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);

    // 2. Check the password against the stored hash
    if ($user && password_verify($pass, $user['Password'])) {
        // 3. Save the user in the session = "logged in"
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['User_ID'];
        $_SESSION['username'] = $user['Username'];
        header("Location: books.php");
        exit();
    } else {
        $message = "Invalid username/email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - University Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 420px;">
    <h3 class="mb-4 text-center">University Library Login</h3>

    <?php if (isset($_GET['registered'])) { ?>
        <div class="alert alert-success">Registration successful! Please log in.</div>
    <?php } ?>
    <?php if ($message != "") { ?>
        <div class="alert alert-danger"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST" action="login.php">
        <div class="mb-3">
            <label class="form-label">Username or Email</label>
            <input type="text" name="login" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <p class="mt-3 text-center">No account? <a href="register.php">Register</a></p>
</div>
</body>
</html>
