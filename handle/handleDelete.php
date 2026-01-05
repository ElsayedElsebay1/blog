<?php
session_start();
require("../db/connection.php");
if (isset($_GET["id"])) {
    $id=$_GET["id"];
    $query = "DELETE FROM posts WHERE id =$id";
    $result = mysqli_query($connection,$query);
    if ($result) {
        $_SESSION["successDelete"] = "post deleted successfully";
        header("location:../index.php");
        exit();
    }
    else {

        $_SESSION["errors"] = "the post isnot deleted";
         header("location:../index.php");
         exit();
    }
}