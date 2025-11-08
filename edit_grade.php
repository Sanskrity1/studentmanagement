<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = $conn->prepare("SELECT * FROM grades WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    $grade = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $subject = $_POST['subject'];
    $semester = $_POST['semester'];
    $grade_value = $_POST['grade'];

    $updateQuery = $conn->prepare("UPDATE grades SET subject = ?, semester = ?, grade = ? WHERE id = ?");
    $updateQuery->bind_param("sisi", $subject, $semester, $grade_value, $id);

    if ($updateQuery->execute()) {
        header("Location: grades.php");
        exit();
    } else {
        echo "Error updating grade.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Grade</title>
    <link rel="stylesheet" href="edit_grade.css">
</head>
<body>
<div class="container">
    <h2>Edit Grade</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $grade['id']; ?>">
        <input type="text" name="subject" value="<?php echo $grade['subject']; ?>" required>
        <input type="number" name="semester" value="<?php echo $grade['semester']; ?>" required>
        <input type="text" name="grade" value="<?php echo $grade['grade']; ?>" required>
        <button type="submit">Update</button>
    </form>
</div>
</body>
</html>
