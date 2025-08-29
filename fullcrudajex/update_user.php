<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id        = $_POST['id'];
    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $gender    = $_POST['gender'];
    $city      = $_POST['city'];
    $hobbies   = isset($_POST['hobbies']) ? implode(",", $_POST['hobbies']) : "";

    // ✅ Fetch current image
    $stmt = $db->prepare("SELECT image FROM users WHERE id=:id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $oldData = $stmt->fetch(PDO::FETCH_ASSOC);
    $oldImage = $oldData['image'];

    // ✅ Handle new image upload (if any)
    $newImage = $oldImage;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        $fileName  = time() . "_" . basename($_FILES['image']['name']);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
            $newImage = $fileName;

            // delete old image if exists
            if (!empty($oldImage) && file_exists("uploads/" . $oldImage)) {
                unlink("uploads/" . $oldImage);
            }
        }
    }

    // ✅ Update query
    $stmt = $db->prepare("UPDATE users 
        SET firstname=:firstname, lastname=:lastname, gender=:gender, city=:city, hobbies=:hobbies, image=:image 
        WHERE id=:id");

    $stmt->bindParam(':firstname', $firstname);
    $stmt->bindParam(':lastname', $lastname);
    $stmt->bindParam(':gender', $gender);
    $stmt->bindParam(':city', $city);
    $stmt->bindParam(':hobbies', $hobbies);
    $stmt->bindParam(':image', $newImage);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
