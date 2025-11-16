<?php
session_start();
require_once '../database/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header('Location: /login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    try {
        $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password, $role]);
        $_SESSION['flash_message'] = "User added successfully.";
        header('Location: /index.php');
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $_SESSION['flash_message'] = "Email already exists.";
        } else {
            $_SESSION['flash_message'] = "Error: " . $e->getMessage();
        }
        header('Location: /add_user.php');
    }
}
