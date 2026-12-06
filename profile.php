<?php
session_start();

 if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$_SESSION['a'] = basename($_SERVER['PHP_SELF']);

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

include 'profile_html.php';
?>

