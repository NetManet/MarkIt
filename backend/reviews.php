<?php
/* backend/reviews.php: ratings and comments on viewItem.php. One review per account per shop; sending again edits it. */
require_once __DIR__ . '/db.php';

/* words that are not allowed in comments: add your own */
const BAD_WORDS = ['fuck', 'shit', 'bitch', 'bastard', 'putang', 'gago', 'tangina', 'bobo', 'ulol'];

/* saves (or edits) the logged-in user's review. Returns '' on success or an error message */
function save_review(PDO $pdo, int $shopId, array $in): string {
  if (!is_logged_in()) return 'Please log in to leave a review.';
  $uid = (int)$_SESSION['user_id'];
  $rating  = (int)($in['rating'] ?? 0);
  $comment = trim($in['comment'] ?? '');

  if ($rating < 1 || $rating > 5)  return 'Please choose a star rating.';
  if (mb_strlen($comment) > 500)   return 'Your comment is too long (500 characters max).';
  foreach (BAD_WORDS as $w) if (stripos($comment, $w) !== false) return 'Please remove offensive language from your comment.';

  $shop = $pdo->prepare("SELECT owner_id FROM shops WHERE id = ? AND status = 'approved'");
  $shop->execute([$shopId]);
  $row = $shop->fetch();
  if (!$row) return 'This shop does not exist.';
  if ((int)$row['owner_id'] === $uid) return 'You cannot review your own shop.';

  $has = $pdo->prepare('SELECT id FROM reviews WHERE shop_id = ? AND user_id = ?');
  $has->execute([$shopId, $uid]);
  if ($has->fetch()) {
    $pdo->prepare('UPDATE reviews SET rating = ?, comment = ?, edited = 1 WHERE shop_id = ? AND user_id = ?')
        ->execute([$rating, $comment, $shopId, $uid]);
  } else {
    $pdo->prepare('INSERT INTO reviews (shop_id, user_id, rating, comment) VALUES (?,?,?,?)')
        ->execute([$shopId, $uid, $rating, $comment]);
  }
  return '';
}

/* the current user's own review of this shop (or null) */
function my_review(PDO $pdo, int $shopId): ?array {
  if (!is_logged_in()) return null;
  $st = $pdo->prepare('SELECT rating, comment FROM reviews WHERE shop_id = ? AND user_id = ?');
  $st->execute([$shopId, (int)$_SESSION['user_id']]);
  return $st->fetch() ?: null;
}

/* all reviews of a shop, newest first, in the shape viewItem.php loops over: [who, when, stars, text, edited] */
function get_reviews(PDO $pdo, int $shopId): array {
  $st = $pdo->prepare('SELECT u.name, r.rating, r.comment, r.edited, r.updated_at
                       FROM reviews r JOIN users u ON u.id = r.user_id
                       WHERE r.shop_id = ? ORDER BY r.updated_at DESC');
  $st->execute([$shopId]);
  $out = [];
  foreach ($st->fetchAll() as $r) {
    $parts = preg_split('/\s+/', trim($r['name']));                         // "Juan Dela Cruz" -> "Juan C."
    $who = count($parts) > 1 ? $parts[0] . ' ' . mb_substr(end($parts), 0, 1) . '.' : $parts[0];
    $out[] = [$who, date('M j, Y', strtotime($r['updated_at'])), (int)$r['rating'], $r['comment'], (bool)$r['edited']];
  }
  return $out;
}
