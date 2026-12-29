<?php
require_once __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    require_role('admin');

    $facultyId = trim((string) ($_POST['facultyId'] ?? ''));
    $firstname = trim((string) ($_POST['firstname'] ?? ''));
    $middlename = trim((string) ($_POST['middlename'] ?? ''));
    $lastname = trim((string) ($_POST['lastname'] ?? ''));
    $contactnumber = trim((string) ($_POST['contactnumber'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $designation = trim((string) ($_POST['designation'] ?? 'Permanent'));
    $department = trim((string) ($_POST['department'] ?? 'COE'));
    $campus = trim((string) ($_POST['campus'] ?? 'Talisay'));
    $course = trim((string) ($_POST['course'] ?? ''));

    if ($facultyId !== '' && $firstname !== '' && $lastname !== '') {
        $chk = $conn->prepare('SELECT id FROM faculty WHERE faculty_id = ? LIMIT 1');
        $chk->execute([$facultyId]);
        if (!$chk->fetch()) {
            $defaultHash = password_hash('1234', PASSWORD_BCRYPT);
            $add = $conn->prepare(
                'INSERT INTO faculty (faculty_id, faculty_Fname, faculty_Mname, faculty_Lname, Contact_num, Email, Designation, Department, password, Campus, course_program, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,0)'
            );
            $add->execute([$facultyId, $firstname, $middlename, $lastname, $contactnumber, $email, $designation, $department, $defaultHash, $campus, $course]);

            $newId = (int) $conn->lastInsertId();
            if ($newId > 0) {
                $conn->batch([
                    ['sql' => 'INSERT INTO clearance (id) VALUES (?)', 'params' => [$newId]],
                    ['sql' => 'INSERT INTO pds_personal_information (id) VALUES (?)', 'params' => [$newId]],
                    ['sql' => 'INSERT INTO pds_family_background (id) VALUES (?)', 'params' => [$newId]],
                    ['sql' => 'INSERT INTO pds_educational_background (id) VALUES (?)', 'params' => [$newId]],
                    ['sql' => 'INSERT INTO pds_civil_service (id) VALUES (?)', 'params' => [$newId]],
                    ['sql' => 'INSERT INTO pds_work_experience (id) VALUES (?)', 'params' => [$newId]],
                    ['sql' => 'INSERT INTO pds_voluntary_work (id) VALUES (?)', 'params' => [$newId]],
                    ['sql' => 'INSERT INTO pds_training_program (id) VALUES (?)', 'params' => [$newId]],
                    ['sql' => 'INSERT INTO pds_other_info (id) VALUES (?)', 'params' => [$newId]],
                ]);
            }
        }
    }

    $redirect = $_SERVER['PHP_SELF'] ?? 'production/admin1.php';
    header('Location: ' . basename($redirect));
    exit;
}
