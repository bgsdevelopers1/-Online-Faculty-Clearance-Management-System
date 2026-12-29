<?php
require_once __DIR__ . '/connect.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $facultyId = trim((string) ($_POST['facultyId'] ?? ''));
    $firstname = trim((string) ($_POST['firstname'] ?? ''));
    $middlename = trim((string) ($_POST['middlename'] ?? ''));
    $lastname = trim((string) ($_POST['lastname'] ?? ''));
    $contactnumber = trim((string) ($_POST['contactnumber'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $designation = trim((string) ($_POST['designation'] ?? ''));
    $department = trim((string) ($_POST['department'] ?? ''));
    $campus = trim((string) ($_POST['campus'] ?? ''));
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0 && $facultyId !== '' && $firstname !== '' && $lastname !== '') {
        $query = $conn->prepare(
            'UPDATE faculty SET faculty_id = ?, faculty_Fname = ?, faculty_Mname = ?, faculty_Lname = ?, Contact_num = ?, Email = ?, Designation = ?, Department = ?, Campus = ? WHERE id = ?'
        );
        $query->execute([$facultyId, $firstname, $middlename, $lastname, $contactnumber, $email, $designation, $department, $campus, $id]);
    }
}

header('Location: production/admin.php');
exit;
