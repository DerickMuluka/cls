<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
$uid = (int)current_user()['id'];
$stmt = $pdo->prepare("SELECT a.*, u.unit_code, u.unit_title, c.title AS course_title,
    (SELECT score FROM assignment_submissions WHERE assignment_id=a.id AND user_id=:u) AS my_score,
    (SELECT submitted_at FROM assignment_submissions WHERE assignment_id=a.id AND user_id=:u2) AS my_submitted
    FROM assignments a
    JOIN course_units u ON u.id=a.unit_id
    JOIN courses c ON c.id=u.course_id
    JOIN enrollments e ON e.course_id=c.id
    WHERE e.user_id=:u3 AND e.status='approved'
    ORDER BY a.due_date ASC");
$stmt->execute([':u'=>$uid, ':u2'=>$uid, ':u3'=>$uid]); $rows = $stmt->fetchAll();
$pageTitle = 'Assignments';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-student.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>Assignments</h1></div>
  <?php if (empty($rows)): ?><p>No assignments yet.</p>
  <?php else: ?>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Unit</th><th>Title</th><th>Due</th><th>Submitted</th><th>Score</th><th>Action</th></tr></thead>
    <tbody><?php foreach ($rows as $r): $overdue = strtotime($r['due_date']) < time() && !$r['my_submitted']; ?>
      <tr><td><?= e($r['unit_code']) ?><br><small><?= e($r['course_title']) ?></small></td>
          <td><?= e($r['title']) ?></td>
          <td><?= e(format_datetime($r['due_date'])) ?><?php if ($overdue): ?> <span class="status-badge status-suspended">Overdue</span><?php endif; ?></td>
          <td><?= $r['my_submitted'] ? e(format_datetime($r['my_submitted'])) : '-' ?></td>
          <td><?= $r['my_score'] !== null ? (int)$r['my_score'] : '-' ?></td>
          <td><a class="btn btn-sm btn-primary" href="<?= e(base_url('student/assignment-submit.php')) ?>?id=<?= (int)$r['id'] ?>"><?= $r['my_submitted'] ? 'Update' : 'Submit' ?></a></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php endif; ?>
</main></div></body></html>