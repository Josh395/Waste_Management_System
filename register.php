<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['register'])) {
    header('Location: index.php');
    exit;
}

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$phone = trim($_POST['phone'] ?? '');
$role = $_POST['role'] ?? 'citizen';
$address = trim($_POST['address'] ?? '');

if ($full_name === '' || $email === '' || $username === '' || $password === '') {
    $_SESSION['error'] = 'Please fill in all required fields.';
    header('Location: index.php#register');
    exit;
}

if (!in_array($role, ['citizen', 'collector', 'admin'])) {
    $role = 'citizen';
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
$stmt->execute([$email, $username]);
if ($stmt->fetch()) {
    $_SESSION['error'] = 'Email or username already exists.';
    header('Location: index.php#register');
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, phone, role, address) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$username, $email, $hashed, $full_name, $phone, $role, $address]);

$_SESSION['success'] = 'Registration successful! You can now login.';
header('Location: index.php#login');
exit;
