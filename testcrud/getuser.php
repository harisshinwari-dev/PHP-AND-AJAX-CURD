<?php
include 'db.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $sql = $db->prepare("SELECT * FROM test WHERE id = :id");
    $sql->bindParam(":id", $id, PDO::PARAM_INT);
    $sql->execute();
    $user = $sql->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo json_encode($user); // return JSON for AJAX
    } else {
        echo json_encode(["error" => "User not found"]);
    }
}
?>
