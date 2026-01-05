<?php



session_start();  
include('validate.php');
require('../db/connection.php');

// check if  postrequest
if($_SERVER['REQUEST_METHOD']=='POST')
{

    $errors=[];

    foreach($validates as $validate_name => $validate_value)
    {
        $value=filter_input(
            INPUT_POST,
            $validate_name,
            $validate_value['filter'],
            $validate_value['myoptions'] ?? null
        );

        if(empty($_POST[$validate_name]))
         {
            $errors[$validate_name]="You must fill $validate_name";
         }
        else if($value === false)
         {
            $errors[$validate_name]= $validate_value['error'];

         }
    }
    if($errors){
        $_SESSION['errors'] = $errors;
        header("Location: ../register.php");
      exit();
    }
    $name=$_POST["name"];
    $email=$_POST["email"];
    $hashpassword=password_hash( $_POST["password"],PASSWORD_DEFAULT);
    $phone=$_POST["phone"];

   $query = "INSERT INTO users (name, email, password, phone) 
          VALUES ('$name', '$email', '$hashpassword', '$phone')";
;
    $result=mysqli_query($connection,$query);
    if($result){
      $_SESSION['successRegister'] = "Register success!";
      header("location: ../Login.php");
      exit();
    }
    
    else {
          header('Location: ../register.php');
    }
}
else
{
    header('Location: ../register.php');
}
