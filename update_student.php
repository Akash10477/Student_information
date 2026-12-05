<?php
include 'db.php';

    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

if(isset($_FILES['image']) && $_FILES['image']['name'] != "") {
     $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp_name, "images/".$image);

$sql = "UPDATE users SET name='$name', email='$email', phone='$phone', image='$image' WHERE id=$id";
}
else {
$sql = "UPDATE users SET name='$name',  email='$email', phone='$phone'  WHERE id=$id";
}
$result = mysqli_query($conn, $sql);
if($result){
    echo "success";
    }
    else{
        echo "error";
    }
?>