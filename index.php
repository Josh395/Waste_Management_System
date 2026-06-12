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
        <section id="login" class="card">
            <h2>User Login</h2>
            <p>Access your account to report issues or manage tasks.</p>
            <form action="" method="POST">
                <div class="form-group">
                    <label for="login-email">Email</label>
                    <input type="email" id="login-email" name="email" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
                <p class="form-footer">Don't have an account? <a href="#register">Register here</a></p>
            </form>
        </section>

        <section id="register" class="card">
            <h2>User Registration</h2>
            <p>Create an account as a Citizen, Collector, or Admin.</p>
            <form action="" method="POST">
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
                <button type="submit" class="btn btn-primary">Register</button>
                <p class="form-footer">Already have an account? <a href="#login">Login here</a></p>
            </form>
        </section>

        <section id="report" class="card">
            <h2>Report Waste Issue</h2>
            <p>Report illegal dumping, overflowing bins, or other waste concerns.</p>
            <form action="" method="POST">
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
                <button type="submit" class="btn btn-primary">Submit Report</button>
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
