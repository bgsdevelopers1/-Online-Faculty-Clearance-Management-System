<?php
require_once __DIR__ . '/connect.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_username = trim((string) ($_POST['admin_username'] ?? ''));
    $admin_password = (string) ($_POST['admin_password'] ?? '1234');
    if ($admin_password === '') {
        $admin_password = '1234';
    }

    if ($admin_username !== '') {
        $chk = $conn->prepare('SELECT admin_id FROM admin WHERE admin_username = ? LIMIT 1');
        $chk->execute([$admin_username]);
        if (!$chk->fetch()) {
            $hash = password_hash($admin_password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare('INSERT INTO admin (admin_username, password, depr) VALUES (?, ?, 0)');
            $stmt->execute([$admin_username, $hash]);
        }
    }
}

header('Location: production/admin1.php');
exit;
