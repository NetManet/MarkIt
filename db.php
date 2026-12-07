<?php
/* ============================================================
   db.php: database connection + session, shared by login/signup/register.
   Edit ONLY the four lines below to match your XAMPP/MySQL setup.
   ============================================================ */
const DB_HOST = 'localhost';
const DB_NAME = 'markit';
const DB_USER = 'root';
const DB_PASS = '';            // XAMPP default is an empty password

/* true  = new accounts are verified right away (simple, good for the demo)
   false = accounts start unverified; set users.verified = 1 yourself (or add an email step later) */
const AUTO_VERIFY = true;

session_start();

try {
  $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $ex) {
  http_response_code(500);
  exit('Cannot connect to the database. Check db.php and import schema.sql in phpMyAdmin.');
}

if (!function_exists('e')) {
  function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
}
