<?php require '../includes/config.php';
header('Content-Type: application/xml; charset=utf-8');
$s = $pdo->query('SELECT id,name,country,description FROM destinations ORDER BY name');
$rows = $s->fetchAll();
echo '<?xml version="1.0" encoding="UTF-8"?><destinations>';
foreach ($rows as $d) {
    echo '<destination><id>' . (int)$d['id'] . '</id><name>' . htmlspecialchars($d['name'], ENT_XML1, 'UTF-8') . '</name><country>' . htmlspecialchars($d['country'], ENT_XML1, 'UTF-8') . '</country><description>' . htmlspecialchars($d['description'], ENT_XML1, 'UTF-8') . '</description></destination>';
}
echo '</destinations>';
