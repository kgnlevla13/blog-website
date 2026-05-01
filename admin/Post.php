<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
    include_once("../db_conn.php");
    include_once("data/Post.php");
    include_once("data/Comment.php");

    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    $totalPosts = getTotalPosts($conn);
    $totalPages = ceil($totalPosts / $limit);

    $posts = getPostsByPage($conn, $limit, $offset);
?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Dashboard - Posts</title>
        <link rel="stylesheet" href="../css/style.css">
        <link rel="stylesheet" href="../css/side-bar.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    </head>

    <body>
        <?php
        $key = "hhdsfs1263z";
        include "inc/side-nav.php";
        ?>

        <div class="container mt-5">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2>Posts</h2>
                        <a href="post-add.php" class="btn btn-primary"> <i class="fa-solid fa-plus fa-xl"></i> Add Post</a>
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
                    <?php if ($posts) { ?>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Views</th>
                                    <th>Likes</th>
                                    <th>Comments</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($posts as $post) {
                                    $category = getCategoryById($conn, $post['category']);
                                    // Debugging: Check the type of $category
                                    if (!is_array($category)) {
                                        error_log("Expected array, got " . gettype($category) . " for category ID " . $post['category']);
                                        $category = ['category' => 'Unknown'];
                                    }
                                ?>
                                    <tr>
                                        <th scope="row">#<?= $post['post_id'] ?></th>
                                        <td><?= htmlspecialchars($post['post_title']) ?></td>
                                        <td><?= htmlspecialchars($category['category']) ?></td>
                                        <td>
                                            <i class="fa fa-eye" aria-hidden="true"></i>
                                            <?= htmlspecialchars($post['view_count']) ?>
                                        </td>
                                        <td>
                                            <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                            <?= htmlspecialchars(likeCountByPostID($conn, $post['post_id'])) ?>
                                        </td>
                                        <td>
                                            <i class="fa fa-comment" aria-hidden="true"></i>
                                            <?= htmlspecialchars(CountByPostID($conn, $post['post_id'])) ?>
                                        </td>
                                        <td><?= htmlspecialchars(date('Y-m-d', strtotime($post['crated_at']))) ?></td>
                                        <td class="text-end">
                                            <a href="single_post.php?post_id=<?= $post['post_id'] ?>" class="btn btn-dark" title="preview">
                                                <i class="fa-regular fa-eye"></i>
                                            </a>
                                            <a href="post-edit.php?post_id=<?= $post['post_id'] ?>" class="btn btn-warning" title="edit">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </a>
                                            <a href="post-delete.php?post_id=<?= $post['post_id'] ?>" class="btn btn-danger" title="delete">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>
                                            <?php if ($post['publish'] == 1) { ?>
                                                <a href="post-publish.php?post_id=<?= $post['post_id'] ?>&publish=1" class="btn btn-link disabled">Public</a>
                                                <a href="post-publish.php?post_id=<?= $post['post_id'] ?>&publish=0" class="btn btn-link">Privet</a>
                                            <?php } else { ?>
                                                <a href="post-publish.php?post_id=<?= $post['post_id'] ?>&publish=1" class="btn btn-link">Public</a>
                                                <a href="post-publish.php?post_id=<?= $post['post_id'] ?>&publish=0" class="btn btn-link disabled">Privet</a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <!-- Pagination Links -->
                        <nav>
                            <ul class="pagination justify-content-center">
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
                    <?php } else { ?>
                        <div class="alert alert-warning">
                            Empty!
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <script>
            var navList = document.getElementById('navList').children;
            navList.item(3).classList.add("active");
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
    </body>

    </html>

<?php
} else {
    header("Location: ../admin-login.php");
    exit;
}
?>