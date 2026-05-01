<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
?>
	<!DOCTYPE html>
	<html>

	<head>
		<title>Dashboard - Category</title>
		<link rel="stylesheet" href="../css/style.css">
		<link rel="stylesheet" href="../css/side-bar.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
	</head>

	<body>
		<?php
		$key = "hhdsfs1263z";
		include "inc/side-nav.php";
		include_once("data/Category.php");
		include_once("../db_conn.php");
		$categories = getAll($conn);

		?>

		<div class="container mt-5">
			<div class="card">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<h2>Category</h2>
						<a href="category-add.php" class="btn btn-primary"> <i class="fa-solid fa-plus fa-xl"></i> Add Category</a>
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
					<?php if ($categories != 0) { ?>
						<table class="table table-striped">
							<thead>
								<tr>
									<th></th>
									<th>Category</th>
									<th>Description</th>
									<th>Date</th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($categories as $category) { ?>
									<tr>
										<th scope="row">#<?= $category['id'] ?></th>
										<td><?= $category['category'] ?></td>
										<td><?= $category['descriptions'] ?></td>
										<td><?= date('Y-m-d', strtotime($category['created_at'])) ?></td>
										<td class="text-end">
											<a href="category-edit.php?id=<?= $category['id'] ?>" class="btn btn-warning" title="edit">
												<i class="fa-regular fa-pen-to-square"></i>
											</a>
											<a href="category-delete.php?id=<?= $category['id'] ?>" class="btn btn-danger" title="delete">
												<i class="fa-solid fa-trash-can"></i>
											</a>
										</td>
									</tr>
								<?php } ?>
							</tbody>
						</table>
					<?php } else { ?>
						<div class="alert alert-warning">
							Empty!
						</div>
					<?php } ?>
				</div>
			</div>
		</div>

		<script>
			var navList = document.getElementById('navList').children;
			navList.item(2).classList.add("active");
		</script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
	</body>

	</html>

<?php } else {
	header("Location: ../admin-login.php");
	exit;
} ?>