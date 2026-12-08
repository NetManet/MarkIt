<?php
/* backend/document.php?shop=ID&type=permit|clearance : shows a shop's private document. Admin only. */
require __DIR__ . '/db.php';
if (!is_admin()) { http_response_code(403); exit('Admins only.'); }

$col = ['permit' => 'permit_file', 'clearance' => 'clearance_file'][$_GET['type'] ?? ''] ?? null;
if (!$col) { http_response_code(400); exit('Unknown document.'); }

$st = $pdo->prepare("SELECT $col AS f FROM shops WHERE id = ?");
$st->execute([(int)($_GET['shop'] ?? 0)]);
$file = $st->fetchColumn();
$path = dirname(__DIR__) . '/uploads/private/' . basename((string)$file);
if (!$file || !is_file($path)) { http_response_code(404); exit('No document uploaded.'); }

$types = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
header('Content-Type: ' . ($types[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? 'application/octet-stream'));
header('X-Content-Type-Options: nosniff');
readfile($path);
