<?php
session_start();
require_once '../database/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'student'; // Default role

    try {
        $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password, $role]);
        $_SESSION['flash_message'] = "Registration successful. Please login.";
        header('Location: /login.php');
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $_SESSION['flash_message'] = "Email already exists.";
        } else {
            $_SESSION['flash_message'] = "Error: " . $e->getMessage();
        }
        header('Location: /register.php');
    }
}
