<?php
/* backend/auth.php: forgot / reset password (login and signup logic stay in login.php and signup.php). */
require_once __DIR__ . '/db.php';

/* creates a one-hour reset token for the email. Returns the token, or null if no such account (never tell the visitor which) */
function request_password_reset(PDO $pdo, string $email): ?string {
  $st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
  $st->execute([trim($email)]);
  $u = $st->fetch();
  if (!$u) return null;
  $token = bin2hex(random_bytes(16));
  $pdo->prepare('UPDATE users SET reset_hash = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?')
      ->execute([hash('sha256', $token), $u['id']]);
  return $token;
}

/* sets the new password if the token is valid. Returns '' on success or an error message */
function reset_password(PDO $pdo, string $token, string $pass, string $confirm): string {
  if (strlen($pass) < 8 || $pass !== $confirm) return 'Password must be 8+ characters and match the confirmation.';
  $st = $pdo->prepare('SELECT id FROM users WHERE reset_hash = ? AND reset_expires > NOW()');
  $st->execute([hash('sha256', $token)]);
  $u = $st->fetch();
  if (!$u) return 'This reset link is invalid or has expired.';
  $pdo->prepare('UPDATE users SET password_hash = ?, reset_hash = NULL, reset_expires = NULL WHERE id = ?')
      ->execute([password_hash($pass, PASSWORD_DEFAULT), $u['id']]);
  return '';
}
