<?php
session_start();
$logged = false;
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    $logged = true;
    $user_id = $_SESSION['user_id'];
}

if (isset($_GET['post_id'])) {

    include_once("admin/data/Post.php");
    include_once("admin/data/Comment.php");
    include_once("admin/data/setting.php");
    include_once("db_conn.php");

    $id = $_GET['post_id'];

    incrementViewCount($conn, $id);

    $settings = fetchSettings($conn);
    $post = getById($conn, $id);
    $comments = getCommentsByPostID($conn, $id);
    $categories = getAllCategories($conn);

    if ($post == 0) {
        header("Location: blog.php");
        exit;
    }

    $sql = "SELECT * FROM post ORDER BY RAND() LIMIT 3";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
        <title><?= htmlspecialchars($settings['website_title']) ?> || <?= htmlspecialchars($post['post_title']) ?> </title>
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
    </head>

    <body>
        <?php include 'inc/NavBar.php'; ?>
        <!-- Start Banner Area -->
        <div class="banner banner-single-post post-formate post-standard alignwide">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9 mx-auto">
                        <!-- Start Single Slide  -->
                        <div class="content-block">
                            <!-- Start Post Thumbnail  -->
                            <div class="post-thumbnail" style="display: flex; justify-content: center;">
                                <img src="upload/blog/<?= $post['cover_url'] ?>" alt="<?= $post['post_title'] ?>"
                                    style="max-width: 100%; height: auto; transform: scale(1.25);">
                            </div>
                            <!-- End Post Thumbnail  -->
                            <!-- Start Post Content  -->
                            <div class="post-content">
                                <?php if ($post['category'] != 0) {
                                    $categoryName = getCategoryNameById($conn, $post['category']);
                                ?>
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
                                <?php
                                } ?>
                                <h1 class="title"><?= $post['post_title'] ?></h1>
                                <!-- Post Meta  -->
                                <div class="post-meta-wrapper">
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
                                </div>
                            </div>
                            <!-- End Post Content  -->
                        </div>
                        <!-- End Single Slide  -->
                    </div>
                </div>
            </div>
        </div>
        <!-- End Banner Area -->

        <!-- Start Post Single Wrapper  -->
        <div class="post-single-wrapper axil-section-gap bg-color-white">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="axil-post-details">
                            <p class="has-medium-font-size">
                                <?= $post['post_text'] ?>
                            </p>
                            <div class="tagcloud" hidden>
                                <a href="#">Design</a>
                                <a href="#">Life Style</a>
                                <a href="#">Web Design</a>
                                <a href="#">Development</a>
                                <a href="#">Design</a>
                                <a href="#">Life Style</a>
                            </div>
                            <div class="social-share-block">
                                <div class="post-like">
                                    <a href="#">
                                        <?php
                                        $post_id = $post['post_id'];
                                        if ($logged) {
                                            $liked = isLikedByUserID($conn, $post_id, $user_id);
                                            if ($liked) {
                                        ?>
                                                <i class="fal fa-thumbs-up liked like-btn"
                                                    post-id="<?= $post_id ?>"
                                                    liked="1"
                                                    aria-hidden="true"></i>
                                            <?php } else { ?>
                                                <i class="fal fa-thumbs-up like like-btn"
                                                    post-id="<?= $post_id ?>"
                                                    liked="0"
                                                    aria-hidden="true"></i>
                                            <?php }
                                        } else { ?>
                                            <i class="fal fa-thumbs-up" aria-hidden="true"></i>
                                        <?php } ?>
                                        <span>
                                            <?php echo likeCountByPostID($conn, $post['post_id']); ?> Like
                                        </span>
                                    </a>
                                </div>
                                <div class="post-like">
                                    <a href="#">
                                        <i class="fal fa-comment"></i>
                                        <span>
                                            <?php echo CountByPostID($conn, $post['post_id']); ?> Comment
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Start Comment Form Area  -->
                            <div class="axil-comment-area">
                                <!-- Start Comment Respond  -->
                                <div class="comment-respond">
                                    <h4 class="title">Post a comment</h4>
                                    <?php if (!$logged) { ?>
                                        <div class="alert alert-warning text-center" role="alert">
                                            You must be logged in to post a comment.
                                        </div>
                                    <?php } else { ?>
                                        <form action="php/comment.php" method="post" id="comments">
                                            <?php if (isset($_GET['error'])) { ?>
                                                <div class="alert alert-danger" role="alert">
                                                    <?php echo htmlspecialchars($_GET['error']); ?>
                                                </div>
                                            <?php } ?>
                                            <?php if (isset($_GET['success'])) { ?>
                                                <div class="alert alert-success" role="alert">
                                                    <?php echo htmlspecialchars($_GET['success']); ?>
                                                </div>
                                            <?php } ?>
                                            <div class="row row--10">
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <textarea name="comment"></textarea>
                                                        <input type="hidden" class="form-control" name="post_id" value="<?= $id ?>">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-submit cerchio">
                                                        <input name="submit" type="submit" id="submit" class="axil-button button-rounded" value="Post Comment">
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    <?php } ?>
                                </div>
                                <!-- End Comment Respond  -->
                                <!-- Start Comment Area  -->
                                <div class="axil-comment-area">
                                    <h4 class="title">Comments</h4>
                                    <ul class="comment-list">
                                        <!-- Start Single Comment  -->
                                        <?php if ($comments != 0) {
                                            foreach ($comments as $comment) {
                                                $u = getUserByID($conn, $comment['user_id']);
                                        ?>
                                                <li class="comment">
                                                    <div class="comment-body">
                                                        <div class="single-comment">
                                                            <div class="comment-img">
                                                                <i class="fa-solid fa-user-secret fa-xl"></i>
                                                            </div>
                                                            <div class="comment-inner">
                                                                <h6 class="commenter">
                                                                    <a class="hover-flip-item-wrapper" href="#">
                                                                        <span class="hover-flip-item">
                                                                            <span data-text="@<?= $u['username'] ?>">@<?= $u['username'] ?></span>
                                                                        </span>
                                                                    </a>
                                                                </h6>
                                                                <div class="comment-meta">
                                                                    <div class="time-spent"><?= $comment['crated_at'] ?></div>
                                                                </div>
                                                                <div class="comment-text">
                                                                    <p class="b2">
                                                                        <?= $comment['comment'] ?>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                        <?php }
                                        } ?>
                                        <!-- End Single Comment  -->
                                    </ul>
                                </div>
                                <!-- End Comment Area  -->
                            </div>
                            <!-- End Comment Form Area  -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Post Single Wrapper  -->
        <!-- Start More Stories Area  -->
        <div class="axil-more-stories-area axil-section-gap bg-color-grey">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title">
                            <h2 class="title">More Stories</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php foreach ($posts as $post): ?>
                        <!-- Start Stories Post  -->
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <!-- Start Post List  -->
                            <div class="post-stories content-block mt--30">
                                <div class="post-thumbnail">
                                    <a href="blog-view.php?post_id=<?= $post['post_id'] ?>">
                                        <img src="upload/blog/<?= $post['cover_url'] ?>" alt="<?= $post['post_title'] ?>">
                                    </a>
                                </div>
                                <div class="post-content">
                                    <div class="post-cat">
                                        <div class="post-cat-list">
                                            <a href="#"><?= getCategoryNameById($conn, $post['category']) ?></a>
                                        </div>
                                    </div>
                                    <h5 class="title"><a href="blog-view.php?post_id=<?= $post['post_id'] ?>"><?= $post['post_title'] ?></a></h5>
                                </div>
                            </div>
                            <!-- End Post List  -->
                        </div>
                        <!-- End Stories Post  -->
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <!-- End More Stories Area  -->

        <?php include 'inc/footer.php'; ?>
    <?php } else {
    header("Location: blog.php");
    exit;
} ?>