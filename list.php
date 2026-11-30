<?php
session_start();
  if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

    $sql = "SELECT * FROM users ORDER BY id DESC";
    $data = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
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

    <div class="container mt-3">
   <h2 class="text-center mb-4">Student List</h2>
    <div class="card-body">
     <table class="table table-bordered table-hover text-center align-middle">
     <thead class="table-primary fs-5">
         <tr>
       <th>ID</th>
       <th>Name</th>
       <th>Image</th>
       <th>Email</th>
       <th>Phone</th>
       </tr>
    </thead>

  <tbody>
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
  </tbody>
</table>
</div>
</div>
 </div>

</body>
</html>