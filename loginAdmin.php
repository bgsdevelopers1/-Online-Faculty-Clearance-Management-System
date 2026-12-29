<?php
require_once __DIR__ . '/connect.php';
start_secure_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 0;
    exit;
}

$admin_username = trim((string) ($_POST['admin_username'] ?? ''));
$password = (string) ($_POST['adminPass'] ?? '');

if ($admin_username === '' || $password === '') {
    echo 0;
    exit;
}

$stmt = $conn->prepare('SELECT admin_id, password FROM admin WHERE admin_username = ? LIMIT 1');
$stmt->execute([$admin_username]);
$row = $stmt->fetch();

if ($row && verify_password_compat($password, (string) $row['password'], function (string $newHash) use ($conn, $row): void {
    $upd = $conn->prepare('UPDATE admin SET password = ? WHERE admin_id = ?');
    $upd->execute([$newHash, (int) $row['admin_id']]);
})) {
    login_user('admin', (int) $row['admin_id']);
    echo 1;
} else {
    echo 0;
}
