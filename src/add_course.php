<?php
session_start();
require_once '../database/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header('Location: /login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $teacher_id = $_SESSION['user_id'];

    $stmt = $db->prepare("INSERT INTO courses (title, teacher_id) VALUES (?, ?)");
    $stmt->execute([$title, $teacher_id]);

    header('Location: /index.php');
}
