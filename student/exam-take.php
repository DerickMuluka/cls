<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
$uid = (int)current_user()['id'];
$examId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$ex = $pdo->prepare("SELECT e.*, u.unit_code FROM exams e JOIN course_units u ON u.id=e.unit_id WHERE e.id=:id");
$ex->execute([':id'=>$examId]); $exam = $ex->fetch();
if (!$exam) redirect(base_url('student/exams.php'));

$now = time();
if ($now < strtotime($exam['starts_at']) || $now > strtotime($exam['ends_at'])) {
    redirect(base_url('student/exams.php'));
}

// Start or load attempt
$ck = $pdo->prepare("SELECT * FROM exam_attempts WHERE exam_id=:e AND user_id=:u");
$ck->execute([':e'=>$examId, ':u'=>$uid]); $attempt = $ck->fetch();
if (!$attempt) {
    $pdo->prepare("INSERT INTO exam_attempts (exam_id, user_id, status) VALUES (:e,:u,'in_progress')")
        ->execute([':e'=>$examId, ':u'=>$uid]);
    $attemptId = (int)$pdo->lastInsertId();
} else {
    if (in_array($attempt['status'], ['submitted','cheating','auto_submitted'], true)) {
        redirect(base_url('student/exams.php'));
    }
    $attemptId = (int)$attempt['id'];
}

$qs = $pdo->prepare("SELECT * FROM exam_questions WHERE exam_id=:id ORDER BY position");
$qs->execute([':id'=>$examId]); $questions = $qs->fetchAll();

$ansStmt = $pdo->prepare("SELECT question_id, answer FROM exam_answers WHERE attempt_id=:a");
$ansStmt->execute([':a'=>$attemptId]);
$answers = [];
foreach ($ansStmt->fetchAll() as $r) { $answers[(int)$r['question_id']] = $r['answer']; }

$pageTitle = 'Exam: ' . $exam['title'];
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
<script>
window.EXAM = {
  attemptId: <?= $attemptId ?>,
  finishUrl: <?= json_encode(base_url('student/exam-finish.php')) ?>,
  saveUrl:   <?= json_encode(base_url('student/exam-save-answer.php')) ?>,
  snapUrl:   <?= json_encode(base_url('student/exam-proctor-snapshot.php')) ?>,
  csrf:      <?= json_encode(csrf_token()) ?>,
  durationSec: <?= (int)$exam['duration_minutes'] * 60 ?>
};
</script>
<script src="<?= e(base_url('assets/js/proctor.js')) ?>" defer></script>
</head><body class="exam-body">
<div class="exam-topbar">
  <div><strong><?= e($exam['title']) ?></strong> &middot; <?= e($exam['unit_code']) ?> &middot; <?= e($exam['exam_type']) ?></div>
  <div class="exam-timer" id="timer">--:--</div>
</div>
<div class="exam-layout">
  <aside class="exam-camera">
    <p>Proctored session</p>
    <video id="webcam" autoplay playsinline muted></video>
    <p id="camStatus" class="hint">Requesting camera...</p>
  </aside>
  <main class="exam-main">
    <div class="panel">
      <h2>Instructions</h2>
      <p><?= nl2br(e($exam['instructions'] ?? 'No additional instructions.')) ?></p>
      <div class="alert alert-info">Do not switch tabs, copy, or paste. Cheating detection is active. Attempts will be auto-submitted and flagged.</div>
    </div>
    <form id="examForm" method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <?php foreach ($questions as $i => $q): ?>
        <div class="question-block panel">
          <p><strong>Q<?= $i+1 ?>.</strong> <?= e($q['question_text']) ?> <em>(<?= (int)$q['marks'] ?> marks)</em></p>
          <?php foreach (['A','B','C','D'] as $opt): $key = 'option_' . strtolower($opt); if (!$q[$key]) continue; ?>
            <label class="q-option">
              <input type="radio" name="q[<?= (int)$q['id'] ?>]" value="<?= $opt ?>" <?= ($answers[(int)$q['id']] ?? '') === $opt ? 'checked' : '' ?>>
              <span><?= $opt ?>. <?= e($q[$key]) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
      <div class="form-actions">
        <button type="button" class="btn btn-primary" onclick="finishExam()">Submit Exam</button>
      </div>
    </form>
  </main>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('examForm');
  // Save answers as students change them
  form.querySelectorAll('input[type=radio]').forEach(inp => {
    inp.addEventListener('change', () => {
      const fd = new FormData();
      fd.append('csrf_token', window.EXAM.csrf);
      fd.append('attempt_id', window.EXAM.attemptId);
      fd.append('question_id', inp.name.replace('q[','').replace(']',''));
      fd.append('answer', inp.value);
      fetch(window.EXAM.saveUrl, { method: 'POST', body: fd });
    });
  });
});
function finishExam() {
  if (!confirm('Submit your exam? You cannot resume.')) return;
  const form = document.getElementById('examForm');
  const fd = new FormData(form);
  fd.append('attempt_id', window.EXAM.attemptId);
  fd.append('auto_submitted', '0');
  fetch(window.EXAM.finishUrl, { method: 'POST', body: fd }).then(() => {
    window.location.href = '<?= e(base_url('student/exams.php')) ?>';
  });
}
</script>
</body></html>