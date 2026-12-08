<?php
require __DIR__ . '/backend/shops.php';
require __DIR__ . '/backend/reviews.php';

$id = (int)($_GET['id'] ?? 1);
$s  = get_shop($pdo, $id);
if (!$s) { http_response_code(404); }

$reviewErr = '';                                   // submitting the review form
if ($s && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $reviewErr = save_review($pdo, $id, $_POST);
  if ($reviewErr === '') { header("Location: viewItem.php?id=$id&saved=1#reviews"); exit; }
}

if ($s) {
  $isOpen  = shop_is_open($s);   // true / false / null (unknown)
  $hours   = $s['open'] && $s['close'] ? date('g:i A', strtotime($s['open'])) . ' – ' . date('g:i A', strtotime($s['close'])) : null;
  $mapQ    = shop_map_query($s);
  $isOwner = $s['owner_id'] && $s['owner_id'] === (int)($_SESSION['user_id'] ?? 0);
  $mine    = my_review($pdo, $id);
  $form    = ['rating' => (int)($_POST['rating'] ?? $mine['rating'] ?? 0), 'comment' => $_POST['comment'] ?? $mine['comment'] ?? ''];
}

$reviews = $s ? get_reviews($pdo, $id) : [];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $s ? e($s['name']) : 'Shop not found' ?> | MARKIT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- FONT: pick any font at fonts.google.com, replace the name here AND in --font-main below -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ============ EASY CONFIG: same colors and font as index.php ============ */
    :root {
      --font-main: 'Inter', sans-serif;

      --color-navbar:         #1E6FD9 ;  /* navbar, dark text accents */
      --color-title:          #42516E;  /* titles and labels */
      --color-secondary:      #FFD529;  /* buttons, stars, highlights */
      --color-secondary-dark: #E6BC00;  /* button hover */

      --color-bg:   #EEF1F7;            /* page background */
      --color-card: #FFFFFF;
      --color-text: #2B3448;
      --radius: 16px;
    }
    /* ======================================================================= */

    body.mk-body { font-family: var(--font-main); background: var(--color-bg); color: var(--color-text); }

    /* Navbar (same as index.php) */
    .mk-nav   { background: var(--color-navbar); padding: .75rem 0; }
    .mk-brand { color: #fff !important; font-weight: 800; letter-spacing: 1.5px; }
    .mk-brand .mk-brand-highlight { color: var(--color-secondary); }
    .mk-search .form-control { border: 0; border-radius: 99px; min-width: 280px; padding-left: 1.1rem; }
    .mk-search .form-control:focus { box-shadow: 0 0 0 .2rem rgba(255, 213, 41, .45); }

    /* Main button */
    .mk-btn {
      --bs-btn-color: var(--color-navbar);            --bs-btn-bg: var(--color-secondary);            --bs-btn-border-color: var(--color-secondary);
      --bs-btn-hover-color: var(--color-navbar);      --bs-btn-hover-bg: var(--color-secondary-dark); --bs-btn-hover-border-color: var(--color-secondary-dark);
      --bs-btn-active-color: var(--color-navbar);     --bs-btn-active-bg: var(--color-secondary-dark);--bs-btn-active-border-color: var(--color-secondary-dark);
      --bs-btn-font-weight: 700; --bs-btn-border-radius: 12px;
    }
    .mk-btn-outline {
      --bs-btn-color: var(--color-navbar);   --bs-btn-border-color: var(--color-title);
      --bs-btn-hover-color: #fff;            --bs-btn-hover-bg: var(--color-navbar); --bs-btn-hover-border-color: var(--color-navbar);
      --bs-btn-font-weight: 600; --bs-btn-border-radius: 12px;
    }

    /* Panels, text, stars */
    .mk-panel { background: var(--color-card); border-radius: var(--radius); box-shadow: 0 4px 18px rgba(8, 16, 46, .08); padding: 1.5rem; }
    .mk-panel h2 { color: var(--color-title); font-weight: 700; font-size: 1.15rem; margin-bottom: 1rem; }
    .mk-title { color: var(--color-title); font-weight: 800; }
    .mk-label { color: var(--color-title); font-weight: 700; font-size: .8rem; text-transform: uppercase; letter-spacing: .5px; }
    .mk-price { color: var(--color-navbar); font-weight: 700; }
    .mk-star  { color: var(--color-secondary); text-shadow: 0 0 1px rgba(0, 0, 0, .3); }
    .form-select:focus, .form-control:focus { border-color: var(--color-title); box-shadow: 0 0 0 .2rem rgba(66, 81, 110, .2); }

    /* Info rows on the right panel */
    .mk-info { list-style: none; padding: 0; margin: 0; }
    .mk-info li { display: flex; gap: .75rem; padding: .65rem 0; border-bottom: 1px solid #E8ECF4; }
    .mk-info li:last-child { border-bottom: 0; }
    .mk-info .ico { width: 1.5rem; text-align: center; }

    /* Days open / closed */
    .mk-day { display: inline-block; min-width: 3rem; text-align: center; padding: .25rem .5rem; border-radius: 8px; font-size: .8rem; font-weight: 600;
              background: var(--color-navbar); color: #fff; }
    .mk-day.off { background: #E1E6F0; color: #8A94A8; text-decoration: line-through; }

    /* Services list */
    .mk-service { display: flex; align-items: center; gap: .6rem; padding: .6rem .9rem; border-radius: 12px; background: #F4F6FB; color: var(--color-title); font-weight: 600; }
    .mk-service::before { content: "✓"; color: var(--color-navbar); background: var(--color-secondary); width: 1.4rem; height: 1.4rem; border-radius: 50%;
                          display: inline-flex; align-items: center; justify-content: center; font-size: .8rem; flex-shrink: 0; }

    /* Reviews */
    .mk-review { border-top: 1px solid #E8ECF4; padding: 1rem 0; }
    .mk-review:first-of-type { border-top: 0; }

    /* Right panel stays in view while scrolling on large screens */
    @media (min-width: 992px) { .mk-sticky { position: sticky; top: 16px; } }
  </style>
</head>
<body class="mk-body">

<!-- NAVBAR (same as index.php, filter sidebar removed) -->
<nav class="navbar mk-nav">
  <div class="container-fluid px-4">
    <a class="navbar-brand mk-brand d-flex align-items-center gap-2" href="index.php">
      <img src="photo/logo.png" alt="MARKIT logo" height="32">
<span>MARK<span class="mk-brand-highlight">IT</span></span>
    </a>

    <div class="d-flex align-items-center">
      <form class="d-flex mk-search" role="search" action="index.php" method="get">
        <input class="form-control me-2" type="search" name="q" placeholder="Search shop, service, or location" aria-label="Search">
        <button class="btn mk-btn" type="submit">Search</button>
      </form>
      <?php include __DIR__ . '/backend/nav-user.php'; ?>
    </div>
  </div>
</nav>

<main class="container py-4">

  <a href="index.php" class="text-decoration-none fw-semibold" style="color:var(--color-title)">← Back to shops</a>

<?php if (!$s): ?>
  <!-- Unknown id -->
  <div class="mk-panel text-center mt-3 py-5">
    <h1 class="h4 mk-title">Shop not found</h1>
    <p class="text-muted">This shop does not exist or is not published yet.</p>
    <a href="index.php" class="btn mk-btn">Browse shops</a>
  </div>
<?php else: ?>

  <div class="row g-4 mt-1">

    <!-- ================= LEFT: pictures, services, map, reviews ================= -->
    <div class="col-lg-7">

      <!-- Main picture: Bootstrap carousel (autoplay). Uses the shop's own pictures. -->
      <div id="shopCarousel" class="carousel slide rounded-4 overflow-hidden shadow-sm" data-bs-ride="carousel">
        <?php if (count($s['pics']) > 1): ?>
        <div class="carousel-indicators">
          <?php foreach ($s['pics'] as $i => $src): ?>
            <button type="button" data-bs-target="#shopCarousel" data-bs-slide-to="<?= $i ?>" aria-label="Photo <?= $i + 1 ?>"
                    <?= $i === 0 ? 'class="active" aria-current="true"' : '' ?>></button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="carousel-inner">
          <?php foreach ($s['pics'] as $i => $src): ?>
            <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
              <img src="<?= e($src) ?>" class="d-block w-100" alt="<?= e($s['name']) ?> photo <?= $i + 1 ?>" style="aspect-ratio:16/10;object-fit:cover">
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (count($s['pics']) > 1): ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#shopCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#shopCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
        <?php endif; ?>
      </div>

      <!-- Services (phone repair only) -->
      <section class="mk-panel mt-4">
        <h2>Services offered</h2>
        <?php if ($s['svc']): ?>
          <div class="row g-2">
            <?php foreach ($s['svc'] as $key): ?>
              <div class="col-sm-6"><div class="mk-service"><?= e($key) ?></div></div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="text-muted mb-0">The shop's services have not been added yet.</p>
        <?php endif; ?>
        <p class="small text-muted mt-3 mb-0">
          MARKIT only lists information. It does not process payments or bookings. Contact the shop directly to
          ask about your phone, the repair, and the price.
        </p>
      </section>

      <!-- Map of the shop (Google Maps embed, no API key needed). It searches the shop name, so it lands on the real listing. -->
      <section class="mk-panel mt-4">
        <h2>Location</h2>
        <div class="ratio ratio-16x9 rounded-4 overflow-hidden">
          <iframe src="https://www.google.com/maps?q=<?= $mapQ ?>&amp;output=embed"
                  title="Map showing <?= e($s['name']) ?>" style="border:0" loading="lazy" allowfullscreen
                  referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <p class="small text-muted mt-2 mb-0">📍 <?= e(shop_location($s)) ?></p>
      </section>

      <!-- Ratings and comments -->
      <section class="mk-panel mt-4" id="reviews">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
          <h2 class="mb-0">Ratings &amp; comments</h2>
          <div class="fs-6"><?= shop_rating_html($s) ?></div>
        </div>

        <?php if (!is_logged_in()): ?>
          <div class="p-3 rounded-4 mb-3" style="background:#F4F6FB">Log in to leave a review. <a href="login.php">Login</a> · <a href="signup.php">Sign up</a></div>
        <?php elseif ($isOwner): ?>
          <div class="p-3 rounded-4 mb-3 text-muted" style="background:#F4F6FB">You own this shop, so you cannot review it.</div>
        <?php else: ?>
          <?php if ($reviewErr): ?><div class="alert alert-danger py-2"><?= e($reviewErr) ?></div><?php endif; ?>
          <?php if (isset($_GET['saved'])): ?><div class="alert alert-success py-2">Thank you! Your review was saved.</div><?php endif; ?>
          <form class="p-3 rounded-4 mb-3" style="background:#F4F6FB" method="post" action="viewItem.php?id=<?= $id ?>#reviews">
            <p class="small text-muted mb-2">
              Guidelines: no offensive language or personal attacks, and base your review on a real repair experience.
              You can review each shop once; submit again to edit your review.
            </p>
            <div class="row g-2">
              <div class="col-sm-4">
                <label for="rating" class="form-label mk-label">Your rating</label>
                <select class="form-select" id="rating" name="rating" required>
                  <option value="" disabled<?= $form['rating'] ? '' : ' selected' ?>>Choose stars</option>
                  <?php foreach ([5,4,3,2,1] as $n): ?>
                    <option value="<?= $n ?>"<?= $form['rating'] === $n ? ' selected' : '' ?>><?= str_repeat('★', $n) . str_repeat('☆', 5 - $n) ?> (<?= $n ?>)</option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-sm-8">
                <label for="comment" class="form-label mk-label">Comment</label>
                <textarea class="form-control" id="comment" name="comment" rows="2" maxlength="500" placeholder="Share your repair experience"><?= e($form['comment']) ?></textarea>
              </div>
            </div>
            <button class="btn mk-btn mt-3" type="submit"><?= $mine ? 'Update review' : 'Submit review' ?></button>
          </form>
        <?php endif; ?>

        <?php if (!$reviews): ?>
          <p class="text-muted mb-0">No reviews yet. Be the first to review this shop.</p>
        <?php endif; ?>
        <?php foreach ($reviews as [$who, $when, $starCount, $text, $edited]): ?>
          <div class="mk-review">
            <div><span class="mk-star"><?= stars($starCount) ?></span> <b><?= e($who) ?></b>
              <span class="text-muted small">· <?= e($when) ?></span>
              <?php if ($edited): ?><span class="badge text-bg-secondary ms-1">Edited</span><?php endif; ?></div>
            <div><?= e($text) ?></div>
          </div>
        <?php endforeach; ?>
      </section>
    </div>

    <!-- ================= RIGHT: shop information + contact ================= -->
    <div class="col-lg-5">
      <aside class="mk-panel mk-sticky">
        <div class="d-flex justify-content-between align-items-start gap-2">
          <h1 class="h3 mk-title mb-1"><?= e($s['name']) ?></h1>
          <?php if ($isOpen !== null): ?>
            <span class="badge <?= $isOpen ? 'text-bg-success' : 'text-bg-secondary' ?> mt-1"><?= $isOpen ? 'Open now' : 'Closed now' ?></span>
          <?php endif; ?>
        </div>
        <div class="mb-3"><?= shop_rating_html($s) ?></div>

        <ul class="mk-info">
          <li><span class="ico">📍</span>
            <div><div class="mk-label">Location</div><?= e(shop_location($s)) ?></div></li>
          <li><span class="ico">📞</span>
            <div><div class="mk-label">Contact number</div>
              <?= $s['contact'] ? e(shop_phone($s['contact'])) : '<span class="text-muted">Not yet added</span>' ?></div></li>
          <li><span class="ico">🕘</span>
            <div><div class="mk-label">Shop hours</div>
              <?= $hours ? e($hours) : '<span class="text-muted">Not yet added</span>' ?></div></li>
          <li><span class="ico">₱</span>
            <div><div class="mk-label">Price range</div>
              <?php if ($s['min'] !== null): ?><span class="mk-price"><?= e(shop_price($s)) ?></span>
              <?php else: ?><span class="text-muted"><?= e(shop_price($s)) ?></span><?php endif; ?></div></li>
          <li><span class="ico">📅</span>
            <div>
              <div class="mk-label mb-1">Schedule</div>
              <?php if ($s['days']): ?>
                <div class="d-flex flex-wrap gap-1">
                  <?php foreach ($EVERY as $d): ?>
                    <span class="mk-day<?= in_array($d, $s['days']) ? '' : ' off' ?>"><?= $d ?></span>
                  <?php endforeach; ?>
                </div>
              <?php else: ?><span class="text-muted">Not yet added</span><?php endif; ?>
            </div></li>
        </ul>

        <!-- Contact: direct link (the repair agreement happens outside MARKIT) -->
        <div class="d-grid gap-2 mt-3">
          <?php if ($s['contact']): ?>
            <a href="tel:<?= e($s['contact']) ?>" class="btn mk-btn btn-lg">📞 Contact shop</a>
          <?php else: ?>
            <button class="btn mk-btn btn-lg" type="button" disabled>Contact number not yet added</button>
          <?php endif; ?>
          <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= $mapQ ?>"
             target="_blank" rel="noopener" class="btn mk-btn-outline">🧭 Get directions</a>
        </div>
      </aside>
    </div>

  </div>
<?php endif; ?>
</main>

<!-- Bootstrap JS: needed for the carousel -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>