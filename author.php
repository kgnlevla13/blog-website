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
    <title>Author || <?= htmlspecialchars($settings['website_title']) ?></title>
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

</head>

<body>

<?php

include 'inc/NavBar.php';
include_once("admin/data/Comment.php");

if (isset($_GET['search'])) {
    $key = $_GET['search'];
    $posts = search($conn, $key);
    if ($posts == 0) {
        $notFound = 1;
    }
} else {
    $posts = getAll($conn);
}

$popularPosts = getPopularPosts($conn, 3);

?>
        <!-- Start Author Area  -->
        <div class="axil-author-area axil-author-banner bg-color-grey">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="about-author">
                            <div class="media">
                                <div class="thumbnail">
                                    <a href="#">
                                        <img src="assets/images/post-images/author/author.png" alt="Author Images">
                                    </a>
                                </div>
                                <div class="media-body">
                                    <div class="author-info">
                                        <h1 class="title"><a href="#">Kağan Levla</a></h1>
                                        <span class="b3 subtitle">jr+ full stack developer</span>
                                    </div>
                                    <div class="content">
                                        <p class="b1 description">
                                            At 30+ years old, my favorite compliment is being told that I look like my mom. Seeing myself in her image, like this daughter up top, makes me so proud of how far I’ve come, and so thankful for where I come from
                                        </p>
                                        <ul class="social-share-transparent size-md">
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="#"><i class="far fa-envelope"></i></a></li>
                                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Author Area  -->
        <!-- Start Post List Wrapper  -->
        <div class="axil-post-list-area axil-section-gap bg-color-white">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="page-title">
                            <h2 class="title mb--40 text-center">Articles By This Author</h2>
                        </div>
                    </div>
                <?php if ($posts != 0) { ?>
                    <div class="col-lg-8 mx-auto">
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
                    <main class="main-blog p-2">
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
                    </main>
                <?php } ?>
                </div>
            </div>
        </div>
        <!-- End Post List Wrapper  -->
        <?php include 'inc/footer.php'; ?>