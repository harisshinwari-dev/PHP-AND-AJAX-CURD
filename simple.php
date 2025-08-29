<?php
include 'db.php';

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first = $_POST['fristname'] ?? '';
    $last  = $_POST['lastname'] ?? '';

    // Example: save to DB
    // $sql = "INSERT INTO users (first_name, last_name) VALUES ('$first', '$last')";
    // mysqli_query($conn, $sql);

    // Simple message
    $message = "First Name: $first <br> Last Name: $last";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PHP Form</title>
</head>
<body>
  <form action="" method="post">
    <input type="text" name="fristname" placeholder="First Name">
    <input type="text" name="lastname" placeholder="Last Name">
    <button type="submit">Submit</button>
  </form>

  <?php if (!empty($message)): ?>
    <p><strong><?php echo $message; ?></strong></p>
  <?php endif; ?>
</body>
</html>
