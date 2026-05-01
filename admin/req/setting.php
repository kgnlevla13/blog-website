<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
    include_once("../data/setting.php");
    include_once("../../db_conn.php");

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $website_logo = $_FILES['website_logo']['name'];
        $website_favicon = $_FILES['website_favicon']['name'];
        $upload_dir = '../../upload/website/';
        $allowed_exs = array('jpg', 'jpeg', 'png', 'gif');

        if ($website_logo) {
            $website_logo_ex = pathinfo($website_logo, PATHINFO_EXTENSION);
            if ($website_logo_ex !== false) {
                $website_logo_ex = strtolower($website_logo_ex);

                if (in_array($website_logo_ex, $allowed_exs)) {
                    $website_logo_path = $upload_dir . basename($website_logo);
                    move_uploaded_file($_FILES['website_logo']['tmp_name'], $website_logo_path);
                } else {
                    header("Location: ../setting.php?error=Invalid file type for website logo");
                    exit;
                }
            } else {
                header("Location: ../setting.php?error=Invalid file name for website logo");
                exit;
            }
        } else {
            $website_logo_path = $_POST['current_website_logo'];
        }

        if ($website_favicon) {
            $website_favicon_ex = pathinfo($website_favicon, PATHINFO_EXTENSION);
            if ($website_favicon_ex !== false) {
                $website_favicon_ex = strtolower($website_favicon_ex);

                if (in_array($website_favicon_ex, $allowed_exs)) {
                    $website_favicon_path = $upload_dir . basename($website_favicon);
                    move_uploaded_file($_FILES['website_favicon']['tmp_name'], $website_favicon_path);
                } else {
                    header("Location: ../setting.php?error=Invalid file type for website favicon");
                    exit;
                }
            } else {
                header("Location: ../setting.php?error=Invalid file name for website favicon");
                exit;
            }
        } else {
            $website_favicon_path = $_POST['current_website_favicon'];
        }

        $data = [
            'website_title' => $_POST['website_title'],
            'website_url' => $_POST['website_url'],
            'website_logo' => $website_logo_path,
            'website_favicon' => $website_favicon_path,
            'website_keyword' => $_POST['website_keyword'],
            'website_description' => $_POST['website_description'],
            'facebook' => $_POST['facebook'],
            'instagram' => $_POST['instagram'],
            'twitter' => $_POST['twitter'],
            'smtp_host' => $_POST['smtp_host'],
            'smtp_port' => $_POST['smtp_port'],
            'smtp_username' => $_POST['smtp_username'],
            'smtp_password' => $_POST['smtp_password']
        ];

        if (updateSettings($conn, $data)) {
            header("Location: ../setting.php?success=Settings updated successfully");
        } else {
            header("Location: ../setting.php?error=Failed to update settings");
        }
        exit;
    }
} else {
    header("Location: ../admin-login.php");
    exit;
}
