<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$content = 'views/login.php';
require_once 'views/layout.php';
