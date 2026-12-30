<?php
// edit_user.php: lets an admin update a user
include "auth.php";

if ($currentUser["user_type"] !== "admin") {
    header("Location: dashboard.php");
    exit;
}
if (empty($_SESSION["token"])) $_SESSION["token"] = bin2hex(random_bytes(32));

function clean($text) {
    return htmlspecialchars($text ?? "", ENT_QUOTES, "UTF-8");
}

// Find the user being edited
$id = (int) ($_GET["id"] ?? 0);
$result = mysqli_execute_query($conn, "SELECT * FROM users WHERE id = ?", [$id]);
$user = mysqli_fetch_assoc($result);
if (!$user) {
    header("Location: dashboard.php");
    exit;
}
$isSelf = $id === (int) $currentUser["id"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST" && hash_equals($_SESSION["token"], $_POST["token"] ?? "")) {
    foreach (["first_name", "last_name", "sex", "username", "phone", "email", "user_type", "status"] as $key) {
        $user[$key] = trim($_POST[$key] ?? "");
    }
    if ($isSelf) { // protect your own account
        $user["user_type"] = "admin";
        $user["status"] = "active";
    }
    $password = $_POST["password"] ?? "";

    // Validate
    $namePattern = "/^[\p{L} '\-]{2,50}$/u";
    if (!preg_match($namePattern, $user["first_name"])) $errors[] = "Enter a valid first name.";
    if (!preg_match($namePattern, $user["last_name"]))  $errors[] = "Enter a valid last name.";
    if (!in_array($user["sex"], ["Male", "Female"]))    $errors[] = "Choose a sex.";
    if (!preg_match("/^\w{4,20}$/", $user["username"])) $errors[] = "Username: 4-20 letters, numbers or _.";
    if ($password !== "" && strlen($password) < 8)      $errors[] = "Password needs at least 8 characters.";
    if (!preg_match("/^\+?[0-9]{7,15}$/", $user["phone"])) $errors[] = "Phone: 7-15 digits only.";
    if (!filter_var($user["email"], FILTER_VALIDATE_EMAIL) || strlen($user["email"]) > 100) $errors[] = "Enter a valid email.";
    if (!in_array($user["user_type"], ["admin", "employee"])) $errors[] = "Choose a user type.";
    if (!in_array($user["status"], ["active", "not active"])) $errors[] = "Choose a status.";

    $found = mysqli_execute_query($conn, "SELECT id FROM users WHERE (username = ? OR email = ?) AND id <> ?",
                                  [$user["username"], $user["email"], $id]);
    if (mysqli_num_rows($found) > 0) $errors[] = "Username or email is already used.";

    // A new picture is optional
    $file = $_FILES["profile_picture"] ?? null;
    $ext = "";
    if ($file && $file["error"] !== UPLOAD_ERR_NO_FILE) {
        $types = ["image/jpeg" => "jpg", "image/png" => "png"];
        if ($file["error"] === UPLOAD_ERR_OK && $file["size"] <= 2 * 1024 * 1024) {
            $info = getimagesize($file["tmp_name"]);
            $ext = $info ? ($types[$info["mime"]] ?? "") : "";
        }
        if ($ext === "") $errors[] = "Picture must be JPG or PNG up to 2 MB.";
    }

    if (!$errors) {
        if ($ext !== "") {
            if (!is_dir("uploads")) mkdir("uploads");
            $picture = "uploads/" . uniqid("user_") . "." . $ext;
            if (move_uploaded_file($file["tmp_name"], $picture)) $user["profile_picture"] = $picture;
        }
        mysqli_execute_query($conn,
            "UPDATE users SET first_name=?, last_name=?, sex=?, username=?, phone=?, email=?,
             profile_picture=?, user_type=?, status=? WHERE id=?",
            [$user["first_name"], $user["last_name"], $user["sex"], $user["username"], $user["phone"],
             $user["email"], $user["profile_picture"], $user["user_type"], $user["status"], $id]);

        // Change the password only if a new one was typed
        if ($password !== "") {
            mysqli_execute_query($conn, "UPDATE users SET password=? WHERE id=?",
                                 [password_hash($password, PASSWORD_DEFAULT), $id]);
        }
        header("Location: dashboard.php");
        exit;
    }
}

function dropdown($name, $options, $chosen, $locked = false) {
    echo "<select name='$name'" . ($locked ? " disabled" : "") . ">";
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
    <title>Edit user</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app form-box">
    <h1>Edit user</h1>
    <?php foreach ($errors as $error): ?>
        <p class="error"><?php echo clean($error); ?></p>
    <?php endforeach; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="token" value="<?php echo $_SESSION["token"]; ?>">
        <label>ID <input type="text" value="<?php echo $id; ?>" disabled></label>
        <label>First name <input type="text" name="first_name" value="<?php echo clean($user["first_name"]); ?>" required></label>
        <label>Last name <input type="text" name="last_name" value="<?php echo clean($user["last_name"]); ?>" required></label>
        <label>Sex <?php dropdown("sex", ["Male", "Female"], $user["sex"]); ?></label>
        <label>Username <input type="text" name="username" value="<?php echo clean($user["username"]); ?>" required></label>
        <label>New password (leave empty to keep) <input type="password" name="password" minlength="8"></label>
        <label>Phone <input type="tel" name="phone" value="<?php echo clean($user["phone"]); ?>" required></label>
        <label>Email <input type="email" name="email" value="<?php echo clean($user["email"]); ?>" required></label>
        <label>New picture (optional) <input type="file" name="profile_picture" accept=".jpg,.jpeg,.png"></label>
        <label>User type <?php dropdown("user_type", ["admin", "employee"], $user["user_type"], $isSelf); ?></label>
        <label>Status <?php dropdown("status", ["active", "not active"], $user["status"], $isSelf); ?></label>
        <button type="submit" class="button">Save changes</button>
        <a class="button outline" href="dashboard.php">Cancel</a>
    </form>
</div>
</body>
</html>