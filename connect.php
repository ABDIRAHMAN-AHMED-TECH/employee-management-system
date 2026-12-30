<?php
// connect.php: connects the website to the MySQL database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ems_db";

$conn = mysqli_connect($host, $user, $pass, $db);

// Stop and show the reason if the connection fails
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4"); // handle all characters correctly
?>