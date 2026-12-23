<?php
session_start();
require_once 'config.php';

// Hubi user login iyo role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch all work plans
$workplans_result = $conn->query("SELECT * FROM work_plans ORDER BY title ASC");

// Handle form submission
if (isset($_POST['add_task'])) {
    $work_plan_id = $_POST['work_plan'];
    $task_name = $_POST['task_name'];

    if (!empty($work_plan_id) && !empty($task_name)) {
        $stmt = $conn->prepare("INSERT INTO tasks (work_plan_id, user_id, task_name) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $work_plan_id, $user_id, $task_name);
        if ($stmt->execute()) {
            $message = "Task added successfully!";
        } else {
            $message = "Error adding task!";
        }
        $stmt->close();
    } else {
        $message = "Please fill all fields!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="form-box active">
        <h2>Add New Task</h2>

        <?php if ($message != ""): ?>
            <p style="text-align:center;color:green;"><?= $message ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Select Work Plan:</label>
            <select name="work_plan" required>
                <option value="">--Select a Work Plan--</option>
                <?php while($row = $workplans_result->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= $row['title'] ?></option>
                <?php endwhile; ?>
            </select>

            <input type="text" name="task_name" placeholder="Task Name" required>

            <button type="submit" name="add_task">Add Task</button>
        </form>

        <br>
        <a href="user_dashboard.php">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>