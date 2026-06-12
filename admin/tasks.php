<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign'])) {
    $bin_id = (int)($_POST['bin_id'] ?? 0);
    $collector_id = (int)($_POST['collector_id'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');

    if ($bin_id > 0 && $collector_id > 0) {
        $stmt = $pdo->prepare("INSERT INTO collection_tasks (bin_id, collector_id, assigned_by, notes, status) VALUES (?, ?, ?, ?, 'assigned')");
        $stmt->execute([$bin_id, $collector_id, $_SESSION['user_id'], $notes]);
        $_SESSION['success'] = 'Task assigned successfully.';
    } else {
        $_SESSION['error'] = 'Please select a bin and a collector.';
    }
    header('Location: tasks.php');
    exit;
}

if (isset($_GET['cancel'])) {
    $id = (int)$_GET['cancel'];
    $pdo->prepare("UPDATE collection_tasks SET status = 'cancelled' WHERE id = ? AND status != 'completed'")->execute([$id]);
    $_SESSION['success'] = 'Task cancelled.';
    header('Location: tasks.php');
    exit;
}

$pageTitle = 'Assign Tasks';
require_once __DIR__ . '/../header.php';

$collectors = $pdo->query("SELECT id, full_name FROM users WHERE role = 'collector' ORDER BY full_name")->fetchAll();
$bins = $pdo->query("SELECT id, bin_code, address FROM bins WHERE status = 'active' ORDER BY bin_code")->fetchAll();
$tasks = getCollectionTasks($pdo);
?>
<h2 class="page-title">Assign Collection Tasks</h2>

<div class="card">
    <h2>Assign New Task</h2>
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="bin_id">Select Bin</label>
                <select id="bin_id" name="bin_id" required>
                    <option value="">— Choose Bin —</option>
                    <?php foreach ($bins as $b): ?>
                        <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['bin_code']) ?> — <?= htmlspecialchars($b['address'] ?? '') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="collector_id">Assign To</label>
                <select id="collector_id" name="collector_id" required>
                    <option value="">— Choose Collector —</option>
                    <?php foreach ($collectors as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="notes">Notes (optional)</label>
            <textarea id="notes" name="notes" rows="2" placeholder="Any special instructions"></textarea>
        </div>
        <button type="submit" name="assign" class="btn btn-primary">Assign Task</button>
    </form>
</div>

<div class="card">
    <h2>All Tasks</h2>
    <?php if (count($tasks) === 0): ?>
        <p style="color:#888;">No tasks created yet.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Bin</th>
                    <th>Collector</th>
                    <th>Status</th>
                    <th>Notes</th>
                    <th>Assigned By</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['bin_code'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($t['collector_name'] ?? 'N/A') ?></td>
                    <td><span class="badge badge-<?= $t['status'] ?>"><?= ucfirst(str_replace('_', ' ', $t['status'])) ?></span></td>
                    <td><?= htmlspecialchars($t['notes'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($t['assigned_by_name'] ?? 'N/A') ?></td>
                    <td><?= date('M j, Y', strtotime($t['created_at'])) ?></td>
                    <td>
                        <?php if (!in_array($t['status'], ['completed', 'cancelled'])): ?>
                            <a href="?cancel=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this task?')">Cancel</a>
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
