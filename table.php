<?php
session_start();
if(!isset($_SESSION['user_id'])){
    exit();}

    include 'db.php';

$sql = "SELECT * FROM users ORDER BY id DESC";
 $data = mysqli_query($conn, $sql);

while($x = mysqli_fetch_assoc($data)) {

    echo "<tr>";
    echo "<td>" . $x['id'] . "</td>";
    echo "<td>" . $x['name'] . "</td>";
    echo "<td><img src='images/" . $x['image'] . "' width='50' height='60'></td>";
    echo "<td>" . $x['email'] . "</td>";
    echo "<td>" . $x['phone'] . "</td>";
    echo "<td>
        <button class='btn btn-primary btn-sm' onclick='editStudent(".$x['id'].")' data-bs-toggle='modal'
        data-bs-target='#editModal'> Edit</button>
        <button class='btn btn-danger btn-sm' onclick='deleteStudent(".$x['id'].")'>Delete</button>
      </td>";

    echo "</tr>";
}
?>