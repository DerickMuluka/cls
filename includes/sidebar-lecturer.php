<?php
declare(strict_types=1);
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="dash-sidebar">
  <div class="dash-brand">CDLC Lecturer</div>
  <nav class="dash-nav">
    <a href="<?= e(base_url('lecturer/dashboard.php')) ?>" class="<?= $current==='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="<?= e(base_url('lecturer/my-units.php')) ?>" class="<?= $current==='my-units.php'?'active':'' ?>">My Units</a>
    <a href="<?= e(base_url('lecturer/students.php')) ?>" class="<?= $current==='students.php'?'active':'' ?>">My Students</a>
    <a href="<?= e(base_url('lecturer/unit-enrollments.php')) ?>" class="<?= $current==='unit-enrollments.php'?'active':'' ?>">Enroll to Units</a>
    <a href="<?= e(base_url('lecturer/marks.php')) ?>" class="<?= str_starts_with($current,'marks')?'active':'' ?>">Marks Entry</a>
    <a href="<?= e(base_url('lecturer/notes.php')) ?>" class="<?= $current==='notes.php'?'active':'' ?>">Notes</a>
    <a href="<?= e(base_url('lecturer/assignments.php')) ?>" class="<?= str_starts_with($current,'assignment')?'active':'' ?>">Assignments</a>
    <a href="<?= e(base_url('lecturer/online-classes.php')) ?>" class="<?= str_starts_with($current,'online')?'active':'' ?>">Online Classes</a>
    <a href="<?= e(base_url('lecturer/exams.php')) ?>" class="<?= str_starts_with($current,'exam')?'active':'' ?>">Exams</a>
    <a href="<?= e(base_url('logout.php')) ?>">Logout</a>
  </nav>
</aside>