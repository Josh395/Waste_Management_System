<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
requireRole('citizen');

$pageTitle = 'Citizen Dashboard';
require_once __DIR__ . '/../header.php';

$reports = $pdo->prepare("SELECT * FROM waste_reports WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$reports->execute([$_SESSION['user_id']]);
$reports = $reports->fetchAll();

$counts = $pdo->prepare("SELECT status, COUNT(*) as cnt FROM waste_reports WHERE user_id = ? GROUP BY status");
$counts->execute([$_SESSION['user_id']]);
$counts = $counts->fetchAll();

$reportStats = ['pending' => 0, 'in_progress' => 0, 'resolved' => 0];
foreach ($counts as $c) {
    $reportStats[$c['status']] = $c['cnt'];
}
?>
<h2 class="page-title">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-number"><?= $reportStats['pending'] ?></div>
        <div class="stat-label">Pending Reports</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $reportStats['in_progress'] ?></div>
        <div class="stat-label">In Progress</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $reportStats['resolved'] ?></div>
        <div class="stat-label">Resolved</div>
    </div>
</div>

<div class="card">
    <h2>Recent Reports</h2>
    <?php if (count($reports) === 0): ?>
        <p style="color:#888;">You haven't submitted any reports yet.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $r): ?>
                <tr>
                    <td><?= ucfirst(str_replace('_', ' ', $r['report_type'])) ?></td>
                    <td><?= htmlspecialchars($r['address'] ?? 'N/A') ?></td>
                    <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst(str_replace('_', ' ', $r['status'])) ?></span></td>
                    <td><?= date('M j, Y', strtotime($r['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <div style="margin-top:15px;">
        <a href="report.php" class="btn btn-primary btn-sm">Submit New Report</a>
        <a href="my_reports.php" class="btn btn-secondary btn-sm">View All Reports</a>
    </div>
</div>
<?php require_once __DIR__ . '/../footer.php'; ?>
