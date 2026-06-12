<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Waste Management System' ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container header-flex">
            <div>
                <h1>Waste Management System</h1>
                <p class="tagline">Clean City, Green City</p>
            </div>
            <nav>
                <?php if (isLoggedIn()): ?>
                    <span class="nav-user"><?= htmlspecialchars($_SESSION['user_name']) ?> (<?= ucfirst($_SESSION['user_role']) ?>)</span>
                    <a href="logout.php" class="nav-link">Logout</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if (isLoggedIn()): ?>
    <div class="nav-bar">
        <div class="container">
            <?php if ($_SESSION['user_role'] === 'admin'): ?>
                <a href="admin/dashboard.php">Dashboard</a>
                <a href="admin/bins.php">Bins</a>
                <a href="admin/users.php">Users</a>
                <a href="admin/reports.php">Reports</a>
                <a href="admin/tasks.php">Tasks</a>
            <?php elseif ($_SESSION['user_role'] === 'collector'): ?>
                <a href="collector/dashboard.php">Dashboard</a>
                <a href="collector/tasks.php">My Tasks</a>
            <?php elseif ($_SESSION['user_role'] === 'citizen'): ?>
                <a href="citizen/dashboard.php">Dashboard</a>
                <a href="citizen/report.php">Report Issue</a>
                <a href="citizen/my_reports.php">My Reports</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <main class="container">
<?php
// Show flash messages
if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif;
if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>
