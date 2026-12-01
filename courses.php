<?php
require 'db.php';
$sid = require_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    if ($act === 'delete') {
        $pdo->prepare('DELETE FROM courses WHERE id=? AND student_id=?')->execute([$id, $sid]);
    } elseif ($name === '' || strlen($name) > 100) {
        $error = 'Course name is required (max 100 characters).';
    } elseif ($act === 'add') {
        $pdo->prepare('INSERT INTO courses (student_id,name) VALUES (?,?)')->execute([$sid, $name]);
    } elseif ($act === 'edit') {
        $pdo->prepare('UPDATE courses SET name=? WHERE id=? AND student_id=?')->execute([$name, $id, $sid]);
    }
    if (!$error) { header('Location: courses.php'); exit; }
}
$st = $pdo->prepare('SELECT * FROM courses WHERE student_id=? ORDER BY name'); $st->execute([$sid]);
$courses = $st->fetchAll(); $editId = (int)($_GET['edit'] ?? 0);
top('Courses'); ?>
<h2>Your courses</h2>
<?php if ($error) echo '<p class="error">', e($error), '</p>'; ?>
<form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="add">
  <input name="name" placeholder="New course name" required maxlength="100"><button>Add course</button></form>
<table><tr><th>Course</th><th>Actions</th></tr>
<?php foreach ($courses as $c) { ?><tr>
<?php if ($c['id'] == $editId) { ?>
  <td colspan="2"><form method="post" class="inline"><?= csrf_field() ?>
    <input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?= $c['id'] ?>">
    <input name="name" value="<?= e($c['name']) ?>" required maxlength="100"><button>Save</button>
    <a href="courses.php">Cancel</a></form></td>
<?php } else { ?>
  <td><?= e($c['name']) ?></td>
  <td><a href="courses.php?edit=<?= $c['id'] ?>">Edit</a>
    <form method="post" onsubmit="return confirm('Delete course and all its assignments?')"><?= csrf_field() ?>
    <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>">
    <button class="link">Delete</button></form></td>
<?php } ?></tr><?php } ?></table>
<?php bottom();
