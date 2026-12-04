<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();
$uid = (int)current_user()['id'];
$myUnits = $pdo->prepare("SELECT u.id, u.unit_code, u.unit_title FROM course_units u JOIN courses c ON c.id=u.course_id WHERE u.lecturer_id=:u OR c.lecturer_id=:u2");
$myUnits->execute([':u'=>$uid, ':u2'=>$uid]); $units = $myUnits->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        $u = post_int('unit_id'); $t = post_string('title'); $type = post_string('exam_type');
        $dur = post_int('duration_minutes', 60); $tot = post_int('total_marks', 100);
        $starts = post_string('starts_at'); $ends = post_string('ends_at'); $ins = post_string('instructions');
        if ($u<=0||$t===''||!in_array($type, ['CAT1','CAT2','MAIN'], true)||$starts===''||$ends==='') $error = 'Fill required fields.';
        else {
            $pdo->prepare("INSERT INTO exams (unit_id, exam_type, title, duration_minutes, total_marks, starts_at, ends_at, instructions, created_by) VALUES (:u,:t,:ty,:d,:m,:s,:e,:i,:by)")
                ->execute([':u'=>$u, ':t'=>$type, ':ty'=>$type, ':d'=>$dur, ':m'=>$tot, ':s'=>$starts, ':e'=>$ends, ':i'=>$ins, ':by'=>$uid]);
            $examId = (int)$pdo->lastInsertId();
            $texts = $_POST['q_text'] ?? [];
            foreach ($texts as $i => $txt) {
                $txt = trim((string)$txt);
                if ($txt === '') continue;
                $pdo->prepare("INSERT INTO exam_questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_option, marks, position) VALUES (:e,:q,:a,:b,:c,:d,:cr,:m,:p)")
                    ->execute([':e'=>$examId, ':q'=>$txt, ':a'=>$_POST['q_a'][$i] ?? null, ':b'=>$_POST['q_b'][$i] ?? null, ':c'=>$_POST['q_c'][$i] ?? null, ':d'=>$_POST['q_d'][$i] ?? null, ':cr'=>$_POST['q_correct'][$i] ?? null, ':m'=>(int)($_POST['q_marks'][$i] ?? 1), ':p'=>$i]);
            }
            redirect_status(base_url('lecturer/exams.php'), 'created');
        }
    }
}
$pageTitle = 'New Exam';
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
  <div class="dash-header"><h1>New Exam</h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row">
      <div class="form-group"><label>Unit</label><select name="unit_id" required>
        <?php foreach ($units as $u): ?><option value="<?= (int)$u['id'] ?>"><?= e($u['unit_code']) ?> - <?= e($u['unit_title']) ?></option><?php endforeach; ?>
      </select></div>
      <div class="form-group"><label>Type</label><select name="exam_type">
        <option>CAT1</option><option>CAT2</option><option>MAIN</option>
      </select></div>
    </div>
    <div class="form-group"><label>Title</label><input name="title" required></div>
    <div class="form-row">
      <div class="form-group"><label>Duration (min)</label><input type="number" name="duration_minutes" value="60"></div>
      <div class="form-group"><label>Total Marks</label><input type="number" name="total_marks" value="100"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Starts At</label><input type="datetime-local" name="starts_at" required></div>
      <div class="form-group"><label>Ends At</label><input type="datetime-local" name="ends_at" required></div>
    </div>
    <div class="form-group"><label>Instructions</label><textarea name="instructions" rows="2"></textarea></div>
    <h3 style="margin:1rem 0;">Question 1</h3>
    <div class="form-group"><label>Question</label><textarea name="q_text[]" rows="2" required></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>A</label><input name="q_a[]"></div>
      <div class="form-group"><label>B</label><input name="q_b[]"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>C</label><input name="q_c[]"></div>
      <div class="form-group"><label>D</label><input name="q_d[]"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Correct</label><select name="q_correct[]"><option>A</option><option>B</option><option>C</option><option>D</option></select></div>
      <div class="form-group"><label>Marks</label><input type="number" name="q_marks[]" value="1"></div>
    </div>
    <div class="form-actions"><button class="btn btn-primary">Create Exam</button><a class="btn btn-outline" href="<?= e(base_url('lecturer/exams.php')) ?>">Cancel</a></div>
  </form>
</main></div></body></html>