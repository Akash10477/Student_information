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
   $pass = $data['password'];
          if(password_verify($password, $pass)){
                 $_SESSION['user_id'] = $data['id'];
                $_SESSION['success'] = "Welcome ".$data['name'].", your login is successful!";

                 header("Location: profile.php");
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
    <link rel="stylesheet" href="style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body class="bg-white fs-4">
 <div class="container mt-4">
  <div class="row justify-content-center">
   
  <div class="card-header bg-success text-white mb-3 p-2">
      <h3>Login Here!</h3>
 </div>
 <?php
if(isset($error)){
    echo "<div class='alert alert-danger'>$error</div>";
}
?>
  
 <div class="card-body">
   <form action="login.php" method="POST" id="myform">

    <div class="mb-3">
     <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" id="email">
     </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" id="password">
    </div>
     <input type="submit" name="submit" value="Login" class="btn btn-success w-25 d-block mx-auto ">

    </form>
     <p class="text-center mt-3 fs-4"> No account yet?<a href="register.php">Register</a> </p>
     
    </div>
</div>
</div>
<script>
    document.getElementById("myform").addEventListener("submit", function (event){
        let email;
        let password;
        email = document.getElementById("email").value;
        password = document.getElementById("password").value;

        if(email ==""){
            alert("Enter your email");
            event.preventDefault();
        }
        else if(password == ""){
            alert("Enter your password");
            event.preventDefault();
        }
    }

    );

</script>  

</body>
</html>