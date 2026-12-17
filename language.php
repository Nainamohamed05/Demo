<?php
require_once 'config.php'; verify_csrf();
$_SESSION['lang'] = (($_SESSION['lang'] ?? 'en') === 'en') ? 'ta' : 'en';
$back = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header('Location: ' . $back); exit;
