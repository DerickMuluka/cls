<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();
$examId = isset($_GET['exam']) ? (int)$_GET['exam'] : 0;
$stmt = $pdo->prepare("SELECT e.*, u.unit_code FROM exams e JOIN course_units u ON u.id=e.unit_id WHERE e.id=:id AND e.created_by=:by");
$stmt->execute([':id'=>$examId, ':by'=>current_user()['id']]); $exam = $stmt->fetch();
if (!$exam) redirect(base_url('lecturer/exams.php'));

$attempts = $pdo->prepare("SELECT a.*, u.unique_number, u.full_name FROM exam_attempts a JOIN users u ON u.id=a.user_id WHERE a.exam_id=:id ORDER BY u.full_name");
$attempts->execute([':id'=>$examId]); $rows = $attempts->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $attemptId = post_int('attempt_id'); $score = post_int('score');
    $pdo->prepare("UPDATE exam_attempts SET score=:s WHERE id=:id")->execute([':s'=>$score, ':id'=>$attemptId]);
    redirect_status(base_url('lecturer/exam-grades.php') . '?exam=' . $examId, 'updated');
}
$pageTitle = 'Grades';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-lecturer.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>Grades - <?= e($exam['title']) ?></h1></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Student</th><th>Status</th><th>Score</th><th>Set</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['unique_number']) ?><br><small><?= e($r['full_name']) ?></small></td>
          <td><span class="status-badge status-<?= $r['status']==='cheating'?'suspended':($r['status']==='submitted'?'approved':'pending') ?>"><?= e($r['status']) ?></span></td>
          <td><?= $r['score'] ?? '-' ?></td>
          <td><form method="post" style="display:flex;gap:.3rem;">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="attempt_id" value="<?= (int)$r['id'] ?>">
            <input type="number" name="score" value="<?= (int)($r['score'] ?? 0) ?>" style="width:70px;padding:.3rem;">
            <button class="btn btn-sm btn-primary">Save</button>
          </form></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>