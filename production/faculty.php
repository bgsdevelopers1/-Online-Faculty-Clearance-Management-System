<?php
require_once dirname(__DIR__) . '/session.php';
require_once dirname(__DIR__) . '/connect.php';

$unreadStmt = $conn->prepare('SELECT COUNT(*) FROM message WHERE id = ? AND message_status = 0');
$unreadStmt->execute([$userid]);
$unreadCount = (int) $unreadStmt->fetchColumn();

$msgStmt = $conn->prepare('SELECT message.*, designee.designee_name FROM message LEFT JOIN designee ON designee.designee_id = message.designee_id WHERE message.id = ? ORDER BY message.message_id DESC');
$msgStmt->execute([$userid]);
$messages = $msgStmt->fetchAll();

$dlStmt = $conn->prepare('SELECT * FROM deadline ORDER BY id DESC LIMIT 1');
$dlStmt->execute();
$dlRow = $dlStmt->fetch();
$hasActiveDeadline = $dlRow && ((int) $dlRow['status'] === 1) && !empty($dlRow['d_date']);
$the_date = $hasActiveDeadline ? date('F d, Y', strtotime($dlRow['d_date'])) : '';

$clrStmt = $conn->prepare('SELECT * FROM clearance WHERE id = ? LIMIT 1');
$clrStmt->execute([$userid]);
$clearanceRows = $clrStmt->fetchAll();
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
				</div>
			</div>

			<div class="right_col" role="main">
				<div class="">
					<div class="page-title">
						<div class="title_left">
							<h3>Faculty</h3>
						</div>
					</div>
					<div class="clearfix">
						<small class="pull-right">
							<?php if ($hasActiveDeadline) { ?>
								Deadline of submission of clearance is on <?php echo e($the_date); ?>
							<?php } ?>
						</small>
					</div>
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="x_panel">
							<div class="x_title">
								<h2>Faculty Clearance</h2>
								<div class="clearfix"></div>
							</div>
							<div class="x_content">
								<div class="row">
									<div class="col-md-12">
										<center>
											Republic of the Philippines<br />
											<strong>CARLOS HILADO MEMORIAL STATE COLLEGE</strong><br />
											Talisay City, Negros Occidental<br /><br />
											<strong>FACULTY/EMPLOYEE CLEARANCE</strong><br />
											<small>(Purpose: Summer Vacation, Retirement, Commutation Maternity Leave, Study Leave, Vacation/Sick Leave)</small>
										</center>
									</div>
									<div class="row">
										<div class="col-md-3 pull-right">
											<center><?php echo e(date('F d, Y')); ?><br />Date</center>
										</div>
									</div>
									<div class="row">
										<div class="col-md-3">
											<strong>The President</strong><br />
											This College<br />
											Talisay City, Negros Occidental<br /><br />
											<u><?php echo e($name); ?></u>:<br />
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<p>I have the honor to inform your good Office that I have satisfactorily accounted for all money and property accountabilities and that all reports were complied with on dates shown below:</p>
											<table class="table table-bordered">
												<thead>
													<tr>
														<td>Forms/Reports</td>
														<td>Date Submitted</td>
														<td>Forms/Reports</td>
														<td>Date Submitted</td>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td><strong>HRM:</strong> C.S.Form 48</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
														<td><strong>LAB. SCHOOL REQUIREMENTS:</strong></td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
													</tr>
													<tr>
														<td>Form 212</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
														<td><strong>Form 1</strong></td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
													</tr>
													<tr>
														<td>Sworn Statement of Assets &amp; Liabilities</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
														<td><strong>Form 137</strong></td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
													</tr>
													<tr>
														<td><strong>REGISTRAR's:</strong> Class Cards</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
														<td>Form 138</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
													</tr>
													<tr>
														<td>Grade Sheets</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
														<td>Ranking List</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
													</tr>
													<tr>
														<td>Class Records (1st and 2nd Sem w/ Dean's Sig.)</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
														<td>Orientation List (Lower Levels)</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
													</tr>
													<tr>
														<td>Section Clearance</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
														<td>Promotional Report</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
													</tr>
													<tr>
														<td>List of Students w/ deficiencies</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
														<td>DEAN's/VP's: Money &amp; Property Report</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
													</tr>
													<tr>
														<td>List of failures/Drop-outs</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
														<td>Others</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
													</tr>
													<tr>
														<td>DBM Form SUC 1-A</td>
														<td><input type="text" data-inputmask="'mask': '99/99/9999'" class="form-control"></td>
														<td></td>
														<td></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>

								<?php foreach ($clearanceRows as $value) { ?>
								<div class="row">
									<div class="col-md-12">
										<form action="../update_clearance_until.php" method="post">
											<center>
												<label>Until
													<input type="text" class="col-md-1 pull-right" name="until" data-inputmask="'mask': '99/99/9999'" style="width: 70%; border-top: none; border-left: none; border-right:none; border-bottom: 1px solid; margin-right: 1px;" value="<?php echo e($value['until']); ?>">
												</label>
												<label>, my mailing address will be
													<input type="text" class="col-md-1 pull-right" name="mailing_address" style="width: 51%;border-top: none;border-left: none;border-right: none;border-bottom: 1px solid;" value="<?php echo e($value['mailing_address']); ?>">
												</label>
												<button type="submit" class="btn btn-primary btn-xs">Save</button>
											</center>
										</form>
									</div>
									<div class="col-md-3 pull-right">
										<div class="pull-right">
											<p>Very truly yours,</p>
											<u><?php echo e($name); ?></u><br />
											<b>(Print name before signing)</b>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-3 pull-right">
										<div class="pull-right">
											<u><?php echo e($designation); ?></u><br />
											<b>(Designation)</b>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12">
										<div class="row">
											<center>
												<h2>Certification</h2>
												<p>WE HEREBY CERTIFY THAT <?php echo e($name); ?> is cleared of all money, property and other accountabilities as of the date indicated.</p>
											</center>
										</div>
										<div class="row" style="border:1px solid;">
											<?php
											$signatories = [
												['col' => 'is_accountant_approval', 'label' => 'Accountant'],
												['col' => 'is_cooperative_approval', 'label' => 'Chairman, Cooperative'],
												['col' => 'is_executive_approval', 'label' => 'Executive Director'],
												['col' => 'is_supply_approval', 'label' => 'Supply Officer'],
												['col' => 'is_librarian_approval', 'label' => 'College Librarian'],
												['col' => 'is_hrm_approval', 'label' => 'Administrative Officer V (HRM)'],
												['col' => 'is_director_ppf_approval', 'label' => 'Director, Physical Plant-Facilities'],
												['col' => 'is_registrar_approval', 'label' => 'Registrar'],
												['col' => 'is_cao_approval', 'label' => 'Chief Administrative Officer(Admin.)'],
												['col' => 'is_facfed_approval', 'label' => 'FACFED-FA/Campus Faculty Club President'],
												['col' => 'is_area_approval', 'label' => 'Area Chairman'],
												['col' => 'is_vp_admin_approval', 'label' => 'Vice-President for Administration'],
												['col' => null, 'label' => ''],
												['col' => 'is_dean_approval', 'label' => 'Dean of the College'],
												['col' => 'is_vp_academic_approval', 'label' => 'Vice President for Academic Affairs'],
											];
											foreach ($signatories as $sig) {
												if ($sig['col'] === null) {
													echo '<div class="col-md-4"><p>&nbsp;</p></div>';
													continue;
												}
												$ok = ((int) ($value[$sig['col']] ?? 0)) === 1;
												?>
											<div class="col-md-4">
												<center>
													<?php echo $ok ? '<i class="glyphicon glyphicon-ok"></i>' : ''; ?><br />
													<p>________________________<br /><small><?php echo e($sig['label']); ?></small></p>
												</center>
											</div>
											<?php } ?>
										</div>
										<div class="row">
											<h4 style="margin-left:300px">APPROVED:</h4>
											<center>
												<?php echo ((int) ($value['is_head_approval'] ?? 0)) === 1 ? '<i class="glyphicon glyphicon-ok"></i>' : ''; ?><br />
												<p>________________________<br /><small>HEAD OF THE AGENCY</small></p>
											</center>
										</div>
									</div>
								</div>
								<?php } ?>
								<?php include dirname(__DIR__) . '/modal_designee.php'; ?>
								<?php include __DIR__ . '/change_pass_modal.php'; ?>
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
	<script src="../vendors/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js"></script>
	<script src="../vendors/jquery.inputmask/dist/min/jquery.inputmask.bundle.min.js"></script>
	<script src="../build/js/custom.min.js"></script>
	<script>
		$(document).ready(function() {
			$(":input").inputmask();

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
