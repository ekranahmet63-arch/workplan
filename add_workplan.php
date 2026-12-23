<?php
session_start();
require_once 'config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit();
}

if(isset($_POST['title'])){
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $conn->query("INSERT INTO work_plans(title,description,start_date,end_date) VALUES('$title','$description','$start_date','$end_date')");
    header("Location: workplans.php");
    exit();
}
?>