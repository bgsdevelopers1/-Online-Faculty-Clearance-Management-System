<?php
require_once dirname(__DIR__) . '/connect.php';
require_once dirname(__DIR__) . '/addteacher.php';
require_once dirname(__DIR__) . '/session_admin.php';
require_once dirname(__DIR__) . '/includes/pds_helper.php';

$a = (int) ($_POST['haydi'] ?? $_GET['id'] ?? 0);
$fetch = [];
$facRow = null;

if ($a > 0) {
    $bundle = fetch_faculty_pds_bundle($conn, $a, true);
    if ($bundle !== null) {
        $fetch = [$bundle];
    }

    $facStmt = $conn->prepare('SELECT * FROM faculty WHERE id = ? LIMIT 1');
    $facStmt->execute([$a]);
    $facRow = $facStmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Carlos Hilado Memorial State College</title>
	<link href="../vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="../vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<link href="../vendors/nprogress/nprogress.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" media="print" href="print.css" />
	<link href="../build/css/custom.min.css" rel="stylesheet">
	<link rel="icon" href="../images/green-chmsc-official-logo.png">
</head>
<body class="nav-md">
	<div class="container body">
		<div class="main_container">
			<div class="col-md-3 left_col menu_fixed">
				<div class="left_col scroll-view">
					<div class="navbar nav_title" style="border: 0;">
						<a href="admin1.php" class="site_title"><i class="fa fa-heart"></i> <span>CHMSC</span></a>
					</div>
					<div class="clearfix"></div>
					<div class="profile">
						<div class="profile_pic">
							<img src="../img/sample.png" alt="..." class="img-circle profile_img">
						</div>
						<div class="profile_info">
							<span>Welcome,</span>
							<h2><?php echo e($name); ?></h2>
						</div>
					</div>
					<br />
					<?php include __DIR__ . '/admin_sidebar.php'; ?>
				</div>
			</div>

			<div class="top_nav">
				<div class="nav_menu">
					<nav>
						<div class="nav toggle">
							<a id="menu_toggle"><i class="fa fa-bars"></i></a>
						</div>
						<ul class="nav navbar-nav navbar-right">
							<li class="">
								<a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
									<img src="../img/sample.png" alt=""><?php echo e($name); ?>
									<span class="fa fa-angle-down"></span>
								</a>
								<ul class="dropdown-menu dropdown-usermenu pull-right">
									<li><a href="javascript:;" data-toggle="modal" data-target="#change_pass">Change password</a></li>
									<li><a href="end_session.php"><i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
								</ul>
							</li>
						</ul>
					</nav>
				</div>
			</div>

			<div class="right_col" role="main">
				<div class="">
					<div class="page-title">
						<div class="title_left">
							<h3><a href="admin1.php"><i class="fa fa-arrow-left"></i> Back</a></h3>
						</div>
					</div>
					<div class="clearfix"></div>
					<?php include __DIR__ . '/c_p_modal.php'; ?>
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="x_panel">
							<div class="x_title">
								<div class="row">
									<div class="col-md-12">
										<ul class="nav nav-pills">
											<li class="active"><a data-toggle="pill" href="#pds">Personal Data Sheet</a></li>
											<li><a data-toggle="pill" href="#clearance">Clearance Status</a></li>
										</ul>
									</div>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="x_content col-md-12">
								<?php if (empty($fetch) || !$facRow) { ?>
									<div class="alert alert-warning">Faculty record not found. Please select a faculty member from the list.</div>
								<?php } else {
									$facFullName = trim($facRow['faculty_Fname'] . ' ' . $facRow['faculty_Mname'] . ' ' . $facRow['faculty_Lname']);
									$facDesignation = (string) $facRow['Designation'];
									foreach ($fetch as $value) {
										$csCode = (int) ($value['civil_status'] ?? 0);
										$csLabels = [1 => 'Single', 2 => 'Married', 3 => 'Annulled', 4 => 'Widowed', 5 => 'Separated'];
										$csText = $csLabels[$csCode] ?? (string) ($value['other_civil_status'] ?? '');
										$childNames = array_filter(explode('///', (string) ($value['child_name'] ?? '')), fn($v) => $v !== '');
										$childBdays = explode('///', (string) ($value['child_birthday'] ?? ''));
										?>
									<div class="container-fluid" style="border: 2px solid">
										<div class="tab-content">
											<div id="pds" class="tab-pane fade in active">
												<div class="row">
													<div class="col-md-3"><small>CS FORM 212 (Revised 2005)</small></div>
													<div class="col-md-12"><center><h2><strong>PERSONAL DATA SHEET</strong></h2></center></div>
													<table class="table table-bordered" style="margin-bottom: 0%;">
														<thead>
															<tr><td colspan="4"><h5><strong>I. Personal Information</strong></h5></td></tr>
														</thead>
														<tbody>
															<tr><td width="15%">2. Surname</td><td colspan="3"><?php echo e($value['surname']); ?></td></tr>
															<tr><td>First Name</td><td colspan="3"><?php echo e($value['firstname']); ?></td></tr>
															<tr>
																<td>Middle Name</td><td width="30%"><?php echo e($value['middlename']); ?></td>
																<td width="17%">3. Name Extension</td><td><?php echo e($value['name_extension']); ?></td>
															</tr>
															<tr>
																<td>4. Date of Birth</td><td><?php echo e($value['birthday']); ?></td>
																<td rowspan="2">16. Residential Address</td><td rowspan="2"><?php echo e($value['residential_address']); ?></td>
															</tr>
															<tr><td>5. Place of Birth</td><td><?php echo e($value['place_of_birth']); ?></td></tr>
															<tr>
																<td>6. Sex</td><td><?php echo e($value['sex']); ?></td>
																<td><div class="pull-right">Zip Code</div></td><td><?php echo e($value['residential_zipcode']); ?></td>
															</tr>
															<tr>
																<td>7. Civil Status</td><td><?php echo e($csText); ?></td>
																<td>17. Telephone No.</td><td><?php echo e($value['residential_tel_no']); ?></td>
															</tr>
															<tr>
																<td>8. Citizenship</td><td><?php echo e($value['citizenship']); ?></td>
																<td rowspan="2">18. Permanent Address</td><td rowspan="2"><?php echo e($value['permanent_address']); ?></td>
															</tr>
															<tr><td>9. Height</td><td><?php echo e($value['height']); ?> m</td></tr>
															<tr>
																<td>10. Weight</td><td><?php echo e($value['weight']); ?> kg</td>
																<td><div class="pull-right">Zip Code</div></td><td><?php echo e($value['permanent_zipcode']); ?></td>
															</tr>
															<tr>
																<td>11. Blood Type</td><td>Type <?php echo e($value['blood_type']); ?></td>
																<td>19. Telephone No.</td><td><?php echo e($value['permanent_tel_no']); ?></td>
															</tr>
															<tr>
																<td>12. GSIS ID NO.</td><td><?php echo e($value['gsis_id_no']); ?></td>
																<td>20. Email Address</td><td><?php echo e($value['email_address']); ?></td>
															</tr>
															<tr>
																<td>13. PAG-IBIG ID NO.</td><td><?php echo e($value['pagibig_id_no']); ?></td>
																<td>21. Cellphone No.</td><td><?php echo e($value['cellphone_no']); ?></td>
															</tr>
															<tr>
																<td>14. PHILHEALTH NO.</td><td><?php echo e($value['philhealth_no']); ?></td>
																<td>22. Agency Employee No.</td><td><?php echo e($value['agency_employee_no']); ?></td>
															</tr>
															<tr>
																<td>15. SSS No.</td><td><?php echo e($value['sss_no']); ?></td>
																<td>23. TIN</td><td><?php echo e($value['tin_no']); ?></td>
															</tr>
														</tbody>
													</table>

													<table class="table table-bordered" style="margin-bottom: 0%;">
														<thead>
															<tr><td colspan="4"><h5><strong>II. Family Background</strong></h5></td></tr>
														</thead>
														<tbody>
															<tr>
																<td width="15%">24. Spouse's Surname</td><td width="30%"><?php echo e($value['spouse_surname']); ?></td>
																<td>25. Name of Child</td><td>Date of Birth</td>
															</tr>
															<tr>
																<td><div class="pull-right">Firstname</div></td><td><?php echo e($value['spouse_firstname']); ?></td>
																<td><?php echo e($childNames[0] ?? ''); ?></td><td><?php echo e($childBdays[0] ?? ''); ?></td>
															</tr>
															<tr>
																<td><div class="pull-right">Middlename</div></td><td><?php echo e($value['spouse_middlename']); ?></td>
																<td><?php echo e($childNames[1] ?? ''); ?></td><td><?php echo e($childBdays[1] ?? ''); ?></td>
															</tr>
															<tr>
																<td>Occupation</td><td><?php echo e($value['spouse_occupation']); ?></td>
																<td><?php echo e($childNames[2] ?? ''); ?></td><td><?php echo e($childBdays[2] ?? ''); ?></td>
															</tr>
															<tr>
																<td>Employer/Bus. Name</td><td><?php echo e($value['spouse_employer_name']); ?></td>
																<td><?php echo e($childNames[3] ?? ''); ?></td><td><?php echo e($childBdays[3] ?? ''); ?></td>
															</tr>
															<tr>
																<td>Business Address</td><td><?php echo e($value['spouse_business_address']); ?></td>
																<td><?php echo e($childNames[4] ?? ''); ?></td><td><?php echo e($childBdays[4] ?? ''); ?></td>
															</tr>
															<tr><td>Telephone No.</td><td><?php echo e($value['spouse_tel_no']); ?></td><td></td><td></td></tr>
															<tr><td>26. Father Surname</td><td><?php echo e($value['father_surname']); ?></td><td></td><td></td></tr>
															<tr><td><div class="pull-right">Firstname</div></td><td><?php echo e($value['father_firstname']); ?></td><td></td><td></td></tr>
															<tr><td><div class="pull-right">Middlename</div></td><td><?php echo e($value['father_middlename']); ?></td><td></td><td></td></tr>
															<tr><td colspan="2">27. Mother's Maiden Name</td><td></td><td></td></tr>
															<tr><td><div class="pull-right">Surname</div></td><td><?php echo e($value['mother_surname']); ?></td><td></td><td></td></tr>
															<tr><td><div class="pull-right">Firstname</div></td><td><?php echo e($value['mother_firstname']); ?></td><td></td><td></td></tr>
															<tr><td><div class="pull-right">Middlename</div></td><td><?php echo e($value['mother_middlename']); ?></td><td></td><td></td></tr>
														</tbody>
													</table>

													<table class="table table-bordered" style="margin-bottom: 0%;">
														<thead>
															<tr><td colspan="8"><h5><strong>III. Educational Background</strong></h5></td></tr>
															<tr>
																<td rowspan="2">28. Level</td><td rowspan="2">Name of School</td><td rowspan="2">Degree Course</td>
																<td rowspan="2">Year Graduated</td><td rowspan="2">Highest Grade/Level/Units Earned</td>
																<td colspan="2">Inclusive Dates of Attendance</td><td rowspan="2">Scholarship/Academic Honors Received</td>
															</tr>
															<tr><td>From</td><td>To</td></tr>
														</thead>
														<tbody>
															<tr>
																<td>Elementary</td>
																<td><?php echo e($value['educational_name_of_school'] ?? ''); ?></td>
																<td><?php echo e($value['educational_degree_course'] ?? ''); ?></td>
																<td><?php echo e($value['educational_year_graduated'] ?? ''); ?></td>
																<td><?php echo e($value['educational_highest_grade'] ?? ''); ?></td>
																<td><?php echo e($value['educational_date_from'] ?? ''); ?></td>
																<td><?php echo e($value['educational_date_to'] ?? ''); ?></td>
																<td><?php echo e($value['educational_scholarship'] ?? ''); ?></td>
															</tr>
															<tr>
																<td>Secondary</td>
																<td><?php echo e($value['secondary_name'] ?? ''); ?></td>
																<td><?php echo e($value['secondary_degree'] ?? ''); ?></td>
																<td><?php echo e($value['secondary_year'] ?? ''); ?></td>
																<td><?php echo e($value['secondary_highest'] ?? ''); ?></td>
																<td><?php echo e($value['secondary_date_form'] ?? ''); ?></td>
																<td><?php echo e($value['secondary_date_to'] ?? ''); ?></td>
																<td><?php echo e($value['secondary_scholarship'] ?? ''); ?></td>
															</tr>
															<tr>
																<td>Vocational / Trade course</td>
																<td><?php echo e($value['vocational_name'] ?? ''); ?></td>
																<td><?php echo e($value['vocational_degree'] ?? ''); ?></td>
																<td><?php echo e($value['vocational_year'] ?? ''); ?></td>
																<td><?php echo e($value['vocational_highest'] ?? ''); ?></td>
																<td><?php echo e($value['vocational_date_form'] ?? ''); ?></td>
																<td><?php echo e($value['vocational_date_to'] ?? ''); ?></td>
																<td><?php echo e($value['vocational_scholarship'] ?? ''); ?></td>
															</tr>
															<tr>
																<td>College</td>
																<td><?php echo e($value['college_name'] ?? ''); ?></td>
																<td><?php echo e($value['college_degree'] ?? ''); ?></td>
																<td><?php echo e($value['college_year'] ?? ''); ?></td>
																<td><?php echo e($value['college_highest'] ?? ''); ?></td>
																<td><?php echo e($value['college_date_form'] ?? ''); ?></td>
																<td><?php echo e($value['college_date_to'] ?? ''); ?></td>
																<td><?php echo e($value['college_scholarship'] ?? ''); ?></td>
															</tr>
															<tr>
																<td>Graduate Studies</td>
																<td><?php echo e($value['graduate_name'] ?? ''); ?></td>
																<td><?php echo e($value['graduate_degree'] ?? ''); ?></td>
																<td><?php echo e($value['graduate_year'] ?? ''); ?></td>
																<td><?php echo e($value['graduate_highest'] ?? ''); ?></td>
																<td><?php echo e($value['graduate_date_from'] ?? ''); ?></td>
																<td><?php echo e($value['graduate_date_to'] ?? ''); ?></td>
																<td><?php echo e($value['graduate_scholarship'] ?? ''); ?></td>
															</tr>
														</tbody>
													</table>

													<table class="table table-bordered" style="margin-bottom: 0%;">
														<thead>
															<tr><td colspan="6"><h5><strong>IV. Civil Service Eligibility</strong></h5></td></tr>
															<tr>
																<td rowspan="2">29. Career Service / RA 1080</td><td rowspan="2">Rating</td>
																<td rowspan="2">Date of Examination</td><td rowspan="2">Place of Examination</td>
																<td colspan="2">License</td>
															</tr>
															<tr><td>Number</td><td>Date of Release</td></tr>
														</thead>
														<tbody>
															<tr>
																<td><?php echo e($value['career_service']); ?></td><td><?php echo e($value['rating']); ?></td>
																<td><?php echo e($value['date_of_examination']); ?></td><td><?php echo e($value['place_of_examination']); ?></td>
																<td><?php echo e($value['license_number']); ?></td><td><?php echo e($value['license_date_of_release']); ?></td>
															</tr>
														</tbody>
													</table>

													<table class="table table-bordered" style="margin-bottom: 0%;">
														<thead>
															<tr><td colspan="8"><h5><strong>V. Work Experience</strong></h5></td></tr>
															<tr>
																<td colspan="2">30. Inclusive Dates</td><td rowspan="2">Position Title</td><td rowspan="2">Department/Agency</td>
																<td rowspan="2">Monthly Salary</td><td rowspan="2">Salary Grade</td><td rowspan="2">Status of Appointment</td><td rowspan="2">Gov't Service</td>
															</tr>
															<tr><td>From</td><td>To</td></tr>
														</thead>
														<tbody>
															<tr>
																<td><?php echo e($value['work_experience_from']); ?></td><td><?php echo e($value['work_experience_to']); ?></td>
																<td><?php echo e($value['position_title']); ?></td><td><?php echo e($value['department']); ?></td>
																<td><?php echo e($value['monthly_salary']); ?></td><td><?php echo e($value['salary_grade']); ?></td>
																<td><?php echo e($value['status_of_appointment']); ?></td><td><?php echo e($value['govt_service']); ?></td>
															</tr>
														</tbody>
													</table>

													<table class="table table-bordered" style="margin-bottom: 0%;">
														<thead>
															<tr><td colspan="5"><h5><strong>VI. Voluntary Work</strong></h5></td></tr>
															<tr><td rowspan="2">31. Name &amp; Address of Organization</td><td colspan="2">Inclusive Dates</td><td rowspan="2">Hours</td><td rowspan="2">Position</td></tr>
															<tr><td>From</td><td>To</td></tr>
														</thead>
														<tbody>
															<tr>
																<td><?php echo e($value['name_and_address']); ?></td><td><?php echo e($value['voluntary_work_from']); ?></td>
																<td><?php echo e($value['voluntary_work_to']); ?></td><td><?php echo e($value['number_of_hours']); ?></td>
																<td><?php echo e($value['position']); ?></td>
															</tr>
														</tbody>
													</table>

													<table class="table table-bordered" style="margin-bottom: 0%;">
														<thead>
															<tr><td colspan="5"><h5><strong>VII. Training Programs</strong></h5></td></tr>
															<tr><td>32. Title of Seminar/Workshop</td><td>From</td><td>To</td><td>Hours</td><td>Conducted By</td></tr>
														</thead>
														<tbody>
															<tr>
																<td><?php echo e($value['title_of_seminar']); ?></td><td><?php echo e($value['training_date_from']); ?></td>
																<td><?php echo e($value['training_date_to']); ?></td><td><?php echo e($value['training_number_of_hours']); ?></td>
																<td><?php echo e($value['conducted_by']); ?></td>
															</tr>
														</tbody>
													</table>

													<table class="table table-bordered">
														<thead>
															<tr><td colspan="3"><h5><strong>VIII. Other Information</strong></h5></td></tr>
															<tr><td>33. Special Skills / Hobbies</td><td>34. Non-Academic Distinction</td><td>35. Membership</td></tr>
														</thead>
														<tbody>
															<tr>
																<td><?php echo e($value['other_special_skill']); ?></td>
																<td><?php echo e($value['other_non_academic']); ?></td>
																<td><?php echo e($value['other_membership']); ?></td>
															</tr>
															<tr>
																<td>36. a. Within the third degree?</td>
																<td colspan="2"><?php echo ((int) $value['36_a'] === 1) ? 'YES, ' . e($value['36_a_yes']) : 'NO'; ?></td>
															</tr>
															<tr>
																<td>36. b. Within the fourth degree?</td>
																<td colspan="2"><?php echo ((int) $value['36_b'] === 1) ? 'YES, ' . e($value['36_b_yes']) : 'NO'; ?></td>
															</tr>
															<tr>
																<td>37. a. Formally charged?</td>
																<td colspan="2"><?php echo ((int) $value['37_a'] === 1) ? 'YES, ' . e($value['37_a_yes']) : 'NO'; ?></td>
															</tr>
															<tr>
																<td>37. b. Guilty of administrative offense?</td>
																<td colspan="2"><?php echo ((int) $value['37_b'] === 1) ? 'YES, ' . e($value['37_b_yes']) : 'NO'; ?></td>
															</tr>
															<tr>
																<td>38. Convicted of crime/violation?</td>
																<td colspan="2"><?php echo ((int) $value['number_38'] === 1) ? 'YES, ' . e($value['number_38_yes']) : 'NO'; ?></td>
															</tr>
															<tr>
																<td>39. Separated from service?</td>
																<td colspan="2"><?php echo ((int) $value['number_39'] === 1) ? 'YES, ' . e($value['number_39_yes']) : 'NO'; ?></td>
															</tr>
															<tr>
																<td>40. Candidate in election?</td>
																<td colspan="2"><?php echo ((int) $value['number_40'] === 1) ? 'YES, ' . e($value['number_40_yes']) : 'NO'; ?></td>
															</tr>
															<tr>
																<td>41. a. Indigenous group member?</td>
																<td colspan="2"><?php echo ((int) $value['41_a'] === 1) ? 'YES, ' . e($value['41_a_yes']) : 'NO'; ?></td>
															</tr>
															<tr>
																<td>41. b. Differently abled?</td>
																<td colspan="2"><?php echo ((int) $value['41_b'] === 1) ? 'YES, ' . e($value['41_b_yes']) : 'NO'; ?></td>
															</tr>
															<tr>
																<td>41. c. Solo parent?</td>
																<td colspan="2"><?php echo ((int) $value['41_c'] === 1) ? 'YES, ' . e($value['41_c_yes']) : 'NO'; ?></td>
															</tr>
															<tr>
																<td><strong>42. References:</strong> <?php echo e($value['references_name']); ?></td>
																<td><?php echo e($value['references_address']); ?></td>
																<td><?php echo e($value['references_tel_no']); ?></td>
															</tr>
														</tbody>
													</table>
												</div>
											</div>

											<div id="clearance" class="tab-pane fade">
												<div class="row">
													<div class="col-md-12">
														<center>
															Republic of the Philippines<br />
															<strong>CARLOS HILADO MEMORIAL STATE COLLEGE</strong><br />
															Talisay City, Negros Occidental<br /><br />
															<strong>FACULTY/EMPLOYEE CLEARANCE</strong>
														</center>
													</div>
													<div class="col-md-12">
														<p><strong>Name:</strong> <?php echo e($facFullName); ?> (<?php echo e($facDesignation); ?>)</p>
														<p><strong>Until:</strong> <?php echo e($value['until']); ?> | <strong>Mailing Address:</strong> <?php echo e($value['mailing_address']); ?></p>
													</div>
													<div class="col-md-12">
														<center><h2>Certification</h2>
															<p>WE HEREBY CERTIFY THAT <?php echo e($facFullName); ?> is cleared of all money, property and other accountabilities as of the date indicated.</p>
														</center>
														<div class="row" style="border:1px solid;">
															<?php
															$sigs = [
																'is_accountant_approval' => 'Accountant',
																'is_cooperative_approval' => 'Chairman, Cooperative',
																'is_executive_approval' => 'Executive Director',
																'is_supply_approval' => 'Supply Officer',
																'is_librarian_approval' => 'College Librarian',
																'is_hrm_approval' => 'Administrative Officer V (HRM)',
																'is_director_ppf_approval' => 'Director, Physical Plant-Facilities',
																'is_registrar_approval' => 'Registrar',
																'is_cao_approval' => 'Chief Administrative Officer(Admin.)',
																'is_facfed_approval' => 'FACFED-FA/Campus Faculty Club President',
																'is_area_approval' => 'Area Chairman',
																'is_vp_admin_approval' => 'Vice-President for Administration',
																'is_dean_approval' => 'Dean of the College',
																'is_vp_academic_approval' => 'Vice President for Academic Affairs',
															];
															foreach ($sigs as $col => $lbl) {
																$ok = ((int) ($value[$col] ?? 0)) === 1;
																?>
															<div class="col-md-4">
																<center>
																	<?php echo $ok ? '<i class="glyphicon glyphicon-ok"></i>' : ''; ?><br />
																	<p>________________________<br /><small><?php echo e($lbl); ?></small></p>
																</center>
															</div>
															<?php } ?>
														</div>
														<div class="row">
															<center>
																<h4>APPROVED:</h4>
																<?php echo ((int) ($value['is_head_approval'] ?? 0)) === 1 ? '<i class="glyphicon glyphicon-ok"></i>' : ''; ?><br />
																<p>________________________<br /><small>HEAD OF THE AGENCY</small></p>
															</center>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<?php } ?>
									<br />
									<div class="pull-right">
										<button onclick="window.print()" id="btnPrint" class="btn btn-primary">Print Report</button>
									</div>
								<?php } ?>
							</div>
						</div>
					</div>
				</div>
			</div>

			<footer>
				<div class="pull-right">Online Faculty Clearance System</div>
				<div class="clearfix"></div>
			</footer>
		</div>
	</div>

	<script src="../vendors/jquery/dist/jquery.min.js"></script>
	<script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
	<script src="../vendors/fastclick/lib/fastclick.js"></script>
	<script src="../vendors/nprogress/nprogress.js"></script>
	<script src="../build/js/custom.min.js"></script>
	<script type="text/javascript">
		jQuery(function(){
			$('form[name="fchange_p"]').on('submit', function(e){
				e.preventDefault();
				var a = $('[name="old_pass1"]').val();
				var b = $('[name="new_pass1"]').val();
				var c = $('[name="conf_pass1"]').val();
				if (a === '') {
					$('.edit_pass1').text('Please enter your current password');
					$('[name="old_pass1"]').focus();
				} else if (b === '' || c === '') {
					$('.edit_pass1').text('Please fill out the new password fields');
				} else if (b !== c) {
					$('.edit_pass1').text('Passwords do not match');
				} else {
					$.ajax({
						type: 'POST',
						url: 'edit_pass.php',
						data: { old_pass: a, password: b }
					}).done(function(data){
						var res = $.trim(data);
						if (res === 'wrong_old') {
							$('.edit_pass1').text('Current password is incorrect');
							$('[name="old_pass1"]').val('').focus();
						} else if (res === '1') {
							$('form[name="fchange_p"] input[type="password"]').val('');
							$('.edit_pass1').text('Password successfully updated');
							setTimeout(function(){ location.reload(); }, 1500);
						} else {
							$('.edit_pass1').text('An error occurred. Try again');
						}
					});
				}
			});
		});
	</script>
</body>
</html>
