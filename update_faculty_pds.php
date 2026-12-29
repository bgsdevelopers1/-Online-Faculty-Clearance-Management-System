<?php
require_once __DIR__ . '/connect.php';
$user_id = require_role('faculty');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: production/faculty_pds.php');
    exit;
}

$surname = trim((string) ($_POST['surname'] ?? ''));
$firstname = trim((string) ($_POST['firstname'] ?? ''));
$middlename = trim((string) ($_POST['middlename'] ?? ''));
$name_extension = trim((string) ($_POST['name_extension'] ?? ''));
$birthday = trim((string) ($_POST['birthday'] ?? ''));
$place_of_birth = trim((string) ($_POST['place_of_birth'] ?? ''));
$sex = trim((string) ($_POST['sex'] ?? ''));
$civil_status = (int) ($_POST['civil_status'] ?? 0);
$other_civil_status = trim((string) ($_POST['other_civil_status'] ?? ''));
$citizenship = trim((string) ($_POST['citizenship'] ?? ''));
$height = trim((string) ($_POST['height'] ?? ''));
$weight = trim((string) ($_POST['weight'] ?? ''));
$blood_type = trim((string) ($_POST['blood_type'] ?? ''));
$gsis_id_no = trim((string) ($_POST['gsis_id_no'] ?? ''));
$pagibig_id_no = trim((string) ($_POST['pagibig_id_no'] ?? ''));
$philhealth_no = trim((string) ($_POST['philhealth_no'] ?? ''));
$sss_no = trim((string) ($_POST['sss_no'] ?? ''));
$residential_address = trim((string) ($_POST['residential_address'] ?? ''));
$residential_zipcode = trim((string) ($_POST['residential_zipcode'] ?? ''));
$residential_tel_no = trim((string) ($_POST['residential_tel_no'] ?? ''));
$permanent_address = trim((string) ($_POST['permanent_address'] ?? ''));
$permanent_zipcode = trim((string) ($_POST['permanent_zipcode'] ?? ''));
$permanent_tel_no = trim((string) ($_POST['permanent_tel_no'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$cellphone_no = trim((string) ($_POST['cellphone_no'] ?? ''));
$agency_employee_no = trim((string) ($_POST['agency_employee_no'] ?? ''));
$tin_no = trim((string) ($_POST['tin_no'] ?? ''));

$spouse_surname = trim((string) ($_POST['spouse_surname'] ?? ''));
$spouse_firstname = trim((string) ($_POST['spouse_firstname'] ?? ''));
$spouse_middlename = trim((string) ($_POST['spouse_middlename'] ?? ''));
$spouse_occupation = trim((string) ($_POST['spouse_occupation'] ?? ''));
$spouse_employer_name = trim((string) ($_POST['spouse_employer_name'] ?? ''));
$spouse_business_address = trim((string) ($_POST['spouse_business_address'] ?? ''));
$spouse_tel_no = trim((string) ($_POST['spouse_tel_no'] ?? ''));
$father_surname = trim((string) ($_POST['father_surname'] ?? ''));
$father_firstname = trim((string) ($_POST['father_firstname'] ?? ''));
$father_middlename = trim((string) ($_POST['father_middlename'] ?? ''));
$mother_surname = trim((string) ($_POST['mother_surname'] ?? ''));
$mother_firstname = trim((string) ($_POST['mother_firstname'] ?? ''));
$mother_middlename = trim((string) ($_POST['mother_middlename'] ?? ''));

$rawChildNames = $_POST['child_name'] ?? [];
$rawChildBirthdays = $_POST['child_birthday'] ?? [];
$child_name = is_array($rawChildNames) ? implode('///', array_map('trim', $rawChildNames)) : trim((string) $rawChildNames);
$child_birthday = is_array($rawChildBirthdays) ? implode('///', array_map('trim', $rawChildBirthdays)) : trim((string) $rawChildBirthdays);

$educational_name_of_school = trim((string) ($_POST['elementary_name_school'] ?? ''));
$educational_degree_course = trim((string) ($_POST['elementary_degree_course'] ?? ''));
$educational_year_graduated = trim((string) ($_POST['elementary_year_graduated'] ?? ''));
$educational_highest_grade = trim((string) ($_POST['elementary_highest_grade'] ?? ''));
$educational_date_from = trim((string) ($_POST['elementary_date_attendance_from'] ?? ''));
$educational_date_to = trim((string) ($_POST['elementary_date_attendance_to'] ?? ''));
$educational_scholarship = trim((string) ($_POST['elementary_scholarship'] ?? ''));

$secondary_name = trim((string) ($_POST['secondary_name_school'] ?? ''));
$secondary_degree = trim((string) ($_POST['secondary_degree_course'] ?? ''));
$secondary_year = trim((string) ($_POST['secondary_year_graduated'] ?? ''));
$secondary_highest = trim((string) ($_POST['secondary_highest_grade'] ?? ''));
$secondary_date_form = trim((string) ($_POST['secondary_date_attendance_from'] ?? ''));
$secondary_date_to = trim((string) ($_POST['secondary_date_attendance_to'] ?? ''));
$secondary_scholarship = trim((string) ($_POST['secondary_scholarship'] ?? ''));

$vocational_name = trim((string) ($_POST['vocational_name_school'] ?? ''));
$vocational_degree = trim((string) ($_POST['vocational_degree_course'] ?? ''));
$vocational_year = trim((string) ($_POST['vocational_year_graduated'] ?? ''));
$vocational_highest = trim((string) ($_POST['vocational_highest_grade'] ?? ''));
$vocational_date_form = trim((string) ($_POST['vocational_date_attendance_from'] ?? ''));
$vocational_date_to = trim((string) ($_POST['vocational_date_attendance_to'] ?? ''));
$vocational_scholarship = trim((string) ($_POST['vocational_scholarship'] ?? ''));

$college_name = trim((string) ($_POST['college_name_school'] ?? ''));
$college_degree = trim((string) ($_POST['college_degree_course'] ?? ''));
$college_year = trim((string) ($_POST['college_year_graduated'] ?? ''));
$college_highest = trim((string) ($_POST['college_highest_grade'] ?? ''));
$college_date_form = trim((string) ($_POST['college_date_attendance_from'] ?? ''));
$college_date_to = trim((string) ($_POST['college_date_attendance_to'] ?? ''));
$college_scholarship = trim((string) ($_POST['college_name_child'] ?? ''));

$graduate_name = trim((string) ($_POST['graduated_name_school'] ?? ''));
$graduate_degree = trim((string) ($_POST['graduated_degree_course'] ?? ''));
$graduate_year = trim((string) ($_POST['graduated_year_graduated'] ?? ''));
$graduate_highest = trim((string) ($_POST['graduated_highest_grade'] ?? ''));
$graduate_date_from = trim((string) ($_POST['graduated_date_attendance_from'] ?? ''));
$graduate_date_to = trim((string) ($_POST['graduated_date_attendance_to'] ?? ''));
$graduate_scholarship = trim((string) ($_POST['graduated_scholarship'] ?? ''));

$civil_career_service = trim((string) ($_POST['civil_career_service'] ?? ''));
$civil_rating = trim((string) ($_POST['civil_rating'] ?? ''));
$civil_date_of_examination = trim((string) ($_POST['civil_date_of_examination'] ?? ''));
$civil_place_of_examination = trim((string) ($_POST['civil_place_of_examination'] ?? ''));
$civil_license_number = trim((string) ($_POST['civil_license_number'] ?? ''));
$civil_date_of_release = trim((string) ($_POST['civil_date_of_release'] ?? ''));

$work_date_from = trim((string) ($_POST['work_date_from'] ?? ''));
$work_date_to = trim((string) ($_POST['work_date_to'] ?? ''));
$work_position_title = trim((string) ($_POST['work_position_title'] ?? ''));
$work_department = trim((string) ($_POST['work_department'] ?? ''));
$work_monthly_salary = trim((string) ($_POST['work_monthly_salary'] ?? ''));
$work_salary_grade = trim((string) ($_POST['work_salary_grade'] ?? ''));
$work_status_of_appointment = trim((string) ($_POST['work_status_of_appointment'] ?? ''));
$work_govt_service = trim((string) ($_POST['work_govt_service'] ?? ''));

$voluntary_name_and_address = trim((string) ($_POST['voluntary_name_and_address'] ?? ''));
$voluntary_date_from = trim((string) ($_POST['voluntary_date_from'] ?? ''));
$voluntary_date_to = trim((string) ($_POST['voluntary_date_to'] ?? ''));
$voluntary_number_of_hours = trim((string) ($_POST['voluntary_number_of_hours'] ?? ''));
$voluntary_position = trim((string) ($_POST['voluntary_position'] ?? ''));

$training_title = trim((string) ($_POST['training_title'] ?? ''));
$training_date_from = trim((string) ($_POST['training_date_from'] ?? ''));
$training_date_to = trim((string) ($_POST['training_date_to'] ?? ''));
$training_number_of_hours = trim((string) ($_POST['training_number_of_hours'] ?? ''));
$training_conducted = trim((string) ($_POST['training_conducted'] ?? ''));

$other_special_skill = trim((string) ($_POST['other_special_skill'] ?? ''));
$other_non_academic = trim((string) ($_POST['other_non_academic'] ?? ''));
$other_membership = trim((string) ($_POST['other_membership'] ?? ''));
$other_36_a = ((int) ($_POST['other_36_a'] ?? 0)) === 1 ? 1 : 0;
$other_36_a_yes = trim((string) ($_POST['other_36_a_yes'] ?? ''));
$other_36_b = ((int) ($_POST['other_36_b'] ?? 0)) === 1 ? 1 : 0;
$other_36_b_yes = trim((string) ($_POST['other_36_b_yes'] ?? ''));
$other_37_a = ((int) ($_POST['other_37_a'] ?? 0)) === 1 ? 1 : 0;
$other_37_a_yes = trim((string) ($_POST['other_37_a_yes'] ?? ''));
$other_37_b = ((int) ($_POST['other_37_b'] ?? 0)) === 1 ? 1 : 0;
$other_37_b_yes = trim((string) ($_POST['other_37_b_yes'] ?? ''));
$other_number_38 = ((int) ($_POST['other_number_38'] ?? 0)) === 1 ? 1 : 0;
$other_number_38_yes = trim((string) ($_POST['other_number_38_yes'] ?? ''));
$other_number_39 = ((int) ($_POST['other_number_39'] ?? 0)) === 1 ? 1 : 0;
$other_number_39_yes = trim((string) ($_POST['other_number_39_yes'] ?? ''));
$other_number_40 = ((int) ($_POST['other_number_40'] ?? 0)) === 1 ? 1 : 0;
$other_number_40_yes = trim((string) ($_POST['other_number_40_yes'] ?? ''));
$other_41_a = ((int) ($_POST['other_41_a'] ?? 0)) === 1 ? 1 : 0;
$other_41_a_yes = trim((string) ($_POST['other_41_a_yes'] ?? ''));
$other_41_b = ((int) ($_POST['other_41_b'] ?? 0)) === 1 ? 1 : 0;
$other_41_b_yes = trim((string) ($_POST['other_41_b_yes'] ?? ''));
$other_41_c = ((int) ($_POST['other_41_c'] ?? 0)) === 1 ? 1 : 0;
$other_41_c_yes = trim((string) ($_POST['other_41_c_yes'] ?? ''));
$references_name = trim((string) ($_POST['references_name'] ?? ''));
$references_address = trim((string) ($_POST['references_address'] ?? ''));
$references_tel_no = trim((string) ($_POST['references_tel_no'] ?? ''));

$conn->batch([
    [
        'sql' => 'UPDATE pds_personal_information SET surname = ?, firstname = ?, middlename = ?, name_extension = ?, birthday = ?, place_of_birth = ?, sex = ?, civil_status = ?, other_civil_status = ?, citizenship = ?, height = ?, weight = ?, blood_type = ?, gsis_id_no = ?, pagibig_id_no = ?, philhealth_no = ?, sss_no = ?, residential_address = ?, residential_zipcode = ?, residential_tel_no = ?, permanent_address = ?, permanent_zipcode = ?, permanent_tel_no = ?, email_address = ?, cellphone_no = ?, agency_employee_no = ?, tin_no = ? WHERE id = ?',
        'params' => [$surname, $firstname, $middlename, $name_extension, $birthday, $place_of_birth, $sex, $civil_status, $other_civil_status, $citizenship, $height, $weight, $blood_type, $gsis_id_no, $pagibig_id_no, $philhealth_no, $sss_no, $residential_address, $residential_zipcode, $residential_tel_no, $permanent_address, $permanent_zipcode, $permanent_tel_no, $email, $cellphone_no, $agency_employee_no, $tin_no, $user_id],
    ],
    [
        'sql' => 'UPDATE pds_family_background SET spouse_surname = ?, spouse_firstname = ?, spouse_middlename = ?, spouse_occupation = ?, spouse_employer_name = ?, spouse_business_address = ?, spouse_tel_no = ?, father_surname = ?, father_firstname = ?, father_middlename = ?, mother_surname = ?, mother_firstname = ?, mother_middlename = ?, child_name = ?, child_birthday = ? WHERE id = ?',
        'params' => [$spouse_surname, $spouse_firstname, $spouse_middlename, $spouse_occupation, $spouse_employer_name, $spouse_business_address, $spouse_tel_no, $father_surname, $father_firstname, $father_middlename, $mother_surname, $mother_firstname, $mother_middlename, $child_name, $child_birthday, $user_id],
    ],
    [
        'sql' => 'UPDATE pds_educational_background SET educational_name_of_school = ?, educational_degree_course = ?, educational_year_graduated = ?, educational_highest_grade = ?, educational_date_from = ?, educational_date_to = ?, educational_scholarship = ?, secondary_name = ?, secondary_degree = ?, secondary_year = ?, secondary_highest = ?, secondary_date_form = ?, secondary_date_to = ?, secondary_scholarship = ?, vocational_name = ?, vocational_degree = ?, vocational_year = ?, vocational_highest = ?, vocational_date_form = ?, vocational_date_to = ?, vocational_scholarship = ?, college_name = ?, college_degree = ?, college_year = ?, college_highest = ?, college_date_form = ?, college_date_to = ?, college_scholarship = ?, graduate_name = ?, graduate_degree = ?, graduate_year = ?, graduate_highest = ?, graduate_date_from = ?, graduate_date_to = ?, graduate_scholarship = ? WHERE id = ?',
        'params' => [$educational_name_of_school, $educational_degree_course, $educational_year_graduated, $educational_highest_grade, $educational_date_from, $educational_date_to, $educational_scholarship, $secondary_name, $secondary_degree, $secondary_year, $secondary_highest, $secondary_date_form, $secondary_date_to, $secondary_scholarship, $vocational_name, $vocational_degree, $vocational_year, $vocational_highest, $vocational_date_form, $vocational_date_to, $vocational_scholarship, $college_name, $college_degree, $college_year, $college_highest, $college_date_form, $college_date_to, $college_scholarship, $graduate_name, $graduate_degree, $graduate_year, $graduate_highest, $graduate_date_from, $graduate_date_to, $graduate_scholarship, $user_id],
    ],
    [
        'sql' => 'UPDATE pds_civil_service SET career_service = ?, rating = ?, date_of_examination = ?, place_of_examination = ?, license_number = ?, license_date_of_release = ? WHERE id = ?',
        'params' => [$civil_career_service, $civil_rating, $civil_date_of_examination, $civil_place_of_examination, $civil_license_number, $civil_date_of_release, $user_id],
    ],
    [
        'sql' => 'UPDATE pds_work_experience SET work_experience_from = ?, work_experience_to = ?, position_title = ?, department = ?, monthly_salary = ?, salary_grade = ?, status_of_appointment = ?, govt_service = ? WHERE id = ?',
        'params' => [$work_date_from, $work_date_to, $work_position_title, $work_department, $work_monthly_salary, $work_salary_grade, $work_status_of_appointment, $work_govt_service, $user_id],
    ],
    [
        'sql' => 'UPDATE pds_voluntary_work SET name_and_address = ?, voluntary_work_from = ?, voluntary_work_to = ?, number_of_hours = ?, position = ? WHERE id = ?',
        'params' => [$voluntary_name_and_address, $voluntary_date_from, $voluntary_date_to, $voluntary_number_of_hours, $voluntary_position, $user_id],
    ],
    [
        'sql' => 'UPDATE pds_training_program SET title_of_seminar = ?, training_date_from = ?, training_date_to = ?, training_number_of_hours = ?, conducted_by = ? WHERE id = ?',
        'params' => [$training_title, $training_date_from, $training_date_to, $training_number_of_hours, $training_conducted, $user_id],
    ],
    [
        'sql' => 'UPDATE pds_other_info SET other_special_skill = ?, other_non_academic = ?, other_membership = ?, "36_a" = ?, "36_a_yes" = ?, "36_b" = ?, "36_b_yes" = ?, "37_a" = ?, "37_a_yes" = ?, "37_b" = ?, "37_b_yes" = ?, number_38 = ?, number_38_yes = ?, number_39 = ?, number_39_yes = ?, number_40 = ?, number_40_yes = ?, "41_a" = ?, "41_a_yes" = ?, "41_b" = ?, "41_b_yes" = ?, "41_c" = ?, "41_c_yes" = ?, references_name = ?, references_address = ?, references_tel_no = ? WHERE id = ?',
        'params' => [$other_special_skill, $other_non_academic, $other_membership, $other_36_a, $other_36_a_yes, $other_36_b, $other_36_b_yes, $other_37_a, $other_37_a_yes, $other_37_b, $other_37_b_yes, $other_number_38, $other_number_38_yes, $other_number_39, $other_number_39_yes, $other_number_40, $other_number_40_yes, $other_41_a, $other_41_a_yes, $other_41_b, $other_41_b_yes, $other_41_c, $other_41_c_yes, $references_name, $references_address, $references_tel_no, $user_id],
    ],
]);

header('Location: production/faculty_pds.php');
exit;
