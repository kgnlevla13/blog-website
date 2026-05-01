<?php

 function getAllcontact($conn){
    $sql = "SELECT * FROM contact
            ORDER BY sent_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
 
    if($stmt->rowCount() >= 1){
          $data = $stmt->fetchAll();
          return $data;
    }else {
        return 0;
    }
 }