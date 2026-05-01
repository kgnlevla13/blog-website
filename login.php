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
    <title>Login || <?= htmlspecialchars($settings['website_title']) ?></title>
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

    <?php include 'inc/NavBar.php'; ?>
    <!-- Start Post List Wrapper  -->
    <div class="axil-post-list-area axil-section-gap bg-color-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-3"></div>
                <div class="col-lg-6">
                    <!-- Start About Area  -->
                    <div class="axil-about-us">
                        <!-- Start Contact Form  -->
                        <div class="axil-section-gapTop axil-contact-form-area">
                            <h4 class="title mb--10 text-center">Login</h4>
                            <?php if (isset($_GET['error'])) { ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo htmlspecialchars($_GET['error']); ?>
                                </div>
                            <?php } ?>
                            <form action="php/login.php" method="post" class="axil-contact-form contact-form--1 row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="uname">User Name</label>
                                        <input type="text"
                                            class="form-control"
                                            name="uname"
                                            value="<?php echo (isset($_GET['uname'])) ? htmlspecialchars($_GET['uname']) : "" ?>">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <input type="password" class="form-control" name="pass">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-submit d-flex justify-content-between align-items-center">
                                        <a href="admin-login.php" class="link-secondary">Admin</a>
                                        <button type="submit" class="axil-button btn-primary">Login</button>
                                        <a href="signup.php" class="link-secondary">SignUp</a>
                                    </div>
                                </div>
                                <hr>
                                <div class="col-12 d-flex justify-content-center">
                                    <div class="form-submit align-items-center">
                                        <a href="forgot.php" class="link-secondary">forgot password.?</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- End Contact Form  -->
                    </div>
                    <!-- End About Area  -->
                </div>
                <div class="col-lg-3"></div>
            </div>
        </div>
    </div>
    <!-- End Post List Wrapper  -->