<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
requireRole('collector');

$pageTitle = 'My Tasks';
require_once __DIR__ . '/../header.php';

$filter = $_GET['filter'] ?? 'all';
$statusParam = null;
if (in_array($filter, ['assigned', 'in_progress', 'completed'])) {
    $statusParam = $filter;
}
$tasks = getCollectionTasks($pdo, $_SESSION['user_id'], $statusParam);
?>
<h2 class="page-title">My Collection Tasks</h2>

<div class="card">
    <div style="margin-bottom:15px;">
        <a href="tasks.php?filter=all" class="btn btn-sm <?= $filter==='all' ? 'btn-primary' : 'btn-secondary' ?>">All</a>
        <a href="tasks.php?filter=assigned" class="btn btn-sm <?= $filter==='assigned' ? 'btn-primary' : 'btn-secondary' ?>">Assigned</a>
        <a href="tasks.php?filter=in_progress" class="btn btn-sm <?= $filter==='in_progress' ? 'btn-primary' : 'btn-secondary' ?>">In Progress</a>
        <a href="tasks.php?filter=completed" class="btn btn-sm <?= $filter==='completed' ? 'btn-primary' : 'btn-secondary' ?>">Completed</a>
    </div>

    <?php if (count($tasks) === 0): ?>
        <p style="color:#888;">No tasks found.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Bin Code</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Assigned By</th>
                    <th>Notes</th>
                    <th>Assigned On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['bin_code'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($t['bin_address'] ?? 'N/A') ?></td>
                    <td><span class="badge badge-<?= $t['status'] ?>"><?= ucfirst(str_replace('_', ' ', $t['status'])) ?></span></td>
                    <td><?= htmlspecialchars($t['assigned_by_name'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($t['notes'] ?? '—') ?></td>
                    <td><?= date('M j, Y', strtotime($t['created_at'])) ?></td>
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
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../footer.php'; ?>
