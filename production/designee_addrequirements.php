<?php
require_once dirname(__DIR__) . '/session_designee.php';
require_once dirname(__DIR__) . '/connect.php';

$designee_id = (int) $_SESSION['id'];
$statusMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $reqContent = trim((string) ($_POST['message'] ?? ''));
    if ($reqContent !== '') {
        $stmt = $conn->prepare('INSERT INTO requirement (req_content, designee_id) VALUES (?, ?)');
        $stmt->execute([$reqContent, $designee_id]);
        header('Location: designee_addrequirements.php?added=1');
        exit;
    }
    $statusMsg = 'Requirement content cannot be empty.';
}

if (isset($_GET['added'])) {
    $statusMsg = 'Requirement added successfully.';
}

$listStmt = $conn->prepare('SELECT * FROM requirement WHERE designee_id = ? ORDER BY req_id DESC');
$listStmt->execute([$designee_id]);
$existingRequirements = $listStmt->fetchAll();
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
								<h2>Create Requirements</h2>
								<div class="clearfix"></div>
							</div>
							<div class="x_content">
								<?php if ($statusMsg !== '') { ?>
									<div class="alert alert-info"><?php echo e($statusMsg); ?></div>
								<?php } ?>
								<div class="row">
									<div class="col-md-7">
										<form method="POST">
											<div class="form-group">
												<label>Requirement Content</label>
												<textarea class="form-control" rows="6" name="message" required></textarea><br />
												<input type="submit" name="save" value="Save" class="btn btn-primary">
											</div>
										</form>
									</div>
									<div class="col-md-5">
										<h4>Your Existing Requirements</h4>
										<?php if (empty($existingRequirements)) { ?>
											<p class="text-muted">No requirements created yet.</p>
										<?php } else { ?>
											<ul class="list-group">
												<?php foreach ($existingRequirements as $req) { ?>
												<li class="list-group-item"><?php echo e($req['req_content']); ?></li>
												<?php } ?>
											</ul>
										<?php } ?>
									</div>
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

	<script src="../vendors/jquery/dist/jquery.min.js"></script>
	<script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
	<script src="../vendors/fastclick/lib/fastclick.js"></script>
	<script src="../vendors/nprogress/nprogress.js"></script>
	<script src="../vendors/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js"></script>
	<script src="../vendors/switchery/dist/switchery.min.js"></script>
	<script src="../build/js/custom.min.js"></script>
</body>
</html>
