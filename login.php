<?php
/* login.php: shows the form AND handles it (the form posts back to this same file) */
require __DIR__ . '/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
  $stmt->execute([trim($_POST['email'] ?? '')]);
  $user = $stmt->fetch();

  if (!$user || !password_verify($_POST['password'] ?? '', $user['password_hash'])) {
    $error = 'Wrong email or password.';
  } elseif (!$user['verified']) {
    $error = 'Please verify your account first.';
  } else {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name']    = $user['name'];
    $_SESSION['role']    = $user['role'];
    header('Location: index.php');
    exit;
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | MARKIT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    /* ============ EASY CONFIG: edit only this block ============ */
    /* FONT: pick a name from fonts.google.com; change it here AND in the <link> above */
    :root {
      --font-main: 'Inter', sans-serif;
      /* PALETTE: change these to re-theme the page (keep the RGB line in sync with the primary hex) */
      --color-primary: #1E6FD9;
      --color-primary-rgb: 30,111,217;
      --color-primary-dark: #0B3C8C;
      --color-bg: #F2F7FF;
      --radius: 12px;
    }
    /* ============================================================ */

    /* Maps the palette onto Bootstrap. No need to edit below. */
    :root { --bs-primary: var(--color-primary); --bs-primary-rgb: var(--color-primary-rgb); --bs-link-color: var(--color-primary); --bs-link-hover-color: var(--color-primary-dark); --bs-body-font-family: var(--font-main); }
    body { background: var(--color-bg); font-family: var(--font-main); }
    .btn-primary { --bs-btn-bg: var(--color-primary); --bs-btn-border-color: var(--color-primary); --bs-btn-hover-bg: var(--color-primary-dark); --bs-btn-hover-border-color: var(--color-primary-dark); --bs-btn-active-bg: var(--color-primary-dark); --bs-btn-active-border-color: var(--color-primary-dark); --bs-btn-border-radius: var(--radius); }
    .auth-card { border: 0; border-radius: 16px; box-shadow: 0 6px 24px rgba(var(--color-primary-rgb), .15); }
    .form-control, .form-select { border-radius: 10px; }
    .form-title { color: var(--color-primary-dark); font-weight: 700; }
  </style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
  <div class="container"><a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php"><img src="logo.png" alt="" height="28">MARKIT</a></div>
</nav>

<main class="container py-5" style="max-width:440px">
  <div class="card auth-card p-4">
    <h1 class="h3 form-title mb-1">Welcome to MARKIT!</h1>
    <p class="text-muted">Your trusted platform for finding reliable phone repair services near you.</p>

    <?php if (isset($_GET['signup'])): ?><div class="alert alert-success">Account created. You can log in now.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form action="login.php" method="post" class="needs-validation" novalidate>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
        <div class="invalid-feedback">Enter a valid email address.</div>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
        <div class="invalid-feedback">Enter your password.</div>
      </div>
      <button class="btn btn-primary w-100" type="submit">Login</button>
    </form>

    <div class="text-center mt-3 small">
      <a href="forgot.html">Forgot password?</a><br>
      <br>
      No account? <a href="signup.php">Sign Up</a>
    </div>
  </div>
</main>

<script>
  document.querySelectorAll('.needs-validation').forEach(f => f.addEventListener('submit', e => {
    if (!f.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
    f.classList.add('was-validated');
  }));
</script>
</body>
</html>
