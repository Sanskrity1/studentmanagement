<?php
session_start();
include("db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $contact = trim($_POST["contact"]);
    $username = trim($_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); 
    $role = trim($_POST["role"]);
    $faculty = isset($_POST["faculty"]) ? trim($_POST["faculty"]) : NULL;

    $check_query = $conn->prepare("SELECT id FROM clients WHERE email = ? OR username = ?");
    $check_query->bind_param("ss", $email, $username);
    $check_query->execute();
    $check_query->store_result();

    if ($check_query->num_rows > 0) {
        echo "<script>alert('Username or Email already exists!'); window.location.href='signup.php';</script>";
        exit();
    }

    $query = $conn->prepare("INSERT INTO clients (name, email, contact, username, password, role, faculty) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $query->bind_param("sssssss", $name, $email, $contact, $username, $password, $role, $faculty);

    if ($query->execute()) {
        echo "<script>alert('Signup Successful! Please login now.'); window.location.href='index.php';</script>";
        exit();
    } else {
        echo "<script>alert('Signup Failed! Try again.'); window.location.href='signup.php';</script>";
        exit();
    }
}
?>
