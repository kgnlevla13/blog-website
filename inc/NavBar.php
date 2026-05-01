<div class="main-wrapper">
	<div class="mouse-cursor cursor-outer"></div>
	<div class="mouse-cursor cursor-inner"></div>
	<!-- Start Preloader -->
	<div id="my_switcher" class="my_switcher">
		<ul>
			<li>
				<a href="javascript: void(0);" data-theme="light" class="setColor light">
					<span title="Light Mode"><i class="fa-regular fa-sun"></i> Light </span>
				</a>
			</li>
			<li>
				<a href="javascript: void(0);" data-theme="dark" class="setColor dark">
					<span title="Dark Mode"><i class="fa-regular fa-moon"></i> Dark </span>
				</a>
			</li>
		</ul>
	</div>
	<div class="preloader">
		<div class="preloader-inner">
			<div class="preloader-icon">
				<span></span>
				<span></span>
			</div>
		</div>
	</div>
	<!-- Start Header -->
	<header class="header axil-header header-light header-sticky ">
		<div class="header-wrap">
			<div class="row justify-content-between align-items-center">
				<div class="col-xl-3 col-lg-3 col-md-4 col-sm-3 col-12">
					<div class="logo">
						<a href="index.php">
							<img class="dark-logo" src="upload/website/<?= htmlspecialchars($settings['website_logo']) ?>"
								alt="<?= htmlspecialchars($settings['website_title']) ?>">
							<img class="light-logo" src="upload/website/<?= htmlspecialchars($settings['website_logo']) ?>"
								alt="<?= htmlspecialchars($settings['website_title']) ?>">
						</a>
					</div>
				</div>
				<!-- Start Mainmanu Nav -->
				<div class="col-xl-6 d-none d-xl-block">
					<div class="mainmenu-wrapper">
						<nav class="mainmenu-nav">
							<ul class="mainmenu">
								<li><a href="index.php">Home</a></li>
								<li><a href="blog.php">Blog</a></li>
								<li class="menu-item-has-children"><a href="#">Categories</a>
									<ul class="axil-submenu">
										<?php foreach ($categories as $category) { ?>
											<li>
												<a class="hover-flip-item-wrapper" href="category.php?category_id=<?= $category['id'] ?>">
													<span class="hover-flip-item">
														<span data-text="<?= htmlspecialchars($category['category']) ?>">
															<?= htmlspecialchars($category['category']) ?>
														</span>
													</span>
												</a>
											</li>
										<?php } ?>
									</ul>
								</li>
								<li><a href="contact.php">Contact</a></li>
							</ul>
						</nav>
					</div>
				</div>
				<!-- End Mainmanu Nav -->
				<div class="col-xl-3 col-lg-8 col-md-8 col-sm-9 col-12">
					<div class="header-search text-end d-flex align-items-center">
						<form class="header-search-form d-sm-block d-none" role="search" method="GET" action="blog.php">
							<div class="axil-search form-group">
								<button type="submit" class="search-button"><i class="fal fa-search"></i></button>
								<input type="text" class="form-control" placeholder="Search" type="search" name="search">
							</div>
						</form>
						<div class="mobile-search-wrapper d-sm-none d-block">
							<button class="search-button-toggle"><i class="fal fa-search"></i></button>
							<form class="header-search-form">
								<div class="axil-search form-group">
									<button type="submit" class="search-button"><i class="fal fa-search"></i></button>
									<input type="text" class="form-control" placeholder="Search">
								</div>
							</form>
						</div>
						<ul class="metabar-block">
							<?php if ($logged) { ?>
								<li>
									<a href="logout.php">
										@<?= htmlspecialchars($_SESSION['username']) ?>
										<i class="fa-solid fa-arrow-right-from-bracket"></i>
									</a>
								</li>
							<?php } else { ?>
								<li class="nav-item">
									<a class="nav-link" href="login.php">
										<i class="fa-solid fa-user-tie fa-xl"></i>
									</a>
								</li>
							<?php } ?>
						</ul>
						<!-- Start Hamburger Menu  -->
						<div class="hamburger-menu d-block d-xl-none">
							<div class="hamburger-inner">
								<div class="icon"><i class="fal fa-bars"></i></div>
							</div>
						</div>
						<!-- End Hamburger Menu  -->
					</div>
				</div>
			</div>
		</div>
	</header>
	<!-- Start Header -->
	<!-- Start Mobile Menu Area  -->
	<div class="popup-mobilemenu-area">
		<div class="inner">
			<div class="mobile-menu-top">
				<div class="logo">
					<a href="index.php">
						<img class="dark-logo" src="assets/images/logo/logo-black.png" alt="Logo Images">
						<img class="light-logo" src="assets/images/logo/logo-white2.png" alt="Logo Images">
					</a>
				</div>
				<div class="mobile-close">
					<div class="icon">
						<i class="fal fa-times"></i>
					</div>
				</div>
			</div>
			<ul class="mainmenu">
				<li><a href="index.php">Home</a></li>
				<li><a href="blog.php">Blog</a></li>
				<li class="menu-item-has-children"><a href="#">Categories</a>
					<ul class="axil-submenu">
						<?php foreach ($categories as $category) { ?>
							<li>
								<a href="category.php?category_id=<?= $category['id'] ?>">
									<?= htmlspecialchars($category['category']) ?>
								</a>
							</li>
						<?php } ?>
					</ul>
				</li>
				<li><a href="contact.php">Contact</a></li>
			</ul>
		</div>
	</div>
	<!-- End Mobile Menu Area  -->