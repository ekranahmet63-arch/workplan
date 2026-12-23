<?php
session_start();
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: index.php");
    exit();
}

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    if(isset($_POST['update'])){
        $title = $conn->real_escape_string($_POST['title']);
        $description = $conn->real_escape_string($_POST['description']);
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];

        $conn->query("UPDATE work_plans SET title='$title', description='$description', start_date='$start_date', end_date='$end_date' WHERE id=$id");
        header("Location: workplans.php");
        exit();
    }

    $result = $conn->query("SELECT * FROM work_plans WHERE id=$id");
    $row = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Work Plan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="form-box active">
        <h2>Edit Work Plan</h2>
        <form action="" method="post">
            <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>
            <textarea name="description" style="width:100%;padding:10px;margin-bottom:10px;"><?= htmlspecialchars($row['description']) ?></textarea>
            <input type="date" name="start_date" value="<?= $row['start_date'] ?>">
            <input type="date" name="end_date" value="<?= $row['end_date'] ?>">
            <button type="submit" name="update">Update Work Plan</button>
        </form>
        <br>
        <a href="workplans.php">⬅ Back to Work Plans</a>
    </div>
</div>
</body>
</html>