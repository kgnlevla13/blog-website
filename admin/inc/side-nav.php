<?php

if (isset($key) && $key == "hhdsfs1263z") {
?>
	<input type="checkbox" id="checkbox">
	<header class="header">
		<h2 class="u-name">Levla <b>Blog</b>
			<label for="checkbox">
				<i id="navbtn" class="fa fa-bars" aria-hidden="true"></i>
			</label>
		</h2>
		<div class="d-flex align-items-center main-profile-link" title="website">
			<a href="../index.php" target="_blank">
				<i class="fa-solid fa-code"></i>
				<span>WebSite</span>
			</a>
		</div>
		<div class="dropdown main-profile-link" title="profile">
			<a href="#" class="dropdown-toggle" id="profileDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<span>@<?php echo $_SESSION['username']; ?></span>
			</a>
			<div class="dropdown-menu" aria-labelledby="profileDropdown">
				<a class="dropdown-item" href="profile.php">
					<i class="fa fa-user" aria-hidden="true"></i>&nbsp;
					Profile
				</a>
				<a class="dropdown-item" href="../logout.php">
					<i class="fa-solid fa-arrow-right-from-bracket"></i>&nbsp;
					Logout
				</a>
			</div>
		</div>
	</header>
	<div class="body">
		<nav class="side-bar">
			<div class="user-p">
			</div>
			<ul id="navList">
				<hr>
				<li>
					<a href="setting.php">
						<i class="fa-solid fa-sliders"></i>
						<span>Setting</span>
					</a>
				</li>
				<li>
					<a href="category.php">
						<i class="fa fa-window-restore"></i>
						<span>Category</span>
					</a>
				</li>
				<li>
					<a href="post.php">
						<i class="fa-solid fa-list"></i>
						<span>Post</span>
					</a>
				</li>
				<li>
					<a href="comment.php">
						<i class="fa-regular fa-comments"></i>
						<span>Comment</span>
					</a>
				</li>
				<li>
					<a href="contact.php">
						<i class="fa-regular fa-envelope"></i>
						<span>Contact</span>
					</a>
				</li>
				<li>
					<a href="users.php">
						<i class="fa-solid fa-users"></i>
						<span>Users</span>
					</a>
				</li>
				<hr>
				<li>
					<a href="mailto:hello@levlablog.xyz">
						<i class="fa-solid fa-headset"></i>
						<span>Support</span>
					</a>
				</li>
			</ul>
		</nav>
		<section class="section-1">

		<?php } ?>