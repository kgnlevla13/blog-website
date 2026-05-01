<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
?>
	<!DOCTYPE html>
	<html>

	<head>
		<title>Dashboard - Users</title>
		<link rel="stylesheet" href="../css/style.css">
		<link rel="stylesheet" href="../css/side-bar.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
	</head>

	<body>
		<?php
		$key = "hhdsfs1263z";
		include "inc/side-nav.php";
		include_once("data/User.php");
		include_once("../db_conn.php");
		$users = getAll($conn);
		?>

		<div class="container mt-5">
			<div class="card">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<h2>Users</h2>
						<!-- <a href="add-user.php" class="btn btn-primary"> <i class="fa-solid fa-plus fa-xl"></i> Add User</a> -->
					</div>
					<table class="table table-striped">
						<thead>
							<tr>
								<th></th>
								<th>Name</th>
								<th>Username</th>
								<th>Email</th>
								<th></th>
							</tr>
						</thead>
						<tbody>
							<?php
							foreach ($users as $user) {
							?>
								<tr>
									<th scope="row">#<?= $user['id'] ?></td>
									<td><?= $user['fname'] ?></td>
									<td><?= $user['username'] ?></td>
									<td><?= $user['email'] ?></td>
									<td class="text-end">
										<!-- <a href="user-edit.php?user_id=<?= $user['id'] ?>" class="btn btn-warning" title="edit">
											<i class="fa-regular fa-pen-to-square"></i>
										</a> -->
										<a href="user-delete.php?user_id=<?= $user['id'] ?>" class="btn btn-danger" title="delete">
											<i class="fa-solid fa-trash-can"></i>
										</a>
									</td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>

		<script>
			var navList = document.getElementById('navList').children;
			navList.item(6).classList.add("active");
		</script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
	</body>

	</html>

<?php } else {
	header("Location: ../admin-login.php");
	exit;
} ?>