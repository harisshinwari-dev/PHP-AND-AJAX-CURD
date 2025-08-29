<?php
include 'db.php';

// Check if ID is sent via POST
if (isset($_POST['id'])) {
    $smt = $db->prepare("DELETE FROM test WHERE id = :id");

    // Execute with parameter
    if ($smt->execute([':id' => $_POST['id']])) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "No ID provided";
}
?>
