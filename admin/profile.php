<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
?>
	<!DOCTYPE html>
	<html>

	<head>
		<title>Dashboard - Administrator</title>
		<link rel="stylesheet" href="../css/style.css">
		<link rel="stylesheet" href="../css/side-bar.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
	</head>

	<body>
		<?php
		$key = "hhdsfs1263z";
		include "inc/side-nav.php";
		include_once("data/Admin.php");
		include_once("../db_conn.php");
		$admin = getByID($conn, $_SESSION['admin_id']);
		?>

		<div class="container mt-5">
			<div class="card">
				<div class="card-body">
					<div class="d-flex justify-content-center align-items-center">
						<h2>Administrator</h2>
					</div>
					<?php if (isset($_GET['error'])) { ?>
						<div class="alert alert-warning">
							<?= htmlspecialchars($_GET['error']) ?>
						</div>
					<?php } ?>
					<?php if (isset($_GET['success'])) { ?>
						<div class="alert alert-success">
							<?= htmlspecialchars($_GET['success']) ?>
						</div>
					<?php } ?>
					<div class="row mt-3 mb-3">
						<!-- Change Profile Info Form -->
						<div class="col-lg-6">
							<div class="card shadow p-3">
								<div class="card-body">
									<h3>Change Profile Info</h3>
									<form action="req/admin-edit.php" method="post">
										<div class="mb-3">
											<label class="form-label">First name</label>
											<input type="text" class="form-control" name="fname" value="<?= $admin['first_name'] ?>">
										</div>
										<div class="mb-3">
											<label class="form-label">Last name</label>
											<input type="text" class="form-control" name="lname" value="<?= $admin['last_name'] ?>">
										</div>
										<div class="mb-3">
											<label class="form-label">User Name</label>
											<input type="text" class="form-control" name="username" value="<?= $admin['username'] ?>">
										</div>
										<div class="mb-3">
											<label class="form-label">Email Address</label>
											<input type="email" class="form-control" name="email" value="<?= $admin['email'] ?>">
										</div>
										<button type="submit" class="btn btn-primary">Change</button>
									</form>
								</div>
							</div>
						</div>

						<!-- Change Password Form -->
						<div class="col-lg-6">
							<div class="card shadow p-3">
								<div class="card-body">
									<h3 id="cpassword">Change Password</h3>
									<?php if (isset($_GET['perror'])) { ?>
										<div class="alert alert-warning">
											<?= htmlspecialchars($_GET['perror']) ?>
										</div>
									<?php } ?>
									<?php if (isset($_GET['psuccess'])) { ?>
										<div class="alert alert-success">
											<?= htmlspecialchars($_GET['psuccess']) ?>
										</div>
									<?php } ?>
									<form action="req/admin-edit-pass.php" method="post">
										<div class="mb-3">
											<label class="form-label">Current Password</label>
											<input type="password" class="form-control" name="cpass">
										</div>
										<div class="mb-3">
											<label class="form-label">New Password</label>
											<input type="password" class="form-control" name="new_pass">
										</div>
										<div class="mb-3">
											<label class="form-label">Confirm Password</label>
											<input type="password" class="form-control" name="cnew_pass">
										</div>
										<button type="submit" class="btn btn-primary">Change Password</button>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
	</body>

	</html>

<?php } else {
	header("Location: ../admin-login.php");
	exit;
} ?>