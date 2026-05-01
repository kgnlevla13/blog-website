<?php 

function getAll($conn){
   $sql = "SELECT id, fname, username, email FROM users";
   $stmt = $conn->prepare($sql);
   $stmt->execute();

   if($stmt->rowCount() >= 1){
   	   $data = $stmt->fetchAll();
   	   return $data;
   }else {
   	 return 0;
   }
}

function editById($conn, $id){
   $sql = "SELECT id, fname, username, email FROM users WHERE id=?";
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
   $sql = "DELETE FROM users WHERE id=?";
   $stmt = $conn->prepare($sql);
   $res = $stmt->execute([$id]);

   if($res){
   	   return 1;
   }else {
   	 return 0;
   }
}