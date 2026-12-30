<?php
// register.php: adds a new user after validating the form
session_start();
include "connect.php";

function clean($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// Is the visitor a logged-in admin whose session has not expired?
$isAdmin = false;
if (isset($_SESSION["user_id"]) && time() - $_SESSION["last_activity"] <= 300) {
    $result = mysqli_execute_query($conn,
        "SELECT id FROM users WHERE id = ? AND user_type = 'admin' AND status = 'active'",
        [$_SESSION["user_id"]]);
    $isAdmin = mysqli_num_rows($result) > 0;
    if ($isAdmin) $_SESSION["last_activity"] = time();
}

// "admin" is allowed for admins, or when there is no admin yet
$adminCount = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE user_type = 'admin'"))[0];
$userTypes = ($isAdmin || $adminCount == 0) ? ["admin", "employee"] : ["employee"];

$errors = [];
$data = ["first_name" => "", "last_name" => "", "sex" => "", "username" => "",
         "phone" => "", "email" => "", "user_type" => "employee", "status" => "active"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect what was typed
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? "");
    }
    $password = $_POST["password"] ?? "";

    // Validate each field
    $namePattern = "/^[\p{L} '\-]{2,50}$/u";
    if (!preg_match($namePattern, $data["first_name"])) $errors[] = "Enter a valid first name.";
    if (!preg_match($namePattern, $data["last_name"]))  $errors[] = "Enter a valid last name.";
    if (!in_array($data["sex"], ["Male", "Female"]))    $errors[] = "Choose a sex.";
    if (!preg_match("/^\w{4,20}$/", $data["username"])) $errors[] = "Username: 4-20 letters, numbers or _.";
    if (strlen($password) < 8)                          $errors[] = "Password needs at least 8 characters.";
    if (!preg_match("/^\+?[0-9]{7,15}$/", $data["phone"])) $errors[] = "Phone: 7-15 digits only.";
    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL) || strlen($data["email"]) > 100) $errors[] = "Enter a valid email.";
    if (!in_array($data["user_type"], $userTypes))      $errors[] = "You cannot choose that user type.";
    if (!in_array($data["status"], ["active", "not active"])) $errors[] = "Choose a status.";

    // Username and email must not be used already
    $found = mysqli_execute_query($conn, "SELECT id FROM users WHERE username = ? OR email = ?",
                                  [$data["username"], $data["email"]]);
    if (mysqli_num_rows($found) > 0) $errors[] = "Username or email is already used.";

    // Check the picture: must be JPG or PNG, up to 2 MB
    $types = ["image/jpeg" => "jpg", "image/png" => "png"];
    $file = $_FILES["profile_picture"] ?? null;
    $ext = "";
    if ($file && $file["error"] === UPLOAD_ERR_OK && $file["size"] <= 2 * 1024 * 1024) {
        $info = getimagesize($file["tmp_name"]);
        $ext = $info ? ($types[$info["mime"]] ?? "") : "";
    }
    if ($ext === "") $errors[] = "Choose a JPG or PNG picture up to 2 MB.";

    // Save the picture and the user
    if (!$errors) {
        if (!is_dir("uploads")) mkdir("uploads");
        $picture = "uploads/" . uniqid("user_") . "." . $ext;

        if (move_uploaded_file($file["tmp_name"], $picture)) {
            $sql = "INSERT INTO users (first_name, last_name, sex, username, password,
                    phone, email, profile_picture, user_type, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            mysqli_execute_query($conn, $sql, [
                $data["first_name"], $data["last_name"], $data["sex"], $data["username"],
                password_hash($password, PASSWORD_DEFAULT), $data["phone"], $data["email"],
                $picture, $data["user_type"], $data["status"]
            ]);
            header("Location: register.php?done=1");
            exit;
        }
        $errors[] = "The picture could not be saved.";
    }
}

// Builds a dropdown and keeps the chosen value
function dropdown($name, $options, $chosen) {
    echo "<select name='$name' required><option value=''>Choose...</option>";
    foreach ($options as $option) {
        $selected = $option === $chosen ? "selected" : "";
        echo "<option value='$option' $selected>" . ucfirst($option) . "</option>";
    }
    echo "</select>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app form-box">
    <h1>Create account</h1>
    <?php if (isset($_GET["done"]) && !$errors): ?>
        <p class="success">Registration successful!</p>
    <?php endif; ?>
    <?php foreach ($errors as $error): ?>
        <p class="error"><?php echo clean($error); ?></p>
    <?php endforeach; ?>

    <form method="post" action="register.php" enctype="multipart/form-data">
        <label>ID <input type="text" value="Auto" disabled></label>
        <label>First name <input type="text" name="first_name" value="<?php echo clean($data["first_name"]); ?>" required></label>
        <label>Last name <input type="text" name="last_name" value="<?php echo clean($data["last_name"]); ?>" required></label>
        <label>Sex <?php dropdown("sex", ["Male", "Female"], $data["sex"]); ?></label>
        <label>Username <input type="text" name="username" value="<?php echo clean($data["username"]); ?>" required></label>
        <label>Password
            <span class="password-box">
                <input type="password" name="password" id="password" minlength="8" required>
                <button type="button" class="eye" aria-label="Show or hide password"
                        onclick="var p = document.getElementById('password');
                                 p.type = p.type === 'password' ? 'text' : 'password';
                                 this.classList.toggle('open', p.type === 'text');">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                        <line class="slash" x1="4" y1="20" x2="20" y2="4"/>
                    </svg>
                </button>
            </span>
        </label>
        <label>Phone <input type="tel" name="phone" value="<?php echo clean($data["phone"]); ?>" required></label>
        <label>Email <input type="email" name="email" value="<?php echo clean($data["email"]); ?>" required></label>
        <label>Profile picture <input type="file" name="profile_picture" accept=".jpg,.jpeg,.png" required></label>
        <label>User type <?php dropdown("user_type", $userTypes, $data["user_type"]); ?></label>
        <label>Status <?php dropdown("status", ["active", "not active"], $data["status"]); ?></label>
        <div class="actions">
        <button type="reset" class="button outline"
                onclick="document.getElementById('password').type = 'password';
                         document.querySelector('.eye').classList.remove('open');">Reset</button>
        <button type="submit" class="button">Submit</button>
        </div>
    </form>
    <p>
        <?php if ($isAdmin): ?><a href="dashboard.php">Back to dashboard</a> | <?php endif; ?>
        <a href="index.php">Back to home</a>
    </p>
</div>
</body>
</html>

