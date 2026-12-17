<?php
// Called automatically by index.php. Remove this file after setup in a real deployment.
require_once __DIR__ . '/config.php';
$email = 'admin@cinemaplus.com';
$stmt = $pdo->prepare('SELECT id FROM users WHERE email=?');
$stmt->execute([$email]);
if (!$stmt->fetch()) {
    $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')")
        ->execute(['Cinema Plus Admin', $email, $hash]);
}
