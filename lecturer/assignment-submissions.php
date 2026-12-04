<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT a.*, u.unit_code FROM assignments a JOIN course_units u ON u.id=a.unit_id WHERE a.id=:id AND a.created_by=:by");
$stmt->execute([':id'=>$id, ':by'=>current_user()['id']]); $a = $stmt->fetch();
if (!$a) redirect(base_url('lecturer/assignments.php'));

$subs = $pdo->prepare("SELECT s.*, u.unique_number, u.full_name FROM assignment_submissions s JOIN users u ON u.id=s.user_id WHERE s.assignment_id=:id ORDER BY s.submitted_at DESC");
$subs->execute([':id'=>$id]); $rows = $subs->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $subId = post_int('sub_id'); $score = post_int('score'); $fb = post_string('feedback');
    $pdo->prepare("UPDATE assignment_submissions SET score=:s, feedback=:f, graded_by=:g, graded_at=NOW() WHERE id=:id AND assignment_id=:a")
        ->execute([':s'=>$score, ':f'=>$fb, ':g'=>current_user()['id'], ':id'=>$subId, ':a'=>$id]);
    redirect_status(base_url('lecturer/assignment-submissions.php') . '?id=' . $id, 'updated');
}
$pageTitle = 'Submissions';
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
  <div class="dash-header"><h1>Submissions - <?= e($a['title']) ?></h1></div>
  <?php if (empty($rows)): ?><p>No submissions yet.</p>
  <?php else: ?>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Student</th><th>Submitted</th><th>Files</th><th>Score</th><th>Feedback</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['unique_number']) ?><br><small><?= e($r['full_name']) ?></small></td>
        <td><?= e(format_datetime($r['submitted_at'])) ?></td>
        <td>
          <?php if ($r['file_path']): ?><a class="btn btn-sm btn-outline" href="<?= e(base_url($r['file_path'])) ?>" target="_blank" rel="noopener">Download</a><?php endif; ?>
          <?php if ($r['text_answer']): ?><details><summary>Text</summary><p><?= nl2br(e($r['text_answer'])) ?></p></details><?php endif; ?>
        </td>
        <td>
          <form method="post" style="display:flex;gap:.3rem;flex-wrap:wrap;">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="sub_id" value="<?= (int)$r['id'] ?>">
            <input type="number" name="score" value="<?= (int)($r['score'] ?? 0) ?>" min="0" max="<?= (int)$a['max_score'] ?>" style="width:70px;padding:.3rem;">
            <input type="text" name="feedback" value="<?= e($r['feedback'] ?? '') ?>" placeholder="Feedback">
            <button class="btn btn-sm btn-primary">Save</button>
          </form>
        </td>
        <td><?= e($r['feedback'] ?? '-') ?></td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php endif; ?>
  <p><a class="btn btn-outline" href="<?= e(base_url('lecturer/assignments.php')) ?>">Back</a></p>
</main></div></body></html>