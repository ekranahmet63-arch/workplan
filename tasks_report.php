<?php
session_start();
require_once 'config.php';

// Hubi in admin login yahay
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Fetch all tasks with user name and work plan title
$query = "
SELECT t.id, t.task_name, t.status, t.created_at, 
       u.name AS user_name, 
       w.title AS workplan_title
FROM tasks t
JOIN users u ON t.user_id = u.id
JOIN work_plans w ON t.work_plan_id = w.id
ORDER BY t.created_at DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Tasks Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="form-box active">
        <h2>All Tasks</h2>

        <table border="1" width="100%" cellpadding="8">
            <tr>
                <th>Task Name</th>
                <th>User</th>
                <th>Work Plan</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['task_name'] ?></td>
                <td><?= $row['user_name'] ?></td>
                <td><?= $row['workplan_title'] ?></td>
                <td><?= $row['status'] ?></td>
                <td><?= $row['created_at'] ?></td>
                <td>
                    <a href="edit_task.php?id=<?= $row['id'] ?>">Edit</a> | 
                    <a href="delete_task.php?id=<?= $row['id'] ?>" 
                       onclick="return confirm('Delete this task?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <br>
        <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>