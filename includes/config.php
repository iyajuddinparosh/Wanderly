<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'wanderly_db');
define('DB_USER', 'root');
define('DB_PASS', '');

date_default_timezone_set('Asia/Dhaka');

try {
  $pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
    DB_USER,
    DB_PASS,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false
    ]
  );

  $pdo->exec("SET time_zone = '+06:00'");
} catch (PDOException $e) {
  http_response_code(500);
  exit('Database connection failed. Check includes/config.php.');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

function e($value)
{
  return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function logged_in()
{
  return isset($_SESSION['user_id']);
}

function require_login()
{
  if (!logged_in()) {
    header('Location: ../auth/login.php');
    exit;
  }
}

if (!getenv('WANDERLY_JWT_SECRET')) {
  putenv('WANDERLY_JWT_SECRET=YOUR_UNIQUE_SECRET_HERE');
}
