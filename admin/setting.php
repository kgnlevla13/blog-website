<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Dashboard - Website Setting</title>
        <link rel="stylesheet" href="../css/style.css">
        <link rel="stylesheet" href="../css/side-bar.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    </head>

    <body>
        <?php
        $key = "hhdsfs1263z";
        include "inc/side-nav.php";
        include_once("data/setting.php");
        include_once("../db_conn.php");

        $settings = fetchSettings($conn);
        ?>

        <div class="container mt-5">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2>Website Setting</h2>
                    </div>
                    <?php if (isset($_GET['error'])) { ?>
                        <div class="alert alert-warning">
                            <?= htmlspecialchars($_GET['error']) ?>
                        </div>
                    <?php } ?>
                    <?php if (isset($_GET['success'])) { ?>
                        <div class="alert alert-success">
                            <?= htmlspecialchars($_GET['success']) ?>
                        </div>
                    <?php } ?>
                    <form class="shadow p-3" action="req/setting.php" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <h4 class="mb-5" style="text-align: center; text-decoration: underline;">Website Name</h4>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Website Title</label>
                                <input type="text" class="form-control" name="website_title" value="<?= htmlspecialchars($settings['website_title']) ?>">
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Website URL</label>
                                <input type="text" class="form-control" name="website_url" value="<?= htmlspecialchars($settings['website_url']) ?>">
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <h4 class="mb-5" style="text-align: center; text-decoration: underline;">Website Image</h4>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Website Logo</label>
                                <div class="d-flex align-items-center">
                                    <input type="file" class="form-control me-3" name="website_logo">
                                    <img src="../upload/website/<?= htmlspecialchars($settings['website_logo']) ?>" width="200">
                                    <input type="hidden" name="current_website_logo" value="<?= htmlspecialchars($settings['website_logo']) ?>">
                                </div>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Website Favicon</label>
                                <div class="d-flex align-items-center">
                                    <input type="file" class="form-control me-3" name="website_favicon">
                                    <img src="../upload/website/<?= htmlspecialchars($settings['website_favicon']) ?>" width="200">
                                    <input type="hidden" name="current_website_favicon" value="<?= htmlspecialchars($settings['website_favicon']) ?>">
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <h4 class="mb-5" style="text-align: center; text-decoration: underline;">Website Meta</h4>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Website Keyword</label>
                                <input type="text" class="form-control" name="website_keyword" value="<?= htmlspecialchars($settings['website_keyword']) ?>">
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Website Description</label>
                                <textarea class="form-control text" name="website_description"><?= htmlspecialchars($settings['website_description']) ?></textarea>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <h4 class="mb-5" style="text-align: center; text-decoration: underline;">Social Media</h4>
                            <div class="mb-3 col-md-4">
                                <label class="form-label">Facebook</label>
                                <input type="text" class="form-control" name="facebook" value="<?= htmlspecialchars($settings['facebook']) ?>">
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label">Instagram</label>
                                <input type="text" class="form-control" name="instagram" value="<?= htmlspecialchars($settings['instagram']) ?>">
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label">Twitter</label>
                                <input type="text" class="form-control" name="twitter" value="<?= htmlspecialchars($settings['twitter']) ?>">
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <h4 class="mb-5" style="text-align: center; text-decoration: underline;">SMTP Configuration</h4>
                            <div class="mb-3 col-md-3">
                                <label class="form-label">SMTP Host</label>
                                <input type="text" class="form-control" name="smtp_host" value="<?= htmlspecialchars($settings['smtp_host']) ?>">
                            </div>
                            <div class="mb-3 col-md-3">
                                <label class="form-label">SMTP Port</label>
                                <input type="text" class="form-control" name="smtp_port" value="<?= htmlspecialchars($settings['smtp_port']) ?>">
                            </div>
                            <div class="mb-3 col-md-3">
                                <label class="form-label">SMTP Username</label>
                                <input type="text" class="form-control" name="smtp_username" value="<?= htmlspecialchars($settings['smtp_username']) ?>">
                            </div>
                            <div class="mb-3 col-md-3">
                                <label class="form-label">SMTP Password</label>
                                <input type="password" class="form-control" name="smtp_password" value="<?= htmlspecialchars($settings['smtp_password']) ?>">
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            var navList = document.getElementById('navList').children;
            navList.item(1).classList.add("active");
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
    </body>

    </html>

<?php } else {
    header("Location: ../admin-login.php");
    exit;
} ?>