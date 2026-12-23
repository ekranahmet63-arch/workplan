<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit();
}

// Ka soo qaado magaca session
$name = isset($_SESSION['name']) ? $_SESSION['name'] : "Admin"; // fallback haddii variable-ka maqan yahay
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css?v=1">
<style>
.admin-actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 22px;
    align-items: center;
}

.admin-link {
    display: inline-block;
    width: 240px;
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    text-align: center;
    transition: 0.25s ease;
}

.admin-link-primary {
    background: #7494ec;
    color: #fff;
}

.admin-link-primary:hover {
    background: #6884d3;
}

.admin-link-logout {
    background: #fff;
    color: #c62828;
    border: 1.5px solid #ef9a9a;
}

.admin-link-logout:hover {
    background: #c62828;
    color: #fff;
    border-color: #c62828;
}
</style>
</head>
<body>
<div class="container">
    <h2>Welcome, <?= htmlspecialchars($name) ?>! (Admin)</h2>
    <div class="admin-actions">
        <a href="workplans.php" class="admin-link admin-link-primary">Manage Work Plans</a>
        <a href="logout.php" class="admin-link admin-link-logout">Logout</a>
    </div>
</div>
</body>
</html>