<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
requireRole('citizen');

$pageTitle = 'My Reports';
require_once __DIR__ . '/../header.php';

$stmt = $pdo->prepare("SELECT * FROM waste_reports WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$reports = $stmt->fetchAll();
?>
<h2 class="page-title">My Reports</h2>

<div class="card">
    <?php if (count($reports) === 0): ?>
        <p style="color:#888;">You haven't submitted any reports yet.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $r): ?>
                <tr>
                    <td><?= $r['id'] ?></td>
                    <td><?= ucfirst(str_replace('_', ' ', $r['report_type'])) ?></td>
                    <td><?= htmlspecialchars($r['address'] ?? 'N/A') ?></td>
                    <td><?= date('M j, Y g:i A', strtotime($r['created_at'])) ?></td>
                    <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst(str_replace('_', ' ', $r['status'])) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <div style="margin-top:15px;">
        <a href="report.php" class="btn btn-primary btn-sm">Submit New Report</a>
    </div>
</div>
<?php require_once __DIR__ . '/../footer.php'; ?>
