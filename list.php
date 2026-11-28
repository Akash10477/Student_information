<?php
session_start();
  if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

    $sql = "SELECT * FROM users";
    $data = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
    <a href="profile.php">My Profile</a>
    <a href="list.php">Student List</a>
    <a href="logout.php">Logout</a>
</nav>
<br>
    <h2>Student List</h2>
<hr>

<table border="1" cellpadding="10" cellspacing="0" class="student-table">
    <tr>
        <th>ID</th>
        <th>Name</th>
       
        <th>Image</th>
        <th>E-mail</th>
         <th>Phone</th>

    </tr>
    <?php
while($x = mysqli_fetch_assoc($data)) {

    echo "<tr>";
    echo "<td>" . $x['id'] . "</td>";
    echo "<td>" . $x['name'] . "</td>";
    echo "<td><img src='images/" . $x['image'] . "' width='50' height='60'></td>";
    echo "<td>" . $x['email'] . "</td>";
    echo "<td>" . $x['phone'] . "</td>";

    echo "</tr>";

}

?>
  </table>  
</body>
</html>