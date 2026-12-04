<?php
declare(strict_types=1);
$current = basename($_SERVER['PHP_SELF']);
$pendingUsers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE status='pending'")->fetchColumn();
?>
<aside class="dash-sidebar">
  <div class="dash-brand">CDLC Principal</div>
  <nav class="dash-nav">
    <a href="<?= e(base_url('principal/dashboard.php')) ?>" class="<?= $current==='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="<?= e(base_url('principal/users.php')) ?>" class="<?= str_starts_with($current,'user')?'active':'' ?>">Users <?php if ($pendingUsers): ?><span class="pill"><?= $pendingUsers ?></span><?php endif; ?></a>
    <a href="<?= e(base_url('principal/departments.php')) ?>" class="<?= str_starts_with($current,'department')?'active':'' ?>">Departments</a>
    <a href="<?= e(base_url('principal/courses.php')) ?>" class="<?= str_starts_with($current,'course')?'active':'' ?>">Courses</a>
    <a href="<?= e(base_url('principal/units.php')) ?>" class="<?= str_starts_with($current,'unit') && !str_starts_with($current,'unit-enroll')?'active':'' ?>">Units</a>
    <a href="<?= e(base_url('principal/enrollments.php')) ?>" class="<?= str_starts_with($current,'enrollment')?'active':'' ?>">Course Enrollments</a>
    <a href="<?= e(base_url('principal/unit-enrollments.php')) ?>" class="<?= $current==='unit-enrollments.php'?'active':'' ?>">Unit Enrollments</a>
    <a href="<?= e(base_url('admin/results.php')) ?>" class="<?= $current==='results.php'?'active':'' ?>">Results</a>
    <a href="<?= e(base_url('principal/reports.php')) ?>" class="<?= str_starts_with($current,'report')?'active':'' ?>">Reports</a>
    <a href="<?= e(base_url('index.php')) ?>">View Site</a>
    <a href="<?= e(base_url('logout.php')) ?>">Logout</a>
  </nav>
</aside>