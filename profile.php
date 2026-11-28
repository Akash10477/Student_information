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

    if($_FILES['image']['error'] == 4){
     $image = $x['image'];
      }

      else{
    $image = $_FILES['image']['name'];
            $temp_name = $_FILES['image']['tmp_name'];
            move_uploaded_file($temp_name, "images/". $image);
            }

    $check = "SELECT * FROM users WHERE email='$email' AND id!='$id'";
     $result = mysqli_query($conn, $check);

     if(mysqli_num_rows($result) > 0){
        echo "Email is already taken, Try another";
    }
  
    else {
     $sql = "UPDATE users SET name='$name', email='$email', 
             phone='$phone', image='$image' WHERE id=$id";
     mysqli_query($conn, $sql);

     header("Location: profile.php");
    exit();
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
    <a href="profile.php">My Profile</a>
    <a href="list.php">Student List</a>
    <a href="logout.php">Logout</a>
</nav>
<br>
    <h2>My Profile</h2>
    <hr>

    <?php
if (!empty($x['image'])){
    echo '<img class="profile-img" src="images/' . $x['image'] . '"height= 150, width="150">';
}
?>
<div class="profile-block">
<form action="profile.php" method="POST" enctype="multipart/form-data">

    <label><span>Name</span></label>
     <input type="text" name="name" value="<?php echo $x['name']; ?>">
 <br><br>
    <label><span>Email</span></label>
     <input type="email" name="email" value="<?php echo $x['email']; ?>">
 <br><br>
  <label><span>Phone</span></label>
    <input type="text" name="phone" value="<?php echo $x['phone']; ?>">
    <br><br>

      <label><span>Profile Image</span></label>
  <input type="file" name="image">

<br><br>
    <input type="submit" name="update" value="Update Profile" class='update-btn'>

</form>
</div>
</body>
</html>