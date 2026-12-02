<?php
require 'db.php';
$sid = require_login();
$errors = []; $ok = '';
$st = $pdo->prepare('SELECT username, email, password_hash FROM students WHERE id=?');
$st->execute([$sid]);
$stu = $st->fetch();
$u = $stu['username']; $m = $stu['email'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (($_POST['action'] ?? '') === 'info') {
        $u = trim($_POST['username'] ?? ''); $m = trim($_POST['email'] ?? '');
        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $u)) $errors[] = 'Username must be 3-30 letters, numbers, or underscores.';
        if (!filter_var($m, FILTER_VALIDATE_EMAIL) || strlen($m) > 100) $errors[] = 'Enter a valid email.';
        if (!$errors) {
            try {
                $pdo->prepare('UPDATE students SET username=?, email=? WHERE id=?')->execute([$u, $m, $sid]);
                $_SESSION['user'] = $u;
                $ok = 'Profile updated.';
            } catch (PDOException $ex) {
                $errors[] = ($ex->getCode() == 23000) ? 'Username or email already in use.' : 'Could not update profile.';
            }
        }
    } elseif (($_POST['action'] ?? '') === 'password') {
        $cur = $_POST['current'] ?? ''; $new = $_POST['new'] ?? ''; $conf = $_POST['confirm'] ?? '';
        if (!password_verify($cur, $stu['password_hash'])) $errors[] = 'Current password is incorrect.';
        if (strlen($new) < 8) $errors[] = 'New password must be at least 8 characters.';
        if ($new !== $conf) $errors[] = 'New passwords do not match.';
        if (!$errors) {
            $pdo->prepare('UPDATE students SET password_hash=? WHERE id=?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), $sid]);
            session_regenerate_id(true);
            $ok = 'Password changed.';
        }
    }
}
top('Profile'); ?>
<h2>Your profile</h2>
<?php foreach ($errors as $er) echo '<p class="error">', e($er), '</p>';
if ($ok) echo '<p class="ok">', e($ok), '</p>'; ?>
<h3 class="section">Account details</h3>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="info">
  <label>Username <input name="username" required maxlength="30" value="<?= e($u) ?>"></label>
  <label>Email <input type="email" name="email" required maxlength="100" value="<?= e($m) ?>"></label>
  <button>Save changes</button>
</form>
<h3 class="section">Change password</h3>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="password">
  <label>Current password <input type="password" name="current" required></label>
  <label>New password <input type="password" name="new" required></label>
  <label>Confirm new password <input type="password" name="confirm" required></label>
  <button>Change password</button>
</form>
<?php bottom();
