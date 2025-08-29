<?php
include 'db.php';

if(isset($_POST['id'])) {
    $id = $_POST['id'];

    $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if($stmt->execute()) {
        echo 'success';
    } else {
        echo 'error';
    }
}
?>
