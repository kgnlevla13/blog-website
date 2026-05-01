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
    <title>Contact || <?= htmlspecialchars($settings['website_title']) ?></title>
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

        <!-- Start Banner Area  -->
        <div class="axil-banner banner-style-1 bg_image bg_image--3">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="inner">
                            <h1 class="title">Contact Us</h1>
                            <p class="description">Wherever &#38; whenever you need us. We are here for you – contact us for all your support needs.<br /> be it technical, general queries or information support.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Banner Area  -->
        <!-- Start Post List Wrapper  -->
        <div class="axil-post-list-area axil-section-gap bg-color-white">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2"></div>
                    <div class="col-lg-8 col-xl-8">
                        <!-- Start About Area  -->
                        <div class="axil-about-us">
                            <!-- Start Contact Form  -->
                            <div class="axil-section-gapTop axil-contact-form-area">
                                <h4 class="title mb--10">Send Us a Message</h4>
                                <p class="b3 mb--30">Your email address will not be published. All the fields are required.</p>
                                <form id="contactForm" class="axil-contact-form contact-form--1 row">
                                    <div class="col-lg-4 col-md-4 col-12">
                                        <div class="form-group">
                                            <label for="contact-name">Name</label>
                                            <input name="contact-name" id="contact-name" type="text" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-12">
                                        <div class="form-group">
                                            <label for="contact-phone">Phone</label>
                                            <input type="text" name="contact-phone" id="contact-phone" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-12">
                                        <div class="form-group">
                                            <label for="contact-email" >Email</label>
                                            <input name="contact-email" id="contact-email" type="email" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="contact-message">Message</label>
                                            <textarea name="contact-message" id="contact-message" required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-submit">
                                            <button type="submit" class="axil-button button-rounded btn-primary">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- End Contact Form  -->
                        </div>
                        <!-- End About Area  -->
                    </div>
                    <div class="col-lg-2"></div>
                </div>
            </div>
        </div>
        <!-- End Post List Wrapper  -->

    <?php include 'inc/footer.php'; ?>