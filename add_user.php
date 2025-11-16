<?php
session_start();
require_once 'database/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header('Location: /login.php');
    exit;
}

$content = 'views/add_user.php';
require_once 'views/layout.php';
