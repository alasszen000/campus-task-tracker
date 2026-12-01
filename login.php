<?php
require 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $st = $pdo->prepare('SELECT id, username, password_hash FROM students WHERE username = ?');
    $st->execute([trim($_POST['username'] ?? '')]);
    $row = $st->fetch();
    if ($row && password_verify($_POST['password'] ?? '', $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['sid'] = (int)$row['id']; $_SESSION['user'] = $row['username'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Invalid username or password.';
}
top('Login'); ?>
<h2>Log in</h2>
<?php if (isset($_GET['registered'])) echo '<p class="ok">Account created. Please log in.</p>';
if ($error) echo '<p class="error">', e($error), '</p>'; ?>
<form method="post"><?= csrf_field() ?>
  <label>Username <input name="username" required></label>
  <label>Password <input type="password" name="password" required></label>
  <button>Log in</button>
</form>
<p>No account? <a href="register.php">Register</a></p>
<?php bottom();
