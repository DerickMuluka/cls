<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT c.*, d.name AS dept_name, u.full_name AS lecturer_name FROM courses c LEFT JOIN departments d ON d.id=c.department_id LEFT JOIN users u ON u.id=c.lecturer_id WHERE c.id=:id AND c.is_active=1");
$stmt->execute([':id'=>$id]); $course = $stmt->fetch();
if (!$course) {
    http_response_code(404);
    $pageTitle = 'Not Found';
    require_once __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container"><h1>Course not found</h1><p><a href="'.e(base_url('courses.php')).'">Back to courses</a></p></div></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$units = $pdo->prepare("SELECT unit_code, unit_title, credit_hours FROM course_units WHERE course_id=:id AND is_active=1 ORDER BY unit_code");
$units->execute([':id'=>$id]); $unitList = $units->fetchAll();

$user = current_user();
$pageTitle = e($course['title']) . ' | Coast Digital Learning Centre';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container">
  <a href="<?= e(base_url('courses.php')) ?>" class="back-link">&larr; Back to courses</a>
  <h1><?= e($course['title']) ?></h1>
  <p><?= e($course['course_code']) ?> &middot; <?= e($course['dept_name']) ?> &middot; <?= e($course['skill_level']) ?></p>
</div></section>
<section class="section">
  <div class="container two-col">
    <div>
      <img src="<?= e($course['image_url']) ?>" alt="" class="detail-image">
      <h2>Description</h2><p><?= nl2br(e($course['description'])) ?></p>
      <?php $outcomes = array_filter(array_map('trim', explode(';', (string)$course['learning_outcomes']))); if ($outcomes): ?>
      <h2>Learning Outcomes</h2><ul class="outcome-list"><?php foreach ($outcomes as $o): ?><li><?= e($o) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
      <h2>Units in this Course</h2>
      <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Unit Code</th><th>Unit Title</th><th>Credit Hours</th></tr></thead>
        <tbody><?php foreach ($unitList as $u): ?><tr><td><?= e($u['unit_code']) ?></td><td><?= e($u['unit_title']) ?></td><td><?= (int)$u['credit_hours'] ?></td></tr><?php endforeach; ?></tbody>
      </table></div>
    </div>
    <aside class="info-card">
      <h3>Details</h3>
      <dl>
        <dt>Code</dt><dd><?= e($course['course_code']) ?></dd>
        <dt>Duration</dt><dd><?= (int)$course['duration_weeks'] ?> weeks</dd>
        <dt>Level</dt><dd><?= e($course['skill_level']) ?></dd>
        <dt>Fee</dt><dd>KES <?= number_format((float)$course['fee']) ?></dd>
        <dt>Lecturer</dt><dd><?= e($course['lecturer_name'] ?? 'To be assigned') ?></dd>
        <dt>Capacity</dt><dd><?= (int)$course['capacity'] ?></dd>
      </dl>
      <?php if ($user && in_array($user['role'], ['admin','principal'], true)): ?>
        <a href="<?= e(base_url('admin/enrollments.php')) ?>?add_course=<?= (int)$course['id'] ?>" class="btn btn-primary btn-block">Enroll a Student</a>
      <?php elseif ($user && $user['role'] === 'student'): ?>
        <p class="hint" style="margin-top:1rem;">Course enrollment is handled by the administrator. Contact the office to be enrolled.</p>
      <?php else: ?>
        <a href="<?= e(base_url('login.php')) ?>" class="btn btn-primary btn-block">Sign In</a>
      <?php endif; ?>
    </aside>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>