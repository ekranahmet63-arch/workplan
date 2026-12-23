<?php
session_start();
require_once 'config.php';

$allowed_roles = ['seeker', 'employer', 'user'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', $allowed_roles, true)) {
    header("Location: index.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// Fetch work plans for selection
$workplans_result = $conn->query("SELECT id, title FROM workplans ORDER BY id DESC");
if (!$workplans_result) {
    die("SQL Error (workplans): " . $conn->error);
}

// Handle task submission
if (isset($_POST['task_name'])) {
    $work_plan_id = (int) ($_POST['work_plan_id'] ?? 0);
    $task_name    = trim($_POST['task_name'] ?? '');

    if ($work_plan_id > 0 && $task_name !== '') {
        $stmt = $conn->prepare("INSERT INTO tasks (work_plan_id, user_id, task_name) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $work_plan_id, $user_id, $task_name);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: tasks.php");
    exit();
}

// Fetch user's tasks
$stmt_tasks = $conn->prepare("
    SELECT t.id, t.task_name, t.status, w.title AS work_title
    FROM tasks t
    JOIN workplans w ON t.work_plan_id = w.id
    WHERE t.user_id = ?
    ORDER BY t.id DESC
");
$stmt_tasks->bind_param("i", $user_id);
$stmt_tasks->execute();
$tasks_result = $stmt_tasks->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Tasks</title>
<link rel="stylesheet" href="style.css?v=1">
</head>
<body>
<div class="container">
    <h2>Your Tasks</h2>

    <form method="post">
        <select name="work_plan_id" required>
            <option value="">--Select Work Plan--</option>
            <?php while ($wp = $workplans_result->fetch_assoc()) { ?>
                <option value="<?= (int) $wp['id'] ?>"><?= htmlspecialchars($wp['title']) ?></option>
            <?php } ?>
        </select>
        <input type="text" name="task_name" placeholder="Task Name" required>
        <button type="submit">Add Task</button>
    </form>

    <hr>

    <table border="1" width="100%" cellpadding="8">
        <tr>
            <th>Work Plan</th>
            <th>Task</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while ($task = $tasks_result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($task['work_title']) ?></td>
            <td><?= htmlspecialchars($task['task_name']) ?></td>
            <td><?= htmlspecialchars($task['status']) ?></td>
            <td>
                <?php if ($task['status'] !== 'completed') { ?>
                    <a href="update_task.php?id=<?= (int) $task['id'] ?>&status=completed">Mark Complete</a>
                <?php } else { ?>
                    Completed
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="user_dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>