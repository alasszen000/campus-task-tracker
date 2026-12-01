<?php
require 'db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $u = trim($_POST['username'] ?? ''); $m = trim($_POST['email'] ?? ''); $p = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $u)) $errors[] = 'Username must be 3-30 letters, numbers, or underscores.';
    if (!filter_var($m, FILTER_VALIDATE_EMAIL) || strlen($m) > 100) $errors[] = 'Enter a valid email.';
    if (strlen($p) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (!$errors) {
        try {
            $pdo->prepare('INSERT INTO students (username,email,password_hash) VALUES (?,?,?)')
                ->execute([$u, $m, password_hash($p, PASSWORD_DEFAULT)]);
            header('Location: login.php?registered=1'); exit;
        } catch (PDOException $ex) {
            $errors[] = ($ex->getCode() == 23000) ? 'Username or email already in use.' : 'Could not register.';
        }
    }
}
top('Register'); ?>
<h2>Create account</h2>
<?php foreach ($errors as $er) echo '<p class="error">', e($er), '</p>'; ?>
<form method="post"><?= csrf_field() ?>
  <label>Username <input name="username" required value="<?= e($_POST['username'] ?? '') ?>"></label>
  <label>Email <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
  <label>Password <input type="password" name="password" required></label>
  <button>Register</button>
</form>
<p>Already registered? <a href="login.php">Log in</a></p>
<?php bottom();
