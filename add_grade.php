<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $subject = $_POST['subject'];
    $semester = $_POST['semester'];
    $grade = $_POST['grade'];

    $query = $conn->prepare("INSERT INTO grades (student_id, subject, semester, grade) VALUES (?, ?, ?, ?)");
    $query->bind_param("isis", $student_id, $subject, $semester, $grade);
    if ($query->execute()) {
        header("Location: grades.php");
        exit();
    } else {
        echo "Error adding grade.";
    }
}
?>

