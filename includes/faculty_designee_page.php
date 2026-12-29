<?php
/**
 * Shared renderer for faculty-facing designee requirement & submission pages.
 */

function render_faculty_designee_page(?int $designeeId, string $selfFile): void
{
    global $conn, $session_id, $userid, $name, $designation, $pic, $pic_src;

    $uploadError = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['files'])) {
        $reqId = (int) ($_POST['req_id'] ?? 0);
        if ($reqId > 0 && isset($_FILES['file'])) {
            $reqStmt = $conn->prepare('SELECT designee_id FROM requirement WHERE req_id = ? LIMIT 1');
            $reqStmt->execute([$reqId]);
            $reqRow = $reqStmt->fetch();

            if ($reqRow) {
                $targetDesigneeId = (int) $reqRow['designee_id'];
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'csv'];
                $savedName = handle_safe_upload($_FILES['file'], $allowed, dirname(__DIR__) . DIRECTORY_SEPARATOR . 'requirements', 5242880, false);
                if ($savedName !== null) {
                    $ins = $conn->prepare('INSERT INTO requirementstatus (id, req_id, designee_id, file, status) VALUES (?, ?, ?, ?, 0)');
                    $ins->execute([$userid, $reqId, $targetDesigneeId, $savedName]);
                    header('Location: ' . $selfFile);
                    exit;
                }
                $uploadError = 'Invalid file or file too large. Allowed: images, pdf, doc/docx, xls/xlsx, txt, csv (max 5 MB).';
            }
        }
    }

    $unreadStmt = $conn->prepare('SELECT COUNT(*) FROM message WHERE id = ? AND message_status = 0');
    $unreadStmt->execute([$userid]);
    $unreadCount = (int) $unreadStmt->fetchColumn();

    $msgStmt = $conn->prepare('SELECT message.*, designee.designee_name FROM message LEFT JOIN designee ON designee.designee_id = message.designee_id WHERE message.id = ? ORDER BY message.message_id DESC');
    $msgStmt->execute([$userid]);
    $messages = $msgStmt->fetchAll();

    if ($designeeId !== null) {
        $reqListStmt = $conn->prepare('SELECT requirement.*, designee.designee_name FROM requirement JOIN designee ON designee.designee_id = requirement.designee_id WHERE requirement.designee_id = ? ORDER BY requirement.req_id ASC');
        $reqListStmt->execute([$designeeId]);
        $requirements = $reqListStmt->fetchAll();

        $subStmt = $conn->prepare('SELECT requirementstatus.*, requirement.req_content FROM requirementstatus JOIN requirement ON requirement.req_id = requirementstatus.req_id WHERE requirementstatus.designee_id = ? AND requirementstatus.id = ? ORDER BY requirementstatus.reqstat_id DESC');
        $subStmt->execute([$designeeId, $userid]);
        $submissions = $subStmt->fetchAll();
    } else {
        $reqListStmt = $conn->prepare('SELECT requirement.*, designee.designee_name FROM requirement JOIN designee ON designee.designee_id = requirement.designee_id ORDER BY requirement.designee_id ASC, requirement.req_id ASC');
        $reqListStmt->execute();
        $requirements = $reqListStmt->fetchAll();
        $submissions = [];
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
	<link href="../production/stylesheet.css" rel="stylesheet">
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
					<?php include __DIR__ . '/../production/sidebar.php'; ?>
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
					<?php include __DIR__ . '/../message_modal.php'; ?>
					<?php include __DIR__ . '/../production/change_pass_modal.php'; ?>
				</div>
			</div>

			<div class="right_col" role="main">
				<div class="">
					<div class="page-title">
						<div class="title_left">
							<h3>Faculty</h3>
						</div>
					</div>
					<div class="clearfix"></div>
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="x_panel">
							<div class="x_title">
								<h2>Faculty Clearance Requirements</h2>
								<div class="clearfix"></div>
							</div>
							<div class="x_content">
								<?php if ($uploadError !== '') { ?>
									<div class="alert alert-danger"><?php echo e($uploadError); ?></div>
								<?php } ?>
								<div class="row">
									<div class="col-md-12" style="margin-left:10px">
										<h4>Requirements (Click a requirement to upload your file)</h4>
										<?php if (empty($requirements)) { ?>
											<p class="text-muted">No specific requirements posted by this designee yet.</p>
										<?php } else { ?>
										<ol>
											<?php foreach ($requirements as $value) { ?>
											<li>
												<a href="#edit<?php echo (int) $value['req_id']; ?>" data-toggle="modal">
													<?php echo e($value['req_content']); ?>
												</a>
												<?php if ($designeeId === null) { ?>
													<small class="text-muted">(<?php echo e($value['designee_name']); ?>)</small>
												<?php } ?>
											</li>
											<?php include __DIR__ . '/../modal_pass_req.php'; ?>
											<?php } ?>
										</ol>
										<?php } ?>

										<?php if ($designeeId !== null) { ?>
										<table class="table table-bordered">
											<thead>
												<tr>
													<th>Requirement Content</th>
													<th>Passed File</th>
													<th>Requirement Status</th>
												</tr>
											</thead>
											<tbody>
												<?php if (empty($submissions)) { ?>
													<tr><td colspan="3" class="text-center text-muted">No files submitted yet.</td></tr>
												<?php } else { ?>
													<?php foreach ($submissions as $sub) { ?>
													<tr>
														<td><?php echo e($sub['req_content']); ?></td>
														<td><a href="../requirements/<?php echo rawurlencode($sub['file']); ?>" target="_blank" rel="noopener"><?php echo e($sub['file']); ?></a></td>
														<td>
															<?php if ((int) $sub['status'] === 1) { ?>
																<span class="label label-success"><i class="fa fa-check"></i> Approved</span>
															<?php } else { ?>
																<span class="label label-warning">Pending</span>
															<?php } ?>
														</td>
													</tr>
													<?php } ?>
												<?php } ?>
											</tbody>
										</table>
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
	<script src="../build/js/custom.min.js"></script>
	<script>
		$(document).ready(function() {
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
<?php
}
