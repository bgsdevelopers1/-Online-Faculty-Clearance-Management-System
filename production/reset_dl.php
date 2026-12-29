<?php
require_once dirname(__DIR__) . '/connect.php';
require_role('admin', true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 0;
    exit;
}

$stmt = $conn->prepare('UPDATE deadline SET status = 0 WHERE status = 1');
$stmt->execute();

echo 1;
