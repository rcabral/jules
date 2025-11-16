<?php
session_start();
require_once '../database/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header('Location: /login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lesson_id = $_POST['id'];
    $title = $_POST['title'];
    $youtube_link = $_POST['youtube_link'];

    $stmt = $db->prepare("SELECT course_id FROM lessons WHERE id = ?");
    $stmt->execute([$lesson_id]);
    $lesson = $stmt->fetch();
    $course_id = $lesson['course_id'];

    $stmt = $db->prepare("UPDATE lessons SET title = ?, youtube_link = ? WHERE id = ?");
    $stmt->execute([$title, $youtube_link, $lesson_id]);

    header('Location: /lessons.php?course_id=' . $course_id);
}
