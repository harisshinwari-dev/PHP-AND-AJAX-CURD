<?php
include 'db.php';

$response = ['status'=>'success','messages'=>[]];
$imageName = null;

// ✅ Image is REQUIRED
if(empty($_FILES['image']['name'])){
    $response['status'] = 'error';
    $response['messages'][] = "Image is required.";
    echo implode("<br>", $response['messages']);
    exit();
}

if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
    $targetDir = "uploads/"; // create this folder if not exists
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Validate file type
    $allowedExt = ['jpg','jpeg','png','gif','webp'];
    $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    if(!in_array($fileExt, $allowedExt)){
        $response['status'] = 'error';
        $response['messages'][] = "Only JPG, JPEG, PNG, GIF, WEBP files are allowed.";
    }

    // Validate MIME type
    $allowedMime = ['image/jpeg','image/png','image/gif','image/webp'];
    if(!in_array(mime_content_type($_FILES['image']['tmp_name']), $allowedMime)){
        $response['status'] = 'error';
        $response['messages'][] = "Invalid image type.";
    }

    // Validate file size (max 2MB)
    if($_FILES['image']['size'] > 2*1024*1024){
        $response['status'] = 'error';
        $response['messages'][] = "Image size should not exceed 2MB.";
    }

    // If validation passed, move file
    if($response['status'] === 'success'){
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $response['status'] = 'error';
            $response['messages'][] = "Error uploading image.";
        }
    }
}

// If image validation failed
if($response['status'] === 'error'){
    echo implode("<br>", $response['messages']);
    exit();
}

// Get form data
$firstname = trim($_POST['firstname'] ?? '');
$lastname  = trim($_POST['lastname'] ?? '');
$gender    = $_POST['gender'] ?? '';
$city      = $_POST['city'] ?? '';
$hobbies   = $_POST['hobbies'] ?? [];

// Validation for text fields
if($firstname === '') $response['messages'][] = "First name is required";
if($lastname === '') $response['messages'][] = "Last name is required";
if($gender === '') $response['messages'][] = "Gender is required";
if($city === '') $response['messages'][] = "City is required";
if(count($hobbies) === 0) $response['messages'][] = "Select at least one hobby";

if(count($response['messages']) > 0){
    echo implode("<br>", $response['messages']);
    exit();
}

// Insert into DB
$hobbies_str = implode(",", $hobbies);
$stmt = $db->prepare("INSERT INTO test (firstname, lastname, gender, city, hobbies, image) 
                      VALUES (:firstname, :lastname, :gender, :city, :hobbies, :image)");

if($stmt->execute([
    ':firstname' => $firstname,
    ':lastname'  => $lastname,
    ':gender'    => $gender,
    ':city'      => $city,
    ':hobbies'   => $hobbies_str,
    ':image'     => $imageName 
])){
    echo "User inserted successfully!";
} else {
    echo "Failed to insert user. Please try again.";
}
?>
