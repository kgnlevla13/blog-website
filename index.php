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
    <title>Home || <?= htmlspecialchars($settings['website_title']) ?></title>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="upload/website/<?= htmlspecialchars($settings['website_favicon']) ?>">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/levla.css">
    <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/vendor/font-awesome.css">
    <link rel="stylesheet" href="assets/css/vendor/slick.css">
    <link rel="stylesheet" href="assets/css/vendor/slick-theme.css">
    <link rel="stylesheet" href="assets/css/vendor/base.css">
    <link rel="stylesheet" href="assets/css/plugins/plugins.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

    <?php

    include 'inc/NavBar.php';
    include_once("admin/data/Comment.php");

    $sliderPosts = getLatestPosts($conn, 5);
    $recentPosts = getLatestPosts($conn, 7);
    $popularPosts = getPopularPosts($conn, 7);

    ?>

    <!-- Start Banner Area -->
    <div class="slider-area bg-color-grey">
        <div class="axil-slide slider-style-1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="slider-activation axil-slick-arrow">
                            <?php foreach ($sliderPosts as $index => $post) { ?>
                                <?php foreach ($sliderPosts as $index => $post) {
                                    $categoryName = getCategoryNameById($conn, $post['category']);
                                ?>
                                    <!-- Start Single Slide  -->
                                    <div class="content-block <?= $index === 0 ? 'active' : '' ?>">
                                        <!-- Start Post Thumbnail  -->
                                        <div class="post-thumbnail">
                                            <a href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                                <img src="upload/blog/<?= $post['cover_url'] ?>" alt="<?= $post['post_title'] ?>">
                                            </a>
                                        </div>
                                        <!-- End Post Thumbnail  -->
                                        <!-- Start Post Content  -->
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
                                            <h2 class="title">
                                                <a href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                                    <?= $post['post_title'] ?>
                                                </a>
                                            </h2>
                                            <!-- Post Meta  -->
                                            <div class="post-meta-wrapper with-button">
                                                <div class="post-meta">
                                                    <div class="post-author-avatar border-rounded">
                                                        <i class="fa-solid fa-user-secret fa-xl"></i>
                                                    </div>
                                                    <div class="content">
                                                        <h6 class="post-author-name">
                                                            <a class="hover-flip-item-wrapper" href="author.php">
                                                                <span class="hover-flip-item">
                                                                    <span data-text="Administrator">Administrator</span>
                                                                </span>
                                                            </a>
                                                        </h6>
                                                        <ul class="post-meta-list">
                                                            <li><?= date("F-j-Y", strtotime($post['crated_at'])) ?></li>
                                                            <li><?= $post['view_count'] ?> <i class="fa-regular fa-eye"></i></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="read-more-button cerchio">
                                                    <a class="axil-button button-rounded hover-flip-item-wrapper" href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                                        <span class="hover-flip-item">
                                                            <span data-text="Read Post">Read Post</span>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Post Content  -->
                                    </div>
                                    <!-- End Single Slide  -->
                                <?php } ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Banner Area -->
    <!-- Start ad Area  -->
    <div class="axil-featured-post axil-section-gap bg-color-grey">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="axil-banner mb--30">
                        <div class="thumbnail">
                            <a href="#">
                                <img class="w-100" src="https://placehold.co/1230x200" alt="Banner Images">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End ad Area  -->
    <!-- Start Trending Post Area  -->
    <div class="axil-trending-post-area axil-section-gap bg-color-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Start Axil Tab Button  -->
                    <ul class="axil-tab-button nav nav-tabs mt--20" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="recent-post" data-bs-toggle="tab" href="#recentpost" role="tab" aria-controls="recent-post" aria-selected="true">Recent Post</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="popular-post" data-bs-toggle="tab" href="#popularpost" role="tab" aria-controls="popular-post" aria-selected="false">Popular Post</a>
                        </li>
                    </ul>
                    <!-- End Axil Tab Button  -->
                    <!-- Start Axil Tab Content  -->
                    <div class="tab-content">
                        <!-- Recent Post  -->
                        <div class="row trend-tab-content tab-pane fade show active" id="recentpost" role="tabpanel" aria-labelledby="recent-post">
                            <div class="col-lg-8">
                                <!-- Start Single Post  -->
                                <?php $counter = 1; ?>
                                <?php foreach ($recentPosts as $post) { {
                                        $categoryName = getCategoryNameById($conn, $post['category']);
                                ?>
                                        <div class="content-block trend-post post-order-list axil-control">
                                            <div class="post-inner">
                                                <span class="post-order-list">0<?= $counter++ ?></span>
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
                                                    <h3 class="title">
                                                        <a href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                                            <?= $post['post_title'] ?>
                                                        </a>
                                                    </h3>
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
                                                                    <li><?= date("F-j-Y", strtotime($post['crated_at'])) ?></li>
                                                                    <li><?= $post['view_count'] ?> <i class="fa-regular fa-eye"></i></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="post-thumbnail">
                                                <a href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                                    <img src="upload/blog/<?= $post['cover_url'] ?>" alt="<?= $post['post_title'] ?>">
                                                </a>
                                            </div>
                                        </div>
                                <?php }
                                } ?>
                                <!-- End Single Post  -->
                            </div>
                        </div>
                        <!-- Recent Post  -->
                        <!-- Popular Post  -->
                        <div class="row trend-tab-content tab-pane fade" id="popularpost" role="tabpanel" aria-labelledby="popular-post">
                            <div class="col-lg-8">
                                <!-- Start Single Post  -->
                                <?php $counter = 1; ?>
                                <?php foreach ($popularPosts as $post) { {
                                        $categoryName = getCategoryNameById($conn, $post['category']);
                                ?>
                                        <div class="content-block trend-post post-order-list axil-control">
                                            <div class="post-inner">
                                                <span class="post-order-list">0<?= $counter++ ?></span>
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
                                                    <h3 class="title">
                                                        <a href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                                            <?= $post['post_title'] ?>
                                                        </a>
                                                    </h3>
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
                                                                    <li><?= date("F-j-Y", strtotime($post['crated_at'])) ?></li>
                                                                    <li><?= $post['view_count'] ?> <i class="fa-regular fa-eye"></i></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="post-thumbnail">
                                                <a href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                                    <img src="upload/blog/<?= $post['cover_url'] ?>" alt="<?= $post['post_title'] ?>">
                                                </a>
                                            </div>
                                        </div>
                                <?php }
                                } ?>
                                <!-- End Single Post  -->
                            </div>
                        </div>
                        <!-- Popular Post  -->
                    </div>
                    <!-- End Axil Tab Content  -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Trending Post Area  -->

    <?php include 'inc/footer.php'; ?>