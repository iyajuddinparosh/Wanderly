<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/security.php';

echo "<h2>JWT Test</h2>";

if (!isset($_SESSION['api_token'])) {
    echo "No JWT found. Login first.";
    exit;
}

$payload = verifyToken($_SESSION['api_token']);

if ($payload) {
    echo "<p style='color:green'>JWT VALID</p>";
    echo "<pre>";
    print_r($payload);
    echo "</pre>";
} else {
    echo "<p style='color:red'>JWT INVALID</p>";
}
echo "<p><strong>Token:</strong></p><textarea style='width:100%;height:100px'>" . htmlspecialchars($_SESSION['api_token']) . "</textarea>";
