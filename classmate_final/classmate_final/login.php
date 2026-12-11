<?php
/**
 * ClassMate - Unified Authentication Login Screen
 */

require_once __DIR__ . '/config/auth.php';

if (isLoggedIn()) {
    redirectTo('dashboard.php');
}

$flash = getFlash('global');
$errorMsg = '';
$identity = trim((string) ($_POST['identity'] ?? $flash['old']['identity'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Your session form expired. Please try signing in again.';
    } else {
        $password = (string) ($_POST['password'] ?? '');
        $res = attemptLogin($pdo, $identity, $password);
        if ($res['ok']) {
            $intended = $_SESSION['intended_url'] ?? '';
            unset($_SESSION['intended_url']);
            setFlash('success', 'Welcome back, ' . $res['user']['full_name'] . '!');
            if ($intended !== '' && str_starts_with($intended, '/') && !str_contains($intended, '//')) {
                header('Location: ' . $intended);
                exit;
            }
            redirectTo('dashboard.php');
        }
        $errorMsg = $res['error'] ?? 'Unable to sign in.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In - ClassMate Coaching Class Management</title>
  <link rel="icon" type="image/svg+xml" href="<?php echo e(url('assets/img/favicon.svg')); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo e(url('assets/css/style.css')); ?>">
</head>
<body>
<div class="login-shell">
  <main class="login-card">
    <div class="login-logo">
      <img src="<?php echo e(url('assets/img/logo.svg')); ?>" alt="ClassMate Logo">
    </div>

    <div class="login-heading">
      <h1>ClassMate Unified Portal</h1>
      <p>Academic, Finance &amp; Staff Management System</p>
    </div>

    <?php if (!empty($flash['message'])): ?>
      <div class="alert <?php echo $flash['type'] === 'success' ? 'alert-success' : 'alert-warning'; ?>" role="status">
        <?php echo e($flash['message']); ?>
      </div>
    <?php endif; ?>

    <?php if ($errorMsg !== ''): ?>
      <div class="alert alert-error" role="alert">
        <strong>Sign In Failed:</strong> <?php echo e($errorMsg); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(url('login.php')); ?>" novalidate>
      <?php echo csrfField(); ?>

      <div class="form-group" style="margin-bottom:14px;">
        <label for="identity">Username or Email <span class="required">*</span></label>
        <input
          type="text"
          id="identity"
          name="identity"
          value="<?php echo e($identity); ?>"
          placeholder="e.g. admin or admin@gmail.com"
          autocomplete="username"
          required
          autofocus
        >
      </div>

      <div class="form-group" style="margin-bottom:18px;">
        <label for="password">Password <span class="required">*</span></label>
        <div style="position:relative;">
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            autocomplete="current-password"
            required
            style="padding-right:64px;"
          >
          <button
            type="button"
            id="togglePassword"
            style="position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--primary-dark);font-family:inherit;font-size:0.76rem;font-weight:600;cursor:pointer;padding:4px 6px;"
          >Show</button>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;padding:11px 16px;font-size:0.94rem;">
        Sign In to ClassMate
      </button>
    </form>

    <div class="demo-creds-box">
      <div><strong>System Role Accounts (Click to Autofill):</strong></div>
      <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:6px;">
        <button type="button" class="demo-cred-btn" data-user="admin@gmail.com" data-pass="Admin123">Administrator</button>
        <button type="button" class="demo-cred-btn" data-user="academic@classmate.edu" data-pass="Staff@123">Academic Staff</button>
        <button type="button" class="demo-cred-btn" data-user="amit.shah@classmate.edu" data-pass="Teacher@123">Teacher</button>
        <button type="button" class="demo-cred-btn" data-user="accountant@classmate.com" data-pass="Account123">Accountant</button>
        <button type="button" class="demo-cred-btn" data-user="staffmanager@classmate.com" data-pass="Staff123">Staff Manager</button>
        <button type="button" class="demo-cred-btn" data-user="support@classmate.edu" data-pass="Support@123">Support Staff</button>
      </div>
    </div>
  </main>
</div>

<script>
(function () {
  var toggle = document.getElementById('togglePassword');
  var pwInput = document.getElementById('password');
  if (toggle && pwInput) {
    toggle.addEventListener('click', function () {
      var isPw = pwInput.type === 'password';
      pwInput.type = isPw ? 'text' : 'password';
      toggle.textContent = isPw ? 'Hide' : 'Show';
    });
  }
  document.querySelectorAll('.demo-cred-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.getElementById('identity').value = btn.getAttribute('data-user');
      pwInput.value = btn.getAttribute('data-pass');
    });
  });
})();
</script>
</body>
</html>
