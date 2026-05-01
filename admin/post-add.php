<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
?>
	<!DOCTYPE html>
	<html>

	<head>
		<title>Dashboard - Create Post</title>
		<link rel="stylesheet" href="../css/style.css">
		<link rel="stylesheet" href="../css/side-bar.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

		<link rel="stylesheet" href="../css/richtext.min.css">
		<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
		<script type="text/javascript" src="../js/jquery.richtext.min.js"></script>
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
					<div class="d-flex justify-content-between align-items-center mb-3">
						<h2>Create Post</h2>
						<a href="post.php" class="btn btn-primary"> <i class="fa-solid fa-list"></i> Post List</a>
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
					<form class="shadow p-3" action="req/post-create.php" method="post" enctype="multipart/form-data">
						<div class="mb-3">
							<label class="form-label">Title</label>
							<input type="text"
								class="form-control"
								name="title">
						</div>
						<div class="mb-3">
							<label class="form-label">Category</label>
							<select name="category" class="form-control">
								<option value="#"> Select Category</option>
								<?php foreach ($categories as $category) { ?>
									<option value="<?= $category['id'] ?>">
										<?= $category['category'] ?></option>
								<?php } ?>
							</select>
						</div>
						<div class="mb-3">
							<label class="form-label">Cover Image</label>
							<input type="file"
								class="form-control"
								name="cover">
						</div>
						<div class="mb-3">
							<label class="form-label">Text</label>
							<textarea
								class="form-control text"
								name="text"></textarea>
						</div>
						<div class="d-flex justify-content-end">
							<button type="submit" class="btn btn-primary">Create</button>
						</div>
					</form>
				</div>
			</div>
		</div>

		<script>
			var navList = document.getElementById('navList').children;
			navList.item(3).classList.add("active");

			$(document).ready(function() {
				$('.text').richText();
			});
		</script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
	</body>

	</html>

<?php } else {
	header("Location: ../admin-login.php");
	exit;
} ?>