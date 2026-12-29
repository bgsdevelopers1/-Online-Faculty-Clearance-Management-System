<?php
require_once dirname(__DIR__) . '/session.php';
require_once dirname(__DIR__) . '/connect.php';

$uploadError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['files'])) {
    if (isset($_FILES['file'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $savedName = handle_safe_upload($_FILES['file'], $allowed, dirname(__DIR__) . DIRECTORY_SEPARATOR . 'requirements', 5242880, true);
        if ($savedName !== null) {
            $sql2 = $conn->prepare('UPDATE faculty SET faculty_picture = ? WHERE id = ?');
            $sql2->execute([$savedName, $userid]);
            header('Location: edit_picture.php');
            exit;
        }
        $uploadError = 'Please upload a valid image file (jpg, jpeg, png, gif, webp, max 5 MB).';
    }
}

$unreadStmt = $conn->prepare('SELECT COUNT(*) FROM message WHERE id = ? AND message_status = 0');
$unreadStmt->execute([$userid]);
$unreadCount = (int) $unreadStmt->fetchColumn();

$msgStmt = $conn->prepare('SELECT message.*, designee.designee_name FROM message LEFT JOIN designee ON designee.designee_id = message.designee_id WHERE message.id = ? ORDER BY message.message_id DESC');
$msgStmt->execute([$userid]);
$messages = $msgStmt->fetchAll();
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
					<div class="clearfix"></div>
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="x_panel">
							<div class="x_title">
								<h2>Edit Image</h2>
								<div class="clearfix"></div>
							</div>
							<div class="x_content">
								<?php if ($uploadError !== '') { ?>
									<div class="alert alert-danger"><?php echo e($uploadError); ?></div>
								<?php } ?>
								<div class="row">
									<div class="col-md-4">
										<img src="<?php echo e($pic_src); ?>" alt="Current Profile Picture" style="max-width: 180px; border: 1px solid #ddd; padding: 4px;" />
									</div>
									<div class="col-md-8">
										<form method="POST" enctype="multipart/form-data">
											<h4>Image</h4><br />
											<h5>Attach Picture Here</h5>
											<img id="blah" src="<?php echo e($pic_src); ?>" alt="Preview" style="max-width:150px; max-height:200px; display:block; margin-bottom:10px;" />
											<input type="file" name="file" accept="image/*" onchange="readURL(this);" required> <br />
											<button type="submit" name="files" class="btn btn-primary pull-right">Submit</button>
										</form>
										<?php include __DIR__ . '/change_pass_modal.php'; ?>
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
	<script type="text/javascript">
		function readURL(input) {
			if (input.files && input.files[0]) {
				var reader = new FileReader();
				reader.onload = function (e) {
					$('#blah').attr('src', e.target.result).width(150).height(200);
				};
				reader.readAsDataURL(input.files[0]);
			}
		}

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
