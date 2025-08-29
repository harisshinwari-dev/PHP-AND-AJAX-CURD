<?php
include 'db.php';

if(isset($_POST['id'])) {
    $id = $_POST['id'];

    $stmt = $db->prepare("SELECT * FROM users WHERE id=:id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode($user);
}
?>
