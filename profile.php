<?php
session_start();

 if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'db.php';
$id = $_SESSION['user_id'];

 $sql = "SELECT * FROM users WHERE id='$id'";
 $data = mysqli_query ($conn, $sql);
 
 $x = mysqli_fetch_assoc($data);


if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $check = "SELECT * FROM users WHERE email='$email' AND id!='$id'";
    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0){
       $error = "Email is already taken, Try another";
}
    else{
         $image = $x['image'];
       if($_FILES['image']['error'] != 4){
          $image_name = $_FILES['image']['name'];
         $ext= pathinfo($image_name, PATHINFO_EXTENSION);
        $extension = strtolower ($ext);

if($extension == "jpg" || $extension == "jpeg"){
      $image = $image_name;
    $temp_name = $_FILES['image']['tmp_name'];
      move_uploaded_file($temp_name, "images/" . $image);
}
    else{
    $error = "Only JPG and JPEG images are allowed!";
        }
}

        if(!isset($error)){

            $sql = "UPDATE users SET name='$name', email='$email',
                    phone='$phone', image='$image' WHERE id=$id";

            mysqli_query($conn, $sql);

            $_SESSION['success'] = "Profile Updated Successfully!";

            header("Location: profile.php");
            exit();

        }

    }

}


?>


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
      <a href="profile.php" class="text-white me-3 text-decoration-none">My Profile</a>
       <a href="list.php" class="text-white me-3 text-decoration-none">Student List</a>
      <a href="logout.php" class="text-white text-decoration-none">Logout</a>
   </div>
   </div>
    </nav>

<div class="container mt-2">
<?php
if(isset($_SESSION['success'])){
 echo "<div class='alert alert-success text-center'>";
    echo $_SESSION['success'];
    echo "</div>";

    unset($_SESSION['success']);
}
if(isset($error)){
            echo "<div class='alert alert-danger text-center'>";
            echo $error;
            echo "</div>";
        }
?>
 <h2 class="text-center mb-4 bg-info p-2 w-50 d-block mx-auto">My Profile</h2>
   <div class="row justify-content-center">
    <div class="card-body text-center">
   <?php
     if (!empty($x['image'])){
      echo '<img src="images/'.$x['image'].'" width="130" height="130" class="rounded-circle mb-3">';
        }?>

<h4 class="mb-4">Edit Your Information</h4>

<form action="profile.php" method="POST" enctype="multipart/form-data">
 <div class="mb-3 text-start">
    <label class="form-label">Name</label>
    <input type="text" name="name" value="<?php echo $x['name']; ?>" class="form-control">
</div>

<div class="mb-3 text-start">
   <label class="form-label">Email</label>
   <input type="email" name="email" value="<?php echo $x['email']; ?>" class="form-control">
</div>

<div class="mb-3 text-start">
    <label class="form-label">Phone</label>
     <input type="text" name="phone" value="<?php echo $x['phone']; ?>" class="form-control">
</div>

<div class="mb-3 text-start">
    <label class="form-label">Profile Image</label>
    <input type="file" name="image" class="form-control">
</div>

<input type="submit" name="update" value="Update Profile" class="btn btn-success w-100">

</form>
 </div>
  </div>
 </div>
</body>
</html>