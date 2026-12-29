<?php
require_once __DIR__ . '/connect.php';
$id = require_role('faculty', true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 0;
    exit;
}

$oldPass = (string) ($_POST['old_pass'] ?? '');
$newPass = (string) ($_POST['password'] ?? '');

if ($oldPass === '' || $newPass === '') {
    echo 0;
    exit;
}

$stmt = $conn->prepare('SELECT password FROM faculty WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row || !verify_password_compat($oldPass, (string) $row['password'])) {
    echo 'wrong_old';
    exit;
}

$hash = password_hash($newPass, PASSWORD_BCRYPT);
$upd = $conn->prepare('UPDATE faculty SET password = ? WHERE id = ?');
$upd->execute([$hash, $id]);

echo $upd->rowCount() > 0 ? 1 : 0;
