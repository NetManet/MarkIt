<?php
/* backend/admin.php: what the MARKIT team can do with submitted shops (used by admin.php in the main folder). */
require_once __DIR__ . '/db.php';

/* every shop with its owner, pending ones first */
function admin_shops(PDO $pdo): array {
  return $pdo->query("SELECT s.*, u.name AS owner_name, u.email AS owner_email
                      FROM shops s LEFT JOIN users u ON u.id = s.owner_id
                      ORDER BY s.status = 'pending' DESC, s.created_at DESC")->fetchAll();
}

/* $action: 'approve' publishes the shop, 'reject' hides it */
function set_shop_status(PDO $pdo, int $id, string $action): void {
  $status = ['approve' => 'approved', 'reject' => 'rejected'][$action] ?? null;
  if ($status) $pdo->prepare('UPDATE shops SET status = ? WHERE id = ?')->execute([$status, $id]);
}
