<?php
require_once __DIR__ . '/connect.php';

$session_id = require_role('designee');

$stmt = $conn->prepare('SELECT designee_id, designee_name, username FROM designee WHERE designee_id = ?');
$stmt->execute([$session_id]);
$row = $stmt->fetch();

if (!$row) {
    logout_user();
    app_redirect_to_login();
}

$name_designee = (string) $row['designee_name'];
