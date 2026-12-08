  <?php
  require __DIR__ . '/backend/shops.php';
  $shops   = search_shops($pdo, $_GET);          // search + all sidebar filters
  $q       = trim($_GET['q'] ?? '');
  $fPrice  = max(200, (int)($_GET['price'] ?? 200));
  $fBrgy   = $_GET['barangay'] ?? '';
  $fStars  = (int)($_GET['stars'] ?? 0);
  $fStatus = $_GET['status'] ?? 'all';
  function chk($cond) { return $cond ? ' checked' : ''; }
  ?>
  <!doctype html>
  <html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MARKIT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT: pick any font at fonts.google.com, replace the name here AND in --font-main below -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
      /* ============ EASY CONFIG: edit colors and font here ============ */
      :root {
        --font-main: 'Inter', sans-serif;

        --color-navbar:         #1E6FD9;  /* navbar, dark text accents */
        --color-title:          #42516E;  /* titles and labels */
        --color-secondary:      #FFD529;  /* buttons, stars, highlights */
        --color-secondary-dark: #E6BC00;  /* button hover */

        --color-bg:     #EEF1F7;          /* page background */
        --color-canvas: #E1E6F0;          /* scrolling shop area */
        --color-card:   #FFFFFF;
        --color-text:   #2B3448;
        --radius: 16px;
      }
      /* ================================================================ */

      /* Page layout: navbar on top, the rest fills the screen height */
      body.mk-body {
        font-family: var(--font-main);
        background: var(--color-bg);
        color: var(--color-text);
        height: 100vh;
        display: flex;
        flex-direction: column;
      }

      .mk-main {
        flex: 1;
        min-height: 0;
      }

      /* Navbar */
      .mk-nav {
        background: var(--color-navbar);
        padding: .75rem 0;
      }

      .mk-brand {
        color: #fff !important;
        font-weight: 800;
        letter-spacing: 1.5px;
      }

      
    .mk-brand .mk-brand-highlight { color: var(--color-secondary); }

      .mk-search .form-control {
        border: 0;
        border-radius: 99px;
        min-width: 280px;
        padding-left: 1.1rem;
      }

      .mk-search .form-control:focus {
        box-shadow: 0 0 0 .2rem rgba(255, 213, 41, .45);
      }

      /* Main button (Search, Apply, Avail service) */
      .mk-btn {
        --bs-btn-color: var(--color-navbar);
        --bs-btn-bg: var(--color-secondary);
        --bs-btn-border-color: var(--color-secondary);
        --bs-btn-hover-color: var(--color-navbar);
        --bs-btn-hover-bg: var(--color-secondary-dark);
        --bs-btn-hover-border-color: var(--color-secondary-dark);
        --bs-btn-active-color: var(--color-navbar);
        --bs-btn-active-bg: var(--color-secondary-dark);
        --bs-btn-active-border-color: var(--color-secondary-dark);
        --bs-btn-font-weight: 700;
        --bs-btn-border-radius: 12px;
      }

      /* Sidebar */
      .mk-sidebar {
        background: var(--color-card);
        border-radius: var(--radius);
        box-shadow: 0 4px 18px rgba(8, 16, 46, .08);
      }

      .mk-sidebar .list-group-item {
        background: transparent;
        padding: 1rem 1.25rem;
      }

      .mk-sidebar .form-label {
        color: var(--color-title);
        font-weight: 700;
        font-size: .9rem;
        margin-bottom: .5rem;
      }

      .mk-sidebar .form-check-input:checked {
        background-color: var(--color-navbar);
        border-color: var(--color-navbar);
      }

      .form-check-input:focus,
      .form-select:focus {
        border-color: var(--color-title);
        box-shadow: 0 0 0 .2rem rgba(66, 81, 110, .2);
      }

      .form-range::-webkit-slider-thumb {
        background: var(--color-navbar);
      }

      .form-range::-moz-range-thumb {
        background: var(--color-navbar);
      }

      /* Canvas (scrolls on its own) */
      .mk-canvas {
        background: var(--color-canvas);
        border-radius: var(--radius);
        scrollbar-width: thin;
        scrollbar-color: var(--color-title) transparent;
      }

      /* Shop cards */
      .shop-card {
        border: 0;
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(8, 16, 46, .08);
        transition: transform .2s ease, box-shadow .2s ease;
      }

      .shop-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(8, 16, 46, .16);
      }

      .shop-card .card-body {
        padding: 1rem 1.1rem;
      }

      .shop-card .card-title {
        color: var(--color-title);
        font-weight: 700;
      }

      .mk-price {
        color: var(--color-navbar);
      }

      .mk-star {
        color: var(--color-secondary);
        text-shadow: 0 0 1px rgba(0, 0, 0, .3);
      }

      /* "Avail service" is collapsed (no empty space) until hover, then the card grows downward to show it.
        Touch screens have no hover, so the button is always shown there. */
      @media (hover: hover) {
        .shop-card .card-footer {
          max-height: 0;
          padding-top: 0;
          padding-bottom: 0;
          opacity: 0;
          overflow: hidden;
          transition: max-height .3s ease, padding .3s ease, opacity .3s ease;
        }

        .shop-card:hover .card-footer {
          max-height: 80px;
          padding-top: .5rem;
          padding-bottom: 1rem;
          opacity: 1;
        }
      }
    </style>
  </head>

  <body class="mk-body">

  <nav class="navbar mk-nav">
    <div class="container-fluid px-4">
      <!-- Logo + name in ONE link, so they sit side by side. Change the logo size with height below. -->
      <a class="navbar-brand mk-brand d-flex align-items-center gap-2" href="index.php">
        <img src="photo/logo.png" alt="MARKIT logo" height="32">
<span>MARK<span class="mk-brand-highlight">IT</span></span>
      </a>

      <div class="d-flex align-items-center">
        <form class="d-flex mk-search" role="search" action="index.php" method="get">
          <input class="form-control me-2" type="search" name="q" value="<?= e($q) ?>" placeholder="Search shop, service, or location" aria-label="Search">
          <button class="btn mk-btn" type="submit">Search</button>
        </form>
        <?php include __DIR__ . '/backend/nav-user.php'; ?>
      </div>
    </div>
  </nav>

  <div class="container-fluid p-3 mk-main">
    <div class="row h-100 g-3">

      <!-- Sidebar -->
      <div class="col-3 h-100">
        <div class="h-100 overflow-auto mk-sidebar">
          <form method="get">
            <input type="hidden" name="q" value="<?= e($q) ?>">

            <ul class="list-group list-group-flush">

              <!-- Price range -->
              <li class="list-group-item">
                <label for="priceRange" class="form-label">Price Range: ₱<span id="priceValue"><?= $fPrice ?></span>+</label>
                <input type="range" class="form-range" min="200" max="2000" step="100" value="<?= $fPrice ?>" id="priceRange" name="price">

                <script>
                  const priceRange = document.getElementById('priceRange');
                  const priceValue = document.getElementById('priceValue');

                  priceRange.addEventListener('input', function () {
                    priceValue.textContent = this.value;
                  });
                </script>
              </li>

              <!-- Barangay -->
              <li class="list-group-item">
                <label for="barangay" class="form-label">Barangay</label>
                <select class="form-select form-select-sm" id="barangay" name="barangay">
                  <option value="">All barangays</option>
                  <?php foreach ($BARANGAYS as $b): ?>
                    <option<?= $b === $fBrgy ? ' selected' : '' ?>><?= e($b) ?></option>
                  <?php endforeach; ?>
                </select>
              </li>

              <!-- Star rating -->
              <li class="list-group-item">
                <div class="form-label">Rating</div>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="stars" id="st0" value="0"<?= chk($fStars === 0) ?>>
                  <label class="form-check-label" for="st0">Any</label>
                </div>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="stars" id="st4" value="4"<?= chk($fStars === 4) ?>>
                  <label class="form-check-label" for="st4"><span class="mk-star">★★★★</span>☆ &amp; up</label>
                </div>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="stars" id="st3" value="3"<?= chk($fStars === 3) ?>>
                  <label class="form-check-label" for="st3"><span class="mk-star">★★★</span>☆☆ &amp; up</label>
                </div>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="stars" id="st2" value="2"<?= chk($fStars === 2) ?>>
                  <label class="form-check-label" for="st2"><span class="mk-star">★★</span>☆☆☆ &amp; up</label>
                </div>
              </li>

              <!-- Open / Closed -->
              <li class="list-group-item">
                <div class="form-label">Availability</div>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="status" id="opAll" value="all"<?= chk($fStatus !== 'open' && $fStatus !== 'closed') ?>>
                  <label class="form-check-label" for="opAll">All</label>
                </div>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="status" id="opOpen" value="open"<?= chk($fStatus === 'open') ?>>
                  <label class="form-check-label" for="opOpen">Open now</label>
                </div>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="status" id="opClosed" value="closed"<?= chk($fStatus === 'closed') ?>>
                  <label class="form-check-label" for="opClosed">Closed now</label>
                </div>
              </li>

            </ul>

            <!-- Apply button -->
            <div class="p-3">
              <button type="submit" class="btn mk-btn w-100">Apply</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Main Canvas -->
      <div class="col-9 h-100">
        <div class="h-100 p-3 overflow-auto mk-canvas">

          <!-- Cards Container -->
          <div class="row g-3">

            <!-- One card per shop. Shop information is edited in shops-data.php -->
            <?php foreach ($shops as $id => $s): ?>
            <div class="col-md-4">
              <div class="card shop-card">
                <a href="viewItem.php?id=<?= $id ?>"><img src="<?= e($s['pics'][0]) ?>" class="card-img-top" alt="<?= e($s['name']) ?>" style="height:160px;object-fit:cover"></a>

                <div class="card-body">
                  <h5 class="card-title"><a href="viewItem.php?id=<?= $id ?>" class="text-decoration-none" style="color:inherit"><?= e($s['name']) ?></a></h5>
                  <div><?= shop_rating_html($s) ?></div>
                  <p class="mb-1 small text-muted">📍 <?= e(shop_location($s)) ?></p>
                  <p class="mb-0 fw-semibold mk-price"><?= e(shop_price($s)) ?></p>
                </div>

                <div class="card-footer bg-white border-0">
                  <a href="viewItem.php?id=<?= $id ?>" class="btn mk-btn w-100">Avail service</a>
                </div>
              </div>
            </div>
            <?php endforeach; ?>

            <?php if (!$shops): ?>
              <div class="col-12 text-center text-muted py-5">No shops match your search.</div>
            <?php endif; ?>

            <!-- ADD MORE CARDS HERE -->

          </div>
        </div>
      </div>

    </div>
  </div>

  </body>
  </html>