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
<?php
if(isset($_SESSION['success'])) {
    echo "<div class='alert alert-success text-center' id='success'>";
    echo $_SESSION['success'];
    echo "</div>";

    unset($_SESSION['success']);
}
?>

<div id="messageBox"></div>

    <div class="container mt-3">
   <h2 class="text-center mb-4">Student List</h2>
    <div class="text-end mb-3">
        <button class="btn btn-success" onclick="createStudent()"
        data-bs-toggle="modal" data-bs-target="#editModal"> + Create</button>
    </div>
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

  <tbody id="studentTable">
</tbody>
</table>
<div class="modal fade" id="editModal">
<div class="modal-dialog modal-lg">

<div class="modal-content">
      <div class="modal-header" >
            <h5 class="modal-title" id="modalTitle" >Edit Here!</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal">
          </button>
       </div>
     <div class="modal-body">
     
<form>
    <input type="hidden" id="editId" name="id">
    <div class="mb-3">
     <label class="form-label">Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="editName" name="name" placeholder="Enter your Name">
       <small id="nameError" class="text-danger"></small>
    </div>

   <div class="mb-3">
   <label class="form-label"> Email <span class="text-danger">*</span> </label>
      <input type="email" name="email" class="form-control" id="editEmail" placeholder="Enter your Email">
       <small id="emailError" class="text-danger"></small>
 </div>

  
   <div class="mb-3">
      <label class="form-label"> Phone <span class="text-danger">*</span> </label>
        <input type="text" name="phone" id="editPhone" class="form-control" maxlength="11"
               inputmode="numeric" placeholder="Enter your Phone">
        <small id="phoneError" class="text-danger"></small>
    </div>

    <div class="mb-3">
<label class="form-label">Profile Image</label>
      <img id="preview" src="" width="50" height="50" class="mb-1 rounded">
        <input type="file" class="form-control" id="editImage" name="image" accept=".jpg,.jpeg">
        <small id="imageError" class="text-danger"></small>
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

 
 <div class="modal fade" id="deleteModal">
  <div class="modal-dialog">
 <div class="modal-content">
           <div class="modal-header">
              <h5 class="modal-title text-danger">Delete Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
           </div>

            <div class="modal-body">
              <input type="hidden" id="deleteId">
                <p class="mb-0">Are you sure you want to delete this student?</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
 </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function loadStudents() {
fetch("table.php")
  .then(function(response) {
        return response.text();})

 .then(function(table) {
        document.getElementById("studentTable").innerHTML = table;
    });
}
loadStudents();

let Timer;

function showMessage(text) {
    document.getElementById("messageBox").innerHTML = "<div class='alert alert-primary  text-center'>" + text + "</div>";
  clearTimeout(Timer);
    Timer = setTimeout(function() { document.getElementById("messageBox").innerHTML = ""; }, 3000);
}

let mode;
  function createStudent() {
         mode = "create";

         document.getElementById("nameError").innerHTML = "";
document.getElementById("emailError").innerHTML = "";
document.getElementById("phoneError").innerHTML = "";
            document.getElementById("modalTitle").innerHTML = "Create Student";
            document.getElementById("updateBtn").innerHTML = "Add";
            document.getElementById("editId").value = "";
            document.getElementById("editName").value = "";
            document.getElementById("editEmail").value = "";
              document.getElementById("editPhone").value = "";
            document.getElementById("editImage").value = "";
              document.getElementById("preview").src = "";
}


function editStudent(id) {
    mode = "edit";

  document.getElementById("modalTitle").innerHTML = "Edit Student";
  document.getElementById("updateBtn").innerHTML = "Update";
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
      document.getElementById("editImage").value = "";
    document.getElementById("preview").src = "images/" + data.image;

});


}


document.getElementById("updateBtn").addEventListener("click", function() {
        let id = document.getElementById("editId").value;
        let name = document.getElementById("editName").value;
        let email = document.getElementById("editEmail").value;
          let phone = document.getElementById("editPhone").value;

 let valid = true;
  if(name.trim() == "") {
    document.getElementById("nameError").innerHTML = "Name is required.";
        valid = false; }
    else {
        document.getElementById("nameError").innerHTML = "";
    }
 if(email.trim() == "") {
    document.getElementById("emailError").innerHTML = "Email is required.";
      valid = false; }
    else {
        document.getElementById("emailError").innerHTML = ""; }

if(phone.trim() == "") {
      document.getElementById("phoneError").innerHTML = "Phone is required.";
        valid = false; }
   else if(phone.length !=11) {
        document.getElementById("phoneError").innerHTML = "Phone must be exactly 11 digits.";
        valid = false;
    }
else {
        document.getElementById("phoneError").innerHTML = "";
    }

    if(valid == false) {
        return;
    }

    let formData = new FormData();
let image = document.getElementById("editImage").files[0];
if(image != undefined) {
        formData.append("image", image); }

     formData.append("id", id);
       formData.append("name", name);
   formData.append("email", email);
      formData.append("phone", phone);

 let x;
if(mode == "create") {
        x = "add_student.php";}
if(mode == "edit") {
        x = "update_student.php"; }

 fetch(x, {
        method: "POST",
        body: formData
        })
.then(function(response) {
        return response.text();
})
.then(function(data) {
 if(data == "success") {
    loadStudents();
bootstrap.Modal.getOrCreateInstance(document.getElementById("editModal")).hide();

 if(mode == "create") {
       showMessage("Student Added Successfully!");
      }
  else {
      showMessage("Student Updated Successfully!"); }
}
else {
      alert("Operation Failed!");
        }
    });
});

document.getElementById("editImage").addEventListener("change", function() {
 let img = this.files[0];
   let error = document.getElementById("imageError");
       error.innerHTML = "";
 if(img != undefined) {
   let pic = img.name.split(".").pop().toLowerCase();

  if(pic != "jpg" && pic != "jpeg") {
     error.innerHTML = "Only JPG and JPEG images are allowed.";
     this.value = "";
           return;
        }

        document.getElementById("preview").src = URL.createObjectURL(img);
    }
});

function deleteStudent(id) {
        document.getElementById("deleteId").value = id;
  bootstrap.Modal.getOrCreateInstance(document.getElementById("deleteModal")).show();
}

document.getElementById("confirmDeleteBtn").addEventListener("click", function() {
    let id = document.getElementById("deleteId").value;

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
  loadStudents();
   bootstrap.Modal.getOrCreateInstance(document.getElementById("deleteModal")).hide();
    showMessage("Student Deleted Successfully!");
        }
        else {
            alert("Delete Failed!");
        }
    });
});

setTimeout(function() {
let message;
  message = document.getElementById("success");
 if(message != null) {
   message.remove();
 }}, 3000);
</script>

</body>
</html>