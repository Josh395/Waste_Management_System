<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
requireRole('admin');

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../header.php';

$stats = getStats($pdo);
?>
<h2 class="page-title">Admin Dashboard</h2>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-number"><?= $stats['users'] ?></div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $stats['citizens'] ?></div>
        <div class="stat-label">Citizens</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $stats['collectors'] ?></div>
        <div class="stat-label">Collectors</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $stats['admins'] ?></div>
        <div class="stat-label">Admins</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $stats['bins'] ?></div>
        <div class="stat-label">Total Bins</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= number_format($stats['avg_fill'], 0) ?>%</div>
        <div class="stat-label">Avg Fill Level</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $stats['reports_pending'] ?></div>
        <div class="stat-label">Pending Reports</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $stats['tasks_pending'] ?></div>
        <div class="stat-label">Active Tasks</div>
    </div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">
        <a href="bins.php" class="btn btn-primary btn-sm">Manage Bins</a>
        <a href="users.php" class="btn btn-primary btn-sm">Manage Users</a>
        <a href="reports.php" class="btn btn-primary btn-sm">Manage Reports</a>
        <a href="tasks.php" class="btn btn-primary btn-sm">Assign Tasks</a>
    </div>
</div>
<?php require_once __DIR__ . '/../footer.php'; ?>
