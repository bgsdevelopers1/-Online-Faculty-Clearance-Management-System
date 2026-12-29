<?php
require_once dirname(__DIR__) . '/connect.php';
require_once dirname(__DIR__) . '/addteacher.php';
require_once dirname(__DIR__) . '/session_admin.php';

$departments = [
    'COE' => 'College of Education',
    'CIT' => 'College of Industrial Technology',
    'SAS' => 'School of Arts and Sciences',
    'CBMA' => 'College of Business Management and Accountancy',
    'CFAC' => 'College of Fisheries and Aquatic Sciences',
    'IIT' => 'Institute of Information Technology',
];

$dlStmt = $conn->prepare('SELECT * FROM deadline ORDER BY id DESC LIMIT 1');
$dlStmt->execute();
$dlFetch = $dlStmt->fetch();
$dlStatus = (int) ($dlFetch['status'] ?? 0);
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
							<h3><i class="fa fa-dashboard"></i> Admin Board</h3>
						</div>
						<div class="title_right">
							<button class="btn btn-primary btn-md pull-right" data-toggle="modal" data-target="#myModal">
								<i class="fa fa-plus"></i> Add Faculty
							</button>
							<?php include dirname(__DIR__) . '/modal_addfaculty.php'; ?>
							<?php include __DIR__ . '/c_p_modal.php'; ?>
						</div>
					</div>
					<div class="clearfix"></div>
					<div class="row">
						<div class="col-md-12 col-sm-12 col-xs-12">
							<div class="x_panel">
								<div class="x_title">
									<h2>Department</h2>
									<div class="clearfix"></div>
								</div>
								<div class="x_content">
									<?php foreach ($departments as $deptCode => $deptTitle) {
										$deptStmt = $conn->prepare('SELECT * FROM faculty WHERE Department = ? ORDER BY id DESC');
										$deptStmt->execute([$deptCode]);
										$deptFaculty = $deptStmt->fetchAll();
										$deptCount = count($deptFaculty);
										?>
									<div class="col-md-4 col-sm-4 col-xs-12">
										<div class="x_panel tile fixed_height_320 overflow_hidden">
											<div class="x_title">
												<h2><?php echo e($deptTitle); ?></h2>
												<div class="clearfix"></div>
											</div>
											<div class="x_content">
												<div class="row">
													<p>Total Number of Faculty: <?php echo $deptCount; ?></p>
												</div>
												<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-<?php echo e($deptCode); ?>">View List</button>
												<div class="modal fade" id="modal-<?php echo e($deptCode); ?>">
													<div class="modal-dialog modal-lg">
														<div class="modal-content">
															<div class="modal-header">
																<button type="button" class="close" data-dismiss="modal">&times;</button>
																<h3>List of Faculty in <?php echo e($deptTitle); ?></h3>
															</div>
															<div class="modal-body">
																<table class="table table-hover table-bordered dept-datatable" style="width:100%;">
																	<thead>
																		<tr>
																			<th class="hidden">ID</th>
																			<th>ID number</th>
																			<th>Name</th>
																			<th>Email</th>
																			<th>Contact No.</th>
																			<th>Department</th>
																			<th>Employee Status</th>
																			<th>Campus</th>
																			<th style="text-align:center;">Action</th>
																		</tr>
																	</thead>
																	<tbody>
																		<?php foreach ($deptFaculty as $value) { ?>
																		<tr>
																			<td class="hidden"><?php echo (int) $value['id']; ?></td>
																			<td><?php echo e($value['faculty_id']); ?></td>
																			<td><?php echo e(trim($value['faculty_Fname'] . ' ' . $value['faculty_Mname'] . ' ' . $value['faculty_Lname'])); ?></td>
																			<td><?php echo e($value['Email']); ?></td>
																			<td><?php echo e($value['Contact_num']); ?></td>
																			<td><?php echo e($value['Department']); ?></td>
																			<td><?php echo e($value['Designation']); ?></td>
																			<td><?php echo e($value['Campus']); ?></td>
																			<td>
																				<a href="../delete_faculty.php?id=<?php echo (int) $value['id']; ?>" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Delete</a>
																				<a href="#edit<?php echo (int) $value['id']; ?>" data-toggle="modal" class="btn btn-success btn-xs"><i class="fa fa-pencil"></i> Edit</a>
																			</td>
																		</tr>
																		<?php } ?>
																	</tbody>
																</table>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<?php } ?>
									<?php
									$allStmt = $conn->prepare('SELECT * FROM faculty');
									$allStmt->execute();
									foreach ($allStmt->fetchAll() as $value) {
										include dirname(__DIR__) . '/modal_edit.php';
									}
									?>
								</div>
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

	<div class="modal fade" id="set_deadline" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<form method="post" action="save_deadline">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="modal-title">Set Clearance Deadline</h4>
					</div>
					<div class="modal-body">
						<?php if ($dlStatus === 0) { ?>
							<input type="date" name="deadline" class="form-control" required>
						<?php } else { ?>
							<p>Current active deadline: <strong><?php echo e($dlFetch['d_date'] ?? ''); ?></strong></p>
							<a href="javascript:;" class="reset_dl btn btn-warning btn-sm">Click here to reset deadline</a>
						<?php } ?>
					</div>
					<div class="modal-footer">
						<span style="float: left" class="save_dl"></span>
						<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
						<?php if ($dlStatus === 0) { ?>
						<button type="submit" class="btn btn-primary">Save</button>
						<?php } ?>
					</div>
				</form>
			</div>
		</div>
	</div>

	<script src="../vendors/jquery/dist/jquery.min.js"></script>
	<script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
	<script src="../vendors/fastclick/lib/fastclick.js"></script>
	<script src="../vendors/nprogress/nprogress.js"></script>
	<script src="../build/js/custom.min.js"></script>
	<script src="../vendors/datatables.net/js/jquery.dataTables.min.js"></script>
	<script src="../vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
	<script src="../vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
	<script src="../vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
	<script src="../vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
	<script src="../vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
	<script src="../vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
	<script src="../vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
	<script src="../vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
	<script src="../vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
	<script src="../vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
	<script src="../vendors/datatables.net-scroller/js/datatables.scroller.min.js"></script>
	<script src="../vendors/jszip/dist/jszip.min.js"></script>
	<script src="../vendors/pdfmake/build/pdfmake.min.js"></script>
	<script src="../vendors/pdfmake/build/vfs_fonts.js"></script>
	<script type="text/javascript">
		jQuery(function(){
			$('form[action="save_deadline"]').on('submit', function(e){
				e.preventDefault();
				var da = $('input[name="deadline"]').val();
				$.ajax({
					type: 'POST',
					url: 'set_deadline.php',
					data: {d_date: da}
				}).done(function(){
					$('.save_dl').text('Deadline has been set');
					setTimeout(function(){ location.reload(); }, 1500);
				});
			});

			$('.reset_dl').on('click', function(e){
				e.preventDefault();
				$.ajax({
					type: 'POST',
					url: 'reset_dl.php'
				}).done(function(){
					$('.save_dl').text('Deadline has been reset');
					setTimeout(function(){ location.reload(); }, 1500);
				});
			});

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

			if ($(".dept-datatable").length) {
				$(".dept-datatable").DataTable({
					dom: "Bfrtip",
					buttons: [
						{ extend: "copy", className: "btn-sm" },
						{ extend: "csv", className: "btn-sm" },
						{ extend: "excel", className: "btn-sm" },
						{ extend: "pdf", className: "btn-sm" },
						{ extend: "print", className: "btn-sm" }
					],
					responsive: true
				});
			}
		});
	</script>
</body>
</html>
