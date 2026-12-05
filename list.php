<?php
session_start();
  if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

    $sql = "SELECT * FROM users ORDER BY id DESC";
    $data = mysqli_query($conn, $sql);

    include 'list_html.php';
?>

