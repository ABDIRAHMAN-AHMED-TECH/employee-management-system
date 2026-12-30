<?php
// dashboard.php: control panel
include "auth.php";

$isAdmin = $currentUser["user_type"] === "admin";
if (empty($_SESSION["token"])) $_SESSION["token"] = bin2hex(random_bytes(32));

// Makes text safe to show in HTML
function clean($text) {
    return htmlspecialchars($text ?? "", ENT_QUOTES, "UTF-8");
}

// Delete a user (admins only, and never yourself)
if ($isAdmin && isset($_POST["delete_id"]) && hash_equals($_SESSION["token"], $_POST["token"] ?? "")) {
    $id = (int) $_POST["delete_id"];
    if ($id !== (int) $currentUser["id"]) {
        mysqli_execute_query($conn, "DELETE FROM users WHERE id = ?", [$id]);
    }
    header("Location: dashboard.php");
    exit;
}

$users = [];
if ($isAdmin) {
    $users = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM users ORDER BY id"), MYSQLI_ASSOC);
}
$admins = count(array_filter($users, fn($u) => $u["user_type"] === "admin"));
$active = count(array_filter($users, fn($u) => $u["status"] === "active"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="<?php echo $limit + 1; ?>">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app">
    <header>
        <strong class="brand">Dashboard</strong>
        <span>Logged in at <?php echo clean($_COOKIE["login_time"] ?? "unknown"); ?></span>
    </header>
    <div class="body">
        <aside>
            <a class="active" href="dashboard.php">Dashboard</a>
            <?php if ($isAdmin): ?><a href="manage_pages.php">Website content</a><?php endif; ?>
            <a href="index.php">View website</a>
            <a href="logout.php">Logout</a>
        </aside>
        <main>
            <h1>Welcome, <?php echo clean($currentUser["first_name"]); ?></h1>

            <?php if ($isAdmin): ?>
                <div class="stats">
                    <div class="stat blue"><b><?php echo count($users); ?></b>All users</div>
                    <div class="stat purple"><b><?php echo $admins; ?></b>Admins</div>
                    <div class="stat green"><b><?php echo $active; ?></b>Active users</div>
                </div>
                <p><a class="button" href="register.php">Add user</a></p>

                <div class="table-wrap">
                    <table>
                        <tr><th>ID</th><th>Photo</th><th>Name</th><th>Username</th><th>Sex</th>
                            <th>Phone</th><th>Email</th><th>Type</th><th>Status</th><th>Action</th></tr>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?php echo $u["id"]; ?></td>
                            <td><img class="avatar" src="<?php echo clean($u["profile_picture"]); ?>" alt=""></td>
                            <td><?php echo clean($u["first_name"] . " " . $u["last_name"]); ?></td>
                            <td><?php echo clean($u["username"]); ?></td>
                            <td><?php echo clean($u["sex"]); ?></td>
                            <td><?php echo clean($u["phone"]); ?></td>
                            <td><?php echo clean($u["email"]); ?></td>
                            <td><?php echo clean($u["user_type"]); ?></td>
                            <td><?php echo clean($u["status"]); ?></td>
                            <td>
                                <a class="button outline" href="edit_user.php?id=<?php echo $u["id"]; ?>">Edit</a>
                                <?php if ($u["id"] != $currentUser["id"]): ?>
                                <form method="post" style="display:inline" onsubmit="return confirm('Delete this user?');">
                                    <input type="hidden" name="token" value="<?php echo $_SESSION["token"]; ?>">
                                    <input type="hidden" name="delete_id" value="<?php echo $u["id"]; ?>">
                                    <button class="button danger">Delete</button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php else: ?>
                <div class="stats">
                    <div class="stat blue">Employee ID<b><?php echo $currentUser["id"]; ?></b></div>
                    <div class="stat green">Account status<b><?php echo clean(ucfirst($currentUser["status"])); ?></b></div>
                    <div class="stat purple">Role<b><?php echo clean(ucfirst($currentUser["user_type"])); ?></b></div>
                </div>

                <div class="profile">
                    <img src="<?php echo clean($currentUser["profile_picture"]); ?>" alt="Profile picture">
                    <div>
                        <h2><?php echo clean($currentUser["first_name"] . " " . $currentUser["last_name"]); ?></h2>
                        <dl>
                            <dt>Username</dt><dd><?php echo clean($currentUser["username"]); ?></dd>
                            <dt>Sex</dt><dd><?php echo clean($currentUser["sex"]); ?></dd>
                            <dt>Phone</dt><dd><?php echo clean($currentUser["phone"]); ?></dd>
                            <dt>Email</dt><dd><?php echo clean($currentUser["email"]); ?></dd>
                        </dl>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>
</body>
</html>