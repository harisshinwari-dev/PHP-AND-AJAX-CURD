<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="container py-4">
<div class="col-md-6 mx-auto">
  <h2 class="mb-4">Add New User</h2>
<div class="card">
    <div class="card-body">

  <form id="userForm" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">First Name</label>
      <input type="text" name="firstname" class="form-control" required >
    </div>

    <div class="mb-3">
      <label class="form-label">Last Name</label>
      <input type="text" name="lastname" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Gender</label><br>
      <label><input type="radio" name="gender" value="Male" required> Male</label>
      <label><input type="radio" name="gender" value="Female"> Female</label>
    </div>

    <div class="mb-3">
      <label class="form-label">City</label><br>
      <label><input type="radio" name="city" value="Lahore" required> Lahore</label>
      <label><input type="radio" name="city" value="Karachi"> Karachi</label>
      <label><input type="radio" name="city" value="Islamabad"> Islamabad</label>
    </div>

    <div class="mb-3">
      <label class="form-label">Hobbies</label><br>
      <label><input type="checkbox" name="hobbies[]" value="Reading"> Reading</label>
      <label><input type="checkbox" name="hobbies[]" value="Sports"> Sports</label>
      <label><input type="checkbox" name="hobbies[]" value="Music"> Music</label>
    </div>
    <div class="mb-3">
  <label for="image" class="form-label">Upload Image</label>
  <input type="file" name="image" id="image" class="form-control">
</div>


    <button type="submit" class="btn btn-success">Add User</button>
    <a href="index.php" class="btn btn-secondary">Back</a>
  </form>
    </div>
</div>      

 <script>
$("#userForm").on("submit", function(e){
    e.preventDefault();

    var formData = new FormData(this); // handles files + text

    $.ajax({
        url: "insert.php",
        type: "POST",
        data: formData,
        contentType: false,   // ❌ don't set content type
        processData: false,   // ❌ don't process data
        success: function(response){
            alert(response);
            $("#userForm")[0].reset();
            location.reload(); // reload to see new row
        }
    });
});

</script>


</body>
</html>
