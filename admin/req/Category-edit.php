<?php
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {

  if (isset($_POST['category']) && isset($_POST['id'])) {
    include "../../db_conn.php";
    $category = $_POST['category'];
    $descriptions = isset($_POST['descriptions']) ? $_POST['descriptions'] : null;
    $id = $_POST['id'];

    if (empty($category)) {
      $em = "Category is required";
      header("Location: ../category-edit.php?error=$em&id=$id");
      exit;
    }

    $sql = "UPDATE category SET category=?, descriptions=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $res = $stmt->execute([$category, $descriptions, $id]);

    if ($res) {
      $sm = "Successfully edited!";
      header("Location: ../category.php?success=$sm");
      exit;
    } else {
      $em = "Unknown error occurred";
      header("Location: ../category-edit.php?error=$em&id=$id");
      exit;
    }
  } else {
    header("Location: ../category-edit.php");
    exit;
  }
} else {
  header("Location: ../admin-login.php");
  exit;
}
