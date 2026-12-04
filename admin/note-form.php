<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();

$uid = (int)current_user()['id'];

$stmt = $pdo->prepare("
    SELECT u.id, u.unit_code, u.unit_title, c.title AS course_title
    FROM course_units u
    JOIN courses c ON c.id = u.course_id
    JOIN unit_lecturers ul ON ul.unit_id = u.id AND ul.lecturer_id = :lid
    WHERE u.is_active = 1
    ORDER BY c.title, u.unit_code
");
$stmt->execute([':lid'=>$uid]);
$units = $stmt->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid request.';
    } else {
        $unitId = post_int('unit_id');
        $title = post_string('title');
        $description = post_string('description');
        $externalUrl = post_string('external_url');
        $tutorialUrl = post_string('tutorial_url');
        $isPublic = isset($_POST['is_public']) ? 1 : 0;

        if ($unitId <= 0 || !lecturer_can_edit_unit($pdo, $uid, $unitId)) {
            $error = 'You are not assigned to that unit.';
        } elseif ($title === '') {
            $error = 'Title is required.';
        } else {
            $filePath = null;
            if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
                $dir = upload_dir('notes');
                $name = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['file']['name']));
                $target = $dir . '/' . time() . '_' . $name;
                if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
                    $filePath = 'uploads/notes/' . basename($target);
                }
            }
            try {
                $pdo->prepare("
                    INSERT INTO notes (unit_id, title, description, file_path, external_url, tutorial_url, uploaded_by, is_public)
                    VALUES (:u, :t, :d, :f, :e, :tu, :by, :p)
                ")->execute([
                    ':u'=>$unitId, ':t'=>$title, ':d'=>$description,
                    ':f'=>$filePath, ':e'=>$externalUrl, ':tu'=>$tutorialUrl,
                    ':by'=>$uid, ':p'=>$isPublic,
                ]);
                log_activity($uid, 'note_create', "Note: $title");
                redirect_status(base_url('lecturer/notes.php'), 'created');
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}
$pageTitle = 'Add Note';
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
  <div class="dash-header"><h1>Add Note</h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <?php if (empty($units)): ?>
    <p class="empty-state">You are not assigned to any unit yet.</p>
  <?php else: ?>
  <form method="post" enctype="multipart/form-data" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-group"><label>Unit</label><select name="unit_id" required>
      <?php foreach ($units as $u): ?>
        <option value="<?= (int)$u['id'] ?>"><?= e($u['course_title']) ?> &middot; <?= e($u['unit_code']) ?> - <?= e($u['unit_title']) ?></option>
      <?php endforeach; ?>
    </select></div>
    <div class="form-group"><label>Title</label><input name="title" required maxlength="150"></div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="3"></textarea></div>
    <div class="form-group"><label>Upload file (PDF, DOCX, PPT, image)</label><input type="file" name="file"></div>
    <div class="form-group"><label>External URL (optional)</label><input type="url" name="external_url" placeholder="https://..."></div>
    <div class="form-group"><label>Tutorial URL (YouTube etc.)</label><input type="url" name="tutorial_url" placeholder="https://youtube.com/..."></div>
    <div class="form-group"><label class="checkbox-label"><input type="checkbox" name="is_public" checked> Publicly visible</label></div>
    <div class="form-actions">
      <button class="btn btn-primary">Save Note</button>
      <a class="btn btn-outline" href="<?= e(base_url('lecturer/notes.php')) ?>">Cancel</a>
    </div>
  </form>
  <?php endif; ?>
</main></div></body></html>