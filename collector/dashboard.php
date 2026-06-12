<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
requireRole('collector');

$pageTitle = 'Collector Dashboard';
require_once __DIR__ . '/../header.php';

$tasks = getCollectionTasks($pdo, $_SESSION['user_id']);

$stats = ['assigned' => 0, 'in_progress' => 0, 'completed' => 0, 'cancelled' => 0];
foreach ($tasks as $t) {
    $stats[$t['status']]++;
}
?>
<h2 class="page-title">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-number"><?= $stats['assigned'] ?></div>
        <div class="stat-label">Assigned</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $stats['in_progress'] ?></div>
        <div class="stat-label">In Progress</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $stats['completed'] ?></div>
        <div class="stat-label">Completed</div>
    </div>
</div>

<div class="card">
    <h2>Recent Tasks</h2>
    <?php if (count($tasks) === 0): ?>
        <p style="color:#888;">No tasks assigned yet.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Bin</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Assigned</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_slice($tasks, 0, 10) as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['bin_code'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($t['bin_address'] ?? 'N/A') ?></td>
                    <td><span class="badge badge-<?= $t['status'] ?>"><?= ucfirst(str_replace('_', ' ', $t['status'])) ?></span></td>
                    <td><?= date('M j', strtotime($t['created_at'])) ?></td>
                    <td>
                        <?php if ($t['status'] === 'assigned'): ?>
                            <a href="update_task.php?id=<?= $t['id'] ?>&status=in_progress" class="btn btn-success btn-sm">Start</a>
                        <?php elseif ($t['status'] === 'in_progress'): ?>
                            <a href="update_task.php?id=<?= $t['id'] ?>&status=completed" class="btn btn-success btn-sm">Complete</a>
                        <?php else: ?>
                            <span style="color:#888;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="margin-top:15px;">
            <a href="tasks.php" class="btn btn-primary btn-sm">View All Tasks</a>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../footer.php'; ?>
