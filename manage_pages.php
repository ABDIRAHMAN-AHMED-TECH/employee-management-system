<?php
// manage_pages.php: admins manage website content
include "auth.php";

if ($currentUser["user_type"] !== "admin") {
    header("Location: dashboard.php");
    exit;
}
if (empty($_SESSION["token"])) $_SESSION["token"] = bin2hex(random_bytes(32));

function clean($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && hash_equals($_SESSION["token"], $_POST["token"] ?? "")) {
    $action  = $_POST["action"] ?? "";
    $id      = (int) ($_POST["id"] ?? 0);
    $title   = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if (($action === "add" || $action === "update") && ($title === "" || mb_strlen($title) > 100 || $content === "")) {
        $error = "Enter a title (up to 100 characters) and some content.";
    } elseif ($action === "add") {
        mysqli_execute_query($conn, "INSERT INTO pages (title, content) VALUES (?, ?)", [$title, $content]);
    } elseif ($action === "update") {
        mysqli_execute_query($conn, "UPDATE pages SET title = ?, content = ? WHERE id = ?", [$title, $content, $id]);
    } elseif ($action === "delete") {
        mysqli_execute_query($conn, "DELETE FROM pages WHERE id = ?", [$id]);
    } elseif ($action === "settings") {
        foreach (["header", "sidebar", "footer"] as $name) {
            $value = trim($_POST[$name] ?? "");
            mysqli_execute_query($conn, "UPDATE settings SET value = ? WHERE name = ?", [$value, $name]);
        }
    }
    if ($error === "") {
        header("Location: manage_pages.php?saved=1");
        exit;
    }
}

$pages = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM pages ORDER BY id"), MYSQLI_ASSOC);
$settings = [];
foreach (mysqli_query($conn, "SELECT * FROM settings") as $row) {
    $settings[$row["name"]] = $row["value"];
}
$token = $_SESSION["token"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Website content</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app">
    <div class="body">
        <aside>
            <a href="dashboard.php">Dashboard</a>
            <a class="active" href="manage_pages.php">Website content</a>
            <a href="index.php">View website</a>
            <a href="logout.php">Logout</a>
        </aside>
        <main>
            <?php if ($error): ?><p class="error"><?php echo $error; ?></p>
            <?php elseif (isset($_GET["saved"])): ?><p class="success">Saved.</p><?php endif; ?>

            <h1>Header, sidebar and footer</h1>
            <form method="post" action="manage_pages.php">
                <input type="hidden" name="token" value="<?php echo $token; ?>">
                <?php foreach (["header", "sidebar", "footer"] as $name): ?>
                    <label><?php echo ucfirst($name); ?>
                        <textarea name="<?php echo $name; ?>" rows="2" required><?php echo clean($settings[$name] ?? ""); ?></textarea>
                    </label>
                <?php endforeach; ?>
                <button class="button" name="action" value="settings">Save</button>
            </form>

            <h1>Pages</h1>
            <?php foreach ($pages as $page): ?>
                <form method="post" action="manage_pages.php">
                    <input type="hidden" name="token" value="<?php echo $token; ?>">
                    <input type="hidden" name="id" value="<?php echo $page["id"]; ?>">
                    <label>Title <input type="text" name="title" maxlength="100" value="<?php echo clean($page["title"]); ?>" required></label>
                    <label>Content <textarea name="content" rows="3" required><?php echo clean($page["content"]); ?></textarea></label>
                    <button class="button" name="action" value="update">Update</button>
                    <button class="button danger" name="action" value="delete" onclick="return confirm('Delete this page?');">Delete</button>
                </form>
                <hr>
            <?php endforeach; ?>

            <h1>Add a page</h1>
            <form method="post" action="manage_pages.php">
                <input type="hidden" name="token" value="<?php echo $token; ?>">
                <label>Title <input type="text" name="title" maxlength="100" required></label>
                <label>Content <textarea name="content" rows="3" required></textarea></label>
                <button class="button" name="action" value="add">Add page</button>
            </form>
        </main>
    </div>
</div>
</body>
</html>