<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $subject = $_POST['subject'];
    $date = $_POST['date'];
    $status = $_POST['status'];

    echo "Student ID: $student_id, Subject: $subject, Date: $date, Status: $status <br>";

    $insertQuery = $conn->prepare("INSERT INTO attendance (student_id, subject, date, status) VALUES (?, ?, ?, ?)");
    $insertQuery->bind_param("isss", $student_id, $subject, $date, $status);

    if ($insertQuery->execute()) {
        header("Location: attendance.php");
        exit();
    } else {
        echo "⚠️ Error inserting attendance: " . $conn->error;
    }
} else {
    echo "⚠️ Invalid Request!";
}
?>
