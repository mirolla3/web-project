<?php
require_once __DIR__ . "/functions.php";
$current_page = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TechAcademy offers practical computer science and programming courses.">
    <title><?= isset($page_title) ? e($page_title) . " | " : "" ?>TechAcademy</title>
    <link rel="stylesheet" href="../styles/style.css"> 
    <?php if (!empty($page_css)): ?>
    <link rel="stylesheet" href="../styles/<?= e($page_css) ?>"><?php endif; ?>
</head>
<body>
<header class="site-header">
    <a class="brand" href="home.php">Tech<span>Academy</span></a>
    <button class="menu-toggle" id="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
    <nav class="site-nav" id="site-nav" aria-label="Main navigation">
        <a href="home.php" class="<?= $current_page === "home.php" ? "active" : "" ?>">Home</a>
        <a href="courses.php" class="<?= $current_page === "courses.php" ? "active" : "" ?>">Courses</a>
        <a href="about.php" class="<?= $current_page === "about.php" ? "active" : "" ?>">About</a>
        <a href="contact.php" class="<?= $current_page === "contact.php" ? "active" : "" ?>">Contact</a>
        <?php if (is_logged_in()): ?>
            <span class="nav-user">Hi, <?= e($_SESSION["student_name"] ?? "Student") ?></span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="<?= $current_page === "login.php" ? "active" : "" ?>">Login</a>
            <a class="nav-signup" href="signup.php">Sign Up</a>
        <?php endif; ?>
    </nav>
</header>
<main class="page-shell">
<?php show_flash(); ?>