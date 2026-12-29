<?php
require_once __DIR__ . '/connect.php';
$user_id = require_role('designee');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    $approvalColumns = [
        1 => 'is_accountant_approval',
        2 => 'is_supply_approval',
        3 => 'is_director_ppf_approval',
        4 => 'is_facfed_approval',
        5 => 'is_cooperative_approval',
        6 => 'is_librarian_approval',
        7 => 'is_registrar_approval',
        8 => 'is_area_approval',
        9 => 'is_dean_approval',
        10 => 'is_executive_approval',
        11 => 'is_hrm_approval',
        12 => 'is_cao_approval',
        13 => 'is_vp_admin_approval',
        14 => 'is_vp_academic_approval',
        15 => 'is_head_approval',
    ];

    $col = $approvalColumns[$user_id] ?? 'is_area_approval';

    if ($id > 0) {
        $query = $conn->prepare("UPDATE clearance SET {$col} = 1 WHERE id = ?");
        $query->execute([$id]);

        if ($user_id === 15) {
            $sql = $conn->prepare('INSERT OR IGNORE INTO cleared_teacher (id) VALUES (?)');
            $sql->execute([$id]);
        }
    }
}

header('Location: production/designee.php');
exit;
