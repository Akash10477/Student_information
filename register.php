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
    $error = "Password must be at least 6 characters!";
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


      

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white fs-4">
 <div class="container mt-4">
  <div class="row justify-content-center">
    

    <div class="card-header bg-success text-white mb-3 p-2">
       <h3>Registration Here!</h3>
    </div>
<?php
if(isset($error)){
    echo "<div class='alert alert-danger'>$error</div>";
}
if(isset($success)){
    echo "<div class='alert alert-success'>$success</div>";
}
?>
        <div class="card-body">
          <form action="register.php" method="POST" id="myform">

            <div class="mb-3">
             <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" id="email" placeholder= "enter name">
            </div>

            <div class="mb-3">
                    <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" id="phone">
            </div>

             <div class="mb-3">
               <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="password">
            </div>

            <input type="submit" name="submit" value="Register" class="btn btn-success w-25 d-block mx-auto">
        </form>
         <p class="text-center mt-3 fs-4"> Already have an account? <a href="login.php">Login</a></p>
          </div>
</div>
</div>
</div>

<script>
 document.getElementById("myform").addEventListener("submit", function(event){
    let email;
    let phone;
    let password;
    email = document.getElementById("email").value;
   phone = document.getElementById("phone").value;
 password = document.getElementById("password").value;

    if(email == ""){
        alert("Enter your email!");
        event.preventDefault();
    }
    else if(phone == ""){
        alert("Enter phone number!");
        event.preventDefault();
    }
    else if(password == ""){
        alert("Enter your password!");
        event.preventDefault();
    }

});

</script>
</body>

</html>