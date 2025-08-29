<?php
// db.php connection
include 'db.php';

// ================= INSERT =================
if (isset($_POST['action']) && $_POST['action'] == "insert") {
    $fname  = $_POST['fristname'];
    $lname  = $_POST['lastname'];
    $gender = $_POST['gender'];
    $city   = $_POST['city'];
    $hobbies = isset($_POST['hobbies']) ? implode(", ", $_POST['hobbies']) : "";

    $stmt = $db->prepare("INSERT INTO users (fristname, lastname, gender, city, hobbies) 
                          VALUES (:fname, :lname, :gender, :city, :hobbies)");
    $stmt->bindParam(':fname', $fname);
    $stmt->bindParam(':lname', $lname);
    $stmt->bindParam(':gender', $gender);
    $stmt->bindParam(':city', $city);
    $stmt->bindParam(':hobbies', $hobbies);

    if ($stmt->execute()) {
        echo "✅ Data Inserted Successfully!";
    } else {
        echo "❌ Error inserting data!";
    }
    exit;
}

// ================= FETCH =================
if (isset($_POST['action']) && $_POST['action'] == "fetch") {
    $stmt = $db->query("SELECT * FROM users ORDER BY id DESC");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($rows) {
        echo "<table border='1' cellpadding='5'>
                <tr>
                    <th>ID</th><th>First Name</th><th>Last Name</th>
                    <th>Gender</th><th>City</th><th>Hobbies</th>
                </tr>";
        foreach ($rows as $row) {
            echo "<tr>
                 
                    <td>{$row['fristname']}</td>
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

<!DOCTYPE html>
<html>
<head>
    <title>AJAX + PDO CRUD Example</title>
</head>
<body>
<h2>Insert User using AJAX + PDO</h2>

<form id="myForm">
    <input type="hidden" name="action" value="insert">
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

<div id="message"></div>
<hr>
<h3>All Users</h3>
<div id="records"></div>

<script>
// Insert Form Submit
document.getElementById("myForm").addEventListener("submit", function(e){
    e.preventDefault();
    var formData = new FormData(this);

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("message").innerHTML = this.responseText;
            document.getElementById("myForm").reset();
            loadData(); // reload data after insert
        }
    };
    xhttp.open("POST", "", true);
    xhttp.send(formData);
});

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
</body>
</html>
