<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_principal();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(base_url('principal/enrollments.php'));
if (!verify_csrf()) redirect_status(base_url('principal/enrollments.php'), 'invalid');

$userId   = post_int('user_id');
$courseId = post_int('course_id');
$dateRaw  = post_string('enrollment_date');

if ($userId <= 0 || $courseId <= 0) {
    redirect_status(base_url('principal/enrollments.php'), 'invalid');
}

$chkUser = $pdo->prepare("SELECT id FROM users WHERE id=:id AND role='student' AND status='active'");
$chkUser->execute([':id'=>$userId]);
if (!$chkUser->fetch()) {
    redirect_status(base_url('principal/enrollments.php'), 'invalid');
}

$chkCourse = $pdo->prepare("SELECT id FROM courses WHERE id=:id AND is_active=1");
$chkCourse->execute([':id'=>$courseId]);
if (!$chkCourse->fetch()) {
    redirect_status(base_url('principal/enrollments.php'), 'invalid');
}

$enrollmentDate = null;
if ($dateRaw !== '') {
    $d = DateTime::createFromFormat('!Y-m-d', $dateRaw);
    if ($d && $d->format('Y-m-d') === $dateRaw) {
        $enrollmentDate = $dateRaw;
    }
}

$dup = $pdo->prepare("SELECT id FROM enrollments WHERE user_id=:u AND course_id=:c");
$dup->execute([':u'=>$userId, ':c'=>$courseId]);
if ($dup->fetch()) {
    redirect_status(base_url('principal/enrollments.php'), 'exists');
}

try {
    $pdo->prepare("INSERT INTO enrollments (user_id, course_id, enrollment_date, status, reviewed_by, reviewed_at)
                   VALUES (:u, :c, COALESCE(:d, CURRENT_DATE), 'approved', :rb, NOW())")
        ->execute([
            ':u'  => $userId,
            ':c'  => $courseId,
            ':d'  => $enrollmentDate,
            ':rb' => current_user()['id'],
        ]);
    log_activity(current_user()['id'], 'enroll_create', "Principal enrolled student $userId in course $courseId");
    redirect_status(base_url('principal/enrollments.php'), 'created');
} catch (PDOException $e) {
    error_log('Enroll failed: ' . $e->getMessage());
    redirect_status(base_url('principal/enrollments.php'), 'invalid');
}