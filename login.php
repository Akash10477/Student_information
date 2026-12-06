<?php
session_start();

if(isset($_SESSION['user_id'])) {
   header("Location: " .$_SESSION['a']);
    exit();
}
include 'db.php';

if(isset($_POST['submit'])){

$email = $_POST['email'];
$password = $_POST['password'];

   $check = "SELECT * FROM users WHERE email='$email'";
 $result = mysqli_query($conn, $check);
     if(mysqli_num_rows($result) > 0){
      $data = mysqli_fetch_assoc($result);
   $pass = $data['password'];
          if(password_verify($password, $pass)){
                 $_SESSION['user_id'] = $data['id'];
                $_SESSION['success'] = "Welcome ".$data['name'].", your login is successful!";

                 header("Location: list.php");
                  exit(); 
                  }
        else{
            $error = "Password incorrect!";
        }

    }
    else{
        $error = "Email incorrect!";
    }
}

include 'login_html.php';
?>
