<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
requireRole('collector');

$id = (int)($_GET['id'] ?? 0);
$newStatus = $_GET['status'] ?? '';

if (!in_array($newStatus, ['in_progress', 'completed'])) {
    $_SESSION['error'] = 'Invalid status transition.';
    header('Location: tasks.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM collection_tasks WHERE id = ? AND collector_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$task = $stmt->fetch();

if (!$task) {
    $_SESSION['error'] = 'Task not found.';
    header('Location: tasks.php');
    exit;
}

$validTransitions = ['assigned' => 'in_progress', 'in_progress' => 'completed'];
if (!isset($validTransitions[$task['status']]) || $validTransitions[$task['status']] !== $newStatus) {
    $_SESSION['error'] = 'Invalid status transition.';
    header('Location: tasks.php');
    exit;
}

if ($newStatus === 'completed') {
    $stmt = $pdo->prepare("UPDATE collection_tasks SET status = ?, completed_at = NOW() WHERE id = ?");
    $stmt->execute([$newStatus, $id]);

    $stmt = $pdo->prepare("UPDATE bins SET fill_level = 0, last_emptied_at = NOW() WHERE id = ?");
    $stmt->execute([$task['bin_id']]);
} else {
    $stmt = $pdo->prepare("UPDATE collection_tasks SET status = ? WHERE id = ?");
    $stmt->execute([$newStatus, $id]);
}

$_SESSION['success'] = 'Task updated successfully.';
header('Location: tasks.php');
exit;
