<?php
require_once dirname(__DIR__) . '/connect.php';
require_role('admin', true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 0;
    exit;
}

$d = trim((string) ($_POST['d_date'] ?? ''));
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) {
    echo 0;
    exit;
}

$conn->batch([
    ['sql' => 'UPDATE deadline SET status = 0 WHERE status = 1'],
    ['sql' => 'INSERT INTO deadline (d_date, status) VALUES (?, 1)', 'params' => [$d]],
]);

echo 1;
