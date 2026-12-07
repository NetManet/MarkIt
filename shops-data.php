<?php
/* ============================================================
   SHOP DATA: the ONE place to edit shop information.
   index.php (cards) and viewItem.php (shop page) both read this file.
   Later, replace $shops with a database query (SELECT * FROM shops WHERE status = 'approved').

   HOW TO FILL IN A SHOP (copy the details from its Google Maps listing), e.g.:
     $shops[1]['address'] = 'Brgy. Canlalay, Biñan City, Laguna';
     $shops[1]['contact'] = '09171234567';           // 11 digits
     $shops[1]['open']    = '09:00';                  // 24-hour HH:MM
     $shops[1]['close']   = '18:00';
     $shops[1]['days']    = ['Mon','Tue','Wed','Thu','Fri','Sat'];
     $shops[1]['min']     = 300;  $shops[1]['max'] = 2500;   // price range in pesos
     $shops[1]['svc']     = ['screen','battery','port'];     // keys from $SVC below
   Anything left empty is shown as "not yet added" on the pages (nothing is made up).
   Ratings shown are the sample values from your index.php; they will come from MARKIT reviews later.
   ============================================================ */
date_default_timezone_set('Asia/Manila');

$SVC = [ // phone repair services only (same list as the shop registration form)
  'screen'  => 'Screen replacement',            'battery' => 'Battery replacement',
  'port'    => 'Charging port repair',          'water'   => 'Water damage repair',
  'os'      => 'Software / OS troubleshooting', 'camera'  => 'Camera repair',
  'speaker' => 'Speaker and microphone repair', 'button'  => 'Button repair',
  'glass'   => 'Back glass replacement',
];
$EVERY = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];

/* shop(name, pictures, barangay, min price, max price, contact, rating, number of ratings)  (everything after pictures is optional)
   Picture files sit in the same folder as index.php; the first one is the card picture.
   Hours, schedule and services are not filled in yet: add them below when verified. */
function shop($name, $pics, $brgy = null, $min = null, $max = null, $contact = null, $rating = 0, $count = 0) {
  $pics = array_map(function ($pic) {
    return 'photo/' . $pic;
  }, $pics);
  return ['name'=>$name, 'pics'=>$pics, 'brgy'=>$brgy, 'address'=>$brgy ? 'Brgy. '.$brgy.', Biñan City' : null,
          'contact'=>$contact, 'open'=>null, 'close'=>null, 'days'=>[], 'min'=>$min, 'max'=>$max,
          'svc'=>[], 'rating'=>$rating, 'count'=>$count];
}

$shops = [
  1 => shop('Joel and Rosie', ['joelandrosie-shop.jpg', 'joelandrosie-shop2.jpg', 'joelandrosie-shop3.jpg']),
  3 => shop('Freddietech Repair Shop', ['freddietech-shop.png', 'freddietech-shop2.png', 'freddietech-shop3.png'], 'Malamig', 300, 2200, '09561234567', 4.8, 6),
  4 => shop('PhoneElite Repair Shop', ['phoneelite-shop.png', 'phoneelite-shop2.png', 'phoneelite-shop3.png'], 'Santo Tomas', 150, 1500, '09192223333', 3.6, 7),
  5 => shop('Zorro Repair Shop', ['zorro-repair-shop.png', 'zorro-repair-shop2.png'], 'Platero', 350, 2800, '09451234567', 4.0, 4),
  6 => shop('Kanto Repair Shop', ['kanto-shop.png', 'kanto-shop2.png', 'kanto-shop3.png'], 'San Antonio', 250, 3000, '09281234567', 4.3, 3),
  7 => shop('HighTech Shop', ['hightech-shop.png', 'hightech-shop2.png'], 'Zapote', 400, 3500, '09671234567', 4.0, 2),
  8 => shop('JCB Shop', ['jcb-shop.png', 'jcb-shop2.png', 'jcb-shop3.png'], 'De La Paz', 250, 2000, '09181112222', 4.2, 5),
  9 => shop('Zach Repair Shop', ['zach-shop.png', 'zach-shop2.png'], 'Poblacion', 200, 1800, '09351234567', 4.5, 2),
  10 => shop('Reboot Shop', ['reboot-shop.png', 'reboot-shop2.png'], 'Mampalasan', 200, 2400, '09201234567', 4.7, 11),
  11 => shop('CM ZONE Repair Shop', ['cmzone-shop.png', 'cmzone-shop2.png', 'cmzone-shop3.png'], 'Canlalay', 300, 2500, '09171234567', 5.0, 9),
  12 => shop('MJ Repair Shop', ['mj-shop.png', 'mj-shop2.png'], 'Timbao', 280, 2900, '09231234567', 4.4, 8),
  13 => shop('Secret Repair Shop', ['secret-shop.png'], 'Soro-Soro', 180, 1900, '09221234567', 3.8, 3),
];

/* Example of adding the verified details of one shop (from Google Maps):
   $shops[1]['open'] = '09:00';  $shops[1]['close'] = '18:00';
   $shops[1]['days'] = ['Mon','Tue','Wed','Thu','Fri','Sat'];
   $shops[1]['svc']  = ['screen','battery','port'];
   $shops[1]['address'] = 'exact street address from Google Maps, Biñan City, Laguna'; */

/* ---------- small helpers used by both pages ---------- */
function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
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
/* the map finds the real Google Maps listing from the name (and the address, once added) */
function shop_map_query($s) { return urlencode($s['name'] . ' ' . ($s['address'] ?: 'Biñan, Laguna')); }
