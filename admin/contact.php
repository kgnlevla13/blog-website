<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Dashboard - Contact</title>
        <link rel="stylesheet" href="../css/style.css">
        <link rel="stylesheet" href="../css/side-bar.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    </head>

    <body>
        <?php
        $key = "hhdsfs1263z";
        include "inc/side-nav.php";
        include_once("data/contact.php");
        include_once("../db_conn.php");
        $contacts = getAllcontact($conn);
        ?>

        <div class="container mt-5">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2>Contact</h2>
                    </div>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($contacts as $contact) {
                            ?>
                                <tr>
                                    <th scope="row">#<?= $contact['id'] ?></td>
                                    <td><?= $contact['name'] ?></td>
                                    <td><?= $contact['phone'] ?></td>
                                    <td><?= $contact['email'] ?></td>
                                    <td>
                                        <?php
                                        $words = explode(' ', $contact['message']);
                                        $shortMessage = implode(' ', array_slice($words, 0, 7));
                                        if (count($words) > 7) {
                                            $shortMessage .= '...';
                                        }
                                        echo $shortMessage;
                                        ?>
                                    </td>
                                    <td><?= date('Y-m-d', strtotime($contact['sent_at'])) ?></td>
                                    <td class="text-end">
                                        <!-- <a href="contact-edit.php?contact_id=<?= $contact['id'] ?>" class="btn btn-warning" title="edit">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a> -->
                                        <a href="single-contact.php?contact_id=<?= $contact['id'] ?>" class="btn btn-dark" title="preview">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        <a href="contact-delete.php?contact_id=<?= $contact['id'] ?>" class="btn btn-danger" title="delete">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>
            var navList = document.getElementById('navList').children;
            navList.item(5).classList.add("active");
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
    </body>

    </html>

<?php } else {
    header("Location: ../admin-login.php");
    exit;
} ?>