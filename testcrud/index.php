<?php
include 'db.php';

$sql = $db->prepare("SELECT * FROM test ORDER BY id DESC");
$sql->execute();
$result = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users Data</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container">
    <div class="col-md-6 mx-auto py-4">
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
            Add New User
        </button>

        <h2>Users Data</h2>
    <table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Firstname</th>
            <th>Lastname</th>
            <th>Gender</th>
            <th>City</th>
            <th>Hobbies</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody class="table-group-divider">
<?php
if ($result) {
    foreach ($result as $u) {
        $imagePath = !empty($u['image']) ? 'uploads/'.$u['image'] : 'uploads/default.png';

        echo "<tr>
            <td>".$u['id']."</td>
            <td><img src='".$imagePath."' width='50' height='50' alt='Image'></td>
            <td>".$u['firstname']."</td>
            <td>".$u['lastname']."</td>
            <td>".$u['gender']."</td>
            <td>".$u['city']."</td>
            <td>".$u['hobbies']."</td>
            <td>
                <div  class='d-flex align-items-center gap-2'>
                    <button class='btn btn-warning btn-sm editUserBtn ml-2 ' data-id='".$u['id']."'>Edit</button> 
                    <button class='btn btn-danger  btn-sm deleteBtn' data-id='".$u['id']."'>Delete</button>
                </div>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='8' class='text-center'>No records found.</td></tr>";
}
?>
    </tbody>
</table>



        <!-- Add User Modal -->
        <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="userForm" enctype="multipart/form-data">
                            <div id="formMessage" class="mb-2"></div> <!-- message placeholder -->

                            <div class="mb-3">
                                <label for="firstname" class="form-label">First Name</label>
                                <input type="text" class="form-control" name="firstname">
                                
                            </div>

                            <div class="mb-3">
                                <label for="lastname" class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="lastname">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gender</label><br>
                                <input type="radio" name="gender" value="Male"> Male
                                <input type="radio" name="gender" value="Female"> Female
                            </div>

                            <div class="mb-3">
                                <label class="form-label">City</label>
                                <select name="city" class="form-select">
                                    <option value="">Select City</option>
                                    <option value="Lahore">Lahore</option>
                                    <option value="Karachi">Karachi</option>
                                    <option value="Islamabad">Islamabad</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Hobbies:</label><br>
                                <input type="checkbox" name="hobbies[]" value="Reading"> Reading
                                <input type="checkbox" name="hobbies[]" value="Sports"> Sports
                                <input type="checkbox" name="hobbies[]" value="Music"> Music
                            </div>
                              <div class="mb-3">
  <label for="image" class="form-label">Upload Image</label>
  <input type="file" name="image" id="image" class="form-control">
</div>

                            <button type="submit" class="btn btn-success">Save User</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- Update User Modal -->
<div class="modal fade" id="updateUserModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="updateUserForm" method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Update User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div id="updateMessage"></div>
          <input type="hidden" name="id" id="update_id">

          <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="firstname" id="update_firstname" class="form-control">
          </div>

          <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="lastname" id="update_lastname" class="form-control">
          </div>

          <div class="mb-3">
            <label>Gender</label><br>
            <input type="radio" name="gender" value="Male" id="update_gender_m"> Male
            <input type="radio" name="gender" value="Female" id="update_gender_f"> Female
          </div>

          <div class="mb-3">
            <label>City</label>
            <select name="city" id="update_city" class="form-control">
              <option value="Islamabad">Islamabad</option>
              <option value="Karachi">Karachi</option>
              <option value="Lahore">Lahore</option>
            </select>
          </div>

          <div class="mb-3">
            <label>Hobbies</label><br>
            <input type="checkbox" name="hobbies[]" value="Reading" id="update_hobby_reading"> Reading
            <input type="checkbox" name="hobbies[]" value="Sports" id="update_hobby_sports"> Sports
            <input type="checkbox" name="hobbies[]" value="Music" id="update_hobby_music"> Music
          </div>

          <div class="mb-3">
            <label>Current Image</label><br>
            <img id="update_preview" src="" width="100" class="mb-2">
          </div>

          <div class="mb-3">
            <label>Upload New Image (optional)</label>
            <input type="file" name="image" class="form-control">
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update User</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

</div>

<script>
$("#userForm").on("submit", function(e){
    e.preventDefault();

    var formData = new FormData(this); // <-- include files

    $.ajax({
        url: "adduser.php",
        type: "POST",
        data: formData,
        contentType: false, // important
        processData: false, // important
        success: function(response){
            response = response.trim();
            if(response === "User inserted successfully!"){
                $("#formMessage").html('<div class="alert alert-success">' + response + '</div>');
                $("#userForm")[0].reset();
                setTimeout(function(){
                    $("#addUserModal").modal('hide');
                    location.reload();
                }, 1000);
            } else {
                $("#formMessage").html('<div class="alert alert-danger">' + response + '</div>');
            }
        },
        error: function(){
            $("#formMessage").html('<div class="alert alert-danger">AJAX request failed</div>');
        }
    });
});


    // Delete button
    $(document).on('click','.deleteBtn',function(){
        var id = $(this).data('id');
        if(confirm("Are you sure to delete this record?")){
            $.ajax({
                url:'delete.php',
                type:'POST',
                data:{id:id},
                success:function(res){
                    if(res.trim() === 'success'){
                        alert('Record Deleted Successfully');
                        location.reload();
                    } else {
                        alert('Failed to delete record');
                    }
                }
            });
        }
    });

    // Open modal and fill data
$(document).on("click", ".editUserBtn", function(){
    var id = $(this).data("id");

    $.ajax({
        url: "getuser.php", // fetch user data by id
        type: "POST",
        data: {id:id},
        success: function(data){
            var user = JSON.parse(data);

            $("#update_id").val(user.id);
            $("#update_firstname").val(user.firstname);
            $("#update_lastname").val(user.lastname);
            $("#update_city").val(user.city);

            // Gender
            if(user.gender === "Male"){
                $("#update_gender_m").prop("checked", true);
            } else {
                $("#update_gender_f").prop("checked", true);
            }

            // Hobbies
            $("input[name='hobbies[]']").prop("checked", false); // reset
            var hobbies = user.hobbies.split(",");
            hobbies.forEach(function(h){
                $("#update_hobby_" + h.toLowerCase()).prop("checked", true);
            });

            // Current image
            if(user.image){
                $("#update_preview").attr("src", "uploads/" + user.image);
            } else {
                $("#update_preview").attr("src", "https://via.placeholder.com/100");
            }

            // Show modal
            $("#updateUserModal").modal("show");
        }
    });
});

// Submit update form
$("#updateUserForm").on("submit", function(e){
    e.preventDefault();
    var formData = new FormData(this);

    $.ajax({
        url: "updateuser.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){
            response = response.trim();
            if(response === "User updated successfully!"){
                $("#updateMessage").html('<div class="alert alert-success">' + response + '</div>');
                setTimeout(function(){
                    $("#updateUserModal").modal("hide");
                    location.reload();
                }, 1000);
            } else {
                $("#updateMessage").html('<div class="alert alert-danger">' + response + '</div>');
            }
        },
        error: function(){
            $("#updateMessage").html('<div class="alert alert-danger">AJAX request failed</div>');
        }
    });
});


</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
