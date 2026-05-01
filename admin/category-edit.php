<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username']) && isset($_GET['id'])) {
?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Dashboard - Edit Category</title>
        <link rel="stylesheet" href="../css/style.css">
        <link rel="stylesheet" href="../css/side-bar.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    </head>

    <body>
        <?php
        $key = "hhdsfs1263z";
        $id = $_GET['id'];
        include "inc/side-nav.php";
        include_once("data/Category.php");
        include_once("../db_conn.php");
        $categoryx = getById($conn, $id);

        if (isset($_GET['category'])) {
            $category = $_GET['category'];
        } else {
            $category = $categoryx['category'];
            $category_id = $categoryx['id'];
            $descriptions = $categoryx['descriptions'];
        }

        ?>

        <div class="container mt-5">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2>Edit Category</h2>
                        <a href="category.php" class="btn btn-primary"> <i class="fa-solid fa-plus fa-xl"></i> Category List</a>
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
                    <form class="shadow p-3"
                        action="req/Category-edit.php"
                        method="post">
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text"
                                class="form-control"
                                name="category"
                                value="<?= htmlspecialchars($category) ?>">
                            <input type="text"
                                class="form-control"
                                name="id"
                                value="<?= htmlspecialchars($category_id) ?>"
                                hidden>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <input type="text"
                                class="form-control"
                                name="descriptions"
                                value="<?= htmlspecialchars($descriptions) ?>">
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
            navList.item(2).classList.add("active");
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
    </body>

    </html>

<?php } else {
    header("Location: ../admin-login.php");
    exit;
} ?>