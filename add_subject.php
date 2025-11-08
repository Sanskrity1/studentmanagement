<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $faculty = trim($_POST['faculty']);
    $semester = intval($_POST['semester']);
    $subject_name = trim($_POST['subject_name']);
    $added_by = $_SESSION['user_id']; 

    if (empty($faculty) || empty($subject_name) || $semester < 1 || $semester > 8) {
        header("Location: subjects.php?error=Invalid input");
        exit();
    }

    $facultyCheck = $conn->prepare("SELECT COUNT(*) FROM faculties WHERE faculty = ?");
    $facultyCheck->bind_param("s", $faculty);
    $facultyCheck->execute();
    $facultyCheck->bind_result($facultyExists);
    $facultyCheck->fetch();
    $facultyCheck->close();

    if ($facultyExists == 0) {
        header("Location: subjects.php?error=Faculty does not exist");
        exit();
    }

    $query = $conn->prepare("INSERT INTO subjects (faculty, semester, subject_name, added_by) VALUES (?, ?, ?, ?)");
    $query->bind_param("sisi", $faculty, $semester, $subject_name, $added_by);

    if ($query->execute()) {
        header("Location: subjects.php?success=Subject added successfully");
    } else {
        header("Location: subjects.php?error=Failed to add subject");
    }
    exit();
}
?>
