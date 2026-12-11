<?php
/**
 * ClassMate - Unified Authentication, Session Security & Granular Role-Based Access Control
 * Supports all 6 database roles across Academic (Team A) and Finance/Staff (Team B) modules
 * with 6 granular actions: view, add, edit, delete, print, export.
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/validation.php';

if (!defined('CLASSMATE_SESSION_TIMEOUT')) {
    define('CLASSMATE_SESSION_TIMEOUT', 1800);
}

$roles = [
    1 => 'Administrator',
    2 => 'Academic Staff',
    3 => 'Teacher',
    4 => 'Accountant',
    5 => 'Staff Manager',
    6 => 'Support Staff',
];

function enforceSessionTimeout(): void
{
    if (PHP_SAPI === 'cli') {
        return;
    }
    $hasAuth = !empty($_SESSION['auth_user']['id']) || !empty($_SESSION['user_id']);
    if (!$hasAuth) {
        return;
    }
    $now = time();
    $last = (int) ($_SESSION['last_activity'] ?? $now);
    if (($now - $last) > CLASSMATE_SESSION_TIMEOUT) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();
        session_regenerate_id(true);
        setFlash('warning', 'Your session timed out due to inactivity. Please sign in again.');
        return;
    }
    $_SESSION['last_activity'] = $now;
}

enforceSessionTimeout();

function currentUser(): ?array
{
    return $_SESSION['auth_user'] ?? null;
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['auth_user']['id']) && !empty($_SESSION['user_id']);
}

function currentUserRole(): string
{
    return (string) ($_SESSION['auth_user']['role'] ?? $_SESSION['role_name'] ?? '');
}

function currentUserRoleId(): int
{
    return (int) ($_SESSION['role_id'] ?? $_SESSION['auth_user']['role_id'] ?? 0);
}

function currentUserStaffId(): int
{
    return (int) ($_SESSION['staff_id'] ?? $_SESSION['auth_user']['staff_id'] ?? 0);
}

function currentTeacherCode(): string
{
    return (string) ($_SESSION['auth_user']['teacher_code'] ?? '');
}

/**
 * Returns the complete granular permission matrix per role ID.
 * Actions: view, add, edit, delete, print, export
 */
function getRolePermissionsMatrix(): array
{
    $full = ['view', 'add', 'edit', 'delete', 'print', 'export'];

    return [
        // Role 1: Administrator - Full access across all Team A & Team B modules
        1 => ['*' => $full],

        // Role 2: Academic Staff - Full Team A Academic access
        2 => [
            'dashboard'  => ['view'],
            'courses'    => $full,
            'batches'    => $full,
            'inquiries'  => $full,
            'followups'  => $full,
            'admissions' => $full,
            'students'   => $full,
            'teachers'   => $full,
            'tests'      => $full,
            'marks'      => $full,
            'results'    => $full,
            'reports'    => $full,
        ],

        // Role 3: Teacher - Assigned batches view, marks entry/edit (no delete), printable results & academic reports
        3 => [
            'dashboard' => ['view'],
            'courses'   => ['view'],
            'batches'   => ['view'],
            'students'  => ['view'],
            'teachers'  => ['view'],
            'tests'     => ['view'],
            'marks'     => ['view', 'add', 'edit'],
            'results'   => ['view', 'print'],
            'reports'   => ['view', 'export'],
        ],

        // Role 4: Accountant - Fees, Receipts, Dues, Expenses, Salary Payments, Financial & Salary Reports + read-only Students/Courses
        4 => [
            'dashboard'             => ['view'],
            'students'              => ['view'],
            'courses'               => ['view'],
            'fee_structures'        => ['view', 'add', 'edit'],
            'installments'          => ['view', 'add', 'delete'],
            'fee_collection'        => ['view', 'add'],
            'receipts'              => ['view', 'print', 'export'],
            'pending_fees'          => ['view', 'print', 'export'],
            'dues_followup'         => ['view', 'add', 'edit'],
            'expense_categories'    => ['view', 'add', 'edit', 'delete'],
            'expenses'              => ['view', 'add', 'edit', 'delete', 'print', 'export'],
            'salary_payment_record' => ['view', 'add', 'edit'],
            'salary_report'         => ['view', 'print', 'export'],
            'finance_reports'       => ['view', 'print', 'export'],
        ],

        // Role 5: Staff Manager - Staff, Designations, Attendance, Salary Setup/Deduction/Calc/Slip/Payment/Report + read-only Teachers
        5 => [
            'dashboard'             => ['view'],
            'teachers'              => ['view'],
            'staff'                 => ['view', 'add', 'edit', 'print', 'export'],
            'designations'          => ['view', 'add', 'delete'],
            'attendance'            => ['view', 'add', 'print', 'export'],
            'salary_setup'          => ['view', 'add', 'edit'],
            'salary_deduction'      => ['view', 'add'],
            'salary_calculation'    => ['view', 'add'],
            'salary_slip'           => ['view', 'print'],
            'salary_payment_record' => ['view', 'add', 'edit'],
            'salary_report'         => ['view', 'print', 'export'],
        ],

        // Role 6: Support Staff - Dashboard, read-only Staff Directory, own Attendance view only (no export/add/edit/delete)
        6 => [
            'dashboard'  => ['view'],
            'staff'      => ['view'],
            'attendance' => ['view'],
        ],
    ];
}

/**
 * Checks whether the current logged-in user can perform $action on $module.
 * Backward-compatible: 'manage' succeeds if user has 'add', 'edit', or 'delete' permission.
 */
function canAccess(string $module, string $action = 'view'): bool
{
    if (!isLoggedIn()) {
        return false;
    }

    $roleId = currentUserRoleId();
    $matrix = getRolePermissionsMatrix();

    if (!isset($matrix[$roleId])) {
        return false;
    }

    $rolePerms = $matrix[$roleId];
    if (isset($rolePerms['*'])) {
        $allowed = $rolePerms['*'];
    } elseif (isset($rolePerms[$module])) {
        $allowed = $rolePerms[$module];
    } else {
        return false;
    }

    if ($action === 'manage') {
        return !empty(array_intersect(['add', 'edit', 'delete'], $allowed));
    }

    return in_array($action, $allowed, true);
}

function hasRole(array $allowedRoles): bool
{
    if (!isLoggedIn()) {
        return false;
    }
    return in_array(currentUserRoleId(), $allowedRoles, true);
}

/**
 * Returns batch codes assigned to the currently logged-in Teacher (role_id = 3).
 */
function getAssignedBatchCodes(PDO $pdo): array
{
    if (currentUserRoleId() !== 3) {
        return [];
    }
    $staffId = currentUserStaffId();
    $tCode = currentTeacherCode();

    $stmt = $pdo->prepare(
        "SELECT DISTINCT batch_code
         FROM teacher_batch_assignments
         WHERE status = 'Active'
           AND (teacher_staff_id = ? OR (? <> '' AND teacher_code = ?))"
    );
    $stmt->execute([$staffId, $tCode, $tCode]);
    return array_values(array_filter($stmt->fetchAll(PDO::FETCH_COLUMN)));
}

function canAccessTeacherBatch(PDO $pdo, ?string $batchCode): bool
{
    if (currentUserRoleId() !== 3) {
        return true;
    }
    if ($batchCode === null || $batchCode === '') {
        return false;
    }
    return in_array($batchCode, getAssignedBatchCodes($pdo), true);
}

function requireTeacherBatchAccess(PDO $pdo, ?string $batchCode): void
{
    if (!canAccessTeacherBatch($pdo, $batchCode)) {
        renderForbiddenPage(
            'batches',
            'Teachers can only access records belonging to their assigned batches.'
        );
    }
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        $target = $_SERVER['REQUEST_URI'] ?? '';
        if ($target !== '' && !str_contains($target, 'login.php') && !str_contains($target, 'logout.php')) {
            $_SESSION['intended_url'] = $target;
        }
        setFlash('warning', 'Please sign in to access ClassMate.');
        redirectTo('login.php');
    }
}

function checkLogin(): void
{
    requireLogin();
}

function renderForbiddenPage(string $module, string $detail = ''): void
{
    http_response_code(403);
    $pageTitle = 'Access Restricted';
    $activeNav = $module;
    $activePage = $module;
    $breadcrumbs = ['Access Restricted'];
    require __DIR__ . '/../includes/header.php';
    echo '<section class="card" style="max-width:620px;margin:24px auto;text-align:center;padding:36px 24px;">';
    echo '<div class="empty-icon" style="margin:0 auto 14px;background:#FEE2E2;color:#DC2626;">';
    echo '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>';
    echo '</div>';
    echo '<h2 class="card-title" style="margin-bottom:8px;">Access Restricted for ' . e(currentUserRole()) . '</h2>';
    echo '<p style="color:var(--muted);margin-bottom:20px;">' . e($detail !== '' ? $detail : 'Your current role does not have permission to access this module.') . '</p>';
    echo '<a href="' . e(url('dashboard.php')) . '" class="btn btn-primary">Return to Dashboard</a>';
    echo '</section>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}

function requireAccess(string $module, string $action = 'view'): void
{
    requireLogin();
    if (!canAccess($module, $action)) {
        renderForbiddenPage(
            $module,
            'Your current role (' . currentUserRole() . ') does not have permission to ' . $action . ' in the ' . ucfirst(str_replace('_', ' ', $module)) . ' module.'
        );
    }
}

function checkRole(array $allowedRoles): void
{
    requireLogin();
    if (!in_array(currentUserRoleId(), $allowedRoles, true)) {
        renderForbiddenPage(
            'restricted',
            'Your current role (' . currentUserRole() . ') does not have permission to access this module.'
        );
    }
}

function attemptLogin(PDO $pdo, string $identity, string $password): array
{
    $identity = trim($identity);
    if ($identity === '' || $password === '') {
        return ['ok' => false, 'error' => 'Username/Email and Password are required.'];
    }

    $stmt = $pdo->prepare(
        "SELECT u.user_id, u.role_id, u.staff_id, u.username, u.email, u.full_name,
                u.teacher_code, u.password_hash, u.is_active, r.role_name
         FROM users u
         INNER JOIN roles r ON u.role_id = r.role_id
         WHERE (u.username = ? OR u.email = ?)
         LIMIT 1"
    );
    $stmt->execute([$identity, $identity]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return ['ok' => false, 'error' => 'Invalid username/email or password.'];
    }

    if ((int) $user['is_active'] !== 1) {
        return ['ok' => false, 'error' => 'This user account is currently inactive. Contact your Administrator.'];
    }

    session_regenerate_id(true);
    $_SESSION['last_activity'] = time();

    $_SESSION['auth_user'] = [
        'id'           => (int) $user['user_id'],
        'role_id'      => (int) $user['role_id'],
        'staff_id'     => $user['staff_id'] !== null ? (int) $user['staff_id'] : null,
        'username'     => $user['username'],
        'email'        => $user['email'],
        'full_name'    => $user['full_name'] ?: $user['username'],
        'role'         => $user['role_name'],
        'teacher_code' => $user['teacher_code'],
    ];
    $_SESSION['user_id']   = (int) $user['user_id'];
    $_SESSION['role_id']   = (int) $user['role_id'];
    $_SESSION['staff_id']  = $user['staff_id'] !== null ? (int) $user['staff_id'] : null;
    $_SESSION['role_name'] = $user['role_name'];
    $_SESSION['username']  = $user['full_name'] ?: $user['username'];

    unset($_SESSION['csrf_token']);
    csrfToken();

    try {
        $upd = $pdo->prepare("UPDATE users SET last_login_at = NOW() WHERE user_id = ?");
        $upd->execute([$user['user_id']]);
    } catch (PDOException $ignore) {
    }

    return ['ok' => true, 'user' => $_SESSION['auth_user']];
}
