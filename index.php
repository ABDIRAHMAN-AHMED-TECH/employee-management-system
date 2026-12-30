
<?php
// Connect to the database
include "connect.php";

// Get website settings
$settings = [];
$result = mysqli_query($conn, "SELECT name, value FROM settings");

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $settings[$row["name"]] = $row["value"];
    }
}

// Get website pages
$pages = [];
$result = mysqli_query($conn, "SELECT id, title, content FROM pages ORDER BY id");

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $pages[(int)$row["id"]] = $row;
    }
}

// Select current page
$id = isset($_GET["page"]) ? (int)$_GET["page"] : 0;

if (!isset($pages[$id])) {
    $id = array_key_first($pages);
}

$current = $id !== null && isset($pages[$id])
    ? $pages[$id]
    : [
        "title" => "No pages available",
        "content" => "Website pages have not been added yet."
    ];

// Count employees
function countRows($conn, $sql) {
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        return 0;
    }

    $row = mysqli_fetch_row($result);

    return (int)($row[0] ?? 0);
}

$employees = countRows(
    $conn,
    "SELECT COUNT(*) FROM users WHERE user_type='employee'"
);

$active = countRows(
    $conn,
    "SELECT COUNT(*) FROM users WHERE user_type='employee' AND status='active'"
);

// Securely display text
function clean($text) {
    return htmlspecialchars(
        (string)($text ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

// Website information
$pageTitle = trim($current["title"]);
$pageType = strtolower($pageTitle);

$isHome = ($pageType === "home");
$isAbout = ($pageType === "about");
$isContact = ($pageType === "contact");

$siteName = trim(
    $settings["header"] ?? "Employee Management System"
);

if ($siteName === "") {
    $siteName = "Employee Management System";
}

$sidebarText = trim($settings["sidebar"] ?? "");
$footerText = trim($settings["footer"] ?? "");
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Employee Management System">

    <title>
        <?php echo clean($pageTitle); ?> |
        <?php echo clean($siteName); ?>
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="app">

    <!-- HEADER -->

    <header class="site-header">

        <a class="brand" href="index.php">
            <?php echo clean($siteName); ?>
        </a>

        <div class="header-actions">

            <a class="button outline" href="login.php">
                Login
            </a>

            <a class="button" href="register.php">
                Register
            </a>

        </div>

    </header>


    <!-- TOP NAVIGATION -->

    <nav class="top" aria-label="Main navigation">

        <?php foreach ($pages as $page): ?>

            <a
                class="<?php echo (int)$page["id"] === (int)$id ? "active" : ""; ?>"
                href="index.php?page=<?php echo (int)$page["id"]; ?>"
            >

                <?php echo clean($page["title"]); ?>

            </a>

        <?php endforeach; ?>

    </nav>


    <!-- MAIN LAYOUT -->

    <div class="body site-body">


        <!-- SIDEBAR -->

        <aside class="site-sidebar">

            <div class="sidebar-heading">
                Office Hours & Notices
            </div>

            <?php if ($sidebarText !== ""): ?>

                <p class="note">
                    <?php echo nl2br(clean($sidebarText)); ?>
                </p>

            <?php else: ?>

                <p class="note">
                    Office hours and important notices will be displayed here.
                </p>

            <?php endif; ?>

        </aside>


        <!-- MAIN CONTENT -->

        <main class="site-main">


            <?php if ($isHome): ?>


                <!-- WELCOME BANNER -->

                <section class="welcome-banner">

                    <span class="eyebrow">
                        EMPLOYEE MANAGEMENT SYSTEM
                    </span>

                    <h1>
                        Welcome to <?php echo clean($siteName); ?>
                    </h1>

                    <p>
                        <?php echo nl2br(clean($current["content"])); ?>
                    </p>

                </section>


                <!-- FEATURES SECTION -->

                <section class="features-section">

                    <div class="section-heading">

                        <span class="eyebrow">
                            WHAT THE SYSTEM OFFERS
                        </span>

                        <h2>
                            A Simpler Way to Manage Employees
                        </h2>

                        <p>
                            Tools and information that help keep employee management organized.
                        </p>

                    </div>


                    <div class="feature-grid">


                        <!-- EMPLOYEE RECORDS -->

                        <article class="feature-card">

                            <div class="feature-icon records-icon">
                                ER
                            </div>

                            <h3>
                                Employee Records
                            </h3>

                            <p>
                                Keep employee information and profile details organized in one place.
                            </p>

                        </article>


                        <!-- SECURE LOGIN -->

                        <article class="feature-card">

                            <div class="feature-icon secure-icon">
                                SL
                            </div>

                            <h3>
                                Secure Login
                            </h3>

                            <p>
                                Registered users can sign in to access the features available to their accounts.
                            </p>

                        </article>


                        <!-- ADMIN CONTROL -->

                        <article class="feature-card">

                            <div class="feature-icon admin-icon">
                                AC
                            </div>

                            <h3>
                                Admin Control
                            </h3>

                            <p>
                                Administrators can manage employee accounts and maintain website information.
                            </p>

                        </article>


                    </div>

                </section>


                <!-- EMPLOYEE STATISTICS -->

                <section class="statistics-section">

                    <div class="section-heading compact-heading">

                        <span class="eyebrow">
                            SYSTEM OVERVIEW
                        </span>

                        <h2>
                            Employee Statistics
                        </h2>

                    </div>


                    <div class="stats">


                        <!-- TOTAL EMPLOYEES -->

                        <div class="stat blue">

                            <span class="stat-label">
                                Total Employees
                            </span>

                            <b>
                                <?php echo $employees; ?>
                            </b>

                        </div>


                        <!-- ACTIVE EMPLOYEES -->

                        <div class="stat green">

                            <span class="stat-label">
                                Active Employees
                            </span>

                            <b>
                                <?php echo $active; ?>
                            </b>

                        </div>


                    </div>

                </section>


            <?php elseif ($isAbout): ?>


                <!-- ABOUT PAGE -->

                <section class="page-intro">

                    <span class="eyebrow">
                        GET TO KNOW THE SYSTEM
                    </span>

                    <h1>
                        About Us
                    </h1>

                    <p>
                        <?php echo nl2br(clean($current["content"])); ?>
                    </p>

                </section>


                <!-- ABOUT CARDS -->

                <section class="about-grid">


                    <!-- ADMINISTRATORS -->

                    <article class="info-card">

                        <div class="feature-icon admin-icon">
                            AD
                        </div>

                        <h2>
                            Administrators
                        </h2>

                        <p>
                            Administrators can manage employee accounts,
                            review and update employee records, and
                            maintain the website's public information.
                        </p>

                    </article>


                    <!-- EMPLOYEES -->

                    <article class="info-card">

                        <div class="feature-icon records-icon">
                            EM
                        </div>

                        <h2>
                            Employees
                        </h2>

                        <p>
                            Employees can sign in to their accounts
                            and view their own profile information
                            and account details.
                        </p>

                    </article>


                </section>


            <?php elseif ($isContact): ?>


                <!-- CONTACT PAGE -->

                <section class="page-intro contact-intro">

                    <span class="eyebrow">
                        WE ARE HERE TO HELP
                    </span>

                    <h1>
                        Contact Us
                    </h1>

                    <p>
                        Use the contact information below to reach the office.
                    </p>

                </section>


                <!-- CONTACT INFORMATION -->

                <section class="contact-card">

                    <h2>
                        Contact Information
                    </h2>

                    <div class="contact-details">

                        <?php echo nl2br(clean($current["content"])); ?>

                    </div>

                    <!-- <p class="contact-help">

                        The phone number, email address, office address
                        and office hours can be entered in the Contact
                        page content from the admin dashboard.

                    </p> -->

                </section>


            <?php else: ?>


                <!-- OTHER DATABASE PAGES -->

                <section class="page-intro">

                    <span class="eyebrow">
                        EMPLOYEE MANAGEMENT SYSTEM
                    </span>

                    <h1>
                        <?php echo clean($current["title"]); ?>
                    </h1>

                    <p>
                        <?php echo nl2br(clean($current["content"])); ?>
                    </p>

                </section>


            <?php endif; ?>


        </main>

    </div>


    <!-- FOOTER -->

    <footer class="site-footer">

        <?php

        echo $footerText !== ""
            ? clean($footerText)
            : clean($siteName);

        ?>

    </footer>


</div>

</body>
</html>
