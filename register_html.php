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
<div class="col-md-4">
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
             <label class="form-label">Email <span id="emailStar" class="text-danger"></span></label>
              <input type="email" name="email" class="form-control" id="email" placeholder= "Enter your Email">
             <small id="emailError" class="text-danger" style="font-size: 0.9rem;"></small>
            </div>

            <div class="mb-3">
                    <label class="form-label">Phone<span id="phoneStar" class="text-danger"></span></label>
                <input type="text" name="phone" id="phone" class="form-control" maxlength="11" inputmode="numeric" placeholder= "Enter your Phone">
            <small id="phoneError" class="text-danger" style="font-size: 0.9rem;"></small>
            </div>

             <div class="mb-3">
               <label class="form-label">Password <span id="passwordStar" class="text-danger"></span></label>
                <input type="password" name="password" class="form-control" id="password" placeholder= "Enter your Password">
            <small id="passwordError" class="text-danger" style="font-size: 0.9rem;"></small>
            </div>

            <button type="submit" name="submit" class="btn btn-success w-25 d-block mx-auto py-2">
   Register
</button>
        </form>
         <p class="text-center mt-3 fs-4"> Already have an account? <a href="login.php">Login</a></p>
          </div>
        
</div>
</div>
</div>

<script>
document.getElementById("myform").addEventListener("submit", function(event) {
let email = document.getElementById("email").value;
  let phone = document.getElementById("phone").value;
 let password = document.getElementById("password").value;

if(email.trim() == "") {
 document.getElementById("emailStar").innerHTML = "*";
  document.getElementById("emailError").innerHTML = "Email is required.";
event.preventDefault();
  }
else {
document.getElementById("emailStar").innerHTML = "";
   document.getElementById("emailError").innerHTML = "";
 }

 if(phone.trim() == "") {
document.getElementById("phoneStar").innerHTML = "*";
 document.getElementById("phoneError").innerHTML = "Phone is required.";
event.preventDefault();
}
 else {
    document.getElementById("phoneStar").innerHTML = "";
 document.getElementById("phoneError").innerHTML = "";

    }
if(password.trim() == "") {
document.getElementById("passwordStar").innerHTML = "*";
  document.getElementById("passwordError").innerHTML = "Password is required.";
event.preventDefault();
}
    else {
 document.getElementById("passwordStar").innerHTML = "";
 document.getElementById("passwordError").innerHTML = "";
 }

if(phone.length != 11) {
document.getElementById("phoneStar").innerHTML = "*";
document.getElementById("phoneError").innerHTML = "Phone must be 11 digits.";
event.preventDefault();

    }
});
</script>
</body>

</html>