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
        $instructions = post_string('instructions');
        $due = post_string('due_date');
        $maxScore = post_int('max_score', 100);

        // Validate lecturer can post to this unit
        if ($unitId <= 0 || !lecturer_can_edit_unit($pdo, $uid, $unitId)) {
            $error = 'You are not assigned to that unit.';
        } elseif ($title === '' || $instructions === '' || $due === '') {
            $error = 'Please fill all required fields.';
        } else {
            $filePath = null;
            if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
                $dir = upload_dir('assignments');
                $name = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['file']['name']));
                $target = $dir . '/' . time() . '_' . $name;
                if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
                    $filePath = 'uploads/assignments/' . basename($target);
                }
            }
            try {
                $pdo->prepare("
                    INSERT INTO assignments (unit_id, title, instructions, attachment_path, due_date, max_score, created_by)
                    VALUES (:u, :t, :i, :p, :d, :m, :by)
                ")->execute([
                    ':u'=>$unitId, ':t'=>$title, ':i'=>$instructions, ':p'=>$filePath,
                    ':d'=>$due, ':m'=>$maxScore, ':by'=>$uid,
                ]);
                log_activity($uid, 'assignment_create', "Assignment: $title");
                redirect_status(base_url('lecturer/assignments.php'), 'created');
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}
$pageTitle = 'New Assignment';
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
  <div class="dash-header"><h1>New Assignment</h1></div>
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
    <div class="form-group"><label>Instructions</label><textarea name="instructions" rows="4" required></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Due Date</label><input type="datetime-local" name="due_date" required></div>
      <div class="form-group"><label>Max Score</label><input type="number" name="max_score" value="100" min="1"></div>
    </div>
    <div class="form-group"><label>Attachment (optional)</label><input type="file" name="file"></div>
    <div class="form-actions">
      <button class="btn btn-primary">Create Assignment</button>
      <a class="btn btn-outline" href="<?= e(base_url('lecturer/assignments.php')) ?>">Cancel</a>
    </div>
  </form>
  <?php endif; ?>
</main></div></body></html>