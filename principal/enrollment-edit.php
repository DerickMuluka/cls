<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_principal();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT e.*, u.full_name AS student_name, u.unique_number, c.title AS course_title
                       FROM enrollments e
                       JOIN users u ON u.id=e.user_id
                       JOIN courses c ON c.id=e.course_id
                       WHERE e.id=:id");
$stmt->execute([':id'=>$id]);
$enrollment = $stmt->fetch();
if (!$enrollment) redirect(base_url('principal/enrollments.php'));

$students = $pdo->query("SELECT id, unique_number, full_name FROM users WHERE role='student' AND status='active' ORDER BY full_name")->fetchAll();
$courses  = $pdo->query("SELECT id, course_code, title FROM courses WHERE is_active=1 ORDER BY title")->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid request.';
    } else {
        $newUser   = post_int('user_id');
        $newCourse = post_int('course_id');
        $newStatus = post_string('status');

        if ($newUser <= 0 || $newCourse <= 0
            || !in_array($newStatus, ['pending','approved','rejected','completed'], true)) {
            $error = 'Please fill all fields correctly.';
        } else {
            $dup = $pdo->prepare("SELECT id FROM enrollments WHERE user_id=:u AND course_id=:c AND id<>:id");
            $dup->execute([':u'=>$newUser, ':c'=>$newCourse, ':id'=>$id]);
            if ($dup->fetch()) {
                $error = 'That student is already enrolled in that course.';
            } else {
                try {
                    $pdo->prepare("UPDATE enrollments
                                   SET user_id=:u, course_id=:c, status=:s, reviewed_by=:rb, reviewed_at=NOW()
                                   WHERE id=:id")
                        ->execute([
                            ':u'  => $newUser,
                            ':c'  => $newCourse,
                            ':s'  => $newStatus,
                            ':rb' => current_user()['id'],
                            ':id' => $id,
                        ]);
                    log_activity(current_user()['id'], 'enroll_update', "Enrollment $id updated by principal");
                    redirect_status(base_url('principal/enrollments.php'), 'updated');
                } catch (PDOException $e) {
                    $error = 'Database error: ' . $e->getMessage();
                }
            }
        }
    }
}
$pageTitle = 'Edit Enrollment';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-principal.php'; ?>
<main class="dash-main">
  <div class="dash-header">
    <h1>Edit Enrollment</h1>
    <p><?= e($enrollment['unique_number']) ?> &middot; <?= e($enrollment['student_name']) ?> &middot; <?= e($enrollment['course_title']) ?></p>
  </div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row">
      <div class="form-group">
        <label>Student</label>
        <select name="user_id" required>
          <?php foreach ($students as $s): ?>
            <option value="<?= (int)$s['id'] ?>" <?= (int)$enrollment['user_id']===(int)$s['id']?'selected':'' ?>>
              <?= e($s['unique_number']) ?> &middot; <?= e($s['full_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Course</label>
        <select name="course_id" required>
          <?php foreach ($courses as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (int)$enrollment['course_id']===(int)$c['id']?'selected':'' ?>>
              <?= e($c['course_code']) ?> &middot; <?= e($c['title']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label>Status</label>
      <select name="status" required>
        <?php foreach (['pending','approved','rejected','completed'] as $s): ?>
          <option value="<?= $s ?>" <?= $enrollment['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-actions">
      <button class="btn btn-primary">Save Changes</button>
      <a class="btn btn-outline" href="<?= e(base_url('principal/enrollments.php')) ?>">Back</a>
    </div>
  </form>
</main></div></body></html>