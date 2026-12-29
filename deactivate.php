<?php
require_once __DIR__ . '/connect.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['haydi'] ?? 0);
    if ($id > 0) {
        $query = $conn->prepare('UPDATE faculty SET status = 1 WHERE id = ?');
        $query->execute([$id]);
    }
}

header('Location: production/admin1.php');
exit;
