<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Courses | Coast Digital Learning Centre';

$dept = isset($_GET['dept']) ? (int)$_GET['dept'] : 0;
$departments = $pdo->query("SELECT id, name, code FROM departments WHERE is_active=1 ORDER BY name")->fetchAll();
$sql = "SELECT c.*, d.name AS dept_name,
       (SELECT COUNT(*) FROM course_units WHERE course_id=c.id) AS unit_count
       FROM courses c JOIN departments d ON d.id = c.department_id
       WHERE c.is_active=1";
$params = [];
if ($dept) { $sql .= " AND c.department_id = :dp"; $params[':dp'] = $dept; }
$sql .= " ORDER BY d.name, c.title";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $courses = $stmt->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><h1>Our Courses</h1><p>All programs by department.</p></div></section>
<section class="section">
  <div class="container">
    <div class="filter-bar">
      <span>Department:</span>
      <a href="<?= e(base_url('courses.php')) ?>" class="filter-chip <?= $dept===0?'active':'' ?>">All</a>
      <?php foreach ($departments as $d): ?>
        <a href="<?= e(base_url('courses.php')) ?>?dept=<?= (int)$d['id'] ?>" class="filter-chip <?= $dept===(int)$d['id']?'active':'' ?>"><?= e($d['name']) ?></a>
      <?php endforeach; ?>
    </div>
    <?php if (empty($courses)): ?>
      <p class="empty-state">No courses match.</p>
    <?php else: ?>
      <div class="card-grid">
        <?php foreach ($courses as $c): ?>
          <article class="course-card reveal">
            <div class="course-image"><img src="<?= e($c['image_url']) ?>" alt="<?= e($c['title']) ?>"><span class="badge"><?= e($c['skill_level']) ?></span></div>
            <div class="course-body">
              <span class="course-code"><?= e($c['course_code']) ?> &middot; <?= e($c['dept_name']) ?></span>
              <h3><?= e($c['title']) ?></h3>
              <p><?= e(mb_strimwidth($c['description'],0,130,'...')) ?></p>
              <div class="course-meta"><span><?= (int)$c['unit_count'] ?> units</span><span>KES <?= number_format((float)$c['fee']) ?></span></div>
              <a href="<?= e(base_url('course-detail.php')) ?>?id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-primary">View Details</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>