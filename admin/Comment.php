<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
?>
	<!DOCTYPE html>
	<html>

	<head>
		<title>Dashboard - Comments</title>
		<link rel="stylesheet" href="../css/style.css">
		<link rel="stylesheet" href="../css/side-bar.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
	</head>

	<body>
		<?php
		$key = "hhdsfs1263z";
		include "inc/side-nav.php";
		include_once("data/Comment.php");
		include_once("data/Post.php");
		include_once("../db_conn.php");
		$comments = getAllComment($conn);
		?>

		<div class="container mt-5">
			<div class="card">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<h2>Comments</h2>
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
					<?php if ($comments != 0) { ?>
						<table class="table table-striped">
							<thead>
								<tr>
									<th></th>
									<th>Post Title</th>
									<th>Comment</th>
									<th>User</th>
									<th>Date</th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($comments as $comment) {
									if (!is_array($comment)) {
										error_log("Expected array, got " . gettype($comment) . " for comment ID " . $comment['comment_id']);
										continue;
									}
								?>
									<tr>
										<th scope="row">#<?= htmlspecialchars($comment['comment_id']) ?></th>
										<td>
											<a href="single_post.php?post_id=<?= htmlspecialchars($comment['post_id']) ?>" class="btn btn-dark" title="Preview">
												<i class="fa-regular fa-eye"></i>
											</a>
											<?php $p = getByIdDeep($conn, $comment['post_id']);
											echo htmlspecialchars($p['post_title']); ?>
										</td>
										<td>
											<?= htmlspecialchars($comment['comment']) ?>
										</td>
										<td>
											<?php
											$u = getUserByID($conn, $comment['user_id']);
											echo '@' . htmlspecialchars($u['username']); ?>
										</td>
										<td><?= htmlspecialchars(date('Y-m-d', strtotime($comment['crated_at']))) ?></td>
										<td class="text-end">
											<a href="comment-delete.php?comment_id=<?= htmlspecialchars($comment['comment_id']) ?>" class="btn btn-danger" title="delete">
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
			navList.item(4).classList.add("active");
		</script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
	</body>

	</html>

<?php } else {
	header("Location: ../admin-login.php");
	exit;
} ?>