<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$logged = false;
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    $logged = true;
    $user_id = $_SESSION['user_id'];
}
$notFound = 0;

include_once("admin/data/Post.php");
include_once("admin/data/setting.php");
include_once("db_conn.php");

$settings = fetchSettings($conn);
$categories = getAllCategories($conn);
$archives = getArchives($conn);

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
?>

<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="<?= htmlspecialchars($settings['website_description']) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($settings['website_keyword']) ?>">
    <meta name="author" content="kgnlevla">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($settings['website_title']) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($settings['website_description']) ?>">
    <meta property="og:image" content="upload/website/<?= htmlspecialchars($settings['website_logo']) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($settings['website_url']) ?>">
    <meta property="og:site_name" content="<?= htmlspecialchars($settings['website_title']) ?>">
    <title>
        <?php
        if (isset($_GET['search'])) {
            echo "search '" . htmlspecialchars($_GET['search']) . "'";
        } else {
            echo htmlspecialchars($settings['website_title']);
        } ?>
    </title>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="upload/website/<?= htmlspecialchars($settings['website_favicon']) ?>">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/vendor/font-awesome.css">
    <link rel="stylesheet" href="assets/css/vendor/slick.css">
    <link rel="stylesheet" href="assets/css/vendor/slick-theme.css">
    <link rel="stylesheet" href="assets/css/vendor/base.css">
    <link rel="stylesheet" href="assets/css/plugins/plugins.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>

    <?php

    include 'inc/NavBar.php';
    include_once("admin/data/Comment.php");

    if (isset($_GET['search'])) {
        $key = $_GET['search'];
        $posts = search($conn, $key, $limit, $offset);
        $totalPosts = countSearchResults($conn, $key);
        if ($posts == 0) {
            $notFound = 1;
        }
    } else {
        $posts = getPostsByPage($conn, $limit, $offset);
        $totalPosts = getTotalPosts($conn);
    }

    $totalPages = ceil($totalPosts / $limit);
    $popularPosts = getPopularPosts($conn, 3);

    ?>
    <!-- Start Breadcrumb Area  -->
    <div class="axil-breadcrumb-area breadcrumb-style-1 bg-color-grey">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner">
                        <h1 class="page-title">
                            <?php
                            if (isset($_GET['search'])) {
                                echo "Search Result : <b>'" . htmlspecialchars($_GET['search']) . "'</b>";
                            } else {
                                echo "Discover Amazing Stories and Insights Today!";
                            } ?>
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb Area  -->
    <!-- Start Post List Wrapper  -->
    <div class="axil-post-list-area axil-section-gap bg-color-white">
        <div class="container">
            <div class="row">
                <?php if ($posts != 0) { ?>
                    <div class="col-lg-8 col-xl-8">
                        <?php foreach ($posts as $post) { {
                                $categoryName = getCategoryNameById($conn, $post['category']);
                        ?>
                                <!-- Start Post List  -->
                                <div class="content-block post-list-view mt--30">
                                    <div class="post-thumbnail">
                                        <a href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                            <img src="upload/blog/<?= $post['cover_url'] ?>" alt="<?= $post['post_title'] ?>">
                                        </a>
                                    </div>
                                    <div class="post-content">
                                        <div class="post-cat">
                                            <div class="post-cat-list">
                                                <a class="hover-flip-item-wrapper" href="#">
                                                    <span class="hover-flip-item">
                                                        <span data-text="<?= htmlspecialchars($categoryName) ?>">
                                                            <?= htmlspecialchars($categoryName) ?>
                                                        </span>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                        <h4 class="title">
                                            <a href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                                <?= $post['post_title'] ?>
                                            </a>
                                        </h4>
                                        <div class="post-meta-wrapper">
                                            <div class="post-meta">
                                                <div class="content">
                                                    <h6 class="post-author-name">
                                                        <a class="hover-flip-item-wrapper" href="author.php">
                                                            <span class="hover-flip-item">
                                                                <span data-text="Administrator">Administrator</span>
                                                            </span>
                                                        </a>
                                                    </h6>
                                                    <ul class="post-meta-list">
                                                        <li>
                                                            <?= date("F-j-Y", strtotime($post['crated_at'])) ?>
                                                        </li>
                                                        <li>
                                                            <?= $post['view_count'] ?>
                                                            <i class="fa-regular fa-eye"></i>
                                                        </li>
                                                        <li>
                                                            <?php echo likeCountByPostID($conn, $post['post_id']); ?>
                                                            <i class="fa-regular fa-heart"></i>
                                                        </li>
                                                        <li>
                                                            <?php echo CountByPostID($conn, $post['post_id']); ?>
                                                            <i class="fa-regular fa-comment"></i>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php }
                        } ?>
                        <!-- End Post List  -->
                    </div>
                <?php } else { ?>
                    <div class="col-lg-8 col-xl-8">
                        <?php if ($notFound) { ?>
                            <div class="alert alert-warning">
                                No search results found
                                <?php echo " - <b>key = '" . htmlspecialchars($_GET['search']) . "'</b>" ?>
                            </div>
                        <?php } else { ?>
                            <div class="alert alert-warning">
                                No posts yet.
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
                <div class="col-lg-4 col-xl-4 mt_md--40 mt_sm--40">
                    <!-- Start Sidebar Area  -->
                    <div class="sidebar-inner">
                        <!-- category Widget -->
                        <div class="axil-single-widget widget widget_dropdown mb--30">
                            <h5 class="widget-title">Categories</h5>
                            <form action="category.php" method="get">
                                <div class="form-group">
                                    <select id="category-select" name="category_id" class="form-control" onchange="this.form.submit()">
                                        <option value="">Select Category</option>
                                        <?php foreach ($categories as $category) { ?>
                                            <option value="<?= $category['id'] ?>">
                                                <?= htmlspecialchars($category['category']) ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </form>
                        </div>
                        <!-- category Widget  -->
                        <!-- archives Widget  -->
                        <div class="axil-single-widget widget widget_dropdown mb--30">
                            <h5 class="widget-title">Archives</h5>
                            <form action="archive.php" method="GET">
                                <select name="archive" onchange="this.form.submit()">
                                    <option value="">Select Month</option>
                                    <?php foreach ($archives as $year => $months) { ?>
                                        <?php foreach ($months as $month) { ?>
                                            <option value="<?= $year ?>-<?= $month['month_number'] ?>">
                                                <?= $month['month_name'] ?> <?= $year ?>
                                            </option>
                                        <?php } ?>
                                    <?php } ?>
                                </select>
                            </form>
                        </div>
                        <!-- archives Widget  -->
                        <!-- Popular Post Widget  -->
                        <div class="axil-single-widget widget widget_postlist mb--30">
                            <h5 class="widget-title">Popular Post</h5>
                            <!-- Start Post List  -->
                            <div class="post-medium-block">
                                <!-- Start Single Post  -->
                                <?php foreach ($popularPosts as $post) { ?>
                                    <div class="content-block post-medium mb--20">
                                        <div class="post-thumbnail">
                                            <a href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                                <img src="upload/blog/<?= $post['cover_url'] ?>" alt="<?= $post['post_title'] ?>">
                                            </a>
                                        </div>
                                        <div class="post-content">
                                            <h6 class="title">
                                                <a href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                                    <?= $post['post_title'] ?>
                                                </a>
                                            </h6>
                                            <div class="post-meta">
                                                <ul class="post-meta-list">
                                                    <li>
                                                        <?= date("F-j-Y", strtotime($post['crated_at'])) ?>
                                                    </li>
                                                    <li>
                                                        <?= $post['view_count'] ?>
                                                        <i class="fa-regular fa-eye"></i>
                                                    </li>
                                                    <li>
                                                        <?php echo likeCountByPostID($conn, $post['post_id']); ?>
                                                        <i class="fa-regular fa-heart"></i>
                                                    </li>
                                                    <li>
                                                        <?php echo CountByPostID($conn, $post['post_id']); ?>
                                                        <i class="fa-regular fa-comment"></i>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <!-- End Single Post  -->
                            </div>
                            <!-- End Post List  -->
                        </div>
                        <!-- Popular Post Widget  -->
                        <!-- newsletter Widget  -->
                        <div class="axil-single-widget widget widget_newsletter mb--30">
                            <!-- Start Post List  -->
                            <div class="newsletter-inner text-center">
                                <h4 class="title mb--15">Never Miss A Post!</h4>
                                <p class="b2 mb--30">Sign up for free and be the first to <br /> get notified about updates.</p>
                                <form action="subscribe.php" method="POST">
                                    <div class="form-group">
                                        <input type="text" name="name" placeholder="Enter Your Name" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="Enter Your Email" required>
                                    </div>
                                    <div class="form-submit">
                                        <button class="cerchio axil-button button-rounded"><span>Subscribe</span></button>
                                    </div>
                                </form>
                            </div>
                            <!-- End Post List  -->
                        </div>
                        <!-- newsletter Widget  -->
                        <!-- Start advert Widget  -->
                        <div class="axil-single-widget widget widget_ads mb--30">
                            <!-- Start Post List  -->
                            <div class="thumbnail">
                                <a href="https://www.lazytech.xyz" target="_blank">
                                    <img src="https://placehold.co/600x900" alt="lazytech universal">
                                </a>
                            </div>
                            <!-- End Post List  -->
                        </div>
                        <!-- End advert Widget  -->
                    </div>
                    <!-- End Sidebar Area  -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Post List Wrapper  -->
    <!-- Pagination -->
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center pagination-lg">
            <?php if ($page > 1) { ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page - 1 ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            <?php } ?>
            <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php } ?>
            <?php if ($page < $totalPages) { ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page + 1 ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </nav>

    <?php
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        echo '<script>
            Swal.fire({
                icon: "success",
                title: "Thank you for subscribing!",
                text: "You will receive updates via email.",
                timer: 3000,
                showConfirmButton: false
            });
        </script>';
    }
    ?>

    <?php include 'inc/footer.php'; ?>