<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($role == 'student') {
    $query = $conn->prepare("SELECT * FROM grades WHERE student_id = ?");
    $query->bind_param("i", $user_id);
    $query->execute();
    $result = $query->get_result(); 
}

if ($role == 'teacher') {
    $result = $conn->query("SELECT g.id, g.subject, g.semester, g.grade, c.name AS student_name 
                            FROM grades g 
                            JOIN clients c ON g.student_id = c.id 
                            ORDER BY g.semester ASC");
}

$students = [];
if ($role == 'teacher') {
    $studentQuery = $conn->query("SELECT id, name FROM clients WHERE role='student'");
    $students = $studentQuery->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grades</title>
    <link rel="stylesheet" href="grade.css">
</head>
<body>
    <h2><?php echo ($role == 'teacher') ? 'Student Grades Records' : 'Your Grades'; ?></h2>

    <table>
        <tr>
            <?php if ($role == 'teacher'): ?>
                <th>Student Name</th>
            <?php endif; ?>
            <th>Subject</th>
            <th>Semester</th>
            <th>Grade</th>
            <?php if ($role == 'teacher'): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?> 
            <tr>
                <?php if ($role == 'teacher'): ?>
                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                <?php endif; ?>
                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                <td><?php echo htmlspecialchars($row['semester']); ?></td>
                <td><?php echo htmlspecialchars($row['grade']); ?></td>
                <?php if ($role == 'teacher'): ?>
                    <td>
                        <a href="edit_grade.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="delete_grade.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    </table>
    
    <?php if ($role == 'teacher'): ?>
        <h3>Add Student Grade</h3>
        <form action="add_grade.php" method="POST">
            <select name="student_id" required>
                <option value="" disabled selected>Select Student</option>
                <?php foreach ($students as $student): ?>
                    <option value="<?php echo $student['id']; ?>"><?php echo htmlspecialchars($student['name']); ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="subject" placeholder="Subject" required>
            <input type="number" name="semester" placeholder="Semester (1-8)" required>
            <input type="text" name="grade" placeholder="Grade" required>
            <button type="submit">Submit</button>
        </form>
    <?php endif; ?>

    <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
</body>
</html>
