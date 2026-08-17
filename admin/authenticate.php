<?php

require_once __DIR__ . '/../config/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header('Location: login.php?error=1');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id, name, username, password, role, status
     FROM admins
     WHERE username = ?
     LIMIT 1'
);

$stmt->execute([$username]);

$admin = $stmt->fetch();

if (
    !$admin ||
    $admin['status'] !== 'active' ||
    !password_verify($password, $admin['password'])
) {
    header('Location: login.php?error=1');
    exit;
}

session_regenerate_id(true);

$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_name'] = $admin['name'];
$_SESSION['admin_role'] = $admin['role'];

header('Location: dash.php');
exit;