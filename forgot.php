<?php
// forgot.php: resets a password after checking the user's details
include "connect.php";

function clean($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

$error = "";
$success = false;
$username = trim($_POST["username"] ?? "");
$email    = trim($_POST["email"] ?? "");
$phone    = trim($_POST["phone"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    if (strlen($password) < 8) {
        $error = "The new password needs at least 8 characters.";
    } elseif ($password !== $confirm) {
        $error = "The two passwords do not match.";
    } else {
        // All three details must belong to the same active account
        $result = mysqli_execute_query($conn,
            "SELECT id FROM users WHERE username = ? AND email = ? AND phone = ? AND status = 'active'",
            [$username, $email, $phone]);
        $user = mysqli_fetch_assoc($result);

        if ($user) {
            mysqli_execute_query($conn, "UPDATE users SET password = ? WHERE id = ?",
                                 [password_hash($password, PASSWORD_DEFAULT), $user["id"]]);
            $success = true;
        } else {
            $error = "Those details do not match an active account.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app form-box">
    <h1>Reset password</h1>
    <?php if ($success): ?>
        <p class="success">Password changed. You can now log in.</p>
    <?php else: ?>
        <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <form method="post" action="forgot.php">
            <label>Username <input type="text" name="username" value="<?php echo clean($username); ?>" required></label>
            <label>Email <input type="email" name="email" value="<?php echo clean($email); ?>" required></label>
            <label>Phone <input type="tel" name="phone" value="<?php echo clean($phone); ?>" required></label>
            <label>New password <input type="password" name="password" minlength="8" required></label>
            <label>Confirm password <input type="password" name="confirm" minlength="8" required></label>
            <button type="submit" class="button">Change password</button>
        </form>
    <?php endif; ?>
    <p><a href="login.php">Back to login</a></p>
</div>
</body>
</html>