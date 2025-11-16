<?php
session_start();
require_once '../database/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header('Location: /login.php');
    exit;
}

if (isset($_GET['id'])) {
    $lesson_id = $_GET['id'];
    $teacher_id = $_SESSION['user_id'];

    $stmt = $db->prepare("
        SELECT l.course_id FROM lessons l
        JOIN courses c ON l.course_id = c.id
        WHERE l.id = ? AND c.teacher_id = ?
    ");
    $stmt->execute([$lesson_id, $teacher_id]);
    $lesson = $stmt->fetch();

    if ($lesson) {
        $course_id = $lesson['course_id'];
        $stmt = $db->prepare("DELETE FROM lessons WHERE id = ?");
        $stmt->execute([$lesson_id]);
        header('Location: /lessons.php?course_id=' . $course_id);
    } else {
        header('Location: /index.php');
    }
}
