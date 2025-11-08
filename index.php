<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <form action="login.php" method="POST">
            <div class="card login-card">
                <h2>Login</h2>

                <?php
                if (isset($_SESSION['signup_success'])) {
                    echo "<p style='color: green;'>" . $_SESSION['signup_success'] . "</p>";
                    unset($_SESSION['signup_success']); 
                }

                if (isset($_SESSION['login_error'])) {
                    echo "<p style='color: red;'>" . $_SESSION['login_error'] . "</p>";
                    unset($_SESSION['login_error']); 
                }
                ?>

                <select id="userRole" name="role" class="input-field">
                    <option value="student">Login as Student</option>
                    <option value="teacher">Login as Teacher</option>
                </select>
                <input type="text" id="username" name="username" class="input-field" placeholder="Enter Username" required>
                <input type="password" id="password" name="password" class="input-field" placeholder="Enter Password" required>
                <button type="submit" class="btn">Login</button>
                <p>Don't have an account? <a href="signup.php" class="link">Sign Up</a></p>
            </div>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>
