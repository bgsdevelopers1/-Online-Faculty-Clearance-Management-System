<?php
require_once __DIR__ . '/connect.php';
$faculty_id = require_role('faculty', true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['read'])) {
    $message_id = (int) ($_POST['message_id'] ?? 0);
    if ($message_id > 0) {
        $query = $conn->prepare('UPDATE message SET message_status = 1 WHERE message_id = ? AND id = ?');
        $query->execute([$message_id, $faculty_id]);
        echo 1;
        exit;
    }
}
echo 0;
