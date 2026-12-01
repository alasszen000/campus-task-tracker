<?php
require 'db.php';
$sid = require_login();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$st = $pdo->prepare('SELECT id, name FROM courses WHERE student_id=? ORDER BY name'); $st->execute([$sid]);
$courses = $st->fetchAll();
$a = ['course_id' => '', 'title' => '', 'description' => '', 'due_date' => ''];
if ($id) {
    $st = $pdo->prepare('SELECT a.* FROM assignments a JOIN courses c ON c.id=a.course_id WHERE a.id=? AND c.student_id=?');
    $st->execute([$id, $sid]); $a = $st->fetch();
    if (!$a) { http_response_code(404); exit('Not found.'); }
    $a['due_date'] = date('Y-m-d\TH:i', strtotime($a['due_date']));
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $a = ['course_id' => (int)($_POST['course_id'] ?? 0), 'title' => trim($_POST['title'] ?? ''),
          'description' => trim($_POST['description'] ?? ''), 'due_date' => $_POST['due_date'] ?? ''];
    $own = $pdo->prepare('SELECT 1 FROM courses WHERE id=? AND student_id=?'); $own->execute([$a['course_id'], $sid]);
    if (!$own->fetch()) $errors[] = 'Choose one of your courses.';
    if ($a['title'] === '' || strlen($a['title']) > 150) $errors[] = 'Title is required (max 150 characters).';
    if (strlen($a['description']) > 2000) $errors[] = 'Description is too long.';
    $ts = strtotime($a['due_date']);
    if (!$ts) $errors[] = 'Enter a valid due date and time.';
    if (!$errors) {
        $dt = date('Y-m-d H:i:s', $ts);
        if ($id) $pdo->prepare('UPDATE assignments SET course_id=?, title=?, description=?, due_date=? WHERE id=?')
            ->execute([$a['course_id'], $a['title'], $a['description'], $dt, $id]);
        else $pdo->prepare('INSERT INTO assignments (course_id,title,description,due_date) VALUES (?,?,?,?)')
            ->execute([$a['course_id'], $a['title'], $a['description'], $dt]);
        header('Location: dashboard.php'); exit;
    }
}
top($id ? 'Edit Assignment' : 'Add Assignment'); ?>
<h2><?= $id ? 'Edit' : 'Add' ?> assignment</h2>
<?php foreach ($errors as $er) echo '<p class="error">', e($er), '</p>';
if (!$courses) echo '<p class="warn">Add a <a href="courses.php">course</a> first.</p>'; ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
  <label>Course <select name="course_id" required>
    <?php foreach ($courses as $c) echo '<option value="', $c['id'], '"', $c['id'] == $a['course_id'] ? ' selected' : '', '>', e($c['name']), '</option>'; ?>
  </select></label>
  <label>Title <input name="title" required maxlength="150" value="<?= e($a['title']) ?>"></label>
  <label>Description <textarea name="description" rows="3"><?= e($a['description']) ?></textarea></label>
  <label>Due <input type="datetime-local" name="due_date" required value="<?= e($a['due_date']) ?>"></label>
  <button>Save</button> <a href="dashboard.php">Cancel</a>
</form>
<?php bottom();
