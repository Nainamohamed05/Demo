<?php
$lang = $_SESSION['lang'] ?? 'en';
function tr(string $en, string $ta): string { return (($_SESSION['lang'] ?? 'en') === 'ta') ? $ta : $en; }
?>
<!doctype html>
<html lang="<?= $lang === 'ta' ? 'ta' : 'en' ?>">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($page_title ?? 'CINEMA PLUS') ?></title>
<link rel="stylesheet" href="assets/style.css">
</head><body>
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">C+</span> CINEMA <b>PLUS</b></a>
<nav><a href="index.php"><?= tr('Home','முகப்பு') ?></a><a href="my_bookings.php"><?= tr('My Bookings','என் முன்பதிவுகள்') ?></a>
<?php if (is_admin()): ?><a href="admin.php">Admin</a><?php endif; ?>
<?php if (is_logged_in()): ?><span class="hello"><?= h($_SESSION['user']['name']) ?></span><a class="nav-btn" href="logout.php"><?= tr('Logout','வெளியேறு') ?></a>
<?php else: ?><a href="login.php"><?= tr('Login','உள்நுழை') ?></a><a class="nav-btn" href="register.php"><?= tr('Sign up','பதிவு') ?></a><?php endif; ?>
<form method="post" action="language.php" class="lang-form"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><button><?= $lang === 'ta' ? 'EN' : 'தமிழ்' ?></button></form>
</nav></header><main class="container">
