<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$content = '';
if ($_SESSION['user_role'] === 'teacher') {
    $content = 'views/teacher_courses.php';
} else {
    $content = 'views/student_dashboard.php';
}

require_once 'views/layout.php';
