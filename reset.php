<?php
/* reset.php?token=... : choose a new password */
require __DIR__ . '/backend/auth.php';
require __DIR__ . '/backend/layout.php';

$token = $_GET['token'] ?? $_POST['token'] ?? '';
$error = ''; $done = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $error = reset_password($pdo, $token, $_POST['password'] ?? '', $_POST['confirm_password'] ?? '');
  $done = ($error === '');
}
auth_top('Reset password'); ?>
    <h1 class="h3 form-title mb-3">Reset password</h1>
    <?php if ($done): ?>
      <div class="alert alert-success">Your password was changed.</div>
      <a href="login.php" class="btn btn-primary w-100">Login</a>
    <?php else: ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <form action="reset.php" method="post">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <div class="mb-3">
          <label for="password" class="form-label">New password</label>
          <input type="password" class="form-control" id="password" name="password" minlength="8" required>
        </div>
        <div class="mb-3">
          <label for="confirm_password" class="form-label">Confirm password</label>
          <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
        </div>
        <button class="btn btn-primary w-100" type="submit">Change password</button>
      </form>
    <?php endif; ?>
<?php auth_bottom();
