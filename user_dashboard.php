<?php
session_start();

$allowed_roles = ['seeker', 'employer', 'user'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', $allowed_roles, true)) {
    header("Location: index.php");
    exit();
}

// Ka soo qaado magaca session
$name = isset($_SESSION['name']) ? $_SESSION['name'] : "User"; // fallback
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<link rel="stylesheet" href="style.css?v=1">
<style>
.user-actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 22px;
    align-items: center;
}

.user-link {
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

.user-link-primary {
    background: #7494ec;
    color: #fff;
}

.user-link-primary:hover {
    background: #6884d3;
}

.user-link-logout {
    background: #fff;
    color: #c62828;
    border: 1.5px solid #ef9a9a;
}

.user-link-logout:hover {
    background: #c62828;
    color: #fff;
    border-color: #c62828;
}
</style>
</head>
<body>
<div class="container">
    <h2>Welcome, <?= htmlspecialchars($name) ?>! (User)</h2>
    <div class="user-actions">
        <a href="tasks.php" class="user-link user-link-primary">View & Manage Your Tasks</a>
        <a href="logout.php" class="user-link user-link-logout">Logout</a>
    </div>
</div>
</body>
</html>