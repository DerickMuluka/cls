<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'Dashboard | Coast Digital Learning Centre';
$user = current_user();

$regStmt = $pdo->prepare("
  SELECT r.*, c.title AS course_title, c.course_code
  FROM registrations r
  LEFT JOIN courses c ON c.id = r.course_id
  WHERE r.user_id = :uid OR r.email = :email
  ORDER BY r.created_at DESC
");
$regStmt->execute([':uid' => $user['id'], ':email' => $user['email']]);
$registrations = $regStmt->fetchAll();

$publicResources = $pdo->query("SELECT title, resource_type FROM resources ORDER BY created_at DESC LIMIT 5")->fetchAll();
$schedules = $pdo->query("
  SELECT s.*, c.title AS course_title
  FROM course_schedule s JOIN courses c ON c.id = s.course_id
  WHERE s.is_active = 1 ORDER BY FIELD(s.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), s.start_time LIMIT 5
")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <h1>Welcome, <?= e($user['full_name']) ?></h1>
    <p>Manage your course registrations and access learning materials.</p>
  </div>
</section>

<section class="section">
  <div class="container dashboard-grid">
    <div class="dashboard-main">
      <div class="panel">
        <h2>Your Registrations</h2>
        <?php if (empty($registrations)): ?>
          <p>You have not registered for any courses yet. <a href="courses.php">Browse courses</a> to get started.</p>
        <?php else: ?>
          <div class="table-wrap">
            <table class="data-table">
              <thead><tr><th>Course</th><th>Format</th><th>Start Date</th><th>Status</th><th>Submitted</th></tr></thead>
              <tbody>
                <?php foreach ($registrations as $r): ?>
                  <tr>
                    <td><?= e($r['course_title'] ?? 'General') ?></td>
                    <td><?= e(ucfirst($r['learning_format'])) ?></td>
                    <td><?= e(format_date($r['preferred_start_date'])) ?></td>
                    <td><span class="status-badge status-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
                    <td><?= e(format_date($r['created_at'])) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

      <div class="panel">
        <h2>Upcoming Classes</h2>
        <?php if (empty($schedules)): ?>
          <p>No scheduled classes.</p>
        <?php else: ?>
          <ul class="mini-list">
            <?php foreach ($schedules as $s): ?>
              <li><strong><?= e($s['course_title']) ?></strong> - <?= e($s['day_of_week']) ?>, <?= e(format_time($s['start_time'])) ?> at <?= e($s['venue']) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>

    <aside class="dashboard-side">
      <div class="panel">
        <h2>Account</h2>
        <dl class="account-info">
          <dt>Name</dt><dd><?= e($user['full_name']) ?></dd>
          <dt>Email</dt><dd><?= e($user['email']) ?></dd>
          <dt>Role</dt><dd><?= e(ucfirst($user['role'])) ?></dd>
        </dl>
        <a href="logout.php" class="btn btn-outline btn-block">Sign Out</a>
      </div>
      <div class="panel">
        <h2>Resources</h2>
        <ul class="mini-list">
          <?php foreach ($publicResources as $r): ?>
            <li><strong><?= e($r['title']) ?></strong> - <?= e(ucfirst($r['resource_type'])) ?></li>
          <?php endforeach; ?>
        </ul>
        <a href="resources.php" class="btn btn-sm btn-primary">View All Resources</a>
      </div>
    </aside>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>