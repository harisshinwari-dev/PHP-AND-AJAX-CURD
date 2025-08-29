<?php
include 'db.php';

$response = ['status'=>'success','messages'=>[]];

$id        = $_POST['id'] ?? '';
$firstname = trim($_POST['firstname'] ?? '');
$lastname  = trim($_POST['lastname'] ?? '');
$gender    = $_POST['gender'] ?? '';
$city      = $_POST['city'] ?? '';
$hobbies   = $_POST['hobbies'] ?? [];
$imageName = null;

// Basic validation
if($id === '') $response['messages'][] = "User ID is missing";
if($firstname === '') $response['messages'][] = "First name is required";
if($lastname === '') $response['messages'][] = "Last name is required";
if($gender === '') $response['messages'][] = "Gender is required";
if($city === '') $response['messages'][] = "City is required";
if(count($hobbies) === 0) $response['messages'][] = "Select at least one hobby";

if(count($response['messages']) > 0){
    echo implode("<br>", $response['messages']);
    exit();
}

// Check if new image uploaded
if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Validate extension
    $allowedExt = ['jpg','jpeg','png','gif','webp'];
    $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    if(!in_array($fileExt, $allowedExt)){
        echo "Only JPG, JPEG, PNG, GIF, WEBP files are allowed.";
        exit();
    }

    // Validate size
    if($_FILES['image']['size'] > 2*1024*1024){
        echo "Image size should not exceed 2MB.";
        exit();
    }

    // Save new image
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $targetFile = $targetDir . $imageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        echo "Error uploading image.";
        exit();
    }

    // Get old image and delete it
    $stmtOld = $db->prepare("SELECT image FROM test WHERE id = ?");
    $stmtOld->execute([$id]);
    $oldImage = $stmtOld->fetchColumn();
    if($oldImage && file_exists("uploads/".$oldImage)){
        unlink("uploads/".$oldImage);
    }
}

// Update DB
$hobbies_str = implode(",", $hobbies);

if($imageName){
    // update with new image
    $stmt = $db->prepare("UPDATE test 
                          SET firstname=:firstname, lastname=:lastname, gender=:gender, city=:city, hobbies=:hobbies, image=:image 
                          WHERE id=:id");
    $exec = $stmt->execute([
        ':firstname' => $firstname,
        ':lastname'  => $lastname,
        ':gender'    => $gender,
        ':city'      => $city,
        ':hobbies'   => $hobbies_str,
        ':image'     => $imageName,
        ':id'        => $id
    ]);
} else {
    // update without changing image
    $stmt = $db->prepare("UPDATE test 
                          SET firstname=:firstname, lastname=:lastname, gender=:gender, city=:city, hobbies=:hobbies
                          WHERE id=:id");
    $exec = $stmt->execute([
        ':firstname' => $firstname,
        ':lastname'  => $lastname,
        ':gender'    => $gender,
        ':city'      => $city,
        ':hobbies'   => $hobbies_str,
        ':id'        => $id
    ]);
}

if($exec){
    echo "User updated successfully!";
} else {
    echo "Failed to update user.";
}
?>
