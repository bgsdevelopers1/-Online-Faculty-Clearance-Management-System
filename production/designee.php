<?php
require_once dirname(__DIR__) . '/session_designee.php';
require_once dirname(__DIR__) . '/connect.php';

$designee_id = (int) $_SESSION['id'];

$coursePrograms = [
    16 => 'BSCE',
    17 => 'BSIT',
    18 => 'BSED',
    19 => 'BEED',
    20 => 'BSIS',
    21 => 'BSHRM',
    22 => 'BS Info Tech',
    23 => 'BTTE',
    24 => 'BSA',
    25 => 'BSBA',
    26 => 'BSOA',
    27 => 'BSE',
    28 => 'BSAccT',
    29 => 'BSF',
    30 => 'BS Crim',
];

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

$approvalCol = $approvalColumns[$designee_id] ?? 'is_area_approval';

if (isset($coursePrograms[$designee_id])) {
    $sql = 'SELECT faculty.*, clearance.* FROM faculty JOIN clearance ON clearance.id = faculty.id WHERE faculty.status = 0 AND faculty.course_program = ? ORDER BY faculty.id DESC';
    $stmt = $conn->prepare($sql);
    $stmt->execute([$coursePrograms[$designee_id]]);
} else {
    $sql = 'SELECT faculty.*, clearance.* FROM faculty JOIN clearance ON clearance.id = faculty.id WHERE faculty.status = 0 ORDER BY faculty.id DESC';
    $stmt = $conn->prepare($sql);
    $stmt->execute();
}
$facultyList = $stmt->fetchAll();

$pendingStmt = $conn->prepare('SELECT id, COUNT(*) AS cnt FROM requirementstatus WHERE status = 0 AND designee_id = ? GROUP BY id');
$pendingStmt->execute([$designee_id]);
$pendingCounts = [];
foreach ($pendingStmt->fetchAll() as $pRow) {
    $pendingCounts[(int) $pRow['id']] = (int) $pRow['cnt'];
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
	<link href="../vendors/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.min.css" rel="stylesheet"/>
	<link href="../vendors/switchery/dist/switchery.min.css" rel="stylesheet">
	<link href="../build/css/custom.min.css" rel="stylesheet">
	<link rel="icon" href="../images/green-chmsc-official-logo.png">
</head>
<body class="nav-md">
	<div class="container body">
		<div class="main_container">
			<div class="col-md-3 left_col menu_fixed">
				<div class="left_col scroll-view">
					<div class="navbar nav_title" style="border: 0;">
						<a href="designee.php" class="site_title"><i class="fa fa-heart"></i> <span>CHMSC</span></a>
					</div>
					<div class="clearfix"></div>
					<div class="profile">
						<div class="profile_pic">
							<img src="images/img.jpg" alt="..." class="img-circle profile_img">
						</div>
						<div class="profile_info">
							<span>Welcome,</span>
							<h2><?php echo e($name_designee); ?></h2>
						</div>
					</div>
					<br />
					<?php include __DIR__ . '/sidebar_designee.php'; ?>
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
									<img src="images/img.jpg" alt=""><?php echo e($name_designee); ?>
									<span class="fa fa-angle-down"></span>
								</a>
								<ul class="dropdown-menu dropdown-usermenu pull-right">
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
							<h3><?php echo e($name_designee); ?></h3>
						</div>
					</div>
					<div class="clearfix"></div>
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="x_panel">
							<div class="x_title">
								<h2>List of Faculty</h2>
								<div class="clearfix"></div>
							</div>
							<div class="x_content">
								<table id="datatable-buttons" class="table table-striped table-bordered">
									<thead>
										<tr>
											<th class="hidden">ID</th>
											<th>Id no.</th>
											<th>Name</th>
											<th>Email</th>
											<th>Contact No.</th>
											<th>Department</th>
											<th>Employee Status</th>
											<th>Status</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($facultyList as $value) {
											$facId = (int) $value['id'];
											$isApproved = ((int) ($value[$approvalCol] ?? 0)) === 1;
											$pendingCount = $pendingCounts[$facId] ?? 0;
											?>
										<tr>
											<td class="hidden"><?php echo $facId; ?></td>
											<td><?php echo e($value['faculty_id']); ?></td>
											<td><?php echo e(trim($value['faculty_Fname'] . ' ' . $value['faculty_Mname'] . ' ' . $value['faculty_Lname'])); ?></td>
											<td><?php echo e($value['Email']); ?></td>
											<td><?php echo e($value['Contact_num']); ?></td>
											<td><?php echo e($value['Department']); ?></td>
											<td><?php echo e($value['Designation']); ?></td>
											<td class="center" style="text-align:center; width: 15%;">
												<form action="../update_facultystatus.php" method="post">
													<input value="<?php echo $facId; ?>" type="hidden" name="id">
													<?php if (!$isApproved) { ?>
														<div class="form-group">
															<label>
																<input type="checkbox" class="js-switch" onchange="this.form.submit()" /> Unapproved
															</label>
															<noscript><button type="submit" class="btn btn-xs btn-primary">Approve</button></noscript>
														</div>
													<?php } else { ?>
														<div class="form-group">
															<label>
																<input type="checkbox" class="js-switch" checked disabled /> &nbsp;Approved
															</label>
														</div>
													<?php } ?>
												</form>
											</td>
											<td>
												<form action="designee_view_status.php" method="post" style="display:inline-block;">
													<button type="button" data-toggle="modal" data-target="#edit<?php echo $facId; ?>" class="btn btn-success btn-sm" <?php echo $isApproved ? 'disabled' : ''; ?>>
														<i class="fa fa-envelope-o"></i>
													</button>
													<input type="hidden" name="haydi" value="<?php echo $facId; ?>">
													<button type="submit" class="btn btn-primary btn-sm" <?php echo $isApproved ? 'disabled' : ''; ?>>
														<i class="fa fa-eye"></i>
														<span class="badge bg-green"><?php echo $pendingCount; ?></span>
													</button>
												</form>
												<?php include dirname(__DIR__) . '/modal_sentmessage.php'; ?>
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
	<script src="../vendors/switchery/dist/switchery.min.js"></script>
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
	<script>
		$(document).ready(function() {
			if ($("#datatable-buttons").length) {
				$("#datatable-buttons").DataTable({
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
