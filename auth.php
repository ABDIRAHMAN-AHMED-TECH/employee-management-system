<?php
// auth.php: protects private pages and expires idle sessions
session_start();
include "connect.php";

$limit = 300; // 5 minutes, in seconds

// Not logged in: go to the login page
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Idle too long: end the session
if (time() - $_SESSION["last_activity"] > $limit) {
    session_unset();
    session_destroy();
    header("Location: login.php?expired=1");
    exit;
}
$_SESSION["last_activity"] = time();

// Load the logged-in user
$result = mysqli_execute_query($conn, "SELECT * FROM users WHERE id = ? AND status = 'active'", [$_SESSION["user_id"]]);
$currentUser = mysqli_fetch_assoc($result);
if (!$currentUser) {
    header("Location: logout.php");
    exit;
}
?>