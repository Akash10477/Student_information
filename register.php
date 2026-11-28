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
      else{

    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);
    if(mysqli_num_rows($result) > 0){
        echo "Email already exists!";
    }
    else{
        $sql = "INSERT INTO users (email, phone, password)
                VALUES ('$email', '$phone', '$hashed_password')";
           mysqli_query($conn, $sql);
     }
}
         }


      

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="register-page">
    
<h2>User Registration</h2>
<div class= "register-block">
<form action="register.php" method='POST'>

<table>
    <tr>
        <td><span>E-mail</span></td>
        <td><input type="email" name="email"></td>
</tr>
    <tr>
        <td><span>Phone</span></td>
        <td><input type="text" name="phone"></td>
</tr>
    <tr>
        <td><span>Password</span></td>
        <td><input type="password" name="password"></td>
</tr>
    <tr>
        <td></td>
        <td><input type="submit" name="submit" value="Register" class='update-btn'></td>
</tr>

</table>
 <p><span>Already have an account? <a href="login.php">Login</a></span></p>
</form>
</div>

</body>
</html>