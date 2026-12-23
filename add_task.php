<?php
session_start();
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user'){
    header("Location: index.php");
    exit();
}

if(isset($_POST['work_plan_id'], $_POST['task_name'])){
    $user_id = $_SESSION['user_id'];
    $work_plan_id = (int)$_POST['work_plan_id'];
    $task_name = $conn->real_escape_string($_POST['task_name']);

    $conn->query("INSERT INTO tasks (work_plan_id, user_id, task_name) 
                  VALUES ($work_plan_id, $user_id, '$task_name')");
}

header("Location: user_dashboard.php");
exit();