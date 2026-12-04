<?php
declare(strict_types=1);
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="dash-sidebar">
  <div class="dash-brand">CDLC Student</div>
  <nav class="dash-nav">
    <a href="<?= e(base_url('student/dashboard.php')) ?>" class="<?= $current==='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="<?= e(base_url('student/my-courses.php')) ?>" class="<?= $current==='my-courses.php'?'active':'' ?>">My Courses</a>
    <a href="<?= e(base_url('student/my-units.php')) ?>" class="<?= $current==='my-units.php'?'active':'' ?>">My Units</a>
    <a href="<?= e(base_url('student/notes.php')) ?>" class="<?= $current==='notes.php'?'active':'' ?>">Notes</a>
    <a href="<?= e(base_url('student/assignments.php')) ?>" class="<?= str_starts_with($current,'assignment')?'active':'' ?>">Assignments</a>
    <a href="<?= e(base_url('student/online-classes.php')) ?>" class="<?= $current==='online-classes.php'?'active':'' ?>">Online Classes</a>
    <a href="<?= e(base_url('student/exams.php')) ?>" class="<?= $current==='exams.php'?'active':'' ?>">Exams</a>
    <a href="<?= e(base_url('student/results.php')) ?>" class="<?= $current==='results.php'?'active':'' ?>">Results</a>
    <a href="<?= e(base_url('student/report.php')) ?>" class="<?= $current==='report.php'?'active':'' ?>">My Report</a>
    <a href="<?= e(base_url('student/announcements.php')) ?>" class="<?= $current==='announcements.php'?'active':'' ?>">Announcements</a>
    <a href="<?= e(base_url('courses.php')) ?>">Browse Courses</a>
    <a href="<?= e(base_url('logout.php')) ?>">Logout</a>
  </nav>
</aside>