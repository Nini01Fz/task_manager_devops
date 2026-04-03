<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];

// Update when form submitted
if ($_POST) {
    $title = $_POST['title'];
    $desc = $_POST['description'];

    $conn->query("UPDATE tasks SET title='$title', description='$desc' WHERE id=$id");

    header("Location: index.php");
}

// Get current data
$result = $conn->query("SELECT * FROM tasks WHERE id=$id");
$task = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="main-header">
        <div class="nav">
            <h2> Task Management</h2>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="add.php">Add Task</a>
                <a href="delete.php">Delete Task</a>
            </div>
        </div>
    </header>
    <div class="container">
    <h1>✏️ Edit Task</h1>

    <form method="POST">
        <input type="text" name="title" value="<?php echo $task['title']; ?>"><br><br>
        <textarea name="description"><?php echo $task['description']; ?></textarea><br><br>
        <button type="submit">Update</button>
    </form>

    <br>
    <a href="index.php">⬅ Back</a>
    </div>
</body>
</html>