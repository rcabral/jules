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

$course_id = $_GET['id'];
$teacher_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM courses WHERE id = ? AND teacher_id = ?");
$stmt->execute([$course_id, $teacher_id]);
$course = $stmt->fetch();

if (!$course) {
    header('Location: /index.php');
    exit;
}

$content = 'views/edit_course.php';
require_once 'views/layout.php';
