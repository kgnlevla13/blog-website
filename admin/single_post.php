<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username']) && isset($_GET['post_id'])) {
	$post_id = $_GET['post_id'];

	include_once("data/Post.php");
	include_once("../db_conn.php");
	$post = getByIdDeep($conn, $post_id);
	$category = getCategoryById($conn, $post['category']);

?>
	<!DOCTYPE html>
	<html>

	<head>
		<title>Dashboard - <?= $post['post_title'] ?> </title>
		<link rel="stylesheet" href="../css/style.css">
		<link rel="stylesheet" href="../css/side-bar.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
	</head>

	<body>
		<?php
		$key = "hhdsfs1263z";
		include "inc/side-nav.php";
		?>

		<div class="container">
			<div class="card">
				<div class="card-body">
					<div class="image-container">
						<img src="../upload/blog/<?= $post['cover_url'] ?>" alt="<?= $post['post_title'] ?>">
					</div>
					<hr>
					<hr>
					<h1 class="card-title text-center mb-5"><?= $post['post_title'] ?></h1>
					<div class="card-text d-flex justify-content-between mt-10">
						<p>
							<b>Category:</b> <small class="text-body-secondary"><?= $category['category'] ?></small>
						</p>
						<p>
							<b>Date:</b> <small class="text-body-secondary"><?= $post['crated_at'] ?></small>
						</p>
					</div>
					<hr>
					<p class="card-text"><?= $post['post_text'] ?></p>
				</div>
			</div>
		</div>

		<script>
			var navList = document.getElementById('navList').children;
			navList.item(3).classList.add("active");
		</script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
	</body>

	</html>

<?php } else {
	header("Location: ../admin-login.php");
	exit;
} ?>