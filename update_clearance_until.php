<?php
require_once __DIR__ . '/connect.php';
$userid = require_role('faculty');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $until = trim((string) ($_POST['until'] ?? ''));
    $mailing_address = trim((string) ($_POST['mailing_address'] ?? ''));

    $query = $conn->prepare('UPDATE clearance SET until = ?, mailing_address = ? WHERE id = ?');
    $query->execute([$until, $mailing_address, $userid]);
}

header('Location: production/faculty.php');
exit;
