<?php
include 'db.php';

  $name = $_POST['name'];
 $email = $_POST['email'];
   $phone = $_POST['phone'];
$image = "";

if(isset($_FILES['image']) && $_FILES['image']['name'] != "") {
$image = $_FILES['image']['name'];
  $tmp_name = $_FILES['image']['tmp_name'];
move_uploaded_file($tmp_name, "images/".$image);
}

$sql = "INSERT INTO users (name, email, phone, image) VALUES ('$name', '$email', '$phone', '$image')";
$result = mysqli_query($conn, $sql);

    if($result) {
        echo "success";
    }
    else {
        echo "error";
    }

?>