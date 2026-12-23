<?php
session_start();
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: index.php");
    exit();
}

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $conn->query("DELETE FROM work_plans WHERE id=$id");
}

header("Location: workplans.php");
exit();