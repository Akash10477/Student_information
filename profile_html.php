<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar bg-success">
 <div class="container">
   <a class="navbar-brand text-white" href="profile.php">Student System</a>
<div>
   <div class="dropdown d-inline-block me-3">
     <a href="#" class="text-white text-decoration-none dropdown-toggle"  data-bs-toggle="dropdown">
        My Profile</a>
  <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="">Home</a></li>
         <li><a class="dropdown-item" href="">Contact</a></li>
       <li><a class="dropdown-item" href="">About</a></li>
   </ul>
   </div>
       <a href="list.php" class="text-white me-3 text-decoration-none">Student List</a>
      <a href="logout.php" class="text-white text-decoration-none">Logout</a>
   </div>
   </div>
    </nav>

<div class="container mt-2">
 
<div class="container my-5">
 <div class="row justify-content-center">

  <div class="col-lg-6">
<div class="card shadow-lg border-0 rounded-2">
        <div class="bg-secondary text-white text-center p-3">
        <h2 class="fw-bold mb-2"> My Profile</h2>
        </div>
<div class="card-body text-center p-4">
<?php
     if (!empty($x['image'])) {
      echo '<img src="images/'.$x['image'].'" width="130" height="130" class="rounded-circle border border-3 border-secondary shadow mb-3" style="object-fit:cover;">';
    }?>
<h4 class="fw-bold mb-1"> <?php echo $x['name']; ?> </h4>
<hr class="bg-secondary">

<form action="profile.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3 text-start">
            <label class="form-label fw-semibold">Name </label>
        <input type="text" name="name" value="<?php echo $x['name']; ?>" class="form-control rounded-3" placeholder="Enter your name" disabled>
      </div>

       <div class="mb-3 text-start">
             <label class="form-label fw-semibold"> Email </label>

        <input type="email" name="email" value="<?php echo $x['email']; ?>" class="form-control rounded-3" disabled>
        </div>

        <div class="mb-3 text-start">
            <label class="form-label fw-semibold">Phone</label>
           <input type="text" name="phone" value="<?php echo $x['phone']; ?>" class="form-control rounded-3" maxlength="11"
inputmode="numeric" disabled>
        </div>

        <div class="mb-4 text-start">
            <label class="form-label fw-semibold">Profile Image</label>
               <input type="file" name="image" class="form-control rounded-3" accept=".jpg,.jpeg"  disabled>
        </div>

<button type="button" id="editBtn" class="btn btn-primary w-50">Edit Profile</button>
<div id="editButtons" style="display:none;">

<button type="submit" name="update" class="btn btn-success w-100 mb-2">Save</button>
<button type="button" id="cancelBtn" class="btn btn-danger w-100">Cancel</button>

</div>
</form>

 </div>
</div>
</div>

</div>

</div>
<script>
document.getElementById("editBtn").addEventListener("click", function(){
 document.querySelectorAll("input").forEach(function(input){

input.removeAttribute("readonly");
  input.removeAttribute("disabled");
});
document.getElementById("editBtn").style.display = "none";
   document.getElementById("editButtons").style.display = "block";

});

document.querySelector("form").addEventListener("submit", function(event){

    let name = document.querySelector("input[name='name']").value;
    let email = document.querySelector("input[name='email']").value;
    let phone = document.querySelector("input[name='phone']").value;

if(name.trim() == "") {
  alert("Please enter your name.");
 event.preventDefault();
   return;
  }
 if(email.trim() == "") {
     alert("Please enter your email.");
  event.preventDefault();
return;}

if(phone.length != 11) {
     alert("Phone number must be 11 digits.");
   event.preventDefault();
  return;
    }
});

document.getElementById("cancelBtn").addEventListener("click", function(){
location.reload();
});

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
