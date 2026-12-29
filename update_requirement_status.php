<?php
require_once __DIR__ . '/connect.php';
$user_id = require_role('designee');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reqstat_id = (int) ($_POST['reqstat_id'] ?? 0);
    $faculty_id = (int) ($_POST['haydi'] ?? 0);

    if ($reqstat_id > 0) {
        $query = $conn->prepare('UPDATE requirementstatus SET status = 1 WHERE reqstat_id = ? AND designee_id = ?');
        $query->execute([$reqstat_id, $user_id]);
    } elseif ($faculty_id > 0) {
        $query = $conn->prepare('UPDATE requirementstatus SET status = 1 WHERE id = ? AND designee_id = ?');
        $query->execute([$faculty_id, $user_id]);
    }
}

header('Location: production/designee.php');
exit;
