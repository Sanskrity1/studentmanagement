<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$result = null;

if ($role == 'student') {
    $query = $conn->prepare("SELECT subject, date, status FROM attendance WHERE student_id = ?");
    $query->bind_param("i", $user_id);
    $query->execute();
    $result = $query->get_result();
}

$students = [];
$attendanceRecords = [];

if ($role == 'teacher') {
    $studentQuery = $conn->query("SELECT id, name FROM clients WHERE role='student'");
    $students = $studentQuery->fetch_all(MYSQLI_ASSOC);

    $attendanceQuery = $conn->query("SELECT c.name, a.subject, a.date, a.status 
                                     FROM attendance a 
                                     JOIN clients c ON a.student_id = c.id 
                                     ORDER BY a.date DESC");
    $attendanceRecords = $attendanceQuery->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance</title>
    <link rel="stylesheet" href="attendances.css">
</head>
<body>
<?php if ($role == 'teacher'): ?>
    <h3>Mark Attendance</h3>
    <form action="mark_attendance.php" method="POST">
        <select name="student_id" required>
            <option value="" disabled selected>Select Student</option>
            <?php foreach ($students as $student): ?>
                <option value="<?php echo $student['id']; ?>"><?php echo htmlspecialchars($student['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="subject" placeholder="Subject" required>
        <input type="date" name="date" required>
        <select name="status" required>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select>
        <button type="submit">Submit</button>
    </form>
    <h2><?php echo ($role == 'teacher') ? 'Student Attendance Records' : 'Your Attendance'; ?></h2>
    <?php if (!empty($attendanceRecords)): ?>
        <table>
            <tr>
                <th>Student Name</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
            <?php foreach ($attendanceRecords as $record): ?>
                <tr>
                    <td><?php echo htmlspecialchars($record['name']); ?></td>
                    <td><?php echo htmlspecialchars($record['subject']); ?></td>
                    <td><?php echo htmlspecialchars($record['date']); ?></td>
                    <td><?php echo htmlspecialchars($record['status']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>⚠️ No attendance records available.</p>
    <?php endif; ?>
<?php endif; ?>
<?php if ($role == 'student'): ?>
    <?php if ($result->num_rows > 0): ?>
        <h2>📌 Your Attendance Records</h2>
        <table>
            <tr>
                <th>Subject</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>⚠️ No attendance records found.</p>
    <?php endif; ?>
<?php endif; ?>
<a href="dashboard.php" class="back-btn">Back to Dashboard</a>

</body>
</html>
