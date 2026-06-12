<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
requireRole('citizen');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_type = $_POST['report_type'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($report_type === '' || $address === '' || $description === '') {
        $_SESSION['error'] = 'Please fill in all fields.';
        header('Location: report.php');
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO waste_reports (user_id, report_type, address, description, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->execute([$_SESSION['user_id'], $report_type, $address, $description]);
    $_SESSION['success'] = 'Your report has been submitted successfully.';
    header('Location: dashboard.php');
    exit;
}

$pageTitle = 'Report Waste Issue';
require_once __DIR__ . '/../header.php';
?>
<h2 class="page-title">Report a Waste Issue</h2>

<div class="card">
    <form method="POST">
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
            <label for="address">Location</label>
            <input type="text" id="address" name="address" placeholder="Street address or landmark" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" placeholder="Describe the issue in detail..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Report</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once __DIR__ . '/../footer.php'; ?>
