<?php
require_once __DIR__ . '/connect.php';
$designee_id = require_role('designee');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($id > 0 && $message !== '') {
        $stmt = $conn->prepare('INSERT INTO message (designee_id, id, message_content, message_status) VALUES (?, ?, ?, 0)');
        $stmt->execute([$designee_id, $id, $message]);
    }
}

header('Location: production/designee.php');
exit;
