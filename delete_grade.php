<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = $conn->prepare("DELETE FROM grades WHERE id = ?");
    $query->bind_param("i", $id);

    if ($query->execute()) {
        header("Location: grades.php");
        exit();
    } else {
        echo "Error deleting grade.";
    }
}
?>
