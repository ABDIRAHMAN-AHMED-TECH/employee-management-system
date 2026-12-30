<?php
// login.php: checks the username and password
session_start();
include "connect.php";

$error = "";
$username = $_COOKIE["remember_username"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Enter your username and password.";
    } else {
        $result = mysqli_execute_query($conn, "SELECT * FROM users WHERE username = ?", [$username]);
        $user = mysqli_fetch_assoc($result);

        if ($user && $user["status"] === "active" && password_verify($password, $user["password"])) {
            session_regenerate_id(true);           // new session ID for safety
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["last_activity"] = time();

            setcookie("login_time", date("Y-m-d H:i"), 0, "/");
            if (isset($_POST["remember"])) {
                setcookie("remember_username", $username, time() + 30 * 86400, "/"); // 30 days
            } else {
                setcookie("remember_username", "", time() - 3600, "/");
            }
            header("Location: dashboard.php");
            exit;
        }
        $error = "Wrong details, or the account is not active.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app form-box">
    <h1>Login</h1>
    <?php if (isset($_GET["expired"])): ?>
        <p class="error">Your session expired. Please log in again.</p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <label>Username <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required></label>
        <label>Password <input type="password" name="password" required></label>
        <label><input type="checkbox" name="remember" style="display:inline;width:auto"> Remember me</label>
        <button type="submit" class="button">Submit</button>
    </form>
    <p><a href="register.php">Sign up</a> | <a href="forgot.php">Forgot password?</a></p>
    <p><a href="index.php">Back to home</a></p>
</div>
</body>
</html>