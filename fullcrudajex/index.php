<?php
include 'db.php';

// Fetch all users
$stmt = $db->prepare("SELECT * FROM users ORDER BY id DESC");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CRUD Database</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>CRUD Database</h2>
    <a href="add_user.php" class="btn btn-success">Add User</a>
  </div>

  <div id="message"></div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
         <th>Image</th>
        <th>First</th>
        <th>Last</th>
        <th>Gender</th>
        <th>City</th>
        <th>Hobbies</th>
        <th>Created At</th>
       
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if($users): ?>
        <?php foreach($users as $u): ?>
          <tr id="row_<?= $u['id'] ?>">
            <td><?= htmlspecialchars($u['id']) ?></td>
             <td>
  <?php if (!empty($u['image'])): ?>
    <img src="uploads/<?= htmlspecialchars($u['image']) ?>" 
         width="65" height="65" 
         style="border-radius: 50%; object-fit: cover;" 
         alt="User Image">
  <?php else: ?>
    No Image
  <?php endif; ?>
</td>

            <td><?= htmlspecialchars($u['firstname']) ?></td>
            <td><?= htmlspecialchars($u['lastname']) ?></td>
            <td><?= htmlspecialchars($u['gender']) ?></td>
            <td><?= htmlspecialchars($u['city']) ?></td>
            <td><?= htmlspecialchars($u['hobbies']) ?></td>
            <td><?= htmlspecialchars($u['created_at']) ?></td>
            
   


          </td>
            <td>
              <button class="btn btn-warning btn-sm editBtn" data-id="<?= $u['id'] ?>">Edit</button>
              <button class="btn btn-danger btn-sm deleteBtn" data-id="<?= $u['id'] ?>">Delete</button>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center">No records found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editForm" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div id="editMessage"></div>
          <input type="hidden" name="id" id="edit_id">
          <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="firstname" id="edit_firstname" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="lastname" id="edit_lastname" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Gender</label>
            <select name="gender" id="edit_gender" class="form-control" required>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>
          <div class="mb-3">
            <label>City</label>
            <select name="city" id="edit_city" class="form-control" required>
              <option value="Peshawar">Peshawar</option>
              <option value="Islamabad">Islamabad</option>
              <option value="Karachi">Karachi</option>
              <option value="Lahore">Lahore</option>
            </select>
          </div>
          <div class="mb-3">
            <label>Hobbies</label><br>
            <?php $all_hobbies = ['Reading','Singing','Dancing','Traveling']; ?>
            <?php foreach($all_hobbies as $h): ?>
              <div class="form-check form-check-inline">
                <input class="form-check-input edit_hobby" type="checkbox" name="hobbies[]" value="<?= $h ?>" id="hobby_<?= $h ?>">
                <label class="form-check-label" for="hobby_<?= $h ?>"><?= $h ?></label>
              </div>
            <?php endforeach; ?>
          </div>
          <div id="current_image"></div>

  <label>Update Image</label>
  <input type="file" name="image" id="update_image" class="form-control">
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update User</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {

    // Delete
    $('.deleteBtn').click(function() {
        var id = $(this).data('id');
        if(confirm("Are you sure you want to delete this record?")) {
            $.post('delete.php', {id: id}, function(response){
                if(response==='success') $('#row_'+id).fadeOut();
                else alert('Failed to delete');
            });
        }
    });

$('.editBtn').click(function(){
    var id = $(this).data('id');
    $.post('update.php', {id: id}, function(user){
        $('#edit_id').val(user.id);
        $('#edit_firstname').val(user.firstname);
        $('#edit_lastname').val(user.lastname);
        $('#edit_gender').val(user.gender);
        $('#edit_city').val(user.city);

        // Clear previous hobbies
        $('.edit_hobby').prop('checked', false);
        if(user.hobbies){
            var hobbies = user.hobbies.split(',');
            hobbies.forEach(function(h){
                $('.edit_hobby[value="'+h.trim()+'"]').prop('checked', true);
            });
        }

        // ✅ Show current image
        if(user.image){
            $('#current_image').html(
              `<p>Current Image:</p>
               <img src="uploads/${user.image}" width="100" class="rounded mb-2">`
            );
        } else {
            $('#current_image').html("<p>No image uploaded</p>");
        }

        var modal = new bootstrap.Modal(document.getElementById('editModal'));
        modal.show();
    }, 'json');
});



    // Update user
   // Edit form submit
$("#editForm").on("submit", function(e){
  e.preventDefault();

  var formData = new FormData(this);

  $.ajax({
    url: "update_user.php", 
    type: "POST",
    data: formData,
    processData: false, 
    contentType: false, 
    success: function(response){
      if(response.trim() === "success"){
        alert("User updated successfully!");
        $("#editModal").modal("hide");
        location.reload(); // reload index page
      } else {
        alert("Error updating user!");
      }
    }
  });
});


});
</script>
</body>
</html>
