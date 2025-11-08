<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['role']) && $_SESSION['role'] === 'teacher') {
    $id = $_POST['id'];
    $attendance = $_POST['attendance'];
    $grade = $_POST['grade'];

    $stmt = $conn->prepare("UPDATE subjects SET attendance = ?, grade = ? WHERE id = ?");
    $stmt->bind_param("ssi", $attendance, $grade, $id);

    if ($stmt->execute()) {
        echo "Updated successfully!";
    } else {
        echo "Failed to update!";
    }
}
?>
