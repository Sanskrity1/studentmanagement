<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$faculty = isset($_GET['faculty']) ? $_GET['faculty'] : 'General';

$query = $conn->prepare("SELECT * FROM subjects WHERE faculty = ? ORDER BY semester ASC");
$query->bind_param("s", $faculty);
$query->execute();
$result = $query->get_result();

$subjects = [];
while ($row = $result->fetch_assoc()) {
    $subjects[$row['semester']][] = $row;
}

$facultyQuery = $conn->query("SELECT DISTINCT faculty FROM faculties");
$faculties = $facultyQuery->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Subjects</title>
    <link rel="stylesheet" href="subject.css">
</head>
<body>

<div class="container">
    <h2>📚 Subjects (<?php echo htmlspecialchars($faculty); ?>)</h2>

    <form method="GET">
        <label>Select Faculty:</label>
        <select name="faculty" onchange="this.form.submit()">
            <option value="" disabled>Select Faculty</option>
            <?php foreach ($faculties as $facultyItem): ?>
                <option value="<?php echo htmlspecialchars($facultyItem['faculty']); ?>" 
                    <?php echo ($facultyItem['faculty'] === $faculty) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($facultyItem['faculty']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if (!empty($subjects)): ?>
        <?php foreach ($subjects as $semester => $subjectList): ?>
            <h3>Semester <?php echo htmlspecialchars($semester); ?></h3>
            <table>
                <tr>
                    <th>Subject Name</th>
                    <th>Faculty</th>
                    <?php if ($role === 'teacher'): ?>
                        <th>Added By</th>
                        <th>Action</th>
                    <?php endif; ?>
                </tr>
                <?php foreach ($subjectList as $subject): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                        <td><?php echo htmlspecialchars($subject['faculty']); ?></td>
                        <?php if ($role === 'teacher'): ?>
                            <td><?php echo ($subject['added_by'] == $user_id) ? "<b>You</b>" : "Other Teacher"; ?></td>
                            <td>
                                <?php if ($subject['added_by'] == $user_id): ?>
                                    <form action="delete_subject.php" method="POST">
                                        <input type="hidden" name="subject_id" value="<?php echo $subject['id']; ?>">
                                        <button type="submit" class="delete-btn">Delete</button>
                                    </form>
                                <?php else: ?>
                                    ❌
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No subjects available for this faculty.</p>
    <?php endif; ?>

    <?php if ($role === 'teacher'): ?>
        <div class="add-subject-section">
            <h3>Add New Subject</h3>
            <form action="add_subject.php" method="POST">
                <select name="faculty" required>
                    <option value="" disabled selected>Select Faculty</option>
                    <?php foreach ($faculties as $facultyItem): ?>
                        <option value="<?php echo htmlspecialchars($facultyItem['faculty']); ?>">
                            <?php echo htmlspecialchars($facultyItem['faculty']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="semester" placeholder="Semester (1-8)" required>
                <input type="text" name="subject_name" placeholder="Subject Name" required>
                <button type="submit" class="add-btn">Add Subject</button>
            </form>
        </div>
    <?php endif; ?>

    <a href="dashboard.php" class="back-btn">Back</a>
</div>

</body>
</html>
