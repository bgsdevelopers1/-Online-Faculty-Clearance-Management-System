<?php
require_once __DIR__ . '/connect.php';

$session_id = require_role('faculty');
$userid = $session_id;

$stmt = $conn->prepare('SELECT * FROM faculty WHERE id = ?');
$stmt->execute([$session_id]);
$row = $stmt->fetch();

if (!$row || (int) $row['status'] !== 0) {
    logout_user();
    app_redirect_to_login();
}

$name = trim($row['faculty_Fname'] . ' ' . $row['faculty_Mname'] . ' ' . $row['faculty_Lname']);
$designation = (string) $row['Designation'];
$pic = (string) $row['faculty_picture'];
$pic_src = faculty_avatar_src($pic, '../');
