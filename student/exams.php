<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
$uid = (int)current_user()['id'];
$stmt = $pdo->prepare("SELECT e.*, u.unit_code, u.unit_title,
  (SELECT status FROM exam_attempts WHERE exam_id=e.id AND user_id=:u) AS attempt_status,
  (SELECT score FROM exam_attempts WHERE exam_id=e.id AND user_id=:u2) AS my_score
  FROM exams e JOIN course_units u ON u.id=e.unit_id JOIN courses c ON c.id=u.course_id JOIN enrollments en ON en.course_id=c.id
  WHERE en.user_id=:u3 AND en.status='approved' ORDER BY e.starts_at DESC");
$stmt->execute([':u'=>$uid, ':u2'=>$uid, ':u3'=>$uid]); $rows = $stmt->fetchAll();
$pageTitle = 'Exams';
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
  <div class="dash-header"><h1>Exams</h1></div>
  <?php if (empty($rows)): ?><p>No exams scheduled.</p>
  <?php else: ?>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Unit</th><th>Type</th><th>Window</th><th>Duration</th><th>Status</th><th>Action</th></tr></thead>
    <tbody><?php foreach ($rows as $r):
      $now = time(); $start = strtotime($r['starts_at']); $end = strtotime($r['ends_at']);
      $open = $now >= $start && $now <= $end;
      $done = $r['attempt_status'] === 'submitted' || $r['attempt_status'] === 'cheating' || $r['attempt_status'] === 'auto_submitted';
    ?>
      <tr><td><?= e($r['unit_code']) ?><br><small><?= e($r['unit_title']) ?></small></td>
          <td><?= e($r['exam_type']) ?></td>
          <td><?= e(format_datetime($r['starts_at'])) ?><br>to <?= e(format_datetime($r['ends_at'])) ?></td>
          <td><?= (int)$r['duration_minutes'] ?> min</td>
          <td><?php if ($done): ?><span class="status-badge status-approved">Completed - <?= (int)$r['my_score'] ?></span>
              <?php elseif ($open): ?><span class="status-badge status-pending">Open Now</span>
              <?php else: ?><span class="status-badge">Not Open</span><?php endif; ?></td>
          <td><?php if ($open && !$done): ?><a class="btn btn-sm btn-primary" href="<?= e(base_url('student/exam-take.php')) ?>?id=<?= (int)$r['id'] ?>">Take Exam</a>
              <?php elseif ($done): ?><span>Submitted</span>
              <?php else: ?><span>Locked</span><?php endif; ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php endif; ?>
</main></div></body></html>