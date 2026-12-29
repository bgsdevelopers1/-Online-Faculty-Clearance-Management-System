<?php
require_once __DIR__ . '/connect.php';
start_secure_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 0;
    exit;
}

$username = trim((string) ($_POST['teacherId'] ?? ''));
$password = (string) ($_POST['TeacherPass'] ?? '');

$stmt1 = $conn->prepare('SELECT d_date FROM deadline WHERE status = 1 ORDER BY id DESC LIMIT 1');
$stmt1->execute();
$fetch = $stmt1->fetch();

$today = date('Y-m-d');
$d_date = $fetch['d_date'] ?? '';

if ($d_date === '' || $today > $d_date) {
    echo 2;
    exit;
}

if ($username === '' || $password === '') {
    echo 0;
    exit;
}

$stmt = $conn->prepare('SELECT id, password, status FROM faculty WHERE faculty_id = ? AND status = 0 LIMIT 1');
$stmt->execute([$username]);
$row = $stmt->fetch();

if ($row && verify_password_compat($password, (string) $row['password'], function (string $newHash) use ($conn, $row): void {
    $upd = $conn->prepare('UPDATE faculty SET password = ? WHERE id = ?');
    $upd->execute([$newHash, (int) $row['id']]);
})) {
    login_user('faculty', (int) $row['id']);
    echo 1;
} else {
    echo 0;
}
