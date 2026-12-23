<?php
session_start();
require_once 'config.php';

// Hubi admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Hel task id
if (isset($_GET['id'])) {
    $task_id = $_GET['id'];
    $conn->query("DELETE FROM tasks WHERE id = $task_id");
}

header("Location: tasks_report.php");
exit();