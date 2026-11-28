<?php
session_start();
include 'db.php';

if(isset($_POST['submit'])){

    $email = $_POST['email'];
    $password = $_POST['password'];
   
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0){
     $data = mysqli_fetch_assoc($result);
     $pass = $data ['password'];
    
     if (password_verify($password, $pass)){
         $_SESSION['user_id'] = $data['id'];

          header("Location: profile.php");
    exit();
    }
}
else{

    echo "Email Not Found!";

}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="register-page">
      
<h2>Log in here!</h2>
<div class= "register-block">
<form action="login.php" method="POST">
<table>
    <tr>
        <td><span>Email</span></td>
        <td><input type="email" name="email"></td>
</tr>
    <tr>
        <td><span>Password</span></td>
        <td><input type="password" name="password"></td>
</tr>
    <tr>
        <td></td>
        <td><input type="submit" name="submit" value="Log in" class='update-btn'></td>
</tr>

</table> 
 <p><span>No account yet? <a href="register.php">Register</a></span></p>
</form>
</div>
</body>
</html>