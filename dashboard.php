<?php
require 'db.php';
$sid = require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'toggle') {
        $pdo->prepare('UPDATE assignments a JOIN courses c ON c.id=a.course_id
            SET a.is_complete = 1 - a.is_complete WHERE a.id=? AND c.student_id=?')->execute([$id, $sid]);
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE a FROM assignments a JOIN courses c ON c.id=a.course_id
            WHERE a.id=? AND c.student_id=?')->execute([$id, $sid]);
    }
    header('Location: dashboard.php'); exit;
}
$st = $pdo->prepare('SELECT a.*, c.name AS course, (a.is_complete=0 AND a.due_date < NOW()) AS overdue,
    (a.is_complete=0 AND a.due_date >= NOW() AND a.due_date <= DATE_ADD(NOW(), INTERVAL 2 DAY)) AS soon
    FROM assignments a JOIN courses c ON c.id=a.course_id
    WHERE c.student_id=? ORDER BY a.is_complete, a.due_date');
$st->execute([$sid]);
$rows = $st->fetchAll();
$soon = array_filter($rows, fn($r) => $r['soon']);
$late = array_filter($rows, fn($r) => $r['overdue']);
top('Dashboard'); ?>
<h2>Your assignments</h2>
<?php if ($late) echo '<p class="error">', count($late), ' assignment(s) overdue!</p>';
if ($soon) { echo '<p class="warn">Due within 48 hours: ';
    echo e(implode(', ', array_map(fn($r) => $r['title'], $soon))), '</p>'; } ?>
<p><a class="btn" href="assignment.php">+ Add assignment</a></p>
<?php if (!$rows) echo '<p>No assignments yet. Add a course, then an assignment.</p>'; else { ?>
<table><tr><th>Done</th><th>Assignment</th><th>Course</th><th>Due</th><th>Actions</th></tr>
<?php foreach ($rows as $r) { $cls = $r['is_complete'] ? 'done' : ($r['overdue'] ? 'late' : ($r['soon'] ? 'soon' : '')); ?>
<tr class="<?= $cls ?>">
  <td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle">
    <input type="hidden" name="id" value="<?= $r['id'] ?>"><button><?= $r['is_complete'] ? '&#9745;' : '&#9744;' ?></button></form></td>
  <td><strong><?= e($r['title']) ?></strong><br><small><?= e($r['description']) ?></small></td>
  <td><?= e($r['course']) ?></td>
  <td><?= date('M j, Y g:i A', strtotime($r['due_date'])) ?></td>
  <td><a href="assignment.php?id=<?= $r['id'] ?>">Edit</a>
    <form method="post" onsubmit="return confirm('Delete this assignment?')"><?= csrf_field() ?>
    <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>">
    <button class="link">Delete</button></form></td>
</tr><?php } ?></table><?php } bottom();
