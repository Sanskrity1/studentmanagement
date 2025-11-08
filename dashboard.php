<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = $conn->prepare("SELECT * FROM clients WHERE id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <h2>Dashboard</h2>
            <ul>
                <li><a href="dashboard.php">🏠 Home</a></li>
                <li><a href="attendance.php">📅 Attendance</a></li>
                <li><a href="grades.php">📊 Grades</a></li>
                <li><a href="subjects.php">📖 Subjects</a></li>
                <li><a href="logout.php" class="logout-btn">🚪 Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <h3>Role: <?php echo htmlspecialchars($user['role']); ?> 
            </div>

            <div class="dashboard-cards">
                <a href="attendance.php" class="card">📅 Attendance</a>
                <a href="grades.php" class="card">📊 Grades</a>
                <a href="subjects.php" class="card">📖 Subjects</a>
            </div>
        </div>
    </div>
</body>
</html>
