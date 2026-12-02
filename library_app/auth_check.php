<?php
// Include this at the top of every page that needs login.
// If the user is not logged in, send them to the login page.
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
