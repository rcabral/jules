<?php
session_start();
require_once '../database/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

if (isset($_GET['id'])) {
    $lesson_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $stmt = $db->prepare("SELECT * FROM watched_lessons WHERE user_id = ? AND lesson_id = ?");
    $stmt->execute([$user_id, $lesson_id]);
    $watched = $stmt->fetch();

    if (!$watched) {
        $stmt = $db->prepare("INSERT INTO watched_lessons (user_id, lesson_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $lesson_id]);
    }

    $stmt = $db->prepare("SELECT course_id FROM lessons WHERE id = ?");
    $stmt->execute([$lesson_id]);
    $lesson = $stmt->fetch();
    $course_id = $lesson['course_id'];

    header('Location: /lessons.php?course_id=' . $course_id);
}
