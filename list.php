<?php
session_start();
  if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$_SESSION['a'] = basename($_SERVER['PHP_SELF']);
include 'db.php';

    $sql = "SELECT * FROM users ORDER BY id DESC";
    $data = mysqli_query($conn, $sql);

    include 'list_html.php';
?>

