<?php
include 'db.php';

function val($data){

    $data = trim ($data);
    return $data;
    }

if(isset($_POST['submit'])){
      
      $email= val ( $_POST['email']);
      $phone = val ($_POST['phone']);
      $password = val ($_POST['password']);
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);

      if(empty($email) || empty($phone) || empty($password)){
     echo "All fields are required!";   
       }
       elseif(strlen($password) < 6){
    $errorpass = "Password must be at least 6 characters!";
}
      else{

    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);
    if(mysqli_num_rows($result) > 0){
        $error = "Email already exists!";
    }
    else{
        $sql = "INSERT INTO users (email, phone, password)
                VALUES ('$email', '$phone', '$hashed_password')";
           mysqli_query($conn, $sql);
           $success = "Your registration is successful!";
           
     }
}
         }
include 'register_html.php';
?>