<?php
session_start();
require("../db/connection.php");
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $errors=[];
    $title = $_POST["title"];
    $body= $_POST["body"];


    if(empty($title)){
        $errors[] = "title should be exists";
    }
    if(empty($body)){
        $errors[] = "body should be exists";
    }

   $img=$_FILES["image"];
   $img_name = $img["name"];
   $img_tmpName = $img["tmp_name"];
   $img_error = $img["error"];  
   $img_size= $img["size"]/(1024*1024);
   $ext = pathinfo($img_name, PATHINFO_EXTENSION);
   $img_newName = uniqid().".".$ext;   
   $user_id = $_SESSION["user_id"];


   if(empty($img)){
    $errors[] = "image should be exist";
   }
   elseif($img_error >0){
    $errors[] = "your image is broken";
   }
   elseif($img_size > 5){
    $errors[]="image size should be less than 5MB";
   }
   elseif(!in_array($ext,['png','jpg'])){
    $errors[]="image extention should be jpg or png ";
   }


   if(empty( $errors)){
      $query="INSERT INTO posts(title,body,image,user_id)
      VALUES ('$title','$body','$img_newName','$user_id')";
      $result=mysqli_query($connection,$query);
      if($result) {
          $_SESSION["successPost"] = "the post added successfully";
          move_uploaded_file($img_tmpName,"../assets/images/postimage/".$img_newName);
          header("location:../index.php");
          exit();
        }
    }
    $_SESSION['errors']= $errors;
    header('location:../addPost.php');
}
