<?php
session_start();
require_once '../database/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header('Location: /login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $youtube_link = $_POST['youtube_link'];
    $course_id = $_POST['course_id'];

    $stmt = $db->prepare("INSERT INTO lessons (title, youtube_link, course_id) VALUES (?, ?, ?)");
    $stmt->execute([$title, $youtube_link, $course_id]);

    header('Location: /lessons.php?course_id=' . $course_id);
}
