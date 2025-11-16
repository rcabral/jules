<?php
session_start();
require_once 'database/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header('Location: /login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: /index.php');
    exit;
}

$lesson_id = $_GET['id'];
$teacher_id = $_SESSION['user_id'];

$stmt = $db->prepare("
    SELECT l.* FROM lessons l
    JOIN courses c ON l.course_id = c.id
    WHERE l.id = ? AND c.teacher_id = ?
");
$stmt->execute([$lesson_id, $teacher_id]);
$lesson = $stmt->fetch();

if (!$lesson) {
    header('Location: /index.php');
    exit;
}

$content = 'views/edit_lesson.php';
require_once 'views/layout.php';
