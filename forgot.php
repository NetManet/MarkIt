<?php
/* forgot.php: asks for the email and makes a reset link (replaces forgot.html) */
require __DIR__ . '/backend/auth.php';
require __DIR__ . '/backend/layout.php';

$sent = false; $link = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $token = request_password_reset($pdo, $_POST['email'] ?? '');
  $sent = true;
  if ($token) {
    $link = 'http://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/reset.php?token=' . $token;
    if (!SHOW_RESET_LINK) { @mail(trim($_POST['email']), 'MARKIT password reset', "Reset your password (valid for 1 hour):\n$link"); $link = ''; }
  }
}
auth_top('Forgot password'); ?>
    <h1 class="h3 form-title mb-1">Forgot password?</h1>
    <p class="text-muted">Enter your email and we will send you a link to reset it.</p>

    <?php if ($sent): ?>
      <div class="alert alert-success">If that email is registered, a reset link has been sent. It is valid for 1 hour.</div>
      <?php if ($link): ?><div class="alert alert-warning small">Demo mode (no mail server): <a href="<?= e($link) ?>">open your reset link</a></div><?php endif; ?>
    <?php endif; ?>

    <form action="forgot.php" method="post">
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>
      <button class="btn btn-primary w-100" type="submit">Send reset link</button>
    </form>
    <div class="text-center mt-3 small"><a href="login.php">Back to login</a></div>
<?php auth_bottom();
