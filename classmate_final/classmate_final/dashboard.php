<?php
/**
 * ClassMate - Unified Common Dashboard (Team A Academic + Team B Finance & Staff)
 */

require_once __DIR__ . '/config/auth.php';
requireLogin();

$user = currentUser();
$role = currentUserRole();
$pageTitle = 'Common Dashboard';
$activeNav = 'dashboard';
$breadcrumbs = ['Common Dashboard'];

$metrics = [
    'total_students'   => 0,
    'active_students'  => 0,
    'total_courses'    => 0,
    'active_courses'   => 0,
    'total_batches'    => 0,
    'active_batches'   => 0,
    'total_inquiries'  => 0,
    'open_inquiries'   => 0,
    'total_staff'      => 0,
    'active_staff'     => 0,
    'teaching_staff'   => 0,
    'total_collection' => 0.0,
    'receipt_count'    => 0,
    'total_expenses'   => 0.0,
    'expense_count'    => 0,
    'salary_paid'      => 0.0,
    'salary_pending'   => 0.0,
    'pending_fees'     => 0.0,
    'pending_students' => 0,
    'net_balance'      => 0.0,
];

$recentStudents = [];
$recentFees = [];
$recentExpenses = [];
$dbError = '';

try {
    $metrics['total_students']  = (int) $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $metrics['active_students'] = (int) $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'Active'")->fetchColumn();
    $metrics['total_courses']   = (int) $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    $metrics['active_courses']  = (int) $pdo->query("SELECT COUNT(*) FROM courses WHERE status = 'Active'")->fetchColumn();
    $metrics['total_batches']   = (int) $pdo->query("SELECT COUNT(*) FROM batches")->fetchColumn();
    $metrics['active_batches']  = (int) $pdo->query("SELECT COUNT(*) FROM batches WHERE status = 'Active'")->fetchColumn();
    $metrics['total_inquiries'] = (int) $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();
    $metrics['open_inquiries']  = (int) $pdo->query("SELECT COUNT(*) FROM inquiries WHERE inquiry_status IN ('New','Follow-up','Interested')")->fetchColumn();

    $staffRow = $pdo->query(
        "SELECT COUNT(*) AS total_staff,
                SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) AS active_staff,
                SUM(CASE WHEN staff_type = 'Teaching' THEN 1 ELSE 0 END) AS teaching_staff
         FROM staff"
    )->fetch();
    $metrics['total_staff']    = (int) ($staffRow['total_staff'] ?? 0);
    $metrics['active_staff']   = (int) ($staffRow['active_staff'] ?? 0);
    $metrics['teaching_staff'] = (int) ($staffRow['teaching_staff'] ?? 0);

    $colRow = $pdo->query("SELECT COALESCE(SUM(payment_amount), 0) AS total_col, COUNT(*) AS cnt FROM fee_collections")->fetch();
    $metrics['total_collection'] = (float) ($colRow['total_col'] ?? 0);
    $metrics['receipt_count']    = (int) ($colRow['cnt'] ?? 0);

    $expRow = $pdo->query("SELECT COALESCE(SUM(amount), 0) AS total_exp, COUNT(*) AS cnt FROM expenses")->fetch();
    $metrics['total_expenses'] = (float) ($expRow['total_exp'] ?? 0);
    $metrics['expense_count']  = (int) ($expRow['cnt'] ?? 0);

    $salRow = $pdo->query(
        "SELECT COALESCE(SUM(CASE WHEN payment_status = 'Paid' THEN amount ELSE 0 END), 0) AS paid,
                COALESCE(SUM(CASE WHEN payment_status = 'Pending' THEN amount ELSE 0 END), 0) AS pending
         FROM salary_payments"
    )->fetch();
    $metrics['salary_paid']    = (float) ($salRow['paid'] ?? 0);
    $metrics['salary_pending'] = (float) ($salRow['pending'] ?? 0);

    $pendRow = $pdo->query(
        "SELECT COALESCE(SUM(GREATEST(0, COALESCE(fs.total_fees, c.fees, 0) - COALESCE(paid.total_paid, 0))), 0) AS total_pending,
                SUM(CASE WHEN COALESCE(fs.total_fees, c.fees, 0) - COALESCE(paid.total_paid, 0) > 0 THEN 1 ELSE 0 END) AS pending_students
         FROM students s
         INNER JOIN courses c ON s.course_id = c.course_id
         LEFT JOIN (
             SELECT course_id, MAX(fee_structure_id) AS latest_id
             FROM fee_structures
             GROUP BY course_id
         ) fs_latest ON fs_latest.course_id = c.course_id
         LEFT JOIN fee_structures fs ON fs.fee_structure_id = fs_latest.latest_id
         LEFT JOIN (
             SELECT student_id, SUM(payment_amount) AS total_paid
             FROM fee_collections
             GROUP BY student_id
         ) paid ON paid.student_id = s.student_id"
    )->fetch();
    $metrics['pending_fees']     = (float) ($pendRow['total_pending'] ?? 0);
    $metrics['pending_students'] = (int) ($pendRow['pending_students'] ?? 0);
    $metrics['net_balance']      = $metrics['total_collection'] - ($metrics['total_expenses'] + $metrics['salary_paid']);

    $recentStudents = $pdo->query(
        "SELECT s.student_id, s.student_code, s.student_name, c.course_name, b.batch_name, s.admission_date
         FROM students s
         LEFT JOIN courses c ON s.course_id = c.course_id
         LEFT JOIN batches b ON s.batch_id = b.batch_id
         ORDER BY s.student_id DESC
         LIMIT 5"
    )->fetchAll();

    $recentFees = $pdo->query(
        "SELECT fc.receipt_number, fc.payment_amount, fc.payment_date, fc.payment_mode, s.student_name
         FROM fee_collections fc
         INNER JOIN students s ON fc.student_id = s.student_id
         ORDER BY fc.fee_collection_id DESC
         LIMIT 5"
    )->fetchAll();

    $recentExpenses = $pdo->query(
        "SELECT e.expense_id, e.description, e.amount, e.expense_date, ec.category_name
         FROM expenses e
         LEFT JOIN expense_categories ec ON e.expense_category_id = ec.expense_category_id
         ORDER BY e.expense_id DESC
         LIMIT 5"
    )->fetchAll();
} catch (PDOException $e) {
    $dbError = 'Unable to load dashboard metrics: ' . $e->getMessage();
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div>
    <h1>Welcome, <?php echo e($user['full_name'] ?? 'User'); ?></h1>
    <p class="page-subtitle">
      Unified overview across Academic, Finance &amp; Staff operations &bull; Role: <strong><?php echo e($role); ?></strong>
    </p>
  </div>
  <div class="page-actions">
    <?php if (canAccess('admissions', 'manage')): ?>
      <a href="<?php echo e(url('modules/admissions/index.php')); ?>" class="btn btn-primary">+ New Admission</a>
    <?php endif; ?>
    <?php if (canAccess('fee_collection', 'manage')): ?>
      <a href="<?php echo e(url('fee_collection/fee_collection.php')); ?>" class="btn btn-primary">+ Collect Fee</a>
    <?php endif; ?>
    <?php if (canAccess('staff', 'manage')): ?>
      <a href="<?php echo e(url('admin/attendance.php')); ?>" class="btn btn-secondary">Mark Attendance</a>
    <?php endif; ?>
  </div>
</section>

<?php if ($dbError !== ''): ?>
  <div class="alert alert-error"><?php echo e($dbError); ?></div>
<?php endif; ?>

<section class="stats-grid">
  <article class="kpi-card">
    <div class="kpi-label">Total Students</div>
    <div class="kpi-value"><?php echo $metrics['total_students']; ?></div>
    <div class="kpi-meta"><?php echo $metrics['active_students']; ?> Active enrollments</div>
  </article>

  <article class="kpi-card">
    <div class="kpi-label">Total Courses</div>
    <div class="kpi-value"><?php echo $metrics['total_courses']; ?></div>
    <div class="kpi-meta"><?php echo $metrics['active_courses']; ?> Active programs</div>
  </article>

  <article class="kpi-card">
    <div class="kpi-label">Total Batches</div>
    <div class="kpi-value"><?php echo $metrics['total_batches']; ?></div>
    <div class="kpi-meta"><?php echo $metrics['active_batches']; ?> Running batches</div>
  </article>

  <article class="kpi-card accent-amber">
    <div class="kpi-label">Total Inquiries</div>
    <div class="kpi-value"><?php echo $metrics['total_inquiries']; ?></div>
    <div class="kpi-meta"><?php echo $metrics['open_inquiries']; ?> Open follow-up leads</div>
  </article>

  <article class="kpi-card accent-blue">
    <div class="kpi-label">Total Staff</div>
    <div class="kpi-value"><?php echo $metrics['total_staff']; ?></div>
    <div class="kpi-meta"><?php echo $metrics['active_staff']; ?> Active (<?php echo $metrics['teaching_staff']; ?> Teaching)</div>
  </article>

  <?php if (hasRole([1, 4])): ?>
  <article class="kpi-card accent-green">
    <div class="kpi-label">Total Fee Collection</div>
    <div class="kpi-value"><?php echo e(formatCurrency($metrics['total_collection'])); ?></div>
    <div class="kpi-meta"><?php echo $metrics['receipt_count']; ?> Official receipts</div>
  </article>

  <article class="kpi-card accent-amber">
    <div class="kpi-label">Pending Fees</div>
    <div class="kpi-value"><?php echo e(formatCurrency($metrics['pending_fees'])); ?></div>
    <div class="kpi-meta"><?php echo $metrics['pending_students']; ?> Students with balance</div>
  </article>

  <article class="kpi-card">
    <div class="kpi-label">Total Expenses</div>
    <div class="kpi-value"><?php echo e(formatCurrency($metrics['total_expenses'])); ?></div>
    <div class="kpi-meta"><?php echo $metrics['expense_count']; ?> Recorded vouchers</div>
  </article>
  <?php endif; ?>

  <?php if (hasRole([1, 4, 5])): ?>
  <article class="kpi-card accent-blue">
    <div class="kpi-label">Salaries Paid</div>
    <div class="kpi-value"><?php echo e(formatCurrency($metrics['salary_paid'])); ?></div>
    <div class="kpi-meta">
      <?php if (hasRole([1, 4])): ?>
        Net Balance: <strong style="color:<?php echo $metrics['net_balance'] >= 0 ? 'var(--success)' : 'var(--danger)'; ?>;"><?php echo e(formatCurrency($metrics['net_balance'])); ?></strong>
      <?php else: ?>
        Pending Payouts: <?php echo e(formatCurrency($metrics['salary_pending'])); ?>
      <?php endif; ?>
    </div>
  </article>
  <?php endif; ?>
</section>

<section class="card" style="margin-bottom:20px;">
  <div class="card-header">
    <h3>Quick Actions</h3>
    <span class="badge badge-success"><?php echo e($role); ?></span>
  </div>
  <div class="btn-row">
    <?php if (canAccess('courses', 'view')): ?>
      <a href="<?php echo e(url('modules/courses/index.php')); ?>" class="btn btn-secondary">Courses</a>
    <?php endif; ?>
    <?php if (canAccess('inquiries', 'manage')): ?>
      <a href="<?php echo e(url('modules/inquiries/form.php')); ?>" class="btn btn-secondary">+ Add Inquiry</a>
    <?php endif; ?>
    <?php if (canAccess('marks', 'manage')): ?>
      <a href="<?php echo e(url('modules/marks/entry.php')); ?>" class="btn btn-secondary">Marks Entry</a>
    <?php endif; ?>
    <?php if (canAccess('results', 'view')): ?>
      <a href="<?php echo e(url('modules/results/index.php')); ?>" class="btn btn-secondary">Results</a>
    <?php endif; ?>
    <?php if (canAccess('pending_fees', 'view')): ?>
      <a href="<?php echo e(url('fee_collection/pending_fees.php')); ?>" class="btn btn-secondary">Pending Fees</a>
    <?php endif; ?>
    <?php if (canAccess('expenses', 'manage')): ?>
      <a href="<?php echo e(url('expenses/add_expense.php')); ?>" class="btn btn-secondary">+ Add Expense</a>
    <?php endif; ?>
    <?php if (canAccess('staff', 'manage')): ?>
      <a href="<?php echo e(url('admin/staff_list.php')); ?>" class="btn btn-secondary">Staff Directory</a>
      <a href="<?php echo e(url('admin/salary_calculation.php')); ?>" class="btn btn-secondary">Calculate Salary</a>
    <?php elseif (canAccess('staff', 'view')): ?>
      <a href="<?php echo e(url('admin/staff_list.php')); ?>" class="btn btn-secondary">Staff Directory</a>
      <a href="<?php echo e(url('admin/monthly_attendance.php')); ?>" class="btn btn-secondary">Monthly Attendance</a>
    <?php endif; ?>
    <?php if (canAccess('finance_reports', 'view')): ?>
      <a href="<?php echo e(url('admin/profit_loss_report.php')); ?>" class="btn btn-secondary">Profit &amp; Loss</a>
    <?php endif; ?>
  </div>
</section>

<div class="grid-2">
  <?php if (canAccess('students', 'view')): ?>
  <section class="card">
    <div class="card-header">
      <h3>Recent Student Admissions</h3>
      <a href="<?php echo e(url('modules/students/index.php')); ?>" class="btn btn-outline-sm">View All</a>
    </div>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Code</th>
            <th>Student Name</th>
            <th>Course / Batch</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($recentStudents)): ?>
            <?php foreach ($recentStudents as $st): ?>
              <tr>
                <td><strong><?php echo e($st['student_code']); ?></strong></td>
                <td><?php echo e($st['student_name']); ?></td>
                <td><?php echo e(($st['course_name'] ?? '-') . ' • ' . ($st['batch_name'] ?? '-')); ?></td>
                <td><?php echo e($st['admission_date'] ?: '-'); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center">No student admissions found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
  <?php endif; ?>

  <?php if (hasRole([1, 4])): ?>
  <section class="card">
    <div class="card-header">
      <h3>Recent Fee Collections</h3>
      <a href="<?php echo e(url('fee_collection/receipt_list.php')); ?>" class="btn btn-outline-sm">View All</a>
    </div>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Receipt</th>
            <th>Student</th>
            <th>Mode</th>
            <th class="text-right">Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($recentFees)): ?>
            <?php foreach ($recentFees as $rf): ?>
              <tr>
                <td><strong><?php echo e($rf['receipt_number']); ?></strong></td>
                <td><?php echo e($rf['student_name']); ?></td>
                <td><span class="badge badge-info"><?php echo e($rf['payment_mode']); ?></span></td>
                <td class="text-right"><?php echo e(formatCurrency($rf['payment_amount'])); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center">No fee collections recorded.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
