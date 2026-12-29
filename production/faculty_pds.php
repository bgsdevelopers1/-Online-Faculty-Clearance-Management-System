<?php
require_once dirname(__DIR__) . '/session.php';
require_once dirname(__DIR__) . '/connect.php';
require_once dirname(__DIR__) . '/includes/pds_helper.php';

$unreadStmt = $conn->prepare('SELECT COUNT(*) FROM message WHERE id = ? AND message_status = 0');
$unreadStmt->execute([$userid]);
$unreadCount = (int) $unreadStmt->fetchColumn();

$msgStmt = $conn->prepare('SELECT message.*, designee.designee_name FROM message LEFT JOIN designee ON designee.designee_id = message.designee_id WHERE message.id = ? ORDER BY message.message_id DESC');
$msgStmt->execute([$userid]);
$messages = $msgStmt->fetchAll();

$bundle = fetch_faculty_pds_bundle($conn, $userid, false);
$pdsRows = $bundle !== null ? [$bundle] : [];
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
	<link href="../production/stylesheet.css" rel="stylesheet">
	<link href="../vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<link href="../vendors/nprogress/nprogress.css" rel="stylesheet">
	<link href="../vendors/iCheck/skins/flat/green.css" rel="stylesheet">
	<link href="../vendors/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.min.css" rel="stylesheet"/>
	<link href="../build/css/custom.min.css" rel="stylesheet">
	<link rel="icon" href="../images/green-chmsc-official-logo.png">
</head>
<body class="nav-md">
	<div class="container body">
		<div class="main_container">
			<div class="col-md-3 left_col menu_fixed">
				<div class="left_col scroll-view">
					<div class="navbar nav_title" style="border: 0;">
						<a href="faculty.php" class="site_title"><i class="fa fa-heart"></i> <span>CHMSC</span></a>
					</div>
					<div class="clearfix"></div>
					<div class="profile">
						<div class="profile_pic">
							<img src="<?php echo e($pic_src); ?>" alt="..." class="img-circle profile_img">
						</div>
						<div class="profile_info">
							<span>Welcome,</span>
							<h2><?php echo e($name); ?></h2>
						</div>
					</div>
					<br />
					<?php include __DIR__ . '/sidebar.php'; ?>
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
									<img src="<?php echo e($pic_src); ?>" alt=""><?php echo e($name); ?>
									<span class="fa fa-angle-down"></span>
								</a>
								<ul class="dropdown-menu dropdown-usermenu pull-right">
									<li><a href="javascript:;" data-toggle="modal" data-target="#change_password">Change Password</a></li>
									<li><a href="end_session.php"><i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
								</ul>
							</li>
							<li role="presentation" class="dropdown">
								<a href="javascript:;" class="dropdown-toggle info-number" data-toggle="dropdown" aria-expanded="false">
									<i class="fa fa-envelope-o"></i>
									<span class="badge bg-green"><?php echo $unreadCount; ?></span>
								</a>
								<ul id="menu1" class="dropdown-menu list-unstyled msg_list" role="menu">
									<li><h5>Message</h5></li><hr>
									<?php foreach ($messages as $msg) { ?>
									<li>
										<a href="#message<?php echo (int) $msg['message_id']; ?>" data-toggle="modal">
											<span class="image"><img src="images/img.jpg" alt="Profile Image" /></span>
											<span><span><?php echo e($msg['designee_name']); ?></span></span>
											<span class="message">
												<?php echo e($msg['message_content']); ?>
												<span class="pull-right">
													<?php echo ((int) $msg['message_status'] === 1) ? '<i class="fa fa-check-circle-o"></i>' : '<i class="fa fa-envelope"></i>'; ?>
												</span>
											</span>
										</a>
									</li>
									<?php } ?>
								</ul>
							</li>
						</ul>
					</nav>
					<?php include dirname(__DIR__) . '/message_modal.php'; ?>
					<?php include __DIR__ . '/change_pass_modal.php'; ?>
				</div>
			</div>

			<div class="right_col" role="main">
				<div class="">
					<div class="page-title">
						<div class="title_left"><h3>Faculty</h3></div>
					</div>
					<div class="clearfix"></div>
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="x_panel">
							<div class="x_title">
								<h2>Faculty Personal Data Sheet (PDS)</h2>
								<div class="clearfix"></div>
							</div>
							<div class="x_content col-md-12">
								<form action="../update_faculty_pds.php" method="post" class="form-horizontal form-label-left">
									<div class="container-fluid" style="border: 2px solid">
										<div class="col-md-4">CS FORM 212 (Revised 2005)</div>
										<div class="col-md-4 pds_header"><h2><strong>PERSONAL DATA SHEET</strong></h2></div>
										<div class="col-md-5 pull-right">
											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12 csc_label">1. CS ID No</label>
												<div class="col-md-9 col-sm-9 col-xs-12">
													<input type="text" class="form-control csc_no" name="cs_id_no" placeholder="(to be filled up by CSC)">
												</div>
											</div>
										</div>

										<div class="row">
											<div class="col-md-12">
												<ul class="nav nav-pills">
													<li class="active"><a data-toggle="pill" href="#personal_info">I.Personal Information</a></li>
													<li><a data-toggle="pill" href="#family_background">II.Family Background</a></li>
													<li><a data-toggle="pill" href="#educational_background">III.Educational Background</a></li>
													<li><a data-toggle="pill" href="#civil_service">IV.Civil Service Eligibility</a></li>
													<li><a data-toggle="pill" href="#work_experience">V.Work Experience</a></li>
													<li><a data-toggle="pill" href="#voluntary_work">VI.Voluntary Work</a></li>
													<li><a data-toggle="pill" href="#training_programs">VII.Training Programs</a></li>
													<li><a data-toggle="pill" href="#other_information">VIII.Other Information</a></li>
												</ul>
											</div>
										</div>
										<br />

										<?php foreach ($pdsRows as $value) { ?>
										<div class="tab-content">
											<div id="personal_info" class="tab-pane fade in active">
												<div class="row"><div class="col-md-12 category_header"><h4>I.Personal Information</h4></div></div>
												<div class="row">
													<div class="col-md-2">
														<div class="col-md-12 bords form-group">
															<label class="control-label">2. Surname</label><br /><br />
															<label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;Firstname</label><br /><br />
															<label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;Middlename</label>
														</div>
													</div>
													<div class="col-md-10">
														<div class="col-md-12 form-group"><input type="text" name="surname" class="form-control" value="<?php echo e($value['surname']); ?>"></div>
														<div class="col-md-12 form-group"><input type="text" name="firstname" class="form-control" value="<?php echo e($value['firstname']); ?>"></div>
														<div class="col-md-6 form-group"><input type="text" name="middlename" class="form-control" value="<?php echo e($value['middlename']); ?>"></div>
														<div class="col-md-6 form-group">
															<label class="control-label col-md-7">3. Name Extension (e.g. Jr., Sr.)</label>
															<div class="col-md-5"><input type="text" name="name_extension" class="form-control" value="<?php echo e($value['name_extension']); ?>"></div>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-5">
														<div class="row">
															<div class="col-md-8 form-group dob_label"><label class="control-label">4. Date of Birth</label></div>
															<div class="col-md-4 form-group"><input type="text" name="birthday" data-inputmask="'mask': '99/99/9999'" class="form-control dob_input" value="<?php echo e($value['birthday']); ?>"></div>
														</div>
														<div class="row">
															<div class="col-md-4 form-group dob_label"><label class="control-label">5. Place of Birth</label></div>
															<div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="place_of_birth" value="<?php echo e($value['place_of_birth']); ?>"></div>
														</div>
														<div class="row">
															<div class="col-md-4 form-group dob_label"><label class="control-label">6. Sex</label></div>
															<div class="col-md-8 btn-group bords">
																<label>Male:</label>
																<input type="radio" class="flat" name="sex" value="M" <?php echo ($value['sex'] === 'M') ? 'checked' : ''; ?>>
																<label>Female:</label>
																<input type="radio" class="flat" name="sex" value="F" <?php echo ($value['sex'] === 'F') ? 'checked' : ''; ?>>
															</div>
														</div>
														<div class="row">
															<div class="col-md-4 form-group dob_label" style="height: 98px"><label class="control-label">7. Civil Status</label></div>
															<div class="col-md-8 btn-group bords">
																<div class="col-md-4">
																	<label class="radio-inline"><input type="radio" name="civil_status" value="1" <?php echo ((int) $value['civil_status'] === 1) ? 'checked' : ''; ?>>Single</label><br />
																	<label class="radio-inline"><input type="radio" name="civil_status" value="2" <?php echo ((int) $value['civil_status'] === 2) ? 'checked' : ''; ?>>Married</label><br />
																	<label class="radio-inline"><input type="radio" name="civil_status" value="3" <?php echo ((int) $value['civil_status'] === 3) ? 'checked' : ''; ?>>Annulled</label>
																</div>
																<div class="col-md-7">
																	<label class="radio-inline"><input type="radio" name="civil_status" value="4" <?php echo ((int) $value['civil_status'] === 4) ? 'checked' : ''; ?>>Widowed</label><br />
																	<label class="radio-inline"><input type="radio" name="civil_status" value="5" <?php echo ((int) $value['civil_status'] === 5) ? 'checked' : ''; ?>>Separated</label><br />
																	<label class="radio-inline">
																		<input type="radio" name="civil_status" value="6" <?php echo ((int) $value['civil_status'] === 6) ? 'checked' : ''; ?>>Others
																		<input type="text" class="form-control input-sm" name="other_civil_status" value="<?php echo e($value['other_civil_status']); ?>">
																	</label>
																</div>
															</div>
														</div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label">8. Citizenship</label></div><div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="citizenship" value="<?php echo e($value['citizenship']); ?>"></div></div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label">9. Height (m)</label></div><div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="height" value="<?php echo e($value['height']); ?>"></div></div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label">10. Weight (kg)</label></div><div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="weight" value="<?php echo e($value['weight']); ?>"></div></div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label">11. Blood Type</label></div><div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="blood_type" value="<?php echo e($value['blood_type']); ?>"></div></div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label">12. GSIS ID NO.</label></div><div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="gsis_id_no" value="<?php echo e($value['gsis_id_no']); ?>"></div></div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label"><small>13.PAG-IBIG ID NO.</small></label></div><div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="pagibig_id_no" value="<?php echo e($value['pagibig_id_no']); ?>"></div></div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label"><small>14. PHILHEALTH NO.</small></label></div><div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="philhealth_no" value="<?php echo e($value['philhealth_no']); ?>"></div></div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label">15. SSS NO.</label></div><div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="sss_no" value="<?php echo e($value['sss_no']); ?>"></div></div>
													</div>
													<div class="col-md-7">
														<div class="row">
															<div class="col-md-3 form-group bords">
																<label class="control-label">16.Residential Address</label><br />
																<label class="control-label pull-right" style="margin-top: 10px">Zip Code</label>
																<label class="control-label" style="margin-top: 10px">17. Telephone No.</label>
															</div>
															<div class="col-md-9 form-group">
																<textarea class="form-control" name="residential_address"><?php echo e($value['residential_address']); ?></textarea>
																<input type="text" class="form-control" name="residential_zipcode" value="<?php echo e($value['residential_zipcode']); ?>">
																<input type="text" class="form-control" data-inputmask="'mask' : '(999) 999-9999'" name="residential_tel_no" value="<?php echo e($value['residential_tel_no']); ?>">
															</div>
														</div>
														<div class="row">
															<div class="col-md-3 form-group bords">
																<label class="control-label">18.Permanent Address</label><br />
																<label class="control-label pull-right" style="margin-top: 10px">Zip Code</label>
																<label class="control-label" style="margin-top: 10px">19. Telephone No.</label>
															</div>
															<div class="col-md-9 form-group">
																<textarea class="form-control" name="permanent_address"><?php echo e($value['permanent_address']); ?></textarea>
																<input type="text" class="form-control" name="permanent_zipcode" value="<?php echo e($value['permanent_zipcode']); ?>">
																<input type="text" class="form-control" data-inputmask="'mask' : '(999) 999-9999'" name="permanent_tel_no" value="<?php echo e($value['permanent_tel_no']); ?>">
															</div>
														</div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label">20. Email Address</label></div><div class="col-md-8 form-group"><input type="email" class="form-control dob_input" name="email" value="<?php echo e($value['email_address']); ?>"></div></div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label">21. Cellphone No.</label></div><div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="cellphone_no" value="<?php echo e($value['cellphone_no']); ?>"></div></div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label"><small>22. Agency Employee No.</small></label></div><div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="agency_employee_no" value="<?php echo e($value['agency_employee_no']); ?>"></div></div>
														<div class="row"><div class="col-md-4 form-group dob_label"><label class="control-label">23. TIN</label></div><div class="col-md-8 form-group"><input type="text" class="form-control dob_input" name="tin_no" value="<?php echo e($value['tin_no']); ?>"></div></div>
													</div>
												</div>
											</div>

											<div id="family_background" class="tab-pane fade">
												<div class="row"><div class="col-md-12 category_header"><h4>II.Family Background</h4></div></div>
												<div class="row">
													<div class="col-md-7">
														<div class="row">
															<div class="col-md-4 bords">
																<div class="col-xs-6 form-group"><label class="control-label">24.Spouse's</label></div>
																<div class="col-xs-6 form-group">
																	<label class="control-label">Surname</label><br /><br />
																	<label class="control-label">Firstname</label><br /><br />
																	<label class="control-label">Middlename</label>
																</div>
															</div>
															<div class="col-md-8">
																<div class="col-md-12 form-group"><input type="text" name="spouse_surname" class="form-control" value="<?php echo e($value['spouse_surname']); ?>"></div>
																<div class="col-md-12 form-group"><input type="text" name="spouse_firstname" class="form-control" value="<?php echo e($value['spouse_firstname']); ?>"></div>
																<div class="col-md-12 form-group"><input type="text" name="spouse_middlename" class="form-control" value="<?php echo e($value['spouse_middlename']); ?>"></div>
															</div>
														</div>
														<div class="row"><div class="col-md-4 form-group hayt"><label class="control-label">Occupation</label></div><div class="col-md-8"><div class="col-md-12 form-group"><input type="text" name="spouse_occupation" class="form-control" value="<?php echo e($value['spouse_occupation']); ?>"></div></div></div>
														<div class="row"><div class="col-md-4 form-group hayt"><label class="control-label">Employer/Bus. Name</label></div><div class="col-md-8"><div class="col-md-12 form-group"><input type="text" name="spouse_employer_name" class="form-control" value="<?php echo e($value['spouse_employer_name']); ?>"></div></div></div>
														<div class="row"><div class="col-md-4 form-group hayt"><label class="control-label">Business Address</label></div><div class="col-md-8"><div class="col-md-12 form-group"><input type="text" name="spouse_business_address" class="form-control" value="<?php echo e($value['spouse_business_address']); ?>"></div></div></div>
														<div class="row"><div class="col-md-4 form-group hayt"><label class="control-label">Telephone No.</label></div><div class="col-md-8"><div class="col-md-12 form-group"><input type="text" class="form-control" data-inputmask="'mask' : '(999) 999-9999'" name="spouse_tel_no" value="<?php echo e($value['spouse_tel_no']); ?>"></div></div></div>
														<div class="row">
															<div class="col-md-4 bords">
																<div class="col-xs-6 form-group"><label class="control-label">26.Father's</label></div>
																<div class="col-xs-6 form-group">
																	<label class="control-label">Surname</label><br /><br />
																	<label class="control-label">Firstname</label><br /><br />
																	<label class="control-label">Middlename</label>
																</div>
															</div>
															<div class="col-md-8">
																<div class="col-md-12 form-group"><input type="text" name="father_surname" class="form-control" value="<?php echo e($value['father_surname']); ?>"></div>
																<div class="col-md-12 form-group"><input type="text" name="father_firstname" class="form-control" value="<?php echo e($value['father_firstname']); ?>"></div>
																<div class="col-md-12 form-group"><input type="text" name="father_middlename" class="form-control" value="<?php echo e($value['father_middlename']); ?>"></div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-4 bords">
																<label class="control-label">27.Mother's Maiden Name</label>
																<div class="col-xs-6 form-group"></div>
																<div class="col-xs-6 form-group">
																	<label class="control-label">Surname</label><br /><br />
																	<label class="control-label">Firstname</label><br /><br />
																	<label class="control-label">Middlename</label>
																</div>
															</div>
															<div class="col-md-8"><br />
																<div class="col-md-12 form-group"><input type="text" name="mother_surname" class="form-control" value="<?php echo e($value['mother_surname']); ?>"></div>
																<div class="col-md-12 form-group"><input type="text" name="mother_firstname" class="form-control" value="<?php echo e($value['mother_firstname']); ?>"></div>
																<div class="col-md-12 form-group"><input type="text" name="mother_middlename" class="form-control" value="<?php echo e($value['mother_middlename']); ?>"></div>
															</div>
														</div>
													</div>
													<div class="col-md-5">
														<table class="table table-bordered">
															<thead><tr><td>25.Name of child (Write fullname and list all)</td><td>Date of Birth (mm/dd/yyyy)</td></tr></thead>
															<tbody class="noc"></tbody>
														</table>
													</div>
												</div>
											</div>

											<div id="educational_background" class="tab-pane fade">
												<div class="row"><div class="col-md-12 category_header"><h4>III.Educational Background</h4></div></div>
												<div class="row">
													<table class="table table-bordered">
														<thead>
															<tr>
																<td>28. Level</td><td>Name of School</td><td>Degree Course</td><td>Year Graduated</td>
																<td>Highest Grade/Level/Units Earned</td><td colspan="2">Inclusive Dates (From / To)</td><td>Scholarship/Academic honors</td>
															</tr>
														</thead>
														<tbody>
															<tr>
																<td>Elementary</td>
																<td><input type="text" name="elementary_name_school" class="form-control" value="<?php echo e($value['educational_name_of_school'] ?? ''); ?>"></td>
																<td><input type="text" name="elementary_degree_course" class="form-control" value="<?php echo e($value['educational_degree_course'] ?? ''); ?>"></td>
																<td><input type="text" name="elementary_year_graduated" class="form-control" value="<?php echo e($value['educational_year_graduated'] ?? ''); ?>"></td>
																<td><input type="text" name="elementary_highest_grade" class="form-control" value="<?php echo e($value['educational_highest_grade'] ?? ''); ?>"></td>
																<td><input type="text" name="elementary_date_attendance_from" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['educational_date_from'] ?? ''); ?>"></td>
																<td><input type="text" name="elementary_date_attendance_to" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['educational_date_to'] ?? ''); ?>"></td>
																<td><input type="text" name="elementary_scholarship" class="form-control" value="<?php echo e($value['educational_scholarship'] ?? ''); ?>"></td>
															</tr>
															<tr>
																<td>Secondary</td>
																<td><input type="text" name="secondary_name_school" class="form-control" value="<?php echo e($value['secondary_name'] ?? ''); ?>"></td>
																<td><input type="text" name="secondary_degree_course" class="form-control" value="<?php echo e($value['secondary_degree'] ?? ''); ?>"></td>
																<td><input type="text" name="secondary_year_graduated" class="form-control" value="<?php echo e($value['secondary_year'] ?? ''); ?>"></td>
																<td><input type="text" name="secondary_highest_grade" class="form-control" value="<?php echo e($value['secondary_highest'] ?? ''); ?>"></td>
																<td><input type="text" name="secondary_date_attendance_from" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['secondary_date_form'] ?? ''); ?>"></td>
																<td><input type="text" name="secondary_date_attendance_to" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['secondary_date_to'] ?? ''); ?>"></td>
																<td><input type="text" name="secondary_scholarship" class="form-control" value="<?php echo e($value['secondary_scholarship'] ?? ''); ?>"></td>
															</tr>
															<tr>
																<td>Vocational / Trade course</td>
																<td><input type="text" name="vocational_name_school" class="form-control" value="<?php echo e($value['vocational_name'] ?? ''); ?>"></td>
																<td><input type="text" name="vocational_degree_course" class="form-control" value="<?php echo e($value['vocational_degree'] ?? ''); ?>"></td>
																<td><input type="text" name="vocational_year_graduated" class="form-control" value="<?php echo e($value['vocational_year'] ?? ''); ?>"></td>
																<td><input type="text" name="vocational_highest_grade" class="form-control" value="<?php echo e($value['vocational_highest'] ?? ''); ?>"></td>
																<td><input type="text" name="vocational_date_attendance_from" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['vocational_date_form'] ?? ''); ?>"></td>
																<td><input type="text" name="vocational_date_attendance_to" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['vocational_date_to'] ?? ''); ?>"></td>
																<td><input type="text" name="vocational_scholarship" class="form-control" value="<?php echo e($value['vocational_scholarship'] ?? ''); ?>"></td>
															</tr>
															<tr>
																<td>College</td>
																<td><input type="text" name="college_name_school" class="form-control" value="<?php echo e($value['college_name'] ?? ''); ?>"></td>
																<td><input type="text" name="college_degree_course" class="form-control" value="<?php echo e($value['college_degree'] ?? ''); ?>"></td>
																<td><input type="text" name="college_year_graduated" class="form-control" value="<?php echo e($value['college_year'] ?? ''); ?>"></td>
																<td><input type="text" name="college_highest_grade" class="form-control" value="<?php echo e($value['college_highest'] ?? ''); ?>"></td>
																<td><input type="text" name="college_date_attendance_from" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['college_date_form'] ?? ''); ?>"></td>
																<td><input type="text" name="college_date_attendance_to" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['college_date_to'] ?? ''); ?>"></td>
																<td><input type="text" name="college_name_child" class="form-control" value="<?php echo e($value['college_scholarship'] ?? ''); ?>"></td>
															</tr>
															<tr>
																<td>Graduate Studies</td>
																<td><input type="text" name="graduated_name_school" class="form-control" value="<?php echo e($value['graduate_name'] ?? ''); ?>"></td>
																<td><input type="text" name="graduated_degree_course" class="form-control" value="<?php echo e($value['graduate_degree'] ?? ''); ?>"></td>
																<td><input type="text" name="graduated_year_graduated" class="form-control" value="<?php echo e($value['graduate_year'] ?? ''); ?>"></td>
																<td><input type="text" name="graduated_highest_grade" class="form-control" value="<?php echo e($value['graduate_highest'] ?? ''); ?>"></td>
																<td><input type="text" name="graduated_date_attendance_from" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['graduate_date_from'] ?? ''); ?>"></td>
																<td><input type="text" name="graduated_date_attendance_to" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['graduate_date_to'] ?? ''); ?>"></td>
																<td><input type="text" name="graduated_scholarship" class="form-control" value="<?php echo e($value['graduate_scholarship'] ?? ''); ?>"></td>
															</tr>
														</tbody>
													</table>
												</div>
											</div>

											<div id="civil_service" class="tab-pane fade">
												<div class="row"><div class="col-md-12 category_header"><h4>IV.Civil Service Eligibility</h4></div></div>
												<div class="row">
													<table class="table table-bordered">
														<thead>
															<tr>
																<td>29. Career Service / RA 1080</td><td>Rating</td><td>Date of Examination</td>
																<td>Place of Examination</td><td>License Number</td><td>Date of Release</td>
															</tr>
														</thead>
														<tbody>
															<tr>
																<td><input type="text" name="civil_career_service" class="form-control" value="<?php echo e($value['career_service']); ?>"></td>
																<td><input type="text" name="civil_rating" class="form-control" value="<?php echo e($value['rating']); ?>"></td>
																<td><input type="text" name="civil_date_of_examination" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['date_of_examination']); ?>"></td>
																<td><input type="text" name="civil_place_of_examination" class="form-control" value="<?php echo e($value['place_of_examination']); ?>"></td>
																<td><input type="text" name="civil_license_number" class="form-control" value="<?php echo e($value['license_number']); ?>"></td>
																<td><input type="text" name="civil_date_of_release" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['license_date_of_release']); ?>"></td>
															</tr>
														</tbody>
													</table>
												</div>
											</div>

											<div id="work_experience" class="tab-pane fade">
												<div class="row"><div class="col-md-12 category_header"><h4>V.Work Experience</h4></div></div>
												<div class="row">
													<table class="table table-bordered">
														<thead>
															<tr>
																<td>From</td><td>To</td><td>Position Title</td><td>Department/Agency</td>
																<td>Monthly Salary</td><td>Salary Grade</td><td>Status of Appointment</td><td>Gov't Service</td>
															</tr>
														</thead>
														<tbody>
															<tr>
																<td><input type="text" name="work_date_from" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['work_experience_from']); ?>"></td>
																<td><input type="text" name="work_date_to" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['work_experience_to']); ?>"></td>
																<td><input type="text" name="work_position_title" class="form-control" value="<?php echo e($value['position_title']); ?>"></td>
																<td><input type="text" name="work_department" class="form-control" value="<?php echo e($value['department']); ?>"></td>
																<td><input type="text" name="work_monthly_salary" class="form-control" value="<?php echo e($value['monthly_salary']); ?>"></td>
																<td><input type="text" name="work_salary_grade" data-inputmask="'mask': '99-9'" class="form-control" value="<?php echo e($value['salary_grade']); ?>"></td>
																<td><input type="text" name="work_status_of_appointment" class="form-control" value="<?php echo e($value['status_of_appointment']); ?>"></td>
																<td><input type="text" name="work_govt_service" class="form-control" value="<?php echo e($value['govt_service']); ?>"></td>
															</tr>
														</tbody>
													</table>
												</div>
											</div>

											<div id="voluntary_work" class="tab-pane fade">
												<div class="row"><div class="col-md-12 category_header"><h4>VI.Voluntary Work</h4></div></div>
												<div class="row">
													<table class="table table-bordered">
														<thead>
															<tr><td>31. Name &amp; Address of Organization</td><td>From</td><td>To</td><td>Number of Hours</td><td>Position</td></tr>
														</thead>
														<tbody>
															<tr>
																<td><input type="text" name="voluntary_name_and_address" class="form-control" value="<?php echo e($value['name_and_address']); ?>"></td>
																<td><input type="text" name="voluntary_date_from" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['voluntary_work_from']); ?>"></td>
																<td><input type="text" name="voluntary_date_to" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['voluntary_work_to']); ?>"></td>
																<td><input type="text" name="voluntary_number_of_hours" class="form-control" value="<?php echo e($value['number_of_hours']); ?>"></td>
																<td><input type="text" name="voluntary_position" class="form-control" value="<?php echo e($value['position']); ?>"></td>
															</tr>
														</tbody>
													</table>
												</div>
											</div>

											<div id="training_programs" class="tab-pane fade">
												<div class="row"><div class="col-md-12 category_header"><h4>VII.Training Programs</h4></div></div>
												<div class="row">
													<table class="table table-bordered">
														<thead>
															<tr><td>32. Title of Seminar</td><td>From</td><td>To</td><td>Number of Hours</td><td>Conducted By</td></tr>
														</thead>
														<tbody>
															<tr>
																<td><input type="text" name="training_title" class="form-control" value="<?php echo e($value['title_of_seminar']); ?>"></td>
																<td><input type="text" name="training_date_from" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['training_date_from']); ?>"></td>
																<td><input type="text" name="training_date_to" data-inputmask="'mask': '99/99/9999'" class="form-control" value="<?php echo e($value['training_date_to']); ?>"></td>
																<td><input type="text" name="training_number_of_hours" class="form-control" value="<?php echo e($value['training_number_of_hours']); ?>"></td>
																<td><input type="text" name="training_conducted" class="form-control" value="<?php echo e($value['conducted_by']); ?>"></td>
															</tr>
														</tbody>
													</table>
												</div>
											</div>

											<div id="other_information" class="tab-pane fade">
												<div class="row"><div class="col-md-12 category_header"><h4>VIII.Other Information</h4></div></div>
												<div class="row">
													<table class="table table-bordered">
														<thead>
															<tr><td>33. Special Skills / Hobbies</td><td>34. Non-Academic Distinction</td><td>35. Membership</td></tr>
														</thead>
														<tbody>
															<tr>
																<td><input type="text" name="other_special_skill" class="form-control" value="<?php echo e($value['other_special_skill']); ?>"></td>
																<td><input type="text" name="other_non_academic" class="form-control" value="<?php echo e($value['other_non_academic']); ?>"></td>
																<td><input type="text" name="other_membership" class="form-control" value="<?php echo e($value['other_membership']); ?>"></td>
															</tr>
															<?php
															$questions = [
																['col' => '36_a', 'name' => 'other_36_a', 'text' => '36. a. Related within third degree (National Gov)?'],
																['col' => '36_b', 'name' => 'other_36_b', 'text' => '36. b. Related within fourth degree (Local Gov)?'],
																['col' => '37_a', 'name' => 'other_37_a', 'text' => '37. a. Have you ever been formally charged?'],
																['col' => '37_b', 'name' => 'other_37_b', 'text' => '37. b. Guilty of any administrative offense?'],
																['col' => 'number_38', 'name' => 'other_number_38', 'text' => '38. Convicted of any crime or violation?'],
																['col' => 'number_39', 'name' => 'other_number_39', 'text' => '39. Separated from the service?'],
																['col' => 'number_40', 'name' => 'other_number_40', 'text' => '40. Candidate in national or local election?'],
																['col' => '41_a', 'name' => 'other_41_a', 'text' => '41. a. Member of any indigenous group?'],
																['col' => '41_b', 'name' => 'other_41_b', 'text' => '41. b. Differently abled?'],
																['col' => '41_c', 'name' => 'other_41_c', 'text' => '41. c. Solo parent?'],
															];
															foreach ($questions as $q) {
																$val = (int) ($value[$q['col']] ?? 0);
																$yesText = (string) ($value[$q['col'] . '_yes'] ?? '');
																?>
															<tr>
																<td><?php echo e($q['text']); ?></td>
																<td colspan="2">
																	<label><input type="radio" class="flat" name="<?php echo e($q['name']); ?>" value="1" <?php echo ($val === 1) ? 'checked' : ''; ?>> YES</label>
																	<label><input type="radio" class="flat" name="<?php echo e($q['name']); ?>" value="0" <?php echo ($val === 0) ? 'checked' : ''; ?>> NO</label>
																	<textarea class="form-control" name="<?php echo e($q['name'] . '_yes'); ?>" placeholder="If YES, give details"><?php echo e($yesText); ?></textarea>
																</td>
															</tr>
															<?php } ?>
															<tr><td colspan="3"><strong>42. References</strong></td></tr>
															<tr>
																<td><input type="text" name="references_name" class="form-control" placeholder="Name" value="<?php echo e($value['references_name']); ?>"></td>
																<td><input type="text" name="references_address" class="form-control" placeholder="Address" value="<?php echo e($value['references_address']); ?>"></td>
																<td><input type="text" name="references_tel_no" data-inputmask="'mask' : '(999) 999-9999'" class="form-control" placeholder="Tel. No." value="<?php echo e($value['references_tel_no']); ?>"></td>
															</tr>
															<tr>
																<td colspan="3">
																	<button type="submit" class="btn btn-success pull-right">Save PDS</button>
																</td>
															</tr>
														</tbody>
													</table>
												</div>
											</div>
										</div>
										<?php } ?>
										<div class="col-md-12"><div class="pull-right">CS FORM 212 (Revised 2005)</div></div>
									</div>
								</form>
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
	<script src="../vendors/iCheck/icheck.min.js"></script>
	<script src="../vendors/fastclick/lib/fastclick.js"></script>
	<script src="../vendors/nprogress/nprogress.js"></script>
	<script src="../vendors/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js"></script>
	<script src="../vendors/jquery.inputmask/dist/min/jquery.inputmask.bundle.min.js"></script>
	<script src="../build/js/custom.min.js"></script>
	<script>
		$(document).ready(function() {
			$(":input").inputmask();

			$.ajax({
				type: 'GET',
				url: 'get_c.php'
			}).done(function(rw) {
				if (typeof rw === 'string') { rw = JSON.parse(rw); }
				var names = (rw.cn || '').split('///').filter(function(x){ return x !== ''; });
				var bdays = (rw.cbd || '').split('///');
				if (names.length === 0) { names = ['']; bdays = ['']; }

				function renderChildren() {
					var html = '';
					for (var i = 0; i < names.length; i++) {
						html += '<tr>' +
							'<td><input type="text" name="child_name[]" class="form-control" value="' + $('<div>').text(names[i] || '').html() + '"></td>' +
							'<td><input type="text" name="child_birthday[]" data-inputmask="\'mask\': \'99/99/9999\'" class="form-control" value="' + $('<div>').text(bdays[i] || '').html() + '"></td>' +
							'</tr>';
					}
					html += '<tr><td>';
					if (names.length > 1) {
						html += '<button type="button" class="btn btn-danger btn-xs rm-child">Remove</button>';
					}
					html += '</td><td>';
					if (names.length < 5) {
						html += '<button type="button" class="btn btn-primary btn-xs add-child">Add</button>';
					}
					html += '</td></tr>';
					$('.noc').html(html);
					$('.noc input').inputmask();
				}

				renderChildren();

				$('.noc').on('click', '.add-child', function() {
					if (names.length < 5) {
						names.push('');
						bdays.push('');
						renderChildren();
					}
				});

				$('.noc').on('click', '.rm-child', function() {
					if (names.length > 1) {
						names.pop();
						bdays.pop();
						renderChildren();
					}
				});
			});

			$('form[name="change_p"]').on('submit', function(e) {
				e.preventDefault();
				var a = $('[name="old_pass"]').val();
				var b = $('[name="new_pass"]').val();
				var c = $('[name="conf_pass"]').val();
				if (a === '') {
					$('.edit_pass').text('Please enter your current password');
					$('[name="old_pass"]').focus();
				} else if (b === '' || c === '') {
					$('.edit_pass').text('Please fill out the new password fields');
				} else if (b !== c) {
					$('.edit_pass').text('Passwords do not match');
				} else {
					$.ajax({
						type: 'POST',
						url: 'edit_p.php',
						data: { old_pass: a, password: b }
					}).done(function(data) {
						var res = $.trim(data);
						if (res === 'wrong_old') {
							$('.edit_pass').text('Current password is incorrect');
							$('[name="old_pass"]').val('').focus();
						} else if (res === '1') {
							$('form[name="change_p"] input[type="password"]').val('');
							$('.edit_pass').text('Password successfully updated');
							setTimeout(function() { location.reload(); }, 1500);
						} else {
							$('.edit_pass').text('An error occurred. Try again');
						}
					});
				}
			});
		});
	</script>
</body>
</html>
