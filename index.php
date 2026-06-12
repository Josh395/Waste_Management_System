<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

if (isLoggedIn()) {
    $role = $_SESSION['user_role'];
    header("Location: $role/dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        header('Location: login.php');
        exit;
    } elseif (isset($_POST['register'])) {
        header('Location: register.php');
        exit;
    } elseif (isset($_POST['report'])) {
        $_SESSION['report_data'] = $_POST;
        header('Location: login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waste Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Waste Management System</h1>
            <p class="tagline">Clean City, Green City</p>
        </div>
    </header>

    <main class="container">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <section id="login" class="card">
            <h2>User Login</h2>
            <p>Access your account to report issues or manage tasks.</p>
            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="login-email">Email</label>
                    <input type="email" id="login-email" name="email" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary">Login</button>
                <p class="form-footer">Don't have an account? <a href="#register">Register here</a></p>
            </form>
        </section>

        <section id="register" class="card">
            <h2>User Registration</h2>
            <p>Create an account as a Citizen, Collector, or Admin.</p>
            <form method="POST" action="register.php">
                <div class="form-group">
                    <label for="reg-name">Full Name</label>
                    <input type="text" id="reg-name" name="full_name" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label for="reg-email">Email</label>
                    <input type="email" id="reg-email" name="email" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label for="reg-username">Username</label>
                    <input type="text" id="reg-username" name="username" placeholder="johndoe" required>
                </div>
                <div class="form-group">
                    <label for="reg-password">Password</label>
                    <input type="password" id="reg-password" name="password" placeholder="Create a strong password" required>
                </div>
                <div class="form-group">
                    <label for="reg-phone">Phone</label>
                    <input type="tel" id="reg-phone" name="phone" placeholder="+1234567890">
                </div>
                <div class="form-group">
                    <label for="reg-role">Role</label>
                    <select id="reg-role" name="role" required>
                        <option value="citizen">Citizen</option>
                        <option value="collector">Collector</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="reg-address">Address</label>
                    <textarea id="reg-address" name="address" rows="2" placeholder="Your residential address"></textarea>
                </div>
                <button type="submit" name="register" class="btn btn-primary">Register</button>
                <p class="form-footer">Already have an account? <a href="#login">Login here</a></p>
            </form>
        </section>

        <section id="report" class="card">
            <h2>Report Waste Issue</h2>
            <p>Report illegal dumping, overflowing bins, or other waste concerns.</p>
            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="report-type">Issue Type</label>
                    <select id="report-type" name="report_type" required>
                        <option value="full_bin">Full Bin</option>
                        <option value="overflowing">Overflowing</option>
                        <option value="illegal_dumping">Illegal Dumping</option>
                        <option value="damaged_bin">Damaged Bin</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="report-location">Location</label>
                    <input type="text" id="report-location" name="address" placeholder="Nearest landmark or street address" required>
                </div>
                <div class="form-group">
                    <label for="report-desc">Description</label>
                    <textarea id="report-desc" name="description" rows="4" placeholder="Describe the issue in detail..." required></textarea>
                </div>
                <button type="submit" name="report" class="btn btn-primary">Submit Report</button>
                <p class="form-footer"><small>You'll need to login or register first.</small></p>
            </form>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Waste Management System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
