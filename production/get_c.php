<?php
require_once dirname(__DIR__) . '/connect.php';
$id = require_role('faculty', true);

$stmt = $conn->prepare('SELECT child_name, child_birthday FROM pds_family_background WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$row = $stmt->fetch();

header('Content-Type: application/json; charset=UTF-8');
echo json_encode([
    'cn' => $row['child_name'] ?? '',
    'cbd' => $row['child_birthday'] ?? '',
]);
