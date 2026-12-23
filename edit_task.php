<?php
session_start();
require_once 'config.php';

// Hubi admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Hel task id
if (!isset($_GET['id'])) {
    header("Location: tasks_report.php");
    exit();
}

$task_id = $_GET['id'];

// Fetch task info
$taskQuery = $conn->query("SELECT * FROM tasks WHERE id = $task_id");
$task = $taskQuery->fetch_assoc();

// Fetch users & workplans for selection
$users = $conn->query("SELECT id, name FROM users");
$workplans = $conn->query("SELECT id, title FROM work_plans");

// Update form submission
if (isset($_POST['update'])) {
    $task_name = $_POST['task_name'];
    $status = $_POST['status'];
    $user_id = $_POST['user_id'];
    $work_plan_id = $_POST['work_plan_id'];

    $update = $conn->query("UPDATE tasks SET 
        task_name='$task_name', 
        status='$status', 
        user_id='$user_id', 
        work_plan_id='$work_plan_id'
        WHERE id=$task_id
    ");

    if ($update) {
        header("Location: tasks_report.php");
        exit();
    } else {
        echo "Error updating task: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="form-box active">
        <h2>Edit Task</h2>

        <form method="post">
            <input type="text" name="task_name" value="<?= $task['task_name'] ?>" required>

            <select name="status" required>
                <option value="pending" <?= $task['status']=='pending'?'selected':'' ?>>Pending</option>
                <option value="in_progress" <?= $task['status']=='in_progress'?'selected':'' ?>>In Progress</option>
                <option value="completed" <?= $task['status']=='completed'?'selected':'' ?>>Completed</option>
            </select>

            <select name="user_id" required>
                <?php while($u = $users->fetch_assoc()): ?>
                    <option value="<?= $u['id'] ?>" <?= $u['id']==$task['user_id']?'selected':'' ?>>
                        <?= $u['name'] ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <select name="work_plan_id" required>
                <?php while($w = $workplans->fetch_assoc()): ?>
                    <option value="<?= $w['id'] ?>" <?= $w['id']==$task['work_plan_id']?'selected':'' ?>>
                        <?= $w['title'] ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <button type="submit" name="update">Update Task</button>
        </form>

        <br>
        <a href="tasks_report.php">⬅ Back to Tasks Report</a>
    </div>
</div>
</body>
</html>