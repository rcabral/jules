<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$content = 'views/register.php';
require_once 'views/layout.php';
