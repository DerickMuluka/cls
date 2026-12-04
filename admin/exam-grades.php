<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$examId = isset($_GET['exam']) ? (int)$_GET['exam'] : 0;
$examStmt = $pdo->prepare("SELECT e.*, u.unit_code, u.unit_title, c.title AS course_title FROM exams e JOIN course_units u ON u.id=e.unit_id JOIN courses c ON c.id=u.course_id WHERE e.id=:id");
$examStmt->execute([':id'=>$examId]); $exam = $examStmt->fetch();
if (!$exam) redirect(base_url('admin/exams.php'));

$attempts = $pdo->prepare("SELECT a.*, u.unique_number, u.full_name FROM exam_attempts a JOIN users u ON u.id=a.user_id WHERE a.exam_id=:id ORDER BY u.full_name");
$attempts->execute([':id'=>$examId]); $rows = $attempts->fetchAll();

// Manual override form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $score = post_int('score'); $attemptId = post_int('attempt_id');
    $pdo->prepare("UPDATE exam_attempts SET score=:s WHERE id=:id AND exam_id=:e")->execute([':s'=>$score, ':id'=>$attemptId, ':e'=>$examId]);
    redirect_status(base_url('admin/exam-grades.php') . '?exam=' . $examId, 'updated');
}
$pageTitle = 'Exam Grades';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-admin.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1><?= e($exam['title']) ?></h1><p><?= e($exam['unit_code']) ?> &middot; <?= e($exam['exam_type']) ?> &middot; <?= e($exam['course_title']) ?></p></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Admission No.</th><th>Student</th><th>Started</th><th>Finished</th><th>Status</th><th>Score</th><th>Set Score</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['unique_number']) ?></td><td><?= e($r['full_name']) ?></td>
          <td><?= e(format_datetime($r['started_at'])) ?></td>
          <td><?= e(format_datetime($r['finished_at'])) ?></td>
          <td><span class="status-badge status-<?= $r['status']==='cheating'?'suspended':($r['status']==='submitted'?'approved':'pending') ?>"><?= e($r['status']) ?></span></td>
          <td><?= $r['score'] !== null ? (int)$r['score'] : '-' ?></td>
          <td>
            <form method="post" style="display:flex;gap:.35rem;">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="attempt_id" value="<?= (int)$r['id'] ?>">
              <input type="number" name="score" value="<?= (int)($r['score'] ?? 0) ?>" min="0" max="<?= (int)$exam['total_marks'] ?>" style="width:80px;padding:.3rem;">
              <button class="btn btn-sm btn-primary">Save</button>
            </form>
          </td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <p><a class="btn btn-outline" href="<?= e(base_url('admin/exams.php')) ?>">Back to Exams</a></p>
</main></div></body></html>