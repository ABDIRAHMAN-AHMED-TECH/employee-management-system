<?php
// logout.php: destroys the session and its cookies
session_start();
$_SESSION = [];
setcookie(session_name(), "", time() - 3600, "/");
setcookie("login_time", "", time() - 3600, "/");
session_destroy();
header("Location: login.php");
exit;
?>