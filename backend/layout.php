<?php
/* backend/layout.php: the blue "auth card" page frame (same look as login.php), used by forgot.php and reset.php */
function auth_top(string $title, string $maxWidth = '440px'): void { ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | MARKIT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root { --font-main: 'Inter', sans-serif; --color-primary: #1E6FD9; --color-primary-rgb: 30,111,217; --color-primary-dark: #0B3C8C; --color-bg: #F2F7FF; --radius: 12px; }
    :root { --bs-primary: var(--color-primary); --bs-primary-rgb: var(--color-primary-rgb); --bs-link-color: var(--color-primary); --bs-link-hover-color: var(--color-primary-dark); --bs-body-font-family: var(--font-main); }
    body { background: var(--color-bg); font-family: var(--font-main); }
    .btn-primary { --bs-btn-bg: var(--color-primary); --bs-btn-border-color: var(--color-primary); --bs-btn-hover-bg: var(--color-primary-dark); --bs-btn-hover-border-color: var(--color-primary-dark); --bs-btn-active-bg: var(--color-primary-dark); --bs-btn-active-border-color: var(--color-primary-dark); --bs-btn-border-radius: var(--radius); }
    .auth-card { border: 0; border-radius: 16px; box-shadow: 0 6px 24px rgba(var(--color-primary-rgb), .15); }
    .form-control { border-radius: 10px; }
    .form-title { color: var(--color-primary-dark); font-weight: 700; }
  </style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
  <div class="container"><a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php"><img src="photo/logo.png" alt="" height="28">MARKIT</a></div>
</nav>
<main class="container py-5" style="max-width:<?= e($maxWidth) ?>">
  <div class="card auth-card p-4">
<?php }

function auth_bottom(): void { ?>
  </div>
</main>
</body>
</html>
<?php }
