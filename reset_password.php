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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST['token'];
    $new_password = $_POST['new_password'];

    if (empty($token) || empty($new_password)) {
        header("Location: reset_password.php?error=All fields are required&token=$token");
        exit;
    }

    $user = getUserByToken($conn, $token);
    if (!$user) {
        header("Location: reset_password.php?error=Invalid token&token=$token");
        exit;
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    updatePassword($conn, $user['id'], $hashed_password);

    deleteToken($conn, $token);

    header("Location: login.php?success=Password has been reset successfully");
}

function getUserByToken($conn, $token) {
    $sql = "SELECT users.* FROM users JOIN password_resets ON users.id = password_resets.user_id WHERE password_resets.token = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$token]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updatePassword($conn, $user_id, $hashed_password) {
    $sql = "UPDATE users SET password = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$hashed_password, $user_id]);
}

function deleteToken($conn, $token) {
    $sql = "DELETE FROM password_resets WHERE token = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$token]);
}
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
    <title>Reset Password || <?= htmlspecialchars($settings['website_title']) ?></title>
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
                            <h4 class="title mb--10 text-center">Reset Password</h4>
                            <?php if (isset($_GET['error'])) { ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo htmlspecialchars($_GET['error']); ?>
                                </div>
                            <?php } ?>
                            <form action="reset_password.php" method="post" class="axil-contact-form contact-form--1 row" onsubmit="validatePasswords(event)">
                                <input type="hidden" name="token" value="<?php echo isset($_GET['token']) ? htmlspecialchars($_GET['token']) : ''; ?>">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="new_password">New Password</label>
                                        <input type="password" class="form-control" name="new_password" id="new_password">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="confirm_password">Confirm Password</label>
                                        <input type="password" class="form-control" name="confirm_password" id="confirm_password">
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-center">
                                    <div class="form-submit align-items-center">
                                        <button type="submit" class="axil-button btn-primary">Reset Password</button>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div id="passwordError" class="text-danger text-center mt-2" style="display: none;"></div>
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
            var password = document.getElementById('new_password').value;
            var confirmPassword = document.getElementById('confirm_password').value;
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
</body>

</html>