<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/config.php';

echo "<h2>Wanderly Database Test</h2>";

echo "<p>Connected database: " . DB_NAME . "</p>";

$stmt = $pdo->query("SHOW TABLES");

echo "<h3>Tables found:</h3>";

while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
    echo htmlspecialchars($row[0]) . "<br>";
}

$stmt = $pdo->query("SELECT COUNT(*) FROM destinations");
$count = $stmt->fetchColumn();

echo "<h3>Destinations count: " . $count . "</h3>";
