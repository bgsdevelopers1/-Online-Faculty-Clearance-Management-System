<?php
require_once __DIR__ . '/connect.php';
require_role('admin');

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id > 0) {
    $delete = $conn->prepare('DELETE FROM faculty WHERE id = ?');
    $delete->execute([$id]);
}

header('Location: production/admin.php');
exit;
