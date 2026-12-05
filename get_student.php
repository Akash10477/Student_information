<?php
include 'db.php';
 
  $id = $_POST['id'];
   $sql = "SELECT * FROM users WHERE id=$id";
   $result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

  header('Content-Type: application/json');
echo json_encode($data);

?>