<?php
require_once __DIR__ . '/connect.php';
$userid = require_role('faculty');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $req_id = (int) ($_POST['req_id'] ?? 0);
    if ($req_id > 0 && isset($_FILES['file'])) {
        $reqStmt = $conn->prepare('SELECT designee_id FROM requirement WHERE req_id = ? LIMIT 1');
        $reqStmt->execute([$req_id]);
        $reqRow = $reqStmt->fetch();

        if ($reqRow) {
            $designee_id = (int) $reqRow['designee_id'];
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'csv'];
            $savedName = handle_safe_upload($_FILES['file'], $allowed, __DIR__ . '/requirements', 5242880, false);
            if ($savedName !== null) {
                $sql1 = $conn->prepare('INSERT INTO requirementstatus (id, req_id, designee_id, file, status) VALUES (?, ?, ?, ?, 0)');
                $sql1->execute([$userid, $req_id, $designee_id, $savedName]);
            }
        }
    }
}

header('Location: production/faculty_passrequirements.php');
exit;
