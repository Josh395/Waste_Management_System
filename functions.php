<?php
require_once 'config.php';

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

function requireRole(string $role): void {
    requireLogin();
    if ($_SESSION['user_role'] !== $role) {
        header('Location: ' . $_SESSION['user_role'] . '/dashboard.php');
        exit;
    }
}

function getUserById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function getBins(PDO $pdo): array {
    return $pdo->query("SELECT * FROM bins ORDER BY created_at DESC")->fetchAll();
}

function getBinById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM bins WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function getReports(PDO $pdo, ?string $status = null): array {
    $sql = "SELECT wr.*, u.full_name AS user_name, b.bin_code
            FROM waste_reports wr
            LEFT JOIN users u ON wr.user_id = u.id
            LEFT JOIN bins b ON wr.bin_id = b.id";
    if ($status) {
        $sql .= " WHERE wr.status = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$status]);
    } else {
        $stmt = $pdo->query($sql);
    }
    return $stmt->fetchAll();
}

function getCollectionTasks(PDO $pdo, ?int $collectorId = null, ?string $status = null): array {
    $sql = "SELECT ct.*, b.bin_code, b.address AS bin_address,
                   u.full_name AS collector_name, a.full_name AS assigned_by_name
            FROM collection_tasks ct
            LEFT JOIN bins b ON ct.bin_id = b.id
            LEFT JOIN users u ON ct.collector_id = u.id
            LEFT JOIN users a ON ct.assigned_by = a.id";
    $conditions = [];
    $params = [];
    if ($collectorId) {
        $conditions[] = "ct.collector_id = ?";
        $params[] = $collectorId;
    }
    if ($status) {
        $conditions[] = "ct.status = ?";
        $params[] = $status;
    }
    if ($conditions) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }
    $sql .= " ORDER BY ct.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getStats(PDO $pdo): array {
    $stats = [];
    $stats['users'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $stats['citizens'] = $pdo->query("SELECT COUNT(*) FROM users WHERE role='citizen'")->fetchColumn();
    $stats['collectors'] = $pdo->query("SELECT COUNT(*) FROM users WHERE role='collector'")->fetchColumn();
    $stats['admins'] = $pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
    $stats['bins'] = $pdo->query("SELECT COUNT(*) FROM bins")->fetchColumn();
    $stats['active_bins'] = $pdo->query("SELECT COUNT(*) FROM bins WHERE status='active'")->fetchColumn();
    $stats['avg_fill'] = $pdo->query("SELECT COALESCE(AVG(fill_level),0) FROM bins")->fetchColumn();
    $stats['reports_pending'] = $pdo->query("SELECT COUNT(*) FROM waste_reports WHERE status='pending'")->fetchColumn();
    $stats['reports_total'] = $pdo->query("SELECT COUNT(*) FROM waste_reports")->fetchColumn();
    $stats['tasks_pending'] = $pdo->query("SELECT COUNT(*) FROM collection_tasks WHERE status!='completed'")->fetchColumn();
    $stats['tasks_completed'] = $pdo->query("SELECT COUNT(*) FROM collection_tasks WHERE status='completed'")->fetchColumn();
    return $stats;
}
