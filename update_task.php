<?php
session_start();
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user'){
    header("Location: index.php");
    exit();
}

if(isset($_GET['id']) && isset($_GET['status'])){
    $task_id = $_GET['id'];
    $status = $_GET['status'];

    // Update task
    $conn->query("UPDATE tasks SET status='$status' WHERE id='$task_id' AND user_id='".$_SESSION['user_id']."'");
}

header("Location: tasks.php");
exit();
?>