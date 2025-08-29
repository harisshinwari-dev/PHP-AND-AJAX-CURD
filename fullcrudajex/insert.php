<?php
include 'db.php';

if (isset($_POST['firstname'], $_POST['lastname'], $_POST['gender'], $_POST['city'])) {
    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $gender    = $_POST['gender'];
    $city      = $_POST['city'];
    $hobbies   = isset($_POST['hobbies']) ? implode(",", $_POST['hobbies']) : "";

    // Handle image upload
    $imageName = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "uploads/"; // create this folder if not exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            // file uploaded successfully
        } else {
            echo "Error uploading image.";
            exit;
        }
    }

    try {
        $stmt = $db->prepare("INSERT INTO users (firstname, lastname, gender, city, hobbies, image) 
                              VALUES (:firstname, :lastname, :gender, :city, :hobbies, :image)");

        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':lastname', $lastname);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':city', $city);
        $stmt->bindParam(':hobbies', $hobbies);
        $stmt->bindParam(':image', $imageName);

        if ($stmt->execute()) {
            echo "User inserted successfully!";
        } else {
            echo "Insert failed!";
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
