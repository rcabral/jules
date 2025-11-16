<?php
session_start();
require_once 'database/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

if (!isset($_GET['course_id'])) {
    header('Location: /index.php');
    exit;
}

$course_id = $_GET['course_id'];

$stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    header('Location: /index.php');
    exit;
}

$stmt = $db->prepare("SELECT * FROM lessons WHERE course_id = ?");
$stmt->execute([$course_id]);
$lessons = $stmt->fetchAll();

$content = 'views/lessons.php';
require_once 'views/layout.php';
