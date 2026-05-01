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
    <title>SignUP || <?= htmlspecialchars($settings['website_title']) ?></title>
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
                            <h4 class="title mb--10 text-center">Create Account</h4>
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
                            <form action="php/signup.php" method="post" class="axil-contact-form contact-form--1 row">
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
                                        <label for="email">Email</label>
                                        <input type="email"
                                            class="form-control"
                                            name="email"
                                            value="<?php echo (isset($_GET['email'])) ? htmlspecialchars($_GET['email']) : "" ?>">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="fname">Full Name</label>
                                        <input type="text"
                                            class="form-control"
                                            name="fname"
                                            value="<?php echo (isset($_GET['fname'])) ? htmlspecialchars($_GET['fname']) : "" ?>">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <input type="password" class="form-control" name="pass" id="password">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="cpassword">Confirm Password</label>
                                        <input type="password" class="form-control" name="cpass" id="cpassword">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <div id="passwordError" class="text-danger" style="display: none;"></div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-submit d-flex justify-content-between align-items-center">
                                        <button type="submit" class="axil-button button-rounded btn-primary" onclick="validatePasswords(event)">Sign Up</button>
                                        <a href="login.php" class="link-secondary">Login</a>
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

    <script>
        function validatePasswords(event) {
            var password = document.getElementById('password').value;
            var confirmPassword = document.getElementById('cpassword').value;
            var passwordError = document.getElementById('passwordError');
            var passwordCriteria = /^(?=.*[A-Z])(?=.*\d).+$/;

            if (password !== confirmPassword) {
                passwordError.textContent = 'Passwords do not match.';
                passwordError.style.display = 'block';
                event.preventDefault();
            } else if (!passwordCriteria.test(password)) {
                passwordError.textContent = 'Password must contain at least one uppercase letter and one digit.';
                passwordError.style.display = 'block';
                event.preventDefault();
            } else {
                passwordError.style.display = 'none';
            }
        }
    </script>