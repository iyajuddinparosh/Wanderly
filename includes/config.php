<?php
<<<<<<< HEAD
define('DB_HOST', 'localhost');
define('DB_NAME', 'wanderly_db');
=======
// Update these values to match your local MySQL setup.
define('DB_HOST', 'localhost');
define('DB_NAME', 'wanderly');
>>>>>>> origin/main
define('DB_USER', 'root');
define('DB_PASS', '');

try {
  $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
  ]);
<<<<<<< HEAD
  $pdo->exec("SET time_zone = '+06:00'");
=======
>>>>>>> origin/main
} catch (PDOException $e) {
  http_response_code(500);
  exit('Database connection failed. Import database.sql and check includes/config.php.');
}
<<<<<<< HEAD
if (session_status() !== PHP_SESSION_ACTIVE)
  date_default_timezone_set('Asia/Dhaka');
session_start();
=======
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
>>>>>>> origin/main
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
  putenv('WANDERLY_JWT_SECRET=7f9a1c2d8e4b6a0f3c5d7e9a2b4c6d8f1e3a5b7c9d0f2a4b6c8e1d3f5a7b9c2');
}
if (!getenv('WANDERLY_JWT_SECRET')) {
  putenv('WANDERLY_JWT_SECRET=7f9a1c2d8e4b6a0f3c5d7e9a2b4c6d8f1e3a5b7c9d0f2a4b6c8e1d3f5a7b9c2');
}
<<<<<<< HEAD
if (!defined('WANDERLY_JWT_SECRET')) {
  define('WANDERLY_JWT_SECRET', 'Wanderly_2026_Secret_9xK7pQ2mL8vN4bR6zT1wY5cD3fH0jS8a');
}
=======
>>>>>>> origin/main
