<?php
// Database connection file — included in every other PHP file.
// XAMPP defaults: user "root", empty password, port 3306.

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "Library_Management";
$port       = 3306;   // change only if you changed MySQL's port in XAMPP

$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
