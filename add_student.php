<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $course = $_POST["course"];

    $sql = "INSERT INTO students (name, course) VALUES ('$name', '$course')";
    if ($conn->query($sql) === TRUE) {
        header("Location: view_students.php");
        exit();
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Add Student</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Name" required><br>
            <input type="text" name="course" placeholder="Course" required><br>
            <button type="submit">Add</button>
        </form>
    </div>
</body>
</html>