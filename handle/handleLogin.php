<?php
session_start();
require("../db/connection.php");
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $eamil=$_POST["email"];
    $password=$_POST["password"];
    $errors=[];
    // if(!filter_var($eamil, FILTER_VALIDATE_EMAIL)){
    //     $errors[] = "Email invalid";
    // }
    // else
     if(!empty($eamil)&& !empty($password)){
        $query= "SELECT * FROM users WHERE email='$eamil'";
        $result=mysqli_query($connection,$query);
         if(mysqli_num_rows($result)  ==1 ){
            $user=mysqli_fetch_assoc($result);
            $oldpassword=$user["password"];
            $user_id=$user["id"];
            $user_name=$user["name"];

            $verfiy= password_verify($password,$oldpassword);
            if($verfiy){
                $_SESSION["user_id"]=$user_id;
                $_SESSION["successLogin"]="welcome ".$user_name;
                header("location: ../index.php");
                exit();
            }
            else{
                $_SESSION["error"]="Wrong Password";
                header("location: ../Login.php");
                exit();
            }
        }
         else{
                $_SESSION["error"]="Wrong Email";
                header("location: ../Login.php");
                exit();
            }
        } 
        else{
                $_SESSION["error"]="Wrong creditionals";
                header("location: ../Login.php");
              exit();
        }    

}
else{
    header("location: ../Login.php");
}