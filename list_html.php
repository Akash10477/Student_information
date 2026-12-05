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
       <th>Action</th>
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
    echo "<td>
        <button class='btn btn-primary btn-sm' onclick='editStudent(".$x['id'].")' data-bs-toggle='modal'
        data-bs-target='#editModal'> Edit</button>
        <button class='btn btn-danger btn-sm' onclick='deleteStudent(".$x['id'].")'>Delete</button>
      </td>";

    echo "</tr>";

}
?>
  </tbody>
</table>
<div class="modal fade" id="editModal">
<div class="modal-dialog modal-lg">

<div class="modal-content">
      <div class="modal-header">
            <h5 class="modal-title">Edit Here!</h5>
            <button type="button" class="btn-close"
              data-bs-dismiss="modal">
            </button>
       </div>
     <div class="modal-body">
     <form>
        <input type="hidden" id="editId" name="id">
     <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" class="form-control" id="editName" name="name">
     </div>
     <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" id="editEmail" name="email">
      </div>

     <div class="mb-3">
        <label class="form-label">Phone</label>
         <input type="text" class="form-control" id="editPhone" name="phone" maxlength="11"
       inputmode="numeric">
     </div>
     <div class="mb-3">
    <label class="form-label">Profile Image</label>
    <img id="preview" src="" width="80" height="80" class="mb-2 rounded">
    <input type="file" class="form-control" id="editImage" name="image">
   </div>
    </form>

</div>

         <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> Close </button>
            <button type="button" class="btn btn-success" id="updateBtn">Update</button>
       </div>
  </div>
 </div>

 </div>
</div>
</div>
 </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function editStudent(id) {
let formData = new FormData();
  formData.append("id", id);
   
  fetch("get_student.php", {
    method: "POST",
    body: formData
      })
  .then(function(response) {
    return response.json();
    })
    .then(function(data) {
        document.getElementById("editId").value = data.id;
 document.getElementById("editName").value = data.name;
document.getElementById("editEmail").value = data.email;
 
  document.getElementById("editPhone").value = data.phone;
document.getElementById("preview").src = "images/" + data.image;

});


}


document.getElementById("updateBtn").addEventListener("click", function() {

    let id = document.getElementById("editId").value;
    let name = document.getElementById("editName").value;
    let email = document.getElementById("editEmail").value;
    let phone = document.getElementById("editPhone").value;

 if(phone.length !=11) {
     alert("Phone no must be 11 digit.");
   return;
    }

    let formData = new FormData();
    let image = document.getElementById("editImage").files[0];

 
    if(image != undefined) {
    formData.append("image", image);
}

        formData.append("id", id);
        formData.append("name", name);
        formData.append("email", email);
        formData.append("phone", phone);


fetch("update_student.php", {
    method: "POST",
    body: formData
})

.then(function(response) {
    return response.text();
})

.then(function(data) {
if(data == "success") {
        alert("Student Updated Successfully!");
        location.reload();
}
  else {
        alert("Update Failed!");
}

});

});

function deleteStudent(id) {
 
let del = confirm("Are you sure you want to delete this student?");
if(del == true)  {

    let formData = new FormData();
formData.append("id", id);
  fetch("delete_student.php", {
        method: "POST",
        body: formData
    })
 .then(function(response) {
        return response.text();
    })
 .then(function(data) {

 if(data == "success") {
            alert("Student Deleted Successfully!");
            location.reload();
        }
        else {
            alert("Delete Failed!");
        }
 });

}

}
</script>

</body>
</html>