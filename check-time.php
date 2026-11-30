<?php
require_once __DIR__ . '/includes/config.php';

echo "PHP Time: " . date('Y-m-d H:i:s') . "<br>";
echo "PHP Timezone: " . date_default_timezone_get() . "<br>";

$stmt = $pdo->query("SELECT NOW()");
echo "MySQL Time: " . $stmt->fetchColumn();
?>