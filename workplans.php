<?php
session_start();
require_once 'config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM workplans ORDER BY id DESC");
if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Work Plans</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Work Plans</h2>
    <form action="add_workplan.php" method="post">
        <input type="text" name="title" placeholder="Work Plan Title" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="date" name="start_date" required>
        <input type="date" name="end_date" required>
        <button type="submit">Add Work Plan</button>
    </form>

    <hr>

    <table border="1" width="100%" cellpadding="8">
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Start</th>
            <th>End</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?= htmlspecialchars($row['title'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['description'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['start_date'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['end_date'] ?? '') ?></td>
            <td>
                <a href="edit_workplan.php?id=<?= (int)$row['id'] ?>">Edit</a> |
                <a href="delete_workplan.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br><a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>