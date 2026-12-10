<?php
/* register.php: shop registration. No validation (on purpose); the shop is saved as "pending" for the MARKIT team to approve.
   You must be logged in, because the shop belongs to your account. */
require __DIR__ . '/db.php';
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }

/* saves an uploaded file into /photo and returns its new name (or null if nothing was uploaded) */
function save_upload($field) {
  if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
  $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'])) return null;   // keeps scripts (.php) out
  if (!is_dir(__DIR__ . '/photo')) mkdir(__DIR__ . '/photo', 0755, true);
  $new = bin2hex(random_bytes(8)) . '.' . $ext;
  move_uploaded_file($_FILES[$field]['tmp_name'], __DIR__ . '/photo/' . $new);
  return 'photo/'.$new;
}

$done = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pdo->prepare('INSERT INTO shops (owner_id, name, address, services, contact, open_time, close_time, schedule, pictures, permit_file, clearance_file)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?)')
      ->execute([
        $_SESSION['user_id'],
        trim($_POST['shop_name'] ?? ''),
        trim($_POST['shop_address'] ?? ''),
        implode(', ', array_filter(array_merge($_POST['services'] ?? [], [trim($_POST['services_other'] ?? '')]))),
        trim($_POST['contact'] ?? ''),
        ($_POST['open_time'] ?? '') ?: null,
        ($_POST['close_time'] ?? '') ?: null,
        implode(',', $_POST['schedule'] ?? []),
        save_upload('picture'), save_upload('permit'), save_upload('clearance'),
      ]);
  $pdo->prepare("UPDATE users SET role = 'BUSINESS' WHERE id = ?")->execute([$_SESSION['user_id']]);
  $_SESSION['role'] = 'BUSINESS';
  $done = true;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register Shop | MARKIT</title>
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

<main class="container py-5" style="max-width:700px">
  <div class="card auth-card p-4">
    <h1 class="h3 form-title mb-1">Register your shop</h1>

    <?php if ($done): ?>
      <div class="alert alert-success mt-3">Thank you! Your shop was submitted. It will be published after the MARKIT team validates your details.</div>
      <a href="index.php" class="btn btn-primary">Back to shops</a>
    <?php else: ?>

    <div class="alert alert-info small">
      Grow your business with <b>MARKIT</b> by showcasing your repair services to customers looking for trusted phone repair solutions.
    </div>
    <p class="text-muted">Your listing is published after the MARKIT team validates your details.</p>

    <form action="register.php" method="post" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-12">
          <label for="shop_name" class="form-label">Name of shop</label>
          <input type="text" class="form-control" id="shop_name" name="shop_name" maxlength="100">
        </div>
        <div class="col-12">
          <label for="shop_address" class="form-label">Address of shop</label>
          <input type="text" class="form-control" id="shop_address" name="shop_address" maxlength="200" placeholder="Street, Barangay, Biñan City">
        </div>

        <div class="col-12">
          <label class="form-label d-block">Services (phone repair only)</label>
          <div class="row row-cols-1 row-cols-sm-2 g-1">
            <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" name="services[]" value="Screen replacement" id="s1"><label class="form-check-label" for="s1">Screen replacement</label></div></div>
            <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" name="services[]" value="Battery replacement" id="s2"><label class="form-check-label" for="s2">Battery replacement</label></div></div>
            <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" name="services[]" value="Charging port repair" id="s3"><label class="form-check-label" for="s3">Charging port repair</label></div></div>
            <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" name="services[]" value="Water damage repair" id="s4"><label class="form-check-label" for="s4">Water damage repair</label></div></div>
            <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" name="services[]" value="Software / OS troubleshooting" id="s5"><label class="form-check-label" for="s5">Software / OS troubleshooting</label></div></div>
            <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" name="services[]" value="Camera repair" id="s6"><label class="form-check-label" for="s6">Camera repair</label></div></div>
            <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" name="services[]" value="Speaker and microphone repair" id="s7"><label class="form-check-label" for="s7">Speaker and microphone repair</label></div></div>
            <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" name="services[]" value="Button repair" id="s8"><label class="form-check-label" for="s8">Button repair</label></div></div>
            <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" name="services[]" value="Back glass replacement" id="s9"><label class="form-check-label" for="s9">Back glass replacement</label></div></div>
          </div>
          <input type="text" class="form-control mt-2" name="services_other" maxlength="100" placeholder="Other phone repair service (optional)">
        </div>

        <div class="col-md-6">
          <label for="contact" class="form-label">Contact number</label>
          <input type="tel" class="form-control" id="contact" name="contact" placeholder="09XXXXXXXXX">
        </div>
        <div class="col-md-6">
          <label for="picture" class="form-label">Shop picture</label>
          <input type="file" class="form-control" id="picture" name="picture" accept=".jpg,.jpeg,.png">
        </div>

        <div class="col-md-6">
          <label for="open_time" class="form-label">Shop hours: opens</label>
          <input type="time" class="form-control" id="open_time" name="open_time">
        </div>
        <div class="col-md-6">
          <label for="close_time" class="form-label">Shop hours: closes</label>
          <input type="time" class="form-control" id="close_time" name="close_time">
        </div>

        <div class="col-12">
          <label class="form-label d-block">Shop schedule (days open)</label>
          <div class="d-flex flex-wrap gap-3">
          <div class="form-check"><input class="form-check-input" type="checkbox" name="schedule[]" value="Mon" id="d1"><label class="form-check-label" for="d1">Mon</label></div>
          <div class="form-check"><input class="form-check-input" type="checkbox" name="schedule[]" value="Tue" id="d2"><label class="form-check-label" for="d2">Tue</label></div>
          <div class="form-check"><input class="form-check-input" type="checkbox" name="schedule[]" value="Wed" id="d3"><label class="form-check-label" for="d3">Wed</label></div>
          <div class="form-check"><input class="form-check-input" type="checkbox" name="schedule[]" value="Thu" id="d4"><label class="form-check-label" for="d4">Thu</label></div>
          <div class="form-check"><input class="form-check-input" type="checkbox" name="schedule[]" value="Fri" id="d5"><label class="form-check-label" for="d5">Fri</label></div>
          <div class="form-check"><input class="form-check-input" type="checkbox" name="schedule[]" value="Sat" id="d6"><label class="form-check-label" for="d6">Sat</label></div>
          <div class="form-check"><input class="form-check-input" type="checkbox" name="schedule[]" value="Sun" id="d7"><label class="form-check-label" for="d7">Sun</label></div>
          </div>
        </div>

        <div class="col-12"><hr class="my-1"><div class="small text-muted">Documents for validation (seen only by the MARKIT team, never shown publicly)</div></div>
        <div class="col-md-6">
          <label for="permit" class="form-label">Mayor's permit</label>
          <input type="file" class="form-control" id="permit" name="permit" accept=".pdf,.jpg,.jpeg,.png">
        </div>
        <div class="col-md-6">
          <label for="clearance" class="form-label">Barangay clearance</label>
          <input type="file" class="form-control" id="clearance" name="clearance" accept=".pdf,.jpg,.jpeg,.png">
        </div>
      </div>

      <button class="btn btn-primary w-100 mt-4" type="submit">Submit for validation</button>
    </form>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
