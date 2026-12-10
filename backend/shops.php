<?php
/* backend/shops.php: everything about shops (replaces shops-data.php).
   Used by index.php, viewItem.php and register.php. */
require_once __DIR__ . '/db.php';

$EVERY = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
$BARANGAYS = ['Biñan','Bungahan','Canlalay','Casile','De La Paz','Ganado','Langkiwa','Loma','Malaban','Malamig','Mampalasan',
              'Platero','Poblacion','San Antonio','San Francisco','San Jose','San Vicente','Santo Domingo','Santo Niño',
              'Santo Tomas','Soro-soro','Timbao','Tubigan','Zapote'];

/* ---------- display helpers (same as before) ---------- */
function stars($n) { $f = (int)round($n); return str_repeat('★', $f) . str_repeat('☆', 5 - $f); }
function shop_location($s) { return $s['address'] ?: 'Biñan City, Laguna'; }
function shop_price($s) {
  return ($s['min'] !== null && $s['max'] !== null)
    ? '₱' . number_format($s['min']) . ' – ₱' . number_format($s['max'])
    : 'Ask the shop for prices';
}
function shop_rating_html($s) {
  if (!$s['count']) return '<span class="text-muted small">No ratings yet</span>';
  return '<span class="mk-star">' . stars($s['rating']) . '</span> <b>' . number_format($s['rating'], 1)
       . '</b> <span class="text-muted small">(' . (int)$s['count'] . ')</span>';
}
function shop_phone($c) { return substr($c, 0, 4) . ' ' . substr($c, 4, 3) . ' ' . substr($c, 7); }
/* true / false when hours and days are known, null when they are not */
function shop_is_open($s) {
  if (!$s['open'] || !$s['close'] || !$s['days']) return null;
  $now = date('H:i');
  return in_array(date('D'), $s['days']) && $now >= $s['open'] && $now < $s['close'];
}
function shop_map_query($s) { return urlencode($s['name'] . ' ' . ($s['address'] ?: 'Biñan, Laguna')); }

/* ---------- reading shops ---------- */
/* turns a database row into the array shape the pages already use */
function row_to_shop(array $r): array {
  $pics = array_values(array_filter(array_map('trim', explode(',', (string)$r['pictures']))));
  if (!$pics) $pics = ['photo/logo.png'];                       // shop without a picture
  return [
    'id' => (int)$r['id'], 'owner_id' => $r['owner_id'] ? (int)$r['owner_id'] : null,
    'name' => $r['name'], 'pics' => $pics, 'brgy' => $r['barangay'],
    'address' => $r['address'] ?: ($r['barangay'] ? 'Brgy. ' . $r['barangay'] . ', Biñan City' : null),
    'contact' => $r['contact'] ?: null,
    'open'  => $r['open_time']  ? substr($r['open_time'], 0, 5)  : null,
    'close' => $r['close_time'] ? substr($r['close_time'], 0, 5) : null,
    'days'  => $r['schedule'] ? explode(',', $r['schedule']) : [],
    'min' => $r['min_price'] !== null ? (int)$r['min_price'] : null,
    'max' => $r['max_price'] !== null ? (int)$r['max_price'] : null,
    'svc' => $r['services'] ? array_map('trim', explode(',', $r['services'])) : [],   // service LABELS
    'rating' => (float)$r['rating'], 'count' => (int)$r['review_count'],
  ];
}

const SHOP_SELECT = "SELECT s.*, COALESCE(AVG(r.rating), 0) AS rating, COUNT(r.id) AS review_count
                     FROM shops s LEFT JOIN reviews r ON r.shop_id = s.id";

/* one approved shop (or null) */
function get_shop(PDO $pdo, int $id): ?array {
  $st = $pdo->prepare(SHOP_SELECT . " WHERE s.id = ? AND s.status = 'approved' GROUP BY s.id");
  $st->execute([$id]);
  $r = $st->fetch();
  return $r ? row_to_shop($r) : null;
}

/* approved shops matching the sidebar / search filters ($f is normally $_GET). Returns [id => shop] */
function search_shops(PDO $pdo, array $f): array {
  $where = ["s.status = 'approved'"]; $args = [];

  $q = trim($f['q'] ?? '');
  if ($q !== '') {                                              // shop name, service, barangay or address
    $where[] = '(s.name LIKE ? OR s.services LIKE ? OR s.barangay LIKE ? OR s.address LIKE ?)';
    array_push($args, "%$q%", "%$q%", "%$q%", "%$q%");
  }
  $price = (int)($f['price'] ?? 0);                             // "₱X+" = shops that reach at least X
  if ($price > 200) { $where[] = 's.max_price >= ?'; $args[] = $price; }

  $brgy = trim($f['barangay'] ?? '');
  if ($brgy !== '') { $where[] = 's.barangay = ?'; $args[] = $brgy; }

  $sql = SHOP_SELECT . ' WHERE ' . implode(' AND ', $where) . ' GROUP BY s.id';
  $stars = (int)($f['stars'] ?? 0);                             // "N stars & up"
  if ($stars > 0) { $sql .= ' HAVING rating >= ?'; $args[] = $stars; }
  $sql .= ' ORDER BY s.id';

  $st = $pdo->prepare($sql);
  $st->execute($args);

  $status = $f['status'] ?? 'all';                              // open / closed depends on the clock, so it is checked here
  $out = [];
  foreach ($st->fetchAll() as $r) {
    $s = row_to_shop($r);
    $open = shop_is_open($s);
    if ($status === 'open'   && $open !== true)  continue;
    if ($status === 'closed' && $open !== false) continue;
    $out[$s['id']] = $s;
  }
  return $out;
}

/* ---------- registering a shop (register.php) ---------- */
/* saves an uploaded file into /photo[/sub] and returns its new name (or null) */
function save_upload(string $field, string $sub, array $allowed): ?string {
  if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
  if ($_FILES[$field]['size'] > 5 * 1024 * 1024) return null;                       // 5 MB max
  $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, $allowed, true)) return null;                                 // keeps scripts (.php) out
  $dir = dirname(__DIR__) . '/photo' . ($sub ? "/$sub" : '');
  if (!is_dir($dir)) mkdir($dir, 0755, true);
  if ($sub === 'private' && !is_file("$dir/.htaccess")) file_put_contents("$dir/.htaccess", "Require all denied\n");
  $new = bin2hex(random_bytes(8)) . '.' . $ext;
  return 'photo/'. move_uploaded_file($_FILES[$field]['tmp_name'], "$dir/$new") ? $new : null;
}

/* saves the shop as "pending" (admin approves it later). Returns '' on success or an error message */
function register_shop(PDO $pdo, int $userId, array $in): string {
  global $BARANGAYS;
  $name = trim($in['shop_name'] ?? '');
  $brgy = trim($in['barangay'] ?? '');
  $contact = trim($in['contact'] ?? '');
  if ($name === '') return 'Please enter the name of your shop.';
  if (!in_array($brgy, $BARANGAYS, true)) return 'Please choose the barangay of your shop.';
  if ($contact !== '' && !preg_match('/^09\d{9}$/', $contact)) return 'Contact number must be 11 digits starting with 09.';

  $min = ($in['min_price'] ?? '') !== '' ? max(0, (int)$in['min_price']) : null;
  $max = ($in['max_price'] ?? '') !== '' ? max(0, (int)$in['max_price']) : null;
  if ($min !== null && $max !== null && $min > $max) [$min, $max] = [$max, $min];

  $services = implode(', ', array_filter(array_merge($in['services'] ?? [], [trim($in['services_other'] ?? '')])));
  $days = array_intersect($in['schedule'] ?? [], ['Mon','Tue','Wed','Thu','Fri','Sat','Sun']);
  $pic = save_upload('picture', '', ['jpg', 'jpeg', 'png']);

  $pdo->prepare('INSERT INTO shops (owner_id, name, address, barangay, services, contact, open_time, close_time, schedule,
                                    min_price, max_price, pictures, permit_file, clearance_file, status)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
      ->execute([
        $userId, $name, trim($in['shop_address'] ?? '') ?: null, $brgy, $services ?: null, $contact ?: null,
        ($in['open_time'] ?? '') ?: null, ($in['close_time'] ?? '') ?: null, implode(',', $days),
        $min, $max, $pic ? 'uploads/' . $pic : null,
        save_upload('permit', 'private', ['jpg', 'jpeg', 'png', 'pdf']),
        save_upload('clearance', 'private', ['jpg', 'jpeg', 'png', 'pdf']),
        'pending',
      ]);
  $pdo->prepare("UPDATE users SET role = 'BUSINESS' WHERE id = ? AND role = 'USER'")->execute([$userId]);
  if (($_SESSION['role'] ?? '') === 'USER') $_SESSION['role'] = 'BUSINESS';
  return '';
}
