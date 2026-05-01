<?php 

function getAll($conn){
   $sql = "SELECT * FROM category ORDER BY created_at DESC";
   $stmt = $conn->prepare($sql);
   $stmt->execute();

   if($stmt->rowCount() >= 1){
          $data = $stmt->fetchAll();
          return $data;
   }else {
        return 0;
   }
}

function getById($conn, $id){
   $sql = "SELECT * FROM category WHERE id=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$id]);

   if($stmt->rowCount() >= 1){
         $data = $stmt->fetch();
         return $data;
   }else {
       return 0;
   }
}

function deleteById($conn, $id){
   $sql = "DELETE FROM category WHERE id=?";
   $stmt = $conn->prepare($sql);
   $res = $stmt->execute([$id]);

   if($res){
          return 1;
   }else {
        return 0;
   }
}