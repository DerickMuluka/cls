<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(base_url('student/exams.php'));
$attemptId = post_int('attempt_id');
$ck = $pdo->prepare("SELECT * FROM exam_attempts WHERE id=:a AND user_id=:u AND status='in_progress'");
$ck->execute([':a'=>$attemptId, ':u'=>current_user()['id']]); $a = $ck->fetch();
if (!$a) redirect(base_url('student/exams.php'));

// Persist any posted answers
if (!empty($_POST['q']) && is_array($_POST['q'])) {
    foreach ($_POST['q'] as $qid => $ans) {
        if (!in_array($ans, ['A','B','C','D'], true)) continue;
        $exists = $pdo->prepare("SELECT id FROM exam_answers WHERE attempt_id=:a AND question_id=:q");
        $exists->execute([':a'=>$attemptId, ':q'=>(int)$qid]);
        if ($row = $exists->fetch()) {
            $pdo->prepare("UPDATE exam_answers SET answer=:x WHERE id=:id")->execute([':x'=>$ans, ':id'=>$row['id']]);
        } else {
            $pdo->prepare("INSERT INTO exam_answers (attempt_id, question_id, answer) VALUES (:a,:q,:x)")
                ->execute([':a'=>$attemptId, ':q'=>(int)$qid, ':x'=>$ans]);
        }
    }
}

// Score the attempt
$qStmt = $pdo->prepare("SELECT id, correct_option, marks FROM exam_questions WHERE exam_id=:e");
$qStmt->execute([':e'=>$a['exam_id']]);
$aStmt = $pdo->prepare("SELECT question_id, answer FROM exam_answers WHERE attempt_id=:a");
$aStmt->execute([':a'=>$attemptId]);
$ansMap = [];
foreach ($aStmt->fetchAll() as $r) { $ansMap[(int)$r['question_id']] = $r['answer']; }
$rawScore = 0;
foreach ($qStmt->fetchAll() as $q) {
    if (($ansMap[(int)$q['id']] ?? '') === $q['correct_option']) $rawScore += (int)$q['marks'];
}

$status = post_string('auto_submitted') === '1' ? 'auto_submitted' : 'submitted';
$pdo->prepare("UPDATE exam_attempts SET finished_at=NOW(), score=:s, status=:st WHERE id=:id")
    ->execute([':s'=>$rawScore, ':st'=>$status, ':id'=>$attemptId]);

// Store to unit_results, scaled appropriately
$examRow = $pdo->prepare("SELECT exam_type, unit_id, total_marks FROM exams WHERE id=:e");
$examRow->execute([':e'=>$a['exam_id']]);
$ex = $examRow->fetch();
if ($ex && in_array($ex['exam_type'], ['CAT1','CAT2','MAIN'], true) && (int)$ex['total_marks'] > 0) {
    $maxOutOf = match ($ex['exam_type']) {
        'CAT1' => 30,
        'CAT2' => 30,
        'MAIN' => 70,
    };
    $scaled = (int)round(($rawScore / (int)$ex['total_marks']) * $maxOutOf);
    $col = $ex['exam_type'] === 'CAT1' ? 'cat1' : ($ex['exam_type'] === 'CAT2' ? 'cat2' : 'main_exam');

    $exists = $pdo->prepare("SELECT * FROM unit_results WHERE user_id=:u AND unit_id=:ui");
    $exists->execute([':u'=>current_user()['id'], ':ui'=>$ex['unit_id']]);
    $existing = $exists->fetch();

    if ($existing) {
        $pdo->prepare("UPDATE unit_results SET $col = :v WHERE id=:id")->execute([':v'=>$scaled, ':id'=>$existing['id']]);
        recompute_result($pdo, (int)$existing['id']);
    } else {
        $pdo->prepare("INSERT INTO unit_results (user_id, unit_id, $col) VALUES (:u,:ui,:v)")
            ->execute([':u'=>current_user()['id'], ':ui'=>$ex['unit_id'], ':v'=>$scaled]);
        $newId = (int)$pdo->lastInsertId();
        recompute_result($pdo, $newId);
    }
}

redirect_status(base_url('student/exams.php'), 'submitted');