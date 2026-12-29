<?php
require_once dirname(__DIR__) . '/connect.php';
require_once dirname(__DIR__) . '/session_designee.php';

$user_id = (int) $_SESSION['id'];
$targetFacultyId = (int) ($_POST['haydi'] ?? $_GET['id'] ?? 0);

$facRow = null;
$submissions = [];
if ($targetFacultyId > 0) {
    $facStmt = $conn->prepare('SELECT * FROM faculty WHERE id = ? LIMIT 1');
    $facStmt->execute([$targetFacultyId]);
    $facRow = $facStmt->fetch();

    if ($facRow) {
        $subStmt = $conn->prepare(
            'SELECT requirementstatus.*, requirement.req_content FROM requirementstatus JOIN requirement ON requirement.req_id = requirementstatus.req_id WHERE requirementstatus.designee_id = ? AND requirementstatus.id = ? ORDER BY requirementstatus.reqstat_id DESC'
        );
        $subStmt->execute([$user_id, $targetFacultyId]);
        $submissions = $subStmt->fetchAll();
    }
}

$facultyName = $facRow
    ? trim($facRow['faculty_Fname'] . ' ' . $facRow['faculty_Mname'] . ' ' . $facRow['faculty_Lname'])
    : 'Faculty Not Selected';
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
							<h3><a href="designee.php"><i class="fa fa-arrow-left"></i> Back</a></h3>
						</div>
					</div>
					<div class="clearfix"></div>
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="x_panel">
							<div class="x_title">
								<h2><?php echo e($facultyName); ?></h2>
								<div class="clearfix"></div>
							</div>
							<div class="x_content col-md-12">
								<table class="table table-hover table-bordered">
									<thead>
										<tr>
											<th>Requirement Content</th>
											<th>Passed Requirement</th>
											<th>Requirement Status</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php if (empty($submissions)) { ?>
											<tr><td colspan="4" class="text-center text-muted">No requirement submissions found for this faculty member.</td></tr>
										<?php } else { ?>
											<?php foreach ($submissions as $value) {
												$isApproved = ((int) $value['status']) === 1;
												?>
											<tr>
												<td><?php echo e($value['req_content']); ?></td>
												<td><a href="../requirements/<?php echo rawurlencode($value['file']); ?>" download><?php echo e($value['file']); ?></a></td>
												<td>
													<form action="../update_requirement_status.php" method="post">
														<input type="hidden" name="reqstat_id" value="<?php echo (int) $value['reqstat_id']; ?>">
														<input type="hidden" name="haydi" value="<?php echo (int) $value['id']; ?>">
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
													<?php if ($isApproved) { ?>
														<button type="button" class="btn btn-danger btn-xs" disabled><i class="fa fa-trash"></i> Drop</button>
													<?php } else { ?>
														<a href="../delete_requirement.php?id=<?php echo (int) $value['reqstat_id']; ?>" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Drop</a>
													<?php } ?>
												</td>
											</tr>
											<?php } ?>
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
	<script src="../vendors/switchery/dist/switchery.min.js"></script>
	<script src="../build/js/custom.min.js"></script>
</body>
</html>
