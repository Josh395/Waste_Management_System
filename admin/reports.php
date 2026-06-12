<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
requireRole('admin');

if (isset($_GET['update_status'])) {
    $id = (int)$_GET['update_status'];
    $status = $_GET['status'] ?? '';
    if (in_array($status, ['in_progress', 'resolved'])) {
        $pdo->prepare("UPDATE waste_reports SET status = ? WHERE id = ?")->execute([$status, $id]);
        $_SESSION['success'] = 'Report status updated.';
    }
    header('Location: reports.php');
    exit;
}

$pageTitle = 'Manage Reports';
require_once __DIR__ . '/../header.php';

$filterStatus = $_GET['filter'] ?? null;
if ($filterStatus && !in_array($filterStatus, ['pending', 'in_progress', 'resolved'])) {
    $filterStatus = null;
}
$reports = getReports($pdo, $filterStatus);
?>
<h2 class="page-title">Manage Reports</h2>

<div class="card">
    <div style="margin-bottom:15px;">
        <a href="reports.php" class="btn btn-sm <?= !$filterStatus ? 'btn-primary' : 'btn-secondary' ?>">All</a>
        <a href="reports.php?filter=pending" class="btn btn-sm <?= $filterStatus==='pending' ? 'btn-primary' : 'btn-secondary' ?>">Pending</a>
        <a href="reports.php?filter=in_progress" class="btn btn-sm <?= $filterStatus==='in_progress' ? 'btn-primary' : 'btn-secondary' ?>">In Progress</a>
        <a href="reports.php?filter=resolved" class="btn btn-sm <?= $filterStatus==='resolved' ? 'btn-primary' : 'btn-secondary' ?>">Resolved</a>
    </div>

    <?php if (count($reports) === 0): ?>
        <p style="color:#888;">No reports found.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Citizen</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $r): ?>
                <tr>
                    <td><?= $r['id'] ?></td>
                    <td><?= htmlspecialchars($r['user_name'] ?? 'Unknown') ?></td>
                    <td><?= ucfirst(str_replace('_', ' ', $r['report_type'])) ?></td>
                    <td><?= htmlspecialchars($r['address'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars(substr($r['description'], 0, 60)) ?><?= strlen($r['description']) > 60 ? '...' : '' ?></td>
                    <td><?= date('M j, Y', strtotime($r['created_at'])) ?></td>
                    <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst(str_replace('_', ' ', $r['status'])) ?></span></td>
                    <td class="actions">
                        <?php if ($r['status'] === 'pending'): ?>
                            <a href="?update_status=<?= $r['id'] ?>&status=in_progress" class="btn btn-sm btn-primary">Approve</a>
                        <?php elseif ($r['status'] === 'in_progress'): ?>
                            <a href="?update_status=<?= $r['id'] ?>&status=resolved" class="btn btn-sm btn-success">Resolve</a>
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
