<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Task</title>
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

        <h1>➕ Add New Task</h1>

        <form method="POST">
            <input type="text" name="title" placeholder="Title" required><br><br>
            <textarea name="description" placeholder="Description"></textarea><br><br>
            <button type="submit">Add Task</button>
        </form>

        <br>
        <a href="index.php">⬅ Back</a>

    </div>

    <?php
    if ($_POST) {
        $title = $_POST['title'];
        $desc = $_POST['description'];

        $conn->query("INSERT INTO tasks (title, description) VALUES ('$title', '$desc')");

        header("Location: index.php");
    }
    ?>
    <footer class="footer">
    <p>© 2026 - Created by Nini Fatima Ezzahra</p>
</footer>
</body>
</html>