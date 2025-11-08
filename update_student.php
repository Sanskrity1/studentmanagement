<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['role']) && $_SESSION['role'] === 'teacher') {
    $id = $_POST['id'];
    $subjects = $_POST['subjects'];
    $attendance = $_POST['attendance'];
    $grades = $_POST['grades'];

    $sql = "UPDATE clients SET subjects=?, attendance=?, grades=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $subjects, $attendance, $grades, $id);

    if ($stmt->execute()) {
        echo "Updated successfully!";
    } else {
        echo "Error updating record.";
    }
    $stmt->close();
    $conn->close();
}
?>
