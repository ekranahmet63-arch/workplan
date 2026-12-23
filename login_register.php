<?php
session_start();
require_once 'config.php';

// REGISTER
if (isset($_POST['register'])) {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'seeker';

    $allowed_roles = ['seeker', 'employer', 'admin'];
    if (!in_array($role, $allowed_roles, true)) {
        $role = 'seeker';
    }

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        echo "<script>alert('Fadlan buuxi dhammaan xogta si sax ah');window.history.back();</script>";
        exit();
    }

    // Hubi haddii email-ku hore u jiro
    $check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->close();
        echo "<script>alert('Email already exists');window.history.back();</script>";
        exit();
    }
    $check->close();

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password_hash, $role);

    if ($stmt->execute()) {
        $stmt->close();
        echo "<script>alert('Registration successful');window.location='index.php';</script>";
        exit();
    } else {
        $err = $stmt->error;
        $stmt->close();
        echo "<script>alert(" . json_encode("Register failed: " . $err) . ");window.history.back();</script>";
        exit();
    }
}

// LOGIN
if (isset($_POST['login'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $stmt->close();

        if (password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['name']    = $user['name'];

            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit();
        } else {
            echo "<script>alert('Wrong password');window.history.back();</script>";
            exit();
        }
    } else {
        $stmt->close();
        echo "<script>alert('Email not found');window.history.back();</script>";
        exit();
    }
}
?>