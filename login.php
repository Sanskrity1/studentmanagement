<?php
session_start();
include 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role']; 
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = "Please enter both username and password.";
        header("Location: index.php");
        exit();
    }

    $stmt = $conn->prepare("SELECT id, password, role, faculty FROM clients WHERE username = ? AND role = ?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == "student") {
                $_SESSION['faculty'] = $user['faculty'] ?? 'General'; 
                header("Location: dashboard.php");
                exit();
            } elseif ($user['role'] == "teacher") {
                $_SESSION['faculty'] = null; 
                header("Location: dashboard.php");
                exit();
            }
        } else {
            $_SESSION['login_error'] = "Invalid username or password.";
        }
    } else {
        $_SESSION['login_error'] = "Invalid username, password, or role.";
    }

    header("Location: index.php");
    exit();
}
?>
