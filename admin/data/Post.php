<?php

function getAll($conn)
{
   $sql = "SELECT * FROM post 
           WHERE publish=1 ORDER BY post_id DESC";
   $stmt = $conn->prepare($sql);
   $stmt->execute();

   if ($stmt->rowCount() >= 1) {
      $data = $stmt->fetchAll();
      return $data;
   } else {
      return 0;
   }
}

function getAllDeep($conn)
{
   $sql = "SELECT * FROM post
           ORDER BY crated_at DESC";
   $stmt = $conn->prepare($sql);
   $stmt->execute();

   if ($stmt->rowCount() >= 1) {
      $data = $stmt->fetchAll();
      return $data;
   } else {
      return 0;
   }
}

function getAllPostsByCategory($conn, $category_id)
{
   $sql = "SELECT * FROM post  WHERE category=? AND publish=1";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$category_id]);

   if ($stmt->rowCount() >= 1) {
      $data = $stmt->fetchAll();
      return $data;
   } else {
      return 0;
   }
}

function getById($conn, $id)
{
   $sql = "SELECT * FROM post 
           WHERE post_id=? AND publish=1";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);

   if ($stmt->rowCount() >= 1) {
      $data = $stmt->fetch();
      return $data;
   } else {
      return 0;
   }
}

function getByIdDeep($conn, $id)
{
   $sql = "SELECT * FROM post WHERE post_id=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);

   if ($stmt->rowCount() >= 1) {
      $data = $stmt->fetch();
      return $data;
   } else {
      return 0;
   }
}

function search($conn, $key)
{
   $key = "%{$key}%";

   $sql = "SELECT * FROM post 
           WHERE publish=1 AND (post_title LIKE ? 
           OR post_text LIKE ?)";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$key, $key]);

   if ($stmt->rowCount() >= 1) {
      $data = $stmt->fetchAll();
      return $data;
   } else {
      return 0;
   }
}

function getCategoryById($conn, $id)
{
   $sql = "SELECT * FROM category WHERE id=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);

   if ($stmt->rowCount() >= 1) {
      $data = $stmt->fetch();
      return $data;
   } else {
      return 0;
   }
}

function get5Categories($conn)
{
   $sql = "SELECT * FROM category LIMIT 5";
   $stmt = $conn->prepare($sql);
   $stmt->execute();

   if ($stmt->rowCount() >= 1) {
      $data = $stmt->fetchAll();
      return $data;
   } else {
      return 0;
   }
}

function getUserByID($conn, $id)
{
   $sql = "SELECT id, fname, username FROM users WHERE id=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);

   if ($stmt->rowCount() >= 1) {
      $data = $stmt->fetch();
      return $data;
   } else {
      return 0;
   }
}

function getAllCategories($conn)
{
   $sql = "SELECT * FROM category ORDER BY category";
   $stmt = $conn->prepare($sql);
   $stmt->execute();

   if ($stmt->rowCount() >= 1) {
      $data = $stmt->fetchAll();
      return $data;
   } else {
      return 0;
   }
}

function deleteById($conn, $id)
{
   $sql = "DELETE FROM post WHERE post_id=?";
   $stmt = $conn->prepare($sql);
   $res = $stmt->execute([$id]);

   if ($res) {
      return 1;
   } else {
      return 0;
   }
}

function getLatestPosts($conn, $limit = 5)
{
   $sql = "SELECT * FROM post WHERE publish=1 ORDER BY crated_at DESC LIMIT :limit";
   $stmt = $conn->prepare($sql);
   $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
   $stmt->execute();
   return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getPopularPosts($conn, $limit = 5)
{
   $sql = "SELECT * FROM post WHERE publish=1 ORDER BY view_count DESC LIMIT :limit";
   $stmt = $conn->prepare($sql);
   $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
   $stmt->execute();
   return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getArchives($conn)
{
   $stmt = $conn->prepare("
       SELECT 
           YEAR(crated_at) AS year,
           MONTH(crated_at) AS month_number,
           MONTHNAME(crated_at) AS month_name
       FROM post
       GROUP BY year, month_number
       ORDER BY year DESC, month_number DESC
   ");
   $stmt->execute();
   $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

   $archives = [];
   foreach ($results as $row) {
      $archives[$row['year']][] = [
         'month_number' => $row['month_number'],
         'month_name' => $row['month_name']
      ];
   }

   return $archives;
}

function getPostsByMonth($conn, $year, $month)
{
   $stmt = $conn->prepare("
       SELECT * FROM post
       WHERE YEAR(crated_at) = :year AND MONTH(crated_at) = :month
       ORDER BY crated_at DESC
   ");
   $stmt->bindParam(':year', $year, PDO::PARAM_INT);
   $stmt->bindParam(':month', $month, PDO::PARAM_INT);
   $stmt->execute();
   return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function incrementViewCount($conn, $post_id)
{
   $sql = "UPDATE post SET view_count = view_count + 1 WHERE post_id = ?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$post_id]);
}

function getCategoryNameById($conn, $categoryId)
{
   $sql = "SELECT category FROM category WHERE id = ?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$categoryId]);
   return $stmt->fetchColumn();
}

function getTotalPosts($conn) {
   $sql = "SELECT COUNT(*) as total FROM post";
   $stmt = $conn->prepare($sql);
   $stmt->execute();
   $result = $stmt->fetch(PDO::FETCH_ASSOC);
   return $result['total'];
}

function getPostsByPage($conn, $limit, $offset) {
   $sql = "SELECT * FROM post ORDER BY crated_at DESC LIMIT :limit OFFSET :offset";
   $stmt = $conn->prepare($sql);
   $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
   $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
   $stmt->execute();
   return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function countSearchResults($conn, $key) {
   $sql = "SELECT COUNT(*) as total FROM post WHERE post_title LIKE ? OR post_text LIKE ?";
   $stmt = $conn->prepare($sql);
   $searchKey = "%$key%";
   $stmt->execute([$searchKey, $searchKey]);
   $result = $stmt->fetch(PDO::FETCH_ASSOC);
   return $result['total'];
}