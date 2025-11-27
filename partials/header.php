<?php
// header.php - shared HTML head, site header, and navigation bar
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$userName = $_SESSION['user_name'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Personal Gym Motivator</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <script defer src="assets/js/main.js"></script>
</head>
<body class="theme-dark">
<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="brand">
            <span class="brand-mark">GM</span>
            <span class="brand-text">Gym Motivator</span>
        </a>
        <!-- Primary navigation between main app pages -->
        <nav class="main-nav">
            <a href="index.php" class="nav-link <?php echo $currentPage === 'index.php' ? 'nav-link-active' : ''; ?>">Workouts</a>
            <a href="quotes.php" class="nav-link <?php echo $currentPage === 'quotes.php' ? 'nav-link-active' : ''; ?>">Quotes</a>
            <a href="meals.php" class="nav-link <?php echo $currentPage === 'meals.php' ? 'nav-link-active' : ''; ?>">Meals</a>
            <a href="favorites.php" class="nav-link <?php echo $currentPage === 'favorites.php' ? 'nav-link-active' : ''; ?>">Favorites</a>
            <a href="progress.php" class="nav-link <?php echo $currentPage === 'progress.php' ? 'nav-link-active' : ''; ?>">Progress</a>
        </nav>
        <!-- Right side: user greeting and authentication actions -->
        <div class="header-auth">
            <?php if ($userName): ?>
                <span class="user-chip">Hi, <?php echo htmlspecialchars($userName); ?></span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline">Login</a>
                <a href="register.php" class="btn btn-primary">Sign up</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main class="page-content fade-in-up">
