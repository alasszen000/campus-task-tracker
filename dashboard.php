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
$total = count($rows);
$done = count(array_filter($rows, fn($r) => $r['is_complete']));
$pct = $total ? round($done / $total * 100) : 0;
top('Dashboard'); ?>
<div class="page-head">
  <div><h2>Your assignments</h2><p class="sub"><?= $done ?> of <?= $total ?> complete</p></div>
  <a class="btn" href="assignment.php">+ Add assignment</a>
</div>
<?php if ($total) echo '<div class="progress"><span style="width:', $pct, '%"></span></div>';
if ($late) echo '<div class="alert late">', count($late), ' assignment(s) overdue!</div>';
if ($soon) echo '<div class="alert soon">Due within 48 hours: ',
    e(implode(', ', array_map(fn($r) => $r['title'], $soon))), '</div>';
if (!$rows) echo '<div class="empty">No assignments yet. Add a course, then add your first assignment.</div>'; else { ?>
<div class="cards">
<?php foreach ($rows as $r) {
    $cls = $r['is_complete'] ? 'done' : ($r['overdue'] ? 'late' : ($r['soon'] ? 'soon' : ''));
    $label = $r['is_complete'] ? 'Done' : ($r['overdue'] ? 'Overdue' : ($r['soon'] ? 'Due soon' : ''));
    $hue = crc32($r['course']) % 360; ?>
  <article class="card <?= $cls ?>">
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle">
      <input type="hidden" name="id" value="<?= $r['id'] ?>">
      <button class="check" title="Mark complete"><?= $r['is_complete'] ? '&#10003;' : '' ?></button></form>
    <div class="body">
      <h3><?= e($r['title']) ?></h3>
      <?php if ($r['description'] !== '') echo '<p class="desc">', e($r['description']), '</p>'; ?>
      <div class="meta">
        <span class="tag" style="--h:<?= $hue ?>"><?= e($r['course']) ?></span>
        <span>Due <?= date('M j, Y g:i A', strtotime($r['due_date'])) ?></span>
        <?php if ($label) echo '<span class="badge ', $cls, '">', $label, '</span>'; ?>
      </div>
    </div>
    <div class="actions">
      <a href="assignment.php?id=<?= $r['id'] ?>">Edit</a>
      <form method="post" onsubmit="return confirm('Delete this assignment?')"><?= csrf_field() ?>
        <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button class="link">Delete</button></form>
    </div>
  </article>
<?php } ?>
</div>
<?php } bottom();
