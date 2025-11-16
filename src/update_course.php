<?php
session_start();
require_once '../database/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header('Location: /login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['id'];
    $title = $_POST['title'];
    $teacher_id = $_SESSION['user_id'];

    $stmt = $db->prepare("UPDATE courses SET title = ? WHERE id = ? AND teacher_id = ?");
    $stmt->execute([$title, $course_id, $teacher_id]);

    header('Location: /index.php');
}
