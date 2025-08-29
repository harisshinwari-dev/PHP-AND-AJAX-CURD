<!-- <?php
  include 'db.php';
?>

  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
  </head>
  <body>
           <form id="myForm" action="" method="post">
            <input type="text" id="fristname" name="fristname" placeholder="First Name">
            <input type="text" id="lastname" name="lastname" placeholder="Last Name">
            <button type="submit">Submit</button>
           </form>
  </body>
          <script>
            document.getElementById('myForm').addEventListener('submit', function(e) {
              e.preventDefault();
              const firstName = document.getElementById('fristname').value;
              const lastName = document.getElementById('lastname').value;
              alert('First Name: ' + firstName + '\nLast Name: ' + lastName);
            });
          </script>

  </html> -->
  <?php
// if form is submitted via fetch
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['firstname']) && isset($_POST['lastname'])) {
        $firstname = htmlspecialchars($_POST['firstname']);
        $lastname = htmlspecialchars($_POST['lastname']);

        // You can save to database here if needed
        echo "Hello, " . $firstname . " " . $lastname . "! Your form was submitted successfully.";
    } else {
        echo "Please fill in all fields!";
    }
    exit; // stop page from reloading full HTML when fetch calls
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Form Example in One File</title>
</head>
<body>

  <h2>Submit Form Without Refresh</h2>

  <form id="myForm">
    <input type="text" name="firstname" placeholder="First Name" required>
    <input type="text" name="lastname" placeholder="Last Name" required>
    <button type="submit">Submit</button>
  </form>

  <div id="result" style="margin-top:20px; font-weight:bold; color:green;"></div>

  <script>
    document.getElementById("myForm").addEventListener("submit", function(e) {
      e.preventDefault(); // stop refresh

      let formData = new FormData(this); // collect form data

      fetch("task.php", { // same file handles request
        method: "POST",
        body: formData
      })
      .then(response => response.text()) // get reply from PHP
      .then(data => {
        document.getElementById("result").innerHTML = data; // show reply
      });
    });
  </script>

</body>
</html>

</html>


