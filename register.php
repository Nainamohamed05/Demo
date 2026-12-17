<?php
require_once 'config.php'; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') { verify_csrf();
$name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<8) $error='Enter a name, valid email and password (minimum 8 characters).';
else { try { $q=$pdo->prepare("INSERT INTO users(name,email,password_hash) VALUES(?,?,?)"); $q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]); $_SESSION['user']=['id'=>(int)$pdo->lastInsertId(),'name'=>$name,'email'=>$email,'role'=>'user']; header('Location: index.php'); exit; } catch(PDOException $e) { $error='Email already registered.'; } }
}
$page_title='Create account'; include 'header.php'; ?>
<div class="auth-shell"><section class="auth-card"><span class="eyebrow">JOIN THE EXPERIENCE</span><h1>Create account</h1><p class="muted">Create your CINEMA PLUS account.</p><?php if($error): ?><div class="alert"><?= h($error) ?></div><?php endif; ?><form method="post" class="stack"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><label>Full name<input name="name" required maxlength="100" placeholder="Your name"></label><label>Email address<input type="email" name="email" required placeholder="you@example.com"></label><label>Password<input type="password" name="password" required minlength="8" placeholder="At least 8 characters"></label><button class="btn primary full">Create account</button></form><p class="muted">Already registered? <a href="login.php">Login</a></p></section></div>
<?php include 'footer.php'; ?>
