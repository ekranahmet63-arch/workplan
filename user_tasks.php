<?php
session_start();
require_once 'config.php';

// Hubi user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch tasks for this user
$tasks = $conn->query("SELECT t.*, w.title AS workplan_title 
                       FROM tasks t 
                       JOIN work_plans w ON t.work_plan_id = w.id 
                       WHERE t.user_id = $user_id
                       ORDER BY t.id DESC");

// Update status form
if (isset($_POST['update_status'])) {
    $task_id = $_POST['task_id'];
    $status = $_POST['status'];

    $conn->query("UPDATE tasks SET status='$status' WHERE id=$task_id AND user_id=$user_id");
    header("Location: user_tasks.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Tasks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="form-box active">
        <h2>My Tasks</h2>

        <table border="1" width="100%" cellpadding="8">
            <tr>
                <th>Work Plan</th>
                <th>Task</th>
                <th>Status</th>
                <th>Update Status</th>
            </tr>

            <?php while($task = $tasks->fetch_assoc()): ?>
            <tr>
                <td><?= $task['workplan_title'] ?></td>
                <td><?= $task['task_name'] ?></td>
                <td><?= ucfirst(str_replace('_',' ',$task['status'])) ?></td>
                <td>
                    <form method="post" style="display:flex; gap:5px;">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <select name="status" required>
                            <option value="pending" <?= $task['status']=='pending'?'selected':'' ?>>Pending</option>
                            <option value="in_progress" <?= $task['status']=='in_progress'?'selected':'' ?>>In Progress</option>
                            <option value="completed" <?= $task['status']=='completed'?'selected':'' ?>>Completed</option>
                        </select>
                        <button type="submit" name="update_status">Update</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <br>
        <a href="user_dashboard.php">⬅ Back to Dashboard</a>
    </div>
</div>

</body>
</html>