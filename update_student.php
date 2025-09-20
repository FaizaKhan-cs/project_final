<?php
include("db.php");

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $student = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $course = $_POST["course"];

    $sql = "UPDATE students SET name='$name', course='$course' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: view_students.php");
        exit();
    } else {
        echo "❌ Error updating student: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Update Student</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $student['id'] ?>">
            <input type="text" name="name" value="<?= $student['name'] ?>" required><br>
            <input type="text" name="course" value="<?= $student['course'] ?>" required><br>
            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>