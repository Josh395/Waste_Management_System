<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_bin'])) {
    $bin_code = trim($_POST['bin_code'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 100);

    if ($bin_code !== '' && $address !== '') {
        $stmt = $pdo->prepare("INSERT INTO bins (bin_code, address, capacity) VALUES (?, ?, ?)");
        $stmt->execute([$bin_code, $address, $capacity]);
        $_SESSION['success'] = 'Bin added successfully.';
    } else {
        $_SESSION['error'] = 'Please fill in all fields.';
    }
    header('Location: bins.php');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM bins WHERE id = ?")->execute([$id]);
    $_SESSION['success'] = 'Bin deleted.';
    header('Location: bins.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_fill'])) {
    $id = (int)$_POST['bin_id'];
    $fill = max(0, min(100, (int)$_POST['fill_level']));
    $pdo->prepare("UPDATE bins SET fill_level = ? WHERE id = ?")->execute([$fill, $id]);
    $_SESSION['success'] = 'Fill level updated.';
    header('Location: bins.php');
    exit;
}

$pageTitle = 'Manage Bins';
require_once __DIR__ . '/../header.php';
$bins = getBins($pdo);
?>
<h2 class="page-title">Manage Bins</h2>

<div class="card">
    <h2>Add New Bin</h2>
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="bin_code">Bin Code</label>
                <input type="text" id="bin_code" name="bin_code" placeholder="BIN-001" required>
            </div>
            <div class="form-group">
                <label for="capacity">Capacity (kg)</label>
                <input type="number" id="capacity" name="capacity" value="100" min="1" required>
            </div>
        </div>
        <div class="form-group">
            <label for="address">Location / Address</label>
            <input type="text" id="address" name="address" placeholder="Street or area" required>
        </div>
        <button type="submit" name="add_bin" class="btn btn-primary">Add Bin</button>
    </form>
</div>

<div class="card">
    <h2>All Bins</h2>
    <?php if (count($bins) === 0): ?>
        <p style="color:#888;">No bins registered.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Location</th>
                    <th>Fill Level</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    <th>Last Emptied</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bins as $b): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($b['bin_code']) ?></strong></td>
                    <td><?= htmlspecialchars($b['address'] ?? 'N/A') ?></td>
                    <td>
                        <div style="background:#eee; border-radius:10px; overflow:hidden; width:100px; display:inline-block; vertical-align:middle;">
                            <div style="height:18px; width:<?= $b['fill_level'] ?>%; background:<?= $b['fill_level'] > 80 ? '#dc3545' : ($b['fill_level'] > 50 ? '#ffc107' : '#28a745') ?>; border-radius:10px;"></div>
                        </div>
                        <?= $b['fill_level'] ?>%
                    </td>
                    <td><?= $b['capacity'] ?> kg</td>
                    <td><span class="badge badge-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                    <td><?= $b['last_emptied_at'] ? date('M j, Y', strtotime($b['last_emptied_at'])) : '—' ?></td>
                    <td class="actions">
                        <form method="POST" class="inline-form" onsubmit="return confirm('Confirm fill level update?')">
                            <input type="hidden" name="bin_id" value="<?= $b['id'] ?>">
                            <input type="number" name="fill_level" value="<?= $b['fill_level'] ?>" min="0" max="100" style="width:55px; padding:4px 6px; font-size:0.82rem; border:1px solid #ccc; border-radius:4px;">
                            <button type="submit" name="update_fill" class="btn btn-sm btn-secondary">Set</button>
                        </form>
                        <a href="?delete=<?= $b['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this bin?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../footer.php'; ?>
