<?php
require_once __DIR__ . '/connect.php';

$session_id = require_role('admin');

$stmt = $conn->prepare('SELECT admin_id, admin_username, depr FROM admin WHERE admin_id = ?');
$stmt->execute([$session_id]);
$row = $stmt->fetch();

if (!$row) {
    logout_user();
    app_redirect_to_login();
}

$a_sess_id = (int) $row['admin_id'];
$name = (string) $row['admin_username'];
