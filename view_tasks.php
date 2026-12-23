<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("
    SELECT t.id, t.task_name, t.status, t.created_at, w.title AS work_plan
    FROM tasks t
    JOIN work_plans w ON t.work_plan_id = w.id
    WHERE t.user_id = $user_id
    ORDER BY t.created_at DESC
");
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
                <th>Task Name</th>
                <th>Work Plan</th>
                <th>Status</th>
                <th>Created At</th>
            </tr>

            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['task_name'] ?></td>
                <td><?= $row['work_plan'] ?></td>
                <td><?= $row['status'] ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
            <?php } ?>
        </table>

        <br>
        <a href="user_dashboard.php">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>