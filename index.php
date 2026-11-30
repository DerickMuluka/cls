<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Coast Digital Learning Centre | Home';

$featured = $pdo->query("SELECT id, course_code, title, description, duration_weeks, skill_level, fee, image_url FROM courses WHERE is_active=1 ORDER BY id LIMIT 3")->fetchAll();
$stats = [
    'courses'   => (int)$pdo->query("SELECT COUNT(*) FROM courses WHERE is_active=1")->fetchColumn(),
    'students'  => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='student' AND status='active'")->fetchColumn(),
    'lecturers' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='lecturer' AND status='active'")->fetchColumn(),
    'units'     => (int)$pdo->query("SELECT COUNT(*) FROM course_units WHERE is_active=1")->fetchColumn(),
];
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow">Mombasa County, Kenya</span>
      <h1>Practical digital skills for study, work and life.</h1>
      <p>Join Coast Digital Learning Centre. Study IT, Business, Digital Media and Languages with hands-on labs, expert lecturers, and flexible online classes.</p>
      <div class="hero-actions">
        <a href="<?= e(base_url('courses.php')) ?>" class="btn btn-primary">Browse Courses</a>
        <a href="<?= e(base_url('register.php')) ?>" class="btn btn-outline">Register Now</a>
      </div>
      <div class="hero-stats">
        <div><strong><?= $stats['courses'] ?></strong><span>Courses</span></div>
        <div><strong><?= $stats['students'] ?></strong><span>Active Students</span></div>
        <div><strong><?= $stats['lecturers'] ?></strong><span>Lecturers</span></div>
        <div><strong><?= $stats['units'] ?></strong><span>Learning Units</span></div>
      </div>
    </div>
    <div class="hero-visual">
      <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=900&q=80" alt="Students learning digital skills" loading="eager">
    </div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Featured Courses</h2><p>Popular programs for beginners and career changers.</p></div>
    <div class="card-grid">
      <?php foreach ($featured as $c): ?>
        <article class="course-card reveal">
          <div class="course-image"><img src="<?= e($c['image_url']) ?>" alt="<?= e($c['title']) ?>" loading="lazy"><span class="badge"><?= e($c['skill_level']) ?></span></div>
          <div class="course-body">
            <span class="course-code"><?= e($c['course_code']) ?></span>
            <h3><?= e($c['title']) ?></h3>
            <p><?= e(mb_strimwidth($c['description'],0,120,'...')) ?></p>
            <div class="course-meta"><span><?= (int)$c['duration_weeks'] ?> weeks</span><span>KES <?= number_format((float)$c['fee']) ?></span></div>
            <a href="<?= e(base_url('course-detail.php')) ?>?id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-primary">View Course</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="center-cta"><a href="<?= e(base_url('courses.php')) ?>" class="btn btn-outline">All Courses</a></div>
  </div>
</section>
<section class="section section-alt">
  <div class="container">
    <div class="section-head"><h2>Why Study With Us</h2></div>
    <div class="feature-grid">
      <div class="feature-card reveal"><h3>Hands-on Training</h3><p>Real projects in modern computer labs.</p></div>
      <div class="feature-card reveal"><h3>Expert Lecturers</h3><p>Industry professionals who teach what employers want.</p></div>
      <div class="feature-card reveal"><h3>Flexible Schedules</h3><p>Day, evening and online classes.</p></div>
      <div class="feature-card reveal"><h3>Verified Reports</h3><p>Unit-level CATs and main exams recorded for every student.</p></div>
    </div>
  </div>
</section>
<section class="cta-band">
  <div class="container cta-inner">
    <h2>Ready to enrol?</h2>
    <p>Create your student account. An administrator will assign your admission number and course.</p>
    <a href="<?= e(base_url('register.php')) ?>" class="btn btn-light">Create Account</a>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>