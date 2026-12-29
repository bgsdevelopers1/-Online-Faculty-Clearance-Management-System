<?php
require_once __DIR__ . '/connect.php';
start_secure_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 0;
    exit;
}

$username = trim((string) ($_POST['deptName'] ?? ''));
$password = (string) ($_POST['deptPass'] ?? '');

if ($username === '' || $password === '') {
    echo 0;
    exit;
}

$stmt = $conn->prepare('SELECT designee_id, password FROM designee WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$row = $stmt->fetch();

if ($row && verify_password_compat($password, (string) $row['password'], function (string $newHash) use ($conn, $row): void {
    $upd = $conn->prepare('UPDATE designee SET password = ? WHERE designee_id = ?');
    $upd->execute([$newHash, (int) $row['designee_id']]);
})) {
    login_user('designee', (int) $row['designee_id']);
    echo 1;
} else {
    echo 0;
}
