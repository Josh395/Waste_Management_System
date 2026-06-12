<?php
require_once 'config.php';

echo "<pre>Seeding database...\n\n";

// 1. Admin user (password: admin123)
$adminPass = password_hash('admin123', PASSWORD_DEFAULT);
$pdo->prepare("INSERT IGNORE INTO users (username, email, password, full_name, phone, role, address) VALUES (?, ?, ?, ?, ?, ?, ?)")
    ->execute(['admin', 'admin@waste.com', $adminPass, 'System Admin', '0712345678', 'admin', 'City Hall']);
echo "Admin: admin@waste.com / admin123\n";

// 2. Collectors
$collectors = [
    ['collector1', 'collector1@waste.com', 'Collector One', '0711111111'],
    ['collector2', 'collector2@waste.com', 'Collector Two', '0722222222'],
];
foreach ($collectors as $c) {
    $p = password_hash('collector123', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT IGNORE INTO users (username, email, password, full_name, phone, role, address) VALUES (?, ?, ?, ?, ?, ?, ?)")
        ->execute([$c[0], $c[1], $p, $c[2], $c[3], 'collector', 'Depot']);
    echo "Collector: {$c[1]} / collector123\n";
}

// 3. Citizens
$citizens = [
    ['citizen1', 'citizen1@test.com', 'Citizen One', '0733333333'],
    ['citizen2', 'citizen2@test.com', 'Citizen Two', '0744444444'],
];
foreach ($citizens as $c) {
    $p = password_hash('citizen123', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT IGNORE INTO users (username, email, password, full_name, phone, role, address) VALUES (?, ?, ?, ?, ?, ?, ?)")
        ->execute([$c[0], $c[1], $p, $c[2], $c[3], 'citizen', 'Residential Area']);
    echo "Citizen: {$c[1]} / citizen123\n";
}

// 4. Bins
$binData = [
    ['BIN-A01', 'Main Street, Near Market', 80, 120],
    ['BIN-A02', 'Park Avenue, Entrance', 45, 100],
    ['BIN-A03', 'School Road, Bus Stop', 95, 100],
    ['BIN-A04', 'Hospital Complex, Rear', 30, 150],
    ['BIN-A05', 'Railway Station, Platform 1', 60, 120],
    ['BIN-A06', 'Lake View Gardens', 10, 100],
];
foreach ($binData as $b) {
    $pdo->prepare("INSERT IGNORE INTO bins (bin_code, address, fill_level, capacity, status) VALUES (?, ?, ?, ?, 'active')")
        ->execute([$b[0], $b[1], $b[2], $b[3]]);
    echo "Bin: {$b[0]}\n";
}

// 5. Sample reports from citizen 3
$stmt = $pdo->query("SELECT id FROM users WHERE role='citizen' LIMIT 1");
$cid = $stmt->fetchColumn();

$reports = [
    ['full_bin', 'Main Street Junction', 'The bin at the junction has been full for 3 days.', 'pending'],
    ['illegal_dumping', 'Park Avenue Back Alley', 'Someone dumped construction waste behind the shops.', 'in_progress'],
    ['overflowing', 'School Road Bus Stop', 'Bin is overflowing and garbage is scattered around.', 'resolved'],
];
foreach ($reports as $r) {
    $pdo->prepare("INSERT INTO waste_reports (user_id, report_type, address, description, status) VALUES (?, ?, ?, ?, ?)")
        ->execute([$cid, $r[0], $r[1], $r[2], $r[3]]);
    echo "Report: {$r[0]}\n";
}

// 6. Sample collection tasks
$stmt = $pdo->query("SELECT id FROM users WHERE role='collector' LIMIT 1");
$colId = $stmt->fetchColumn();
$stmt = $pdo->query("SELECT id FROM users WHERE role='admin' LIMIT 1");
$adminId = $stmt->fetchColumn();
$stmt = $pdo->query("SELECT id FROM bins LIMIT 3");
$bins = $stmt->fetchAll();

$taskStatuses = ['assigned', 'in_progress', 'completed'];
foreach ($bins as $i => $bin) {
    $pdo->prepare("INSERT INTO collection_tasks (bin_id, collector_id, assigned_by, status, notes) VALUES (?, ?, ?, ?, ?)")
        ->execute([$bin['id'], $colId, $adminId, $taskStatuses[$i], "Task " . ($i + 1)]);
    echo "Collection task: bin #{$bin['id']} -> collector #{$colId}\n";
}

echo "\nDone! You can now login with any of the accounts above.</pre>";
