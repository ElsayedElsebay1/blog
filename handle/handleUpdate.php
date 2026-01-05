
<?php
session_start();
require("../db/connection.php");
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_GET["id"])){
    $errors=[];
    $title = $_POST["title"];
    $body= $_POST["body"];
    $id=$_GET["id"];

    if(empty($title)){
        $errors[] = "title should be exists";
    }
    if(empty($body)){
        $errors[] = "body should be exists";
    }


    $query="SELECT image FROM posts WHERE id=$id";
    $result=mysqli_query($connection,$query);
    if ($result && mysqli_num_rows($result) > 0) {
       $row = mysqli_fetch_assoc($result);
       $oldImage = $row['image'];
    } 
    else {
      $errors[] = "Post not found.";
    }

    if(isset($_FILES['image'])&& $_FILES['image']['name']){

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
    }
    else{
        $img_newName =$oldImage;
    }

   if(empty( $errors)){
      $query="UPDATE  posts SET title='$title' , body='$body' , image='$img_newName' WHERE id=$id ";
      $result=mysqli_query($connection,$query);

      if($result) {
          $_SESSION["successPostUpdate"] = "the post updated successfully";

          if($img){
              move_uploaded_file($img_tmpName,"../assets/images/postImage/".$img_newName);
              unlink( "../assets/images/postimage/".$oldImage);
            }

          header("location:../index.php");
          exit();
        }
    }
    $_SESSION['errors']= $errors;
    header('location:../editPost.php');
}
