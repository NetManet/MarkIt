<?php
/* backend/db.php: database connection, session and small helpers. Every page loads this (directly or via shops.php).
   Edit ONLY the constants below to match your XAMPP/MySQL setup. */
const DB_HOST = 'localhost';
const DB_NAME = 'markit';
const DB_USER = 'root';
const DB_PASS = '';            // XAMPP default is an empty password

const AUTO_VERIFY     = true;  // true = new accounts can log in right away (demo). false = set users.verified = 1 yourself
const SHOW_RESET_LINK = true;  // true = "Forgot password" shows the reset link on screen (XAMPP has no mail server). false = mail() it

date_default_timezone_set('Asia/Manila');
if (session_status() === PHP_SESSION_NONE) session_start();

try {
  $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $ex) {
  http_response_code(500);
  exit('Cannot connect to the database. Check backend/db.php and import backend/schema.sql in phpMyAdmin.');
}

if (!function_exists('e')) {
  function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
}

function is_logged_in(): bool { return !empty($_SESSION['user_id']); }
function is_admin(): bool     { return ($_SESSION['role'] ?? '') === 'ADMIN'; }

/* page guards: send the visitor to the login page */
function require_login(string $to = 'login.php'): void {
  if (!is_logged_in()) { header('Location: ' . $to); exit; }
}
function require_admin(string $to = 'login.php'): void {
  if (!is_admin()) { header('Location: ' . $to); exit; }
}
