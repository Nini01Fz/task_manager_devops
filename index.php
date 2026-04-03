<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <header class="main-header">
        <div class="nav">
            <h2> Task Management</h2>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="add.php">Add Task</a>
            </div>
        </div>
    </header>
    <div class="container">

        <h1>📋 Task Manager</h1>

        <a href="add.php" class="btn">➕ Add a new Task</a>

        <hr>

        <?php
        $result = $conn->query("SELECT * FROM tasks");

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='task'>";
                echo "<span class='task-title'>" . $row['title'] . "</span>";

                echo "<div class='actions'>";
                echo "<a href='edit.php?id=".$row['id']."' class='btn-action'>Edit</a>";
                echo "<a href='delete.php?id=".$row['id']."' class='btn-action delete'>Delete</a>";
                echo "</div>";

                echo "</div>";
            }
        } else {
            echo "<p>No tasks found yet</p>";
        }
        ?>

    </div>
    <footer class="footer">
    <p>© 2026 - Created by Nini Fatima Ezzahra</p>
</footer>
</body>
</html>