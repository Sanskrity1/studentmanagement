<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup - Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <form action="signup_process.php" method="POST">
            <div class="card signup-card">
                <h2>Signup</h2>

                <?php
                if (isset($_SESSION['signup_error'])) {
                    echo "<p style='color: red;'>" . $_SESSION['signup_error'] . "</p>";
                    unset($_SESSION['signup_error']); 
                }
                ?>

                <label for="role"></label>
                <select id="role" name="role" class="input-field">
                    <option value="student">Student</option>
                    <option value="teacher">Teacher</option>
                </select>
                <input type="number" id="id" name="id" class="input-field" placeholder="Enter Student/Teacher ID" required>

                <input type="text" id="name" name="name" class="input-field" placeholder="Enter Full Name" required>
                <input type="email" id="email" name="email" class="input-field" placeholder="Enter your Email" required>
                <input type="tel" id="contact" name="contact" class="input-field" placeholder="Enter Contact" required>

                <select id="faculty" name="faculty" class="input-field">
                    <option value="Computer Science">Computer Science</option>
                    <option value="Electronics Engineering">Electronics Engineering</option>
                    <option value="Information technology">Information technology</option>
                    <option value="Mechanical Engineering">Mechanical Engineering</option>
                </select>

                <input type="text" id="username" name="username" class="input-field" placeholder="Enter Username" required>
                <input type="password" id="password" name="password" class="input-field" placeholder="Enter Password" required>

                <button type="submit" class="btn">Signup</button>

                <p>Already have an account? <a href="index.php" class="link">Login</a></p>
            </div>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>
