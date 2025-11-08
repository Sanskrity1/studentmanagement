<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_id = $_POST['subject_id'];
    $user_id = $_SESSION['user_id'];

    $query = $conn->prepare("DELETE FROM subjects WHERE id = ? AND added_by = ?");
    $query->bind_param("ii", $subject_id, $user_id);

    if ($query->execute() && $query->affected_rows > 0) {
        header("Location: subjects.php?success=Subject deleted successfully");
    } else {
        header("Location: subjects.php?error=Failed to delete subject");
    }
}
?>
