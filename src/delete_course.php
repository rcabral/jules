<?php
session_start();
require_once '../database/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header('Location: /login.php');
    exit;
}

if (isset($_GET['id'])) {
    $course_id = $_GET['id'];
    $teacher_id = $_SESSION['user_id'];

    // First, delete watched lessons associated with the course's lessons
    $stmt = $db->prepare("DELETE FROM watched_lessons WHERE lesson_id IN (SELECT id FROM lessons WHERE course_id = ?)");
    $stmt->execute([$course_id]);

    // Second, delete lessons associated with the course
    $stmt = $db->prepare("DELETE FROM lessons WHERE course_id = ?");
    $stmt->execute([$course_id]);

    // Finally, delete the course itself
    $stmt = $db->prepare("DELETE FROM courses WHERE id = ? AND teacher_id = ?");
    $stmt->execute([$course_id, $teacher_id]);

    header('Location: /index.php');
}
