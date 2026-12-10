<?php
/* admin.php: the MARKIT team approves or rejects submitted shops. Admin accounts only. */
require __DIR__ . '/backend/db.php';
require __DIR__ . '/backend/admin.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  set_shop_status($pdo, (int)($_POST['id'] ?? 0), $_POST['action'] ?? '');
  header('Location: admin.php'); exit;
}
$rows = admin_shops($pdo);
$badge = ['pending' => 'text-bg-warning', 'approved' => 'text-bg-success', 'rejected' => 'text-bg-secondary'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | MARKIT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root { --font-main: 'Inter', sans-serif; --color-navbar: #1E6FD9; --color-title: #42516E; --color-secondary: #FFD529; --color-secondary-dark: #E6BC00; --color-bg: #EEF1F7; --radius: 16px; }
    body { font-family: var(--font-main); background: var(--color-bg); color: #2B3448; }
    .mk-nav { background: var(--color-navbar); padding: .75rem 0; }
    .mk-brand { color: #fff !important; font-weight: 800; letter-spacing: 1.5px; }
    .mk-brand .mk-brand-highlight { color: var(--color-secondary);}
    .mk-btn { --bs-btn-color: var(--color-navbar); --bs-btn-bg: var(--color-secondary); --bs-btn-border-color: var(--color-secondary); --bs-btn-hover-color: var(--color-navbar); --bs-btn-hover-bg: var(--color-secondary-dark); --bs-btn-hover-border-color: var(--color-secondary-dark); --bs-btn-font-weight: 700; --bs-btn-border-radius: 12px; }
    .mk-btn-outline {
    --bs-btn-color: var(--color-navbar);
    --bs-btn-border-color: var(--color-title);
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: var(--color-navbar);
    --bs-btn-hover-border-color: var(--color-navbar);
    --bs-btn-font-weight: 600;
    --bs-btn-border-radius: 12px;
}
    .mk-panel { background: #fff; border-radius: var(--radius); box-shadow: 0 4px 18px rgba(8,16,46,.08); padding: 1.5rem; }
    .mk-title { color: var(--color-title); font-weight: 800; }
  </style>
</head>
<body>
<nav class="navbar mk-nav">
  <div class="container-fluid px-4">
    <a class="navbar-brand mk-brand d-flex align-items-center gap-2" href="index.php">
  <img src="photo/logo.png" alt="" height="32">
  <span>MARK<span class="mk-brand-highlight">IT</span></span>
</a>
    <a href="backend/logout.php" class="btn btn-sm btn-outline-light">Logout</a>
  </div>
</nav>

<main class="container-fluid px-4 py-4">
  <a href="index.php" class="btn btn-sm mk-btn-outline mb-3">← Back</a>
  <div class="mk-panel">
    <h1 class="h4 mk-title mb-3">Shop submissions</h1>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Shop</th><th>Owner</th><th>Details</th><th>Documents</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><b><?= e($r['name']) ?></b><div class="small text-muted">#<?= (int)$r['id'] ?></div></td>
            <td><?= $r['owner_name'] ? e($r['owner_name']) . '<div class="small text-muted">' . e($r['owner_email']) . '</div>' : '<span class="text-muted">MARKIT</span>' ?></td>
            <td class="small">
              <?= e($r['address'] ?: '') ?> <?= $r['barangay'] ? '(' . e($r['barangay']) . ')' : '' ?><br>
              <?= e($r['contact'] ?: 'no contact') ?><br>
              <?= e($r['services'] ?: 'no services listed') ?>
            </td>
            <td class="small">
              <?php if ($r['permit_file']): ?><a href="backend/document.php?shop=<?= (int)$r['id'] ?>&amp;type=permit" target="_blank">Mayor's permit</a><br><?php endif; ?>
              <?php if ($r['clearance_file']): ?><a href="backend/document.php?shop=<?= (int)$r['id'] ?>&amp;type=clearance" target="_blank">Barangay clearance</a><?php endif; ?>
              <?php if (!$r['permit_file'] && !$r['clearance_file']): ?><span class="text-muted">none</span><?php endif; ?>
            </td>
            <td><span class="badge <?= $badge[$r['status']] ?>"><?= e($r['status']) ?></span></td>
            <td class="text-end">
              <form method="post" class="d-inline-flex gap-1">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <?php if ($r['status'] !== 'approved'): ?><button name="action" value="approve" class="btn btn-sm mk-btn">Approve</button><?php endif; ?>
                <?php if ($r['status'] !== 'rejected'): ?><button name="action" value="reject" class="btn btn-sm mk-btn-outline">Reject</button><?php endif; ?>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</body>
</html>
