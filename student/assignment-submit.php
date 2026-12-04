<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
$uid = (int)current_user()['id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT a.*, u.unit_code FROM assignments a JOIN course_units u ON u.id=a.unit_id WHERE a.id=:id");
$stmt->execute([':id'=>$id]); $a = $stmt->fetch();
if (!$a) redirect(base_url('student/assignments.php'));

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        $text = post_string('text_answer'); $fp = null;
        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $dir = upload_dir('submissions'); $name = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['file']['name']));
            $target = $dir . '/' . time() . '_' . $name;
            if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) $fp = 'uploads/submissions/' . basename($target);
        }
        if ($text === '' && !$fp) $error = 'Provide text or upload a file.';
        else {
            $ck = $pdo->prepare("SELECT id FROM assignment_submissions WHERE assignment_id=:a AND user_id=:u");
            $ck->execute([':a'=>$id, ':u'=>$uid]);
            if ($existing = $ck->fetch()) {
                $pdo->prepare("UPDATE assignment_submissions SET file_path=COALESCE(:f, file_path), text_answer=COALESCE(:t, text_answer), submitted_at=NOW() WHERE id=:id")
                    ->execute([':f'=>$fp, ':t'=>$text ?: null, ':id'=>$existing['id']]);
            } else {
                $pdo->prepare("INSERT INTO assignment_submissions (assignment_id, user_id, file_path, text_answer) VALUES (:a,:u,:f,:t)")
                    ->execute([':a'=>$id, ':u'=>$uid, ':f'=>$fp, ':t'=>$text ?: null]);
            }
            redirect_status(base_url('student/assignments.php'), 'submitted');
        }
    }
}
$pageTitle = 'Submit Assignment';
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
  <div class="dash-header"><h1><?= e($a['title']) ?></h1><p><?= e($a['unit_code']) ?> &middot; Due <?= e(format_datetime($a['due_date'])) ?></p></div>
  <div class="panel"><h2>Instructions</h2><p><?= nl2br(e($a['instructions'])) ?></p>
    <?php if ($a['attachment_path']): ?><p><a class="btn btn-sm btn-outline" href="<?= e(base_url($a['attachment_path'])) ?>" target="_blank" rel="noopener">Download Attachment</a></p><?php endif; ?>
  </div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-group"><label>Text answer (optional)</label><textarea name="text_answer" rows="5"></textarea></div>
    <div class="form-group"><label>Upload file (PDF, DOCX, ZIP, image)</label><input type="file" name="file"></div>
    <div class="form-actions"><button class="btn btn-primary">Submit</button><a class="btn btn-outline" href="<?= e(base_url('student/assignments.php')) ?>">Back</a></div>
  </form>
</main></div></body></html>