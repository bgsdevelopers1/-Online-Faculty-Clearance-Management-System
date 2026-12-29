<?php
require_once __DIR__ . '/connect.php';
$designee_id = require_role('designee');

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id > 0) {
    $delete = $conn->prepare('DELETE FROM requirementstatus WHERE reqstat_id = ? AND designee_id = ?');
    $delete->execute([$id, $designee_id]);
}

header('Location: production/designee.php');
exit;
