<?php
require_once __DIR__ . '/../includes/config.php';
header('Content-Type: application/json; charset=utf-8');
try {
    $q = trim($_GET['q'] ?? '');
    $cat = trim($_GET['category'] ?? '');
    $sql = "SELECT d.*, c.name AS category, (SELECT ROUND(AVG(r.rating),1) FROM reviews r WHERE r.destination_id=d.id) AS avg_rating FROM destinations d LEFT JOIN categories c ON c.id=d.category_id WHERE 1=1";
    $params = [];
    if ($q !== '') {
        $sql .= " AND (d.name LIKE ? OR d.country LIKE ? OR d.description LIKE ?)";
        $params = ["%$q%", "%$q%", "%$q%"];
    }
    if ($cat !== '') {
        $sql .= " AND c.name=?";
        $params[] = $cat;
    }
    $sql .= " ORDER BY d.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    error_log('Wanderly destinations API: ' . $e->getMessage());
    echo json_encode(['error' => 'Could not load destinations. Check the database tables and Apache error log.']);
}
