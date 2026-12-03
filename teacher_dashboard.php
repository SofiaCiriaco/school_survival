<?php
session_start();
include 'db.php';

// Protect page: only teachers can enter
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$msg = "";

// CREATE: Add new lesson or task
if (isset($_POST['add_item'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $type = $_POST['type'];
    $deadline = !empty($_POST['deadline']) ? "'" . $_POST['deadline'] . "'" : "NULL";

    $sql = "INSERT INTO lessons_tasks (teacher_id, title, description, type, deadline) 
            VALUES ('$teacher_id', '$title', '$description', '$type', $deadline)";
    
    if (mysqli_query($conn, $sql)) {
        $msg = "<p style='color:green;'>Item posted successfully!</p>";
    }
}

// DELETE: Remove a lesson or task
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM lessons_tasks WHERE id = $id AND teacher_id = $teacher_id");
    header("Location: teacher_dashboard.php");
    exit();
}

// READ: Get all items created by this teacher
$items = mysqli_query($conn, "SELECT * FROM lessons_tasks WHERE teacher_id = $teacher_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard - School Survival</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e9eff5; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        input, select, textarea { width: 100%; padding: 8px; margin: 8px 0 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #1e3c72; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #1e3c72; color: white; }
        .btn-del { background: #d9534f; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>
<div class="container">
        <div>
            <a href="chat.php" style="margin-right: 15px; color: #1e3c72; font-weight: bold;">Live Chat</a>
            <a href="logout.php" style="color: #d9534f; font-weight: bold;">Logout</a>
        </div>


    <h3>Post a New Lesson, Task, or Activity</h3>
    <?php echo $msg; ?>
    <form method="POST" action="">
        <label>Title</label>
        <input type="text" name="title" placeholder="e.g., Chapter 3: PHP & MySQL Basics" required>

        <label>Category</label>
        <select name="type">
            <option value="lesson">Lesson</option>
            <option value="task">Task</option>
            <option value="activity">Activity</option>
        </select>

        <label>Description / Instructions</label>
        <textarea name="description" rows="3" required></textarea>

        <label>Deadline (Optional for Lessons)</label>
        <input type="datetime-local" name="deadline">

        <button type="submit" name="add_item">Publish Item</button>
    </form>

    <h3>Your Posted Items</h3>
    <table>
        <tr>
            <th>Type</th>
            <th>Title</th>
            <th>Description</th>
            <th>Deadline</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($items)): ?>
        <tr>
            <td><strong><?php echo strtoupper($row['type']); ?></strong></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td><?php echo $row['deadline'] ? $row['deadline'] : 'No deadline'; ?></td>
            <td><a href="?delete=<?php echo $row['id']; ?>" class="btn-del" onclick="return confirm('Delete this item?');">Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>