<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
include("db.php");

$result = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="content">
        <h2>All Students</h2>
        <a href="add_student.php">➕ Add Student</a> | 
        <a href="logout.php">🚪 Logout</a>
        <table>
            <tr><th>ID</th><th>Name</th><th>Course</th><th>Action</th></tr>
            <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row["id"] ?></td>
                    <td><?= $row["name"] ?></td>
                    <td><?= $row["course"] ?></td>
                    <td>
                        <a href="update_student.php?id=<?= $row["id"] ?>">✏️ Update</a> | 
                        <a href="delete_student.php?id=<?= $row["id"] ?>">❌ Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>