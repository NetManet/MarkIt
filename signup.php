<?php
/* signup.php: shows the form AND saves the new account */
require __DIR__ . '/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');       $age = (int)($_POST['age'] ?? 0);
  $address = trim($_POST['address'] ?? ''); $email = trim($_POST['email'] ?? '');
  $contact = trim($_POST['contact'] ?? ''); $pass = $_POST['password'] ?? '';

  // the browser already checks these; this is the safety net on the server
  if ($name === '' || $address === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Please fill in all fields with valid details.';
  } elseif ($age < 18) {
    $error = 'You must be 18 or older.';
  } elseif (!preg_match('/^09\d{9}$/', $contact)) {
    $error = 'Contact number must be 11 digits starting with 09.';
  } elseif (strlen($pass) < 8 || $pass !== ($_POST['confirm_password'] ?? '')) {
    $error = 'Password must be 8+ characters and match the confirmation.';
  } else {
    $exists = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $exists->execute([$email]);
    if ($exists->fetch()) {
      $error = 'That email is already registered.';
    } else {
      $pdo->prepare('INSERT INTO users (name, age, address, email, contact, password_hash, verified) VALUES (?,?,?,?,?,?,?)')
          ->execute([$name, $age, $address, $email, $contact, password_hash($pass, PASSWORD_DEFAULT), (defined('AUTO_VERIFY') && constant('AUTO_VERIFY')) ? 1 : 0]);
      header('Location: login.php?signup=1');
      exit;
    }
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign Up | MARKIT</title>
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

<main class="container py-5" style="max-width:620px">
  <div class="card auth-card p-4">
    <h1 class="h3 form-title mb-1">Create account</h1>
    <p class="text-muted">Join MARKIT in a minute.</p>

    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form action="signup.php" method="post" class="needs-validation" novalidate>
      <div class="row g-3">
        <div class="col-md-8">
          <label for="name" class="form-label">Full name</label>
          <input type="text" class="form-control" id="name" name="name" maxlength="80" value="<?= e($_POST['name'] ?? '') ?>" required>
          <div class="invalid-feedback">Please enter your name.</div>
        </div>
        <div class="col-md-4">
          <label for="age" class="form-label">Age</label>
          <input type="number" class="form-control" id="age" name="age" min="18" max="100" value="<?= e($_POST['age'] ?? '') ?>" required>
          <div class="invalid-feedback">Must be 18 or older.</div>
        </div>
        <div class="col-12">
          <label for="address" class="form-label">Address</label>
          <input type="text" class="form-control" id="address" name="address" maxlength="200" placeholder="Street, Barangay, City" value="<?= e($_POST['address'] ?? '') ?>" required>
          <div class="invalid-feedback">Please enter your address.</div>
        </div>
        <div class="col-md-6">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
          <div class="invalid-feedback">Enter a valid email address.</div>
        </div>
        <div class="col-md-6">
          <label for="contact" class="form-label">Contact number</label>
          <input type="tel" class="form-control" id="contact" name="contact" pattern="09[0-9]{9}" placeholder="09XXXXXXXXX" value="<?= e($_POST['contact'] ?? '') ?>" required>
          <div class="invalid-feedback">Use 11 digits starting with 09.</div>
        </div>
        <div class="col-md-6">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" minlength="8" required>
          <div class="invalid-feedback">At least 8 characters.</div>
        </div>
        <div class="col-md-6">
          <label for="confirm_password" class="form-label">Confirm password</label>
          <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
          <div class="invalid-feedback">Passwords do not match.</div>
        </div>
      </div>
      <button class="btn btn-primary w-100 mt-4" type="submit">Sign Up</button>
    </form>

    <div class="text-center mt-3 small">Already have an account? <a href="login.php">Login</a></div>
    <div class="text-center mt-1 small">Want to register your shop? <a href="register.php">Register here</a></div>
  </div>
</main>

<script>
  const p = document.getElementById('password'), c = document.getElementById('confirm_password');
  const check = () => c.setCustomValidity(c.value === p.value ? '' : 'Passwords do not match');
  p.addEventListener('input', check); c.addEventListener('input', check);

  document.querySelectorAll('.needs-validation').forEach(f => f.addEventListener('submit', e => {
    check();
    if (!f.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
    f.classList.add('was-validated');
  }));
</script>
</body>
</html>
