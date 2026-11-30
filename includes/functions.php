<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function post_string(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}
function post_int(string $key, int $def = 0): int
{
    return isset($_POST[$key]) && is_numeric($_POST[$key]) ? (int)$_POST[$key] : $def;
}
function redirect(string $loc): never { header('Location: ' . $loc); exit; }
function redirect_status(string $loc, string $status): never
{
    $sep = str_contains($loc, '?') ? '&' : '?';
    header('Location: ' . $loc . $sep . 'status=' . rawurlencode($status));
    exit;
}
function format_date(?string $d): string
{
    if (!$d) return 'Not set';
    $ts = strtotime($d);
    return $ts ? date('j M Y', $ts) : 'Invalid';
}
function format_datetime(?string $d): string
{
    if (!$d) return 'Not set';
    $ts = strtotime($d);
    return $ts ? date('j M Y, g:i A', $ts) : 'Invalid';
}
function format_time(?string $t): string
{
    if (!$t) return '';
    $ts = strtotime($t);
    return $ts ? date('g:i A', $ts) : '';
}
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): bool
{
    $t = $_POST['csrf_token'] ?? '';
    return is_string($t) && hash_equals($_SESSION['csrf_token'] ?? '', $t);
}
function log_activity(?int $userId, string $action, string $details = ''): void
{
    global $pdo;
    if (!($pdo instanceof PDO)) return;
    try {
        $pdo->prepare('INSERT INTO activity_log (user_id, action, details, ip_address) VALUES (:u,:a,:d,:ip)')
            ->execute([':u'=>$userId, ':a'=>$action, ':d'=>mb_substr($details,0,500), ':ip'=>$_SERVER['REMOTE_ADDR'] ?? null]);
    } catch (PDOException $e) { error_log('Log failed: ' . $e->getMessage()); }
}
function generate_unique_number(PDO $pdo, string $role): string
{
    $prefix = match ($role) {
        'admin' => 'ADM', 'principal' => 'PRN', 'lecturer' => 'LEC', 'student' => 'STU', default => 'USR'
    };
    $prefix .= '-' . date('Y') . '-';
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role=:r AND unique_number LIKE :p");
    $stmt->execute([':r'=>$role, ':p'=>$prefix . '%']);
    $count = (int)$stmt->fetchColumn() + 1;
    return $prefix . str_pad((string)$count, 4, '0', STR_PAD_LEFT);
}

/**
 * Standard grade computation from a final total out of 100.
 */
function compute_grade(?int $total): array
{
    if ($total === null) return ['grade' => '-', 'remarks' => 'Pending'];
    $t = (int)$total;
    if ($t >= 70) return ['grade' => 'A', 'remarks' => 'Excellent'];
    if ($t >= 60) return ['grade' => 'B', 'remarks' => 'Good'];
    if ($t >= 50) return ['grade' => 'C', 'remarks' => 'Satisfactory'];
    if ($t >= 40) return ['grade' => 'D', 'remarks' => 'Needs Improvement'];
    return ['grade' => 'E', 'remarks' => 'Fail'];
}

/**
 * Compute final total from CAT1 (out of 30), CAT2 (out of 30), MAIN (out of 70).
 * Formula: (CAT1 + CAT2) / 2 + MAIN  -> out of 100
 * Returns null if ALL three marks are missing.
 */
function compute_unit_total(?int $cat1, ?int $cat2, ?int $main): ?int
{
    if ($cat1 === null && $cat2 === null && $main === null) return null;
    $c1 = $cat1 === null ? 0 : max(0, min(30, (int)$cat1));
    $c2 = $cat2 === null ? 0 : max(0, min(30, (int)$cat2));
    $m  = $main === null ? 0 : max(0, min(70, (int)$main));
    $catAvg = ($c1 + $c2) / 2;
    return (int)round($catAvg + $m);
}

/**
 * Returns array with final total, grade and remarks ready to save/display.
 */
function evaluate_unit(?int $cat1, ?int $cat2, ?int $main): array
{
    $total = compute_unit_total($cat1, $cat2, $main);
    $g = compute_grade($total);
    return ['total' => $total, 'grade' => $g['grade'], 'remarks' => $g['remarks']];
}

function upload_dir(string $sub): string
{
    $base = dirname(__DIR__) . '/uploads/' . trim($sub, '/');
    if (!is_dir($base)) @mkdir($base, 0775, true);
    return $base;
}
function can_manage_users(string $role): bool
{
    return in_array($role, ['admin', 'principal'], true);
}

/* Unit lecturer helpers */
function unit_lecturers(PDO $pdo, int $unitId): array
{
    $stmt = $pdo->prepare("SELECT lecturer_id FROM unit_lecturers WHERE unit_id = :id");
    $stmt->execute([':id' => $unitId]);
    return array_map('intval', array_column($stmt->fetchAll(), 'lecturer_id'));
}
function lecturer_can_edit_unit(PDO $pdo, int $lecturerId, int $unitId): bool
{
    $stmt = $pdo->prepare("SELECT 1 FROM unit_lecturers WHERE unit_id = :u AND lecturer_id = :l LIMIT 1");
    $stmt->execute([':u' => $unitId, ':l' => $lecturerId]);
    return (bool)$stmt->fetch();
}
function units_for_lecturer(PDO $pdo, int $lecturerId): array
{
    $stmt = $pdo->prepare("
        SELECT u.id, u.unit_code, u.unit_title, u.credit_hours, c.title AS course_title, c.course_code, c.id AS course_id
        FROM course_units u
        JOIN courses c ON c.id = u.course_id
        JOIN unit_lecturers ul ON ul.unit_id = u.id
        WHERE ul.lecturer_id = :lid AND u.is_active = 1
        ORDER BY c.title, u.unit_code
    ");
    $stmt->execute([':lid' => $lecturerId]);
    return $stmt->fetchAll();
}
function recompute_result(PDO $pdo, int $resultId): void
{
    $stmt = $pdo->prepare("SELECT cat1, cat2, main_exam FROM unit_results WHERE id = :id");
    $stmt->execute([':id' => $resultId]);
    $r = $stmt->fetch();
    if (!$r) return;
    $eval = evaluate_unit(
        $r['cat1'] !== null ? (int)$r['cat1'] : null,
        $r['cat2'] !== null ? (int)$r['cat2'] : null,
        $r['main_exam'] !== null ? (int)$r['main_exam'] : null
    );
    $pdo->prepare("UPDATE unit_results SET grade = :g, remarks = :rm WHERE id = :id")
        ->execute([':g' => $eval['grade'], ':rm' => $eval['remarks'], ':id' => $resultId]);
}
function audit_marks(PDO $pdo, ?int $resultId, int $studentId, int $unitId, ?int $oc1, ?int $nc1, ?int $oc2, ?int $nc2, ?int $om, ?int $nm, int $byId, string $reason = ''): void
{
    try {
        $pdo->prepare("INSERT INTO marks_audit (unit_result_id, student_id, unit_id, old_cat1, new_cat1, old_cat2, new_cat2, old_main, new_main, changed_by, reason)
                       VALUES (:rid,:sid,:uid,:oc1,:nc1,:oc2,:nc2,:om,:nm,:by,:rz)")
            ->execute([
                ':rid'=>$resultId, ':sid'=>$studentId, ':uid'=>$unitId,
                ':oc1'=>$oc1, ':nc1'=>$nc1, ':oc2'=>$oc2, ':nc2'=>$nc2, ':om'=>$om, ':nm'=>$nm,
                ':by'=>$byId, ':rz'=>mb_substr($reason, 0, 255),
            ]);
    } catch (PDOException $e) { error_log('Audit failed: ' . $e->getMessage()); }
}