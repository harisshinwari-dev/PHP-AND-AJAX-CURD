<!-- <?php
include 'db.php';


// === IF AJAX REQUEST (Insert Data) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['firstname'], $_POST['lastname'], $_POST['gender'], $_POST['city'], $_POST['hobbies'])) {
        $fname   = $_POST['firstname'];
        $lname   = $_POST['lastname'];
        $gender  = $_POST['gender'];
        $city    = $_POST['city'];
        $hobbies = isset($_POST['hobbies']) ? implode(", ", $_POST['hobbies']) : "";

        $sql = $db->prepare("INSERT INTO test(fristname, lastname, gender, city, hobbies) 
                             VALUES (:fname, :lname, :gender, :city, :hobbies)");
        $sql->bindParam(':fname', $fname);
        $sql->bindParam(':lname', $lname);
        $sql->bindParam(':gender', $gender);
        $sql->bindParam(':city', $city);
        $sql->bindParam(':hobbies', $hobbies);

        if ($sql->execute()) {
            echo "<p style='color:green;'>✅ Data Inserted Successfully!</p>";
        } else {
            echo "<p style='color:red;'>❌ Data Not Inserted!</p>";
        }
    }
}

// === FETCH DATA ALWAYS (for table refresh) ===
$sql = $db->prepare("SELECT * FROM test ORDER BY id DESC");
$sql->execute();
$result = $sql->fetchAll(PDO::FETCH_ASSOC);

if ($result) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>
            <tr>
                <th>ID</th>
                <th>Firstname</th>
                <th>Lastname</th>
                <th>Gender</th>
                <th>City</th>
                <th>Hobbies</th>
            </tr>";
    foreach ($result as $row) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['fristname']."</td>
                <td>".$row['lastname']."</td>
                <td>".$row['gender']."</td>
                <td>".$row['city']."</td>
                <td>".$row['hobbies']."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
    return;
    exit;
}

// Stop script if it's an AJAX request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exit;
}
  
?>
 

<!DOCTYPE html>
<html>
<head>
    <title>AJAX + PDO Insert Example</title>
</head>
<body>
<h2>Insert User using AJAX + PDO</h2>

<form id="myForm">
    <input type="text" name="firstname" placeholder="First Name" required>
    <input type="text" name="lastname" placeholder="Last Name" required>
    <br><br>

    Gender:
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
    </select>
    <br><br>

    City:
    <label><input type="radio" name="city" value="Lahore" required> Lahore</label>
    <label><input type="radio" name="city" value="Karachi"> Karachi</label>
    <label><input type="radio" name="city" value="Islamabad"> Islamabad</label>
    <br><br>

    Hobbies:
    <label><input type="checkbox" name="hobbies[]" value="Reading"> Reading</label>
    <label><input type="checkbox" name="hobbies[]" value="Sports"> Sports</label>
    <label><input type="checkbox" name="hobbies[]" value="Music"> Music</label>
    <br><br>

    <button type="submit">Submit</button>
</form>

<div id="result"></div>

<script>
document.getElementById('myForm').addEventListener('submit', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState==4 && this.status==200){
            document.getElementById("result").innerHTML = this.responseText;
            document.getElementById("myForm").reset();
        }
    };
    xhttp.open("POST","",true); // same page
    xhttp.send(formData);
});

// Load data when page first opens
window.onload = function(){
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState==4 && this.status==200){
            document.getElementById("result").innerHTML = this.responseText;
        }
    };
    xhttp.open("GET","",true); // same page
    xhttp.send();
}
</script>
</body>
</html> -->
<?php 
include 'db.php';
if(isset($_POST['action']) && $_POST['action']=="fetch"){
     
    $smt = $db->prepare("SELECT * FROM users ORDER BY id DESC"); // make sure table is correct
    $smt->execute();
    $rows = $smt->fetchAll(PDO::FETCH_ASSOC);

    if ($rows) {
        echo "<table border='1' cellpadding='5'>
                <tr>
                    <th>ID</th><th>First Name</th><th>Last Name</th>
                    <th>Gender</th><th>City</th><th>Hobbies</th>
                </tr>";
        foreach ($rows as $row) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['firstname']}</td>
                    <td>{$row['lastname']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['city']}</td>
                    <td>{$row['hobbies']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "No records found.";
    }
    exit;
}
?>

<div id="records"></div>

<script>
    // Fetch Data Function
    function loadData(){
        var formData = new FormData();
        formData.append("action", "fetch");

        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("records").innerHTML = this.responseText;
            }
        };
        xhttp.open("POST", "", true);
        xhttp.send(formData);
    }

    // Auto load on page load
    window.onload = loadData;
</script>
