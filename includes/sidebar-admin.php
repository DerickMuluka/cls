<?php
declare(strict_types=1);
$current = basename($_SERVER['PHP_SELF']);
$pendingUsers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE status='pending'")->fetchColumn();
$pendingEnr   = (int)$pdo->query("SELECT COUNT(*) FROM enrollments WHERE status='pending'")->fetchColumn();
?>
<aside class="dash-sidebar">
  <div class="dash-brand">CDLC Admin</div>
  <nav class="dash-nav">
    <a href="<?= e(base_url('admin/dashboard.php')) ?>" class="<?= $current==='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="<?= e(base_url('admin/users.php')) ?>" class="<?= in_array($current,['users.php','user-create.php','user-edit.php'],true)?'active':'' ?>">Users <?php if ($pendingUsers): ?><span class="pill"><?= $pendingUsers ?></span><?php endif; ?></a>
    <a href="<?= e(base_url('admin/departments.php')) ?>" class="<?= str_starts_with($current,'department')?'active':'' ?>">Departments</a>
    <a href="<?= e(base_url('admin/courses.php')) ?>" class="<?= str_starts_with($current,'course')?'active':'' ?>">Courses</a>
    <a href="<?= e(base_url('admin/units.php')) ?>" class="<?= in_array($current,['units.php','unit-form.php','unit-lecturers.php'],true)?'active':'' ?>">Units</a>
    <a href="<?= e(base_url('admin/enrollments.php')) ?>" class="<?= str_starts_with($current,'enrollment')?'active':'' ?>">Course Enrollments <?php if ($pendingEnr): ?><span class="pill"><?= $pendingEnr ?></span><?php endif; ?></a>
    <a href="<?= e(base_url('admin/unit-enrollments.php')) ?>" class="<?= $current==='unit-enrollments.php'?'active':'' ?>">Unit Enrollments</a>
    <a href="<?= e(base_url('admin/results.php')) ?>" class="<?= $current==='results.php'?'active':'' ?>">Results</a>
    <a href="<?= e(base_url('admin/notes.php')) ?>" class="<?= str_starts_with($current,'note')?'active':'' ?>">Notes</a>
    <a href="<?= e(base_url('admin/assignments.php')) ?>" class="<?= str_starts_with($current,'assignment')?'active':'' ?>">Assignments</a>
    <a href="<?= e(base_url('admin/online-classes.php')) ?>" class="<?= str_starts_with($current,'online')?'active':'' ?>">Online Classes</a>
    <a href="<?= e(base_url('admin/exams.php')) ?>" class="<?= str_starts_with($current,'exam')?'active':'' ?>">Exams</a>
    <a href="<?= e(base_url('admin/announcements.php')) ?>" class="<?= str_starts_with($current,'announcement')?'active':'' ?>">Announcements</a>
    <a href="<?= e(base_url('admin/reports.php')) ?>" class="<?= str_starts_with($current,'report')?'active':'' ?>">Reports</a>
    <a href="<?= e(base_url('admin/messages.php')) ?>" class="<?= str_starts_with($current,'message')?'active':'' ?>">Messages</a>
    <a href="<?= e(base_url('admin/activity.php')) ?>" class="<?= $current==='activity.php'?'active':'' ?>">Activity Log</a>
    <a href="<?= e(base_url('index.php')) ?>">View Site</a>
    <a href="<?= e(base_url('logout.php')) ?>">Logout</a>
  </nav>
</aside>